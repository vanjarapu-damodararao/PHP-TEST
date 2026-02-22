<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assessment Shop</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            width: 100%;
        }

        .navbar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar h1 {
            font-size: 24px;
            color: #333;
        }

        .navbar-right {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .user-badge {
            display: none;
            background: #667eea;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .user-badge.customer { background: #3498db; }
        .user-badge.silver { background: #95a5a6; }
        .user-badge.gold { background: #f39c12; }

        button {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #5a67d8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .card {
            background: white;
            border-radius: 0 0 10px 10px;
            padding: 40px 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            text-align: center;
        }

        .card h2 {
            color: #333;
            margin-bottom: 20px;
            font-size: 28px;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input {
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #667eea;
        }

        .demo-users {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .demo-users h4 {
            color: #666;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .demo-user-button {
            width: 100%;
            margin-bottom: 10px;
            background: #f0f0f0;
            color: #333;
            font-size: 13px;
        }

        .demo-user-button:hover {
            background: #e0e0e0;
        }

        .demo-user-button.customer { border-left: 4px solid #3498db; }
        .demo-user-button.silver { border-left: 4px solid #95a5a6; }
        .demo-user-button.gold { border-left: 4px solid #f39c12; }

        .home-view {
            display: none;
        }

        .welcome-message {
            margin-bottom: 25px;
            color: #666;
            line-height: 1.6;
        }

        .welcome-message strong {
            color: #333;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            flex-direction: column;
        }

        .action-buttons button {
            width: 100%;
            font-size: 16px;
        }

        .navbar-user {
            display: none;
            align-items: center;
            gap: 10px;
        }

        .navbar-user strong {
            color: #333;
        }

        .error {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: none;
        }

        .success {
            background: #efe;
            color: #3c3;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
            display: none;
        }

        .loading {
            display: none;
            text-align: center;
            color: #667eea;
        }

        @media (max-width: 480px) {
            .container { margin: 10px; }
            .navbar { flex-direction: column; gap: 10px; }
            .navbar-right { width: 100%; justify-content: space-between; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="navbar">
            <h1>🛍️ Shop</h1>
            <div class="navbar-right">
                <div class="navbar-user" id="navbar-user">
                    <strong id="userDisplay">User</strong>
                    <span class="user-badge" id="userRole"></span>
                </div>
                <button id="logoutBtn" onclick="logout()" style="display: none;">Logout</button>
            </div>
        </div>

        <div class="card">
            <!-- Login View -->
            <div id="loginView">
                <h2>Welcome</h2>
                <div class="error" id="errorMsg"></div>

                <div class="login-form">
                    <input type="text" id="username" placeholder="Username" />
                    <input type="password" id="password" placeholder="Password" />
                    <button onclick="handleLogin()">Sign In</button>
                </div>

                <div class="demo-users">
                    <h4>🔐 Demo Users (password: <strong>password</strong> after running seeder)</h4>
                    <button class="demo-user-button customer" onclick="quickLogin('john_customer', 'Customer')">
                        👤 john_customer (Customer)
                    </button>
                    <button class="demo-user-button silver" onclick="quickLogin('jane_customer', 'Silver')">
                        ⭐ jane_customer (Silver)
                    </button>
                    <button class="demo-user-button gold" onclick="quickLogin('bob_customer', 'Gold')">
                        💰 bob_customer (Gold)
                    </button>
                </div>
            </div>

            <!-- Home View (After Login) -->
            <div id="homeView" class="home-view">
                <h2>Welcome back, <span id="displayName">User</span>!</h2>
                <div class="welcome-message">
                    <p>You are logged in as <strong><span id="roleDisplay">Customer</span></strong></p>
                    <p>🔓 You can now browse <strong>public and protected categories</strong> and see your personalized pricing.</p>
                </div>
                <div class="action-buttons">
                    <button onclick="goToShop()">📦 Browse Shop</button>
                    <button onclick="logout()" style="background: #e74c3c;">Logout</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '/api';

        function handleLogin() {
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;

            if (!username || !password) {
                showError('Please enter username and password');
                return;
            }

            login(username, password);
        }

        function quickLogin(username, role) {
            // For demo purposes - in real app, we'd need actual passwords
            // This is just for UI demonstration
            document.getElementById('username').value = username;
            // alert('Enter the password for ' + username + ' to continue');
        }

        async function login(username, password) {
            try {
                showLoading(true);
                const response = await fetch(`${API_URL}/auth/login`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': getCsrfToken(),
                    },
                    body: JSON.stringify({ username, password })
                });

                const data = await response.json();

                if (!data.success) {
                    showError(data.message || 'Login failed');
                    showLoading(false);
                    return;
                }

                // Save token
                localStorage.setItem('token', data.token);
                localStorage.setItem('user', JSON.stringify(data.user));

                // Update UI
                showLoginView(false);
                updateUserDisplay(data.user);

                showLoading(false);
            } catch (error) {
                showError('Login error: ' + error.message);
                showLoading(false);
            }
        }

        function logout() {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            showLoginView(true);
            clearUserDisplay();
        }

        function showLoginView(show) {
            document.getElementById('loginView').style.display = show ? 'block' : 'none';
            document.getElementById('homeView').style.display = show ? 'none' : 'block';
            document.getElementById('logoutBtn').style.display = show ? 'none' : 'block';
            document.getElementById('errorMsg').style.display = 'none';
            document.getElementById('username').value = '';
            document.getElementById('password').value = '';
        }

        function updateUserDisplay(user) {
            document.getElementById('displayName').textContent = user.display_name;
            document.getElementById('userDisplay').textContent = user.display_name;
            document.getElementById('userRole').textContent = user.role.toUpperCase();
            document.getElementById('userRole').className = 'user-badge ' + user.role;
            document.getElementById('roleDisplay').textContent = capitalizeRole(user.role);
            document.getElementById('navbar-user').style.display = 'flex';
        }

        function clearUserDisplay() {
            document.getElementById('displayName').textContent = 'User';
            document.getElementById('navbar-user').style.display = 'none';
            document.getElementById('userRole').textContent = '';
            document.getElementById('userRole').className = 'user-badge';
        }

        function goToShop() {
            window.location.href = '/shop';
        }

        function showError(msg) {
            const el = document.getElementById('errorMsg');
            el.textContent = msg;
            el.style.display = 'block';
        }

        function showLoading(show) {
            // Add loading state as needed
        }

        function capitalizeRole(role) {
            return role.charAt(0).toUpperCase() + role.slice(1);
        }

        function getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        }

        // Initialize
        window.addEventListener('DOMContentLoaded', () => {
            const user = localStorage.getItem('user');
            const token = localStorage.getItem('token');

            if (user && token) {
                showLoginView(false);
                updateUserDisplay(JSON.parse(user));
            } else {
                showLoginView(true);
            }
        });
    </script>
</body>
</html>
