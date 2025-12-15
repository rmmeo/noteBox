// إدارة المودالات
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'block';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// إغلاق المودال عند النقر خارج المحتوى
window.onclick = function(event) {
    const modals = document.getElementsByClassName('modal');
    for (let modal of modals) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    }
}

// البحث في الملاحظات
document.getElementById('searchInput')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const noteCards = document.querySelectorAll('.note-card');
    
    noteCards.forEach(card => {
        const title = card.querySelector('.note-title').textContent.toLowerCase();
        const content = card.querySelector('.note-content').textContent.toLowerCase();
        
        if (title.includes(searchTerm) || content.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
});

// نظام تحرير الملاحظة
let editSelectedTags = [];

async function editNote(noteId) {
    try {
        // جلب بيانات الملاحظة من السيرفر
        const response = await fetch(`get_note.php?id=${noteId}`);
        const data = await response.json();
        
        if (data.success) {
            const note = data.note;
            
            // تعبئة النموذج ببيانات الملاحظة
            document.getElementById('edit_note_id').value = note.id;
            document.getElementById('edit_note_title').value = note.title;
            document.getElementById('edit_note_content').value = note.content;
            
            // تعبئة الوسوم
            editSelectedTags = note.tags ? JSON.parse(note.tags) : [];
            updateEditTagsDisplay();
            
            // فتح مودال التحرير
            openModal('editNoteModal');
        } else {
            alert('خطأ في جلب بيانات الملاحظة');
        }
    } catch (error) {
        console.error('Error fetching note:', error);
        alert('حدث خطأ أثناء جلب بيانات الملاحظة');
    }
}

// نظام الوسوم في التحرير
function initEditTagsSystem() {
    const tagInput = document.getElementById('editTagInput');
    const hiddenTags = document.getElementById('editHiddenTags');
    const selectedTagsContainer = document.getElementById('editSelectedTags');
    const suggestionsContainer = document.getElementById('editTagSuggestions');

    if (!tagInput) return;

    // إضافة وسوم
    tagInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            const tag = tagInput.value.trim();
            if (tag && !editSelectedTags.includes(tag)) {
                editSelectedTags.push(tag);
                updateEditTagsDisplay();
                tagInput.value = '';
            }
        }
    });

    // عرض الاقتراحات
    tagInput.addEventListener('input', function() {
        const value = tagInput.value.trim();
        if (value.length > 1) {
            showEditTagSuggestions(value);
        } else {
            suggestionsContainer.style.display = 'none';
        }
    });
}

function updateEditTagsDisplay() {
    const container = document.getElementById('editSelectedTags');
    const hiddenInput = document.getElementById('editHiddenTags');
    
    container.innerHTML = '';
    editSelectedTags.forEach(tag => {
        const tagElement = document.createElement('span');
        tagElement.className = 'tag';
        tagElement.innerHTML = `
            ${tag}
            <button type="button" class="tag-remove" onclick="removeEditTag('${tag}')">×</button>
        `;
        container.appendChild(tagElement);
    });
    
    hiddenInput.value = JSON.stringify(editSelectedTags);
}

function removeEditTag(tagToRemove) {
    editSelectedTags = editSelectedTags.filter(tag => tag !== tagToRemove);
    updateEditTagsDisplay();
}

function showEditTagSuggestions(query) {
    // هنا يمكن جلب الاقتراحات من السيرفر
    const suggestions = [query + '1', query + '2', query + '3']; // أمثلة
    const container = document.getElementById('editTagSuggestions');
    
    container.innerHTML = suggestions.map(tag => 
        `<div class="tag-suggestion" onclick="selectEditSuggestion('${tag}')">${tag}</div>`
    ).join('');
    
    container.style.display = 'block';
}

function selectEditSuggestion(tag) {
    if (!editSelectedTags.includes(tag)) {
        editSelectedTags.push(tag);
        updateEditTagsDisplay();
    }
    document.getElementById('editTagSuggestions').style.display = 'none';
    document.getElementById('editTagInput').value = '';
}


// إظهار رسائل التنبيه تلقائياً
document.addEventListener('DOMContentLoaded', function() {
    // إخفاء رسائل التنبيه بعد 5 ثواني
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s ease';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
});

// نظام عرض الملاحظات الكاملة
let currentNoteId = null;

// فتح الملاحظة عند النقر عليها
function initNoteClickHandlers() {
    document.addEventListener('click', function(e) {
        const noteCard = e.target.closest('.note-card');
        if (noteCard && !e.target.closest('.note-actions')) {
            const noteId = noteCard.dataset.noteId;
            viewNote(noteId);
        }
    });
}

// عرض الملاحظة الكاملة
async function viewNote(noteId) {
    try {
        const response = await fetch(`get_note.php?id=${noteId}`);
        const data = await response.json();
        
        if (data.success) {
            const note = data.note;
            currentNoteId = note.id;
            
            // تعبئة بيانات الملاحظة في المودال
            document.getElementById('view_note_title').textContent = note.title;
            document.getElementById('view_note_content').textContent = note.content;
            document.getElementById('view_note_date').textContent = formatDate(note.updated_at);
            
            // تعبئة الوسوم
            const tagsContainer = document.getElementById('view_note_tags');
            tagsContainer.innerHTML = '';
            
            if (note.tags) {
                const tags = JSON.parse(note.tags);
                if (tags.length > 0) {
                    tags.forEach(tag => {
                        const tagElement = document.createElement('span');
                        tagElement.className = 'tag';
                        tagElement.textContent = tag;
                        tagsContainer.appendChild(tagElement);
                    });
                }
            }
            
            // فتح مودال العرض
            openModal('viewNoteModal');
        } else {
            alert('خطأ في جلب بيانات الملاحظة');
        }
    } catch (error) {
        console.error('Error fetching note:', error);
        alert('حدث خطأ أثناء جلب بيانات الملاحظة');
    }
}

// تحرير الملاحظة الحالية
function editCurrentNote() {
    if (currentNoteId) {
        closeModal('viewNoteModal');
        setTimeout(() => editNote(currentNoteId), 300);
    }
}

// حذف الملاحظة الحالية
function deleteCurrentNote() {
    if (currentNoteId && confirm('هل أنت متأكد من حذف هذه الملاحظة؟')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'dashboard.php';
        
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'note_id';
        input.value = currentNoteId;
        
        const deleteInput = document.createElement('input');
        deleteInput.type = 'hidden';
        deleteInput.name = 'delete_note';
        deleteInput.value = '1';
        
        form.appendChild(input);
        form.appendChild(deleteInput);
        document.body.appendChild(form);
        form.submit();
    }
}

// تنسيق التاريخ
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    return date.toLocaleDateString('ar-SA', options);
}

// تحسين عرض المحتوى في البطاقات
function formatNoteContent(content, maxLength = 150) {
    if (!content) return '';
    
    // إزالة المسافات الزائدة
    const cleanContent = content.trim().replace(/\s+/g, ' ');
    
    if (cleanContent.length <= maxLength) {
        return cleanContent;
    }
    
    // قص النص مع الحفاظ على الكلمات
    let truncated = cleanContent.substr(0, maxLength);
    truncated = truncated.substr(0, Math.min(truncated.length, truncated.lastIndexOf(' ')));
    
    return truncated + '...';
}

// تحديث التهيئة
document.addEventListener('DOMContentLoaded', function() {
    initTagsSystem();
    initEditTagsSystem();
    initRealTimeSearch();
    initNoteClickHandlers(); // إضافة مستمع النقر الجديد
    
    // تحسين عرض المحتوى في البطاقات
    document.querySelectorAll('.note-content').forEach(element => {
        const content = element.textContent;
        element.textContent = formatNoteContent(content);
    });
    
    // الرسائل التلقائية
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
});

// نظام الوسوم
let selectedTags = [];

function initTagsSystem() {
    const tagInput = document.getElementById('tagInput');
    const hiddenTags = document.getElementById('hiddenTags');
    const selectedTagsContainer = document.getElementById('selectedTags');
    const suggestionsContainer = document.getElementById('tagSuggestions');

    if (!tagInput) return;

    // إضافة وسوم
    tagInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            const tag = tagInput.value.trim();
            if (tag && !selectedTags.includes(tag)) {
                selectedTags.push(tag);
                updateTagsDisplay();
                tagInput.value = '';
            }
        }
    });

    // عرض الاقتراحات
    tagInput.addEventListener('input', function() {
        const value = tagInput.value.trim();
        if (value.length > 1) {
            showTagSuggestions(value);
        } else {
            suggestionsContainer.style.display = 'none';
        }
    });
}

function updateTagsDisplay() {
    const container = document.getElementById('selectedTags');
    const hiddenInput = document.getElementById('hiddenTags');
    
    container.innerHTML = '';
    selectedTags.forEach(tag => {
        const tagElement = document.createElement('span');
        tagElement.className = 'tag';
        tagElement.innerHTML = `
            ${tag}
            <button type="button" class="tag-remove" onclick="removeTag('${tag}')">×</button>
        `;
        container.appendChild(tagElement);
    });
    
    hiddenInput.value = JSON.stringify(selectedTags);
}

function removeTag(tagToRemove) {
    selectedTags = selectedTags.filter(tag => tag !== tagToRemove);
    updateTagsDisplay();
}

function showTagSuggestions(query) {
    // هنا يمكن جلب الاقتراحات من السيرفر
    const suggestions = [query + '1', query + '2', query + '3']; // أمثلة
    const container = document.getElementById('tagSuggestions');
    
    container.innerHTML = suggestions.map(tag => 
        `<div class="tag-suggestion" onclick="selectSuggestion('${tag}')">${tag}</div>`
    ).join('');
    
    container.style.display = 'block';
}

function selectSuggestion(tag) {
    if (!selectedTags.includes(tag)) {
        selectedTags.push(tag);
        updateTagsDisplay();
    }
    document.getElementById('tagSuggestions').style.display = 'none';
    document.getElementById('tagInput').value = '';
}

// البحث في الوقت الفعلي
function initRealTimeSearch() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    let searchTimeout;
    searchInput.addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            performSearch(e.target.value);
        }, 300);
    });
}

function performSearch(query) {
    const noteCards = document.querySelectorAll('.note-card');
    noteCards.forEach(card => {
        const title = card.querySelector('.note-title').textContent.toLowerCase();
        const content = card.querySelector('.note-content').textContent.toLowerCase();
        const tags = card.querySelector('.note-tags')?.textContent.toLowerCase() || '';
        
        if (title.includes(query) || content.includes(query) || tags.includes(query)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// التهيئة عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    initTagsSystem();
    initEditTagsSystem();
    initRealTimeSearch();
    
    // الرسائل التلقائية
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
});