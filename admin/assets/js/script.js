(function () {
    function init() {
        // Auto-hide alerts after 15 seconds
        const alerts = document.querySelectorAll('.alert');
        if (alerts.length > 0) {
            alerts.forEach(function (alert) {
                setTimeout(function () {
                    // Fade out effect
                    alert.style.transition = "opacity 0.5s ease";
                    alert.style.opacity = "0";
                    setTimeout(function () {
                        alert.remove();
                    }, 500); // Wait for transition to finish
                }, 15000); // 15 seconds
            });
        }

        // Remove 'msg' parameter from URL to prevent it from reappearing on refresh
        if (window.history.replaceState) {
            const url = new URL(window.location.href);
            if (url.searchParams.has('msg')) {
                url.searchParams.delete('msg');
                window.history.replaceState(null, '', url.toString());
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
