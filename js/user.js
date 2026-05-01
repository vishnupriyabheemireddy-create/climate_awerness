document.addEventListener('DOMContentLoaded', () => {
    const loggedUser = localStorage.getItem('climate_logged_user');
    if (!loggedUser && !window.location.pathname.includes('alerts.html')) {
        // optional redirect but for demo allow view
    }
    const userNameSpan = document.getElementById('userName');
    if (userNameSpan && loggedUser) {
        const user = JSON.parse(loggedUser);
        userNameSpan.textContent = user.name.split(' ')[0];
    }
    // load alerts from localStorage
    const alertsContainer = document.getElementById('alertsList');
    if (alertsContainer) {
        const alerts = JSON.parse(localStorage.getItem('climate_alerts') || '[]');
        if (alerts.length > 0) {
            alertsContainer.innerHTML = alerts.map(a => `<div class="alert-card ${a.severity}"><i class="fas ${a.severity === 'high' ? 'fa-exclamation-triangle' : 'fa-bell'}"></i><div><h3>${a.title}</h3><p>${a.desc}</p><small>${new Date().toLocaleString()}</small></div></div>`).join('');
        }
    }
    const alertCountSpan = document.getElementById('activeAlertCount');
    if (alertCountSpan) {
        const alerts = JSON.parse(localStorage.getItem('climate_alerts') || '[]');
        alertCountSpan.textContent = alerts.length;
    }
});