document.addEventListener('DOMContentLoaded', () => {

    // === منوی همبرگری موبایل ===
    const menuToggle = document.getElementById("menuToggle");
    const mainMenu = document.getElementById("mainMenu");
    const submenuParents = document.querySelectorAll('.has-submenu');

    if (menuToggle && mainMenu) {
        menuToggle.addEventListener("click", () => {
            mainMenu.classList.toggle("show");
        });
    }

    // === باز و بسته کردن زیرمنوها در موبایل ===
    submenuParents.forEach(parent => {
        parent.addEventListener('click', (e) => {
            if (window.innerWidth <= 900) {
                e.preventDefault(); // جلوگیری از هدایت لینک اصلی
                parent.classList.toggle('active');
                const submenu = parent.querySelector('ul');
                if (submenu) {
                    submenu.style.display = submenu.style.display === 'block' ? 'none' : 'block';
                }
            }
        });
    });

    // === اعتبارسنجی شماره تماس فقط عدد و حداکثر 11 رقم ===
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', () => {
            let val = phoneInput.value.replace(/[^\d۰-۹]/g, '');
            val = val.replace(/[۰-۹]/g, d => String.fromCharCode(d.charCodeAt(0) - 1728));
            if (val.length > 11) val = val.slice(0, 11);
            phoneInput.value = val;
        });
    }

    // === نمایش پیام موفقیت یا خطا از URL ===
    const urlParams = new URLSearchParams(window.location.search);
    const success = urlParams.get('success');
    const error = urlParams.get('error');

    const showMessage = (id, text) => {
        const el = document.getElementById(id);
        if (!el) return;
        el.textContent = text;
        el.style.display = 'block';
        el.style.opacity = 0;
        // fadeIn
        let opacity = 0;
        const fadeIn = setInterval(() => {
            opacity += 0.05;
            el.style.opacity = opacity;
            if (opacity >= 1) clearInterval(fadeIn);
        }, 15);

        // fadeOut بعد 3 ثانیه
        setTimeout(() => {
            let op = 1;
            const fadeOut = setInterval(() => {
                op -= 0.05;
                el.style.opacity = op;
                if (op <= 0) {
                    clearInterval(fadeOut);
                    el.style.display = 'none';
                }
            }, 15);
        }, 3000);
    };

    if (success) showMessage('success-message', `✅ ${success}`);
    else if (error) showMessage('error-message', `❌ ${error}`);

});
