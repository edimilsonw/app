// Main JS
document.addEventListener('DOMContentLoaded', function() {
    console.log('App Ready');

    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert');
    if(alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => {
                alert.style.display = 'none';
            });
        }, 5000);
    }
});
