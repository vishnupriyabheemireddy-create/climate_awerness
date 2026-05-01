document.addEventListener('DOMContentLoaded', () => {
    const adminLogin = document.getElementById('adminLoginForm');
    if (adminLogin) {
        adminLogin.addEventListener('submit', (e) => {
            e.preventDefault();
            const user = document.getElementById('adminUser').value;
            const pass = document.getElementById('adminPass').value;
            if (user === 'admin' && pass === 'admin123') {
                localStorage.setItem('admin_logged', 'true');
                window.location.href = '../admin/dashboard.html';
            } else {
                alert('Invalid admin credentials');
            }
        });
    }

    if (localStorage.getItem('admin_logged') !== 'true' && window.location.pathname.includes('admin') && !window.location.pathname.includes('admin-login')) {
        // window.location.href = '../auth/admin-login.html'; // optional redirect
    }

    // Load users for manage-users
    const usersList = document.getElementById('usersList');
    if (usersList) {
        const users = JSON.parse(localStorage.getItem('climate_users') || '[]');
        usersList.innerHTML = users.map(u => `<li><strong>${u.name}</strong> - ${u.email}</li>`).join('');
        const totalSpan = document.getElementById('totalUsers');
        if (totalSpan) totalSpan.textContent = users.length;
    }

    // Alert management
    const alertForm = document.getElementById('newAlertForm');
    if (alertForm) {
        alertForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const title = document.getElementById('alertTitle').value;
            const severity = document.getElementById('alertSeverity').value;
            const desc = document.getElementById('alertDesc').value;
            const alerts = JSON.parse(localStorage.getItem('climate_alerts') || '[]');
            alerts.unshift({ title, severity, desc, date: new Date().toISOString() });
            localStorage.setItem('climate_alerts', JSON.stringify(alerts));
            alert('Alert published');
            alertForm.reset();
            renderAdminAlerts();
        });
        renderAdminAlerts();
    }

    function renderAdminAlerts() {
        const container = document.getElementById('adminAlertsList');
        if (container) {
            const alerts = JSON.parse(localStorage.getItem('climate_alerts') || '[]');
            container.innerHTML = alerts.map((a, idx) => `<li><b>${a.title}</b> [${a.severity}] - ${a.desc} <button onclick="deleteAlert(${idx})">Delete</button></li>`).join('');
        }
        const alertTotal = document.getElementById('totalAlerts');
        if (alertTotal) {
            const alerts = JSON.parse(localStorage.getItem('climate_alerts') || '[]');
            alertTotal.textContent = alerts.length;
        }
    }

    window.deleteAlert = (idx) => {
        const alerts = JSON.parse(localStorage.getItem('climate_alerts') || '[]');
        alerts.splice(idx, 1);
        localStorage.setItem('climate_alerts', JSON.stringify(alerts));
        renderAdminAlerts();
    };
});