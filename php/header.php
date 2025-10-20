<header class="main-header">
    <div class="top-bar">
        <div class="container">
            <div class="contact-info">
                <span><i class="fas fa-phone"></i> ۰۲۱-۱۲۳۴۵۶۷۸</span>
                <span><i class="fas fa-envelope"></i> info@lawyer.com</span>
            </div>
            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-facebook fa-2x"></i></a>
                <a><i class="fa-brands fa-telegram fa-2x"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin fa-2x"></i></a>
            </div>
        </div>
    </div>

    <nav class="navbar container">
        <div class="logo">
            <a href="index.php">⚖️ <span>سید عسگر موسوی</span></a>
        </div>

        <button class="menu-toggle" id="menuToggle"><i class="fa-brands fa-bars"></i></button>

        <ul id="mainMenu" class="nav-menu">
            <li><a href="lawyer-site/index.php">صفحه اصلی</a>

                <ul class="submenu">
                    <li><a href="/lawyer-site/about.php" target="_blank">درباره ی ما</a></li>
                    <li><a href="/lawyer-site/services/contracts.php" target="_blank">قراردادها</a></li>
                </ul>
            </li>
            <li class="has-submenu">
                <a href="services.php">خدمات حقوقی <i class="fas fa-angle-down"></i></a>
                <ul class="submenu">
                    <li><a href="/lawyer-site/services/family.php" target="_blank">حقوق خانواده</a></li>
                    <li><a href="/lawyer-site/services/contracts.php" target="_blank">قراردادها</a></li>
                    <li><a href="/lawyer-site/services/testament.php" target="_blank">وصیت‌نامه</a></li>
                    <li><a href="/lawyer-site/services/property.php" target="_blank">دعاوی املاک</a></li>
                    <li><a href="/lawyer-site/services/online-consult.php" target="_blank">مشاوره آنلاین</a></li>
                </ul>
            </li>
            <li class="has-submenu">
                <a href="education.php">آموزش <i class="fas fa-angle-down"></i></a>
                <ul class="submenu">
                    <li><a href="#">ویدیوهای آموزشی</a></li>
                    <li><a href="#">مقالات آموزشی</a></li>
                    <li><a href="#">نمونه قراردادها</a></li>
                </ul>
            </li>
            <li class="has-submenu">
                <a href="blog.php">مقالات <i class="fas fa-angle-down"></i></a>
                <ul class="submenu">
                    <li><a href="#">داستان‌های حقوقی</a></li>
                    <li><a href="#">حقوق خانواده</a></li>
                    <li><a href="#">حقوق کیفری</a></li>
                </ul>
            </li>
            <li class="has-submenu">
                <a href="contact.php">تماس با ما <i class="fas fa-angle-down"></i></a>
                <ul class="submenu">
                    <li><a href="reservation.php" target="_blank">رزرو وقت ملاقات</a></li>
                    <li><a href="#">آدرس و نقشه مؤسسه</a></li>
                    <li><a href="contact.php" target="_blank">مشاوره تلفنی</a></li>
                </ul>
            </li>
        </ul>
        <!-- دکمه ثبت‌نام / ورود -->
        <div class="header-actions">
            <button id="authToggle" class="btn btn-primary">ثبت‌نام / ورود</button>
        </div>

        <!-- مودال ثبت‌نام / ورود -->
        <div id="authModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h2>ورود / ثبت‌نام</h2>

                <!-- تب‌ها برای ورود و ثبت‌نام -->
                <div class="tab-buttons">
                    <button id="loginTab" class="active">ورود</button>
                    <button id="registerTab">ثبت‌نام</button>
                </div>

                <!-- فرم ورود -->
                <form id="loginForm" class="auth-form">
                    <input type="email"  class="mo-input" name="email" placeholder="ایمیل" required>
                    <input type="password" name="password" class="mo-input" placeholder="رمز عبور" required>
                    <button type="submit" class="btn btn-google">ورود</button>
                    <a href="google_login.php" class="btn btn-google a-Special" ><i class="fab fa-google"></i> ورود با گوگل</a>
                </form>

                <!-- فرم ثبت‌نام -->
                <form id="registerForm" class="auth-form" style="display:none;">
                    <input type="text" name="name" class="mo-input" placeholder="نام و نام خانوادگی" required>
                    <input type="email" name="email" class="mo-input" placeholder="ایمیل" required>
                    <input type="password" class="mo-input" name="password" placeholder="رمز عبور" required>
                    <button type="submit" class="btn btn-google">ثبت‌نام</button>
                    <a href="google_login.php" class="btn btn-google"><i class="fab fa-google"></i> ثبت‌نام با گوگل</a>
                </form>
            </div>
        </div>

    </nav>
</header>


    <script>
        // باز و بسته کردن پنل یا مودال ورود / ثبت‌نام
        const authToggle = document.getElementById('authToggle');
        const authModal = document.getElementById('authModal');
        const closeBtn = document.querySelector('.modal .close');

        if (authToggle && authModal && closeBtn) {
            // باز کردن مودال
            authToggle.addEventListener('click', () => {
                authModal.style.display = 'flex';
            });

            // بستن مودال با دکمه ضربدر
            closeBtn.addEventListener('click', () => {
                authModal.style.display = 'none';
            });

            // بستن مودال با کلیک روی فضای بیرونی
            window.addEventListener('click', (e) => {
                if (e.target === authModal) {
                    authModal.style.display = 'none';
                }
            });
        }

        // سوئیچ بین فرم ورود و ثبت‌نام
        const loginTab = document.getElementById('loginTab');
        const registerTab = document.getElementById('registerTab');
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');

        if (loginTab && registerTab && loginForm && registerForm) {
            loginTab.addEventListener('click', () => {
                loginForm.style.display = 'flex';
                registerForm.style.display = 'none';
                loginTab.classList.add('active');
                registerTab.classList.remove('active');
            });

            registerTab.addEventListener('click', () => {
                loginForm.style.display = 'none';
                registerForm.style.display = 'flex';
                registerTab.classList.add('active');
                loginTab.classList.remove('active');
            });
        }
    </script>




