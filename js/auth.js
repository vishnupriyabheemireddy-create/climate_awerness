// User authentication logic with localStorage
document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');

    if (signupForm) {
        signupForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const name = document.getElementById('signupName').value;
            const email = document.getElementById('signupEmail').value;
            const pass = document.getElementById('signupPassword').value;
            if (pass.length < 6) {
                alert('Password must be at least 6 characters');
                return;
            }
            let users = JSON.parse(localStorage.getItem('climate_users') || '[]');
            if (users.find(u => u.email === email)) {
                alert('Email already registered');
                return;
            }
            users.push({ name, email, password: pass });
            localStorage.setItem('climate_users', JSON.stringify(users));
            alert('Signup successful! Please login.');
            window.location.href = 'login.html';
        });
    }

    if (loginForm) {
        loginForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const pass = document.getElementById('loginPassword').value;
            const users = JSON.parse(localStorage.getItem('climate_users') || '[]');
            const user = users.find(u => u.email === email && u.password === pass);
            if (user) {
                localStorage.setItem('climate_logged_user', JSON.stringify(user));
                alert('Login success');
                window.location.href = '../user/dashboard.html';
            } else {
                alert('Invalid credentials');
            }
        });
    }
});