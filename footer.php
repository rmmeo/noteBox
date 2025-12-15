    </main>

    <!-- التذييل -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <!-- معلومات الموقع -->
                <div class="footer-section">
                    <div class="footer-logo">
                        <i class="fas fa-sticky-note"></i>
                        NoteBox
                    </div>
                    <p class="footer-description">
                        منصة آمنة وسهلة لإدارة ملاحظاتك الشخصية. نظم أفكارك، احفظ معلوماتك المهمة، واصنع عالمك الرقمي الخاص.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="LinkedIn">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="GitHub">
                            <i class="fab fa-github"></i>
                        </a>
                    </div>
                </div>

                <!-- روابط سريعة -->
                <div class="footer-section">
                    <h4>روابط سريعة</h4>
                    <ul class="footer-links">
                        <li><a href="index.php">الرئيسية</a></li>
                        <li><a href="dashboard.php">لوحة التحكم</a></li>
                        <li><a href="search.php">البحث المتقدم</a></li>
                        <li><a href="register.php">إنشاء حساب</a></li>
                    </ul>
                </div>

                <!-- المميزات -->
                <div class="footer-section">
                    <h4>المميزات</h4>
                    <ul class="footer-links">
                        <li><a href="#">ملاحظات آمنة</a></li>
                        <li><a href="#">بحث ذكي</a></li>
                        <li><a href="#">وسوم متقدمة</a></li>
                        <li><a href="#">واجهة متجاوبة</a></li>
                    </ul>
                </div>

                <!-- معلومات الاتصال -->
                <div class="footer-section">
                    <h4>الدعم</h4>
                    <ul class="footer-links">
                        <li><a href="mailto:support@notebox.com">support@notebox.com</a></li>
                        <li><a href="#">الأسئلة الشائعة</a></li>
                        <li><a href="#">الشروط والأحكام</a></li>
                        <li><a href="#">سياسة الخصوصية</a></li>
                    </ul>
                </div>
            </div>

            <!-- حقوق النشر -->
            <div class="footer-bottom">
                <div class="footer-copyright">
                    <p>&copy; 2024 NoteBox. جميع الحقوق محفوظة.</p>
                </div>
                <div class="footer-stats">
                    <span>صنع بـ <i class="fas fa-heart" style="color: #ef4444;"></i> للعالم العربي</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="/assets/js/script.js"></script>
    
    <!-- تهيئة القائمة المتنقلة -->
    <script>
        // القائمة المتنقلة
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenuClose = document.getElementById('mobileMenuClose');
        const mobileMenu = document.getElementById('mobileMenu');

        if (mobileMenuBtn && mobileMenuClose && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.add('active');
                document.body.style.overflow = 'hidden';
            });

            mobileMenuClose.addEventListener('click', () => {
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
            });

            // إغلاق القائمة عند النقر خارجها
            mobileMenu.addEventListener('click', (e) => {
                if (e.target === mobileMenu) {
                    mobileMenu.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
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

            // تأثيرات التمرير
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // مراقبة العناصر لإضافة تأثيرات الظهور
            document.querySelectorAll('.note-card, .stat-card, .auth-card').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(el);
            });
        });
    </script>
</body>
</html>