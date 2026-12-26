document.addEventListener("DOMContentLoaded", function () {

    // ===== القائمة في الموبايل =====
    const menuBtn = document.querySelector(".navbar-toggler");
    const navMenu = document.querySelector(".navbar-collapse");

    if (menuBtn && navMenu) {
        menuBtn.addEventListener("click", function () {
            navMenu.classList.toggle("show"); // تفتح وتغلق بنفس الزر تماماً
        });
    }

    // ===== التحقق من الحقول (Validation) =====
    const form = document.querySelector("form");
    if (form) {
        form.addEventListener("submit", function (e) {
            const inputs = form.querySelectorAll("input.form-control");
            let isValid = true;

            inputs.forEach(input => {
                if (input.value.trim() === "") {
                    isValid = false;
                    input.style.borderColor = "#ef4444";
                } else {
                    input.style.borderColor = "rgba(56, 189, 248, 0.3)";
                }
            });

            if (!isValid) {
                e.preventDefault();
                alert("الرجاء تعبئة جميع الحقول المطلوبة بشكل صحيح!");
            }
        });
    }
});