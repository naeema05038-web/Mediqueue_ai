// public/js/validation.js
document.addEventListener("DOMContentLoaded", function() {
    const forms = document.querySelectorAll("form");
    
    forms.forEach(form => {
        form.addEventListener("submit", function(e) {
            let valid = true;
            const requiredFields = form.querySelectorAll("[required]");
            
            requiredFields.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.classList.add("is-invalid");
                    
                    // এরর মেসেজ দেখানো
                    let errorMsg = input.nextElementSibling;
                    if (!errorMsg || !errorMsg.classList.contains('invalid-feedback')) {
                        errorMsg = document.createElement('div');
                        errorMsg.className = 'invalid-feedback';
                        errorMsg.innerText = 'This field is required.';
                        input.parentNode.appendChild(errorMsg);
                    }
                } else {
                    input.classList.remove("is-invalid");
                }
            });

            if (!valid) {
                e.preventDefault(); 
        });
    });
});