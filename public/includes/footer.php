<?php // public/includes/footer.php ?>
</div> <!-- Close container -->

<footer class="text-center py-4 mt-5 text-muted">
    <p>&copy; <?= date('Y') ?> MediQueue AI - Medicu Clinic. All rights reserved.</p>
</footer>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // ডার্ক মোড টগল করার ফাংশন
    function toggleTheme() {
        let html = document.documentElement;
        let btn = document.getElementById('themeToggle');
        
        if (html.getAttribute('data-bs-theme') === 'dark') {
            html.setAttribute('data-bs-theme', 'light');
            btn.innerHTML = '<i class="bi bi-moon"></i>';
            localStorage.setItem('theme', 'light');
        } else {
            html.setAttribute('data-bs-theme', 'dark');
            btn.innerHTML = '<i class="bi bi-sun"></i>';
            localStorage.setItem('theme', 'dark');
        }
    }

    if (localStorage.getItem('theme') === 'dark') {
        document.getElementById('themeToggle').innerHTML = '<i class="bi bi-sun"></i>';
    }
</script>
</body>
</html>