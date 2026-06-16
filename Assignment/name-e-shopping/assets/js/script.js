document.addEventListener("DOMContentLoaded", function () {
    initMobileMenu();
    initFormValidation();
});

function initMobileMenu() {
    const toggle = document.querySelector(".menu-toggle");
    const nav = document.querySelector(".nav-links");
    if (!toggle || !nav) return;

    toggle.addEventListener("click", function () {
        nav.classList.toggle("open");
    });

    document.addEventListener("click", function (e) {
        if (!toggle.contains(e.target) && !nav.contains(e.target)) {
            nav.classList.remove("open");
        }
    });
}

function initFormValidation() {
    const forms = document.querySelectorAll("form");

    forms.forEach(function (form) {
        form.addEventListener("submit", function (event) {
            const requiredFields = form.querySelectorAll("[required]");
            let isValid = true;

            requiredFields.forEach(function (field) {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = "#ef4444";
                } else {
                    field.style.borderColor = "";
                }
            });

            if (!isValid) {
                event.preventDefault();
                alert("Please complete all required fields.");
            }
        });
    });
}
