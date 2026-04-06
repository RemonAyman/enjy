// انتظار تحميل الصفحة بالكامل (Wait for DOM to load)
document.addEventListener("DOMContentLoaded", () => {
    
    // 1- نظام تبديل الألوان (Light/Dark Theme)
    const themeToggleBtn = document.getElementById("theme-toggle");
    
    // التحقق من حالة الثيم المخزنة في الـ Local Storage
    const currentTheme = localStorage.getItem("theme");
    if (currentTheme) {
        document.documentElement.setAttribute("data-theme", currentTheme);
        themeToggleBtn.textContent = currentTheme === "dark" ? "☀️" : "🌙";
    }

    // إضافة حدث عند النقر على زر تبديل الثيم
    themeToggleBtn.addEventListener("click", () => {
        let theme = document.documentElement.getAttribute("data-theme");
        
        if (theme === "dark") {
            // التبديل للفاتح
            document.documentElement.setAttribute("data-theme", "light");
            localStorage.setItem("theme", "light");
            themeToggleBtn.textContent = "🌙";
        } else {
            // التبديل للداكن
            document.documentElement.setAttribute("data-theme", "dark");
            localStorage.setItem("theme", "dark");
            themeToggleBtn.textContent = "☀️";
        }
    });

    // 2- إخفاء رسائل التنبيه تلقائياً بعد 4 ثوانٍ (Hide flash messages)
    const alerts = document.querySelectorAll(".alert");
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // 3- التحقق من تطابق كلمات المرور في صفحة التسجيل (Password Match Validation)
    const registerForm = document.getElementById("register-form");
    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm_password").value;

            if (password !== confirmPassword) {
                e.preventDefault(); // إيقاف إرسال النموذج
                alert("عذراً، كلمتي المرور غير متطابقتين."); // إظهار رسالة خطأ
            } else if (password.length < 6) {
                e.preventDefault();
                alert("عذراً، يجب أن تتكون كلمة المرور من 6 أحرف على الأقل.");
            }
        });
    }

});
