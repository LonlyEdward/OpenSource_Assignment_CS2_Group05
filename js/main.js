// Student IMS - Main JavaScript

// Auto-dismiss alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function () {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 5000);
    });

    // Highlight active nav link
    const currentPath = window.location.pathname.split('/').pop();
    document.querySelectorAll('.nav-links a').forEach(function (link) {
        const href = link.getAttribute('href');
        if (href && href === currentPath) {
            link.classList.add('active');
        }
    });

    // Confirm deletes that use onclick
    document.querySelectorAll('a[href*="delete"]').forEach(function (link) {
        if (!link.getAttribute('onclick')) {
            link.addEventListener('click', function (e) {
                if (!confirm('Are you sure you want to delete this record? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        }
    });
});
