// public/js/join.js
document.addEventListener("DOMContentLoaded", function() {
    const joinForm = document.querySelector("form[action='join.php']") || document.querySelector("form"); // আপনার ফর্মের সিলেক্টর
    
    if (joinForm) {
        joinForm.addEventListener("submit", function() {
            const btn = this.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> AI Analyzing...';
            }
        });
    }});
