<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - Assessment Store</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f5f7fa;
        }

        .navbar {
            background: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar h1 {
            font-size: 24px;
            color: #333;
        }

        .navbar-right {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .user-badge {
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
            font-weight: 600;
            transition: all 0.3s;
        }

        button:hover {
            background: #5a67d8;
            transform: translateY(-2px);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .shop-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .shop-header h2 {
            font-size: 32px;
            color: #333;
        }

        .filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .filter-btn {
            padding: 8px 16px;
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
            border-radius: 20px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #667eea;
            color: white;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .product-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .product-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
        }

        .product-info {
            padding: 15px;
        }

        .product-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }

        .product-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 12px;
            color: #666;
        }

        .stock-badge {
            padding: 3px 8px;
            background: #efe;
            color: #3c3;
            border-radius: 3px;
            font-weight: 600;
        }

        .stock-badge.low {
            background: #fee;
            color: #c33;
        }

        .product-price {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin-bottom: 12px;
        }

        .price-small {
            font-size: 12px;
            color: #999;
            display: none;
        }

        .tier-prices {
            font-size: 11px;
            color: #999;
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px solid #f0f0f0;
        }

        .view-product-btn {
            width: 100%;
            padding: 10px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
        }

        .view-product-btn:hover {
            background: #5a67d8;
        }

        .categories-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .categories-section h3 {
            margin-bottom: 15px;
            color: #333;
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
        }

        .category-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .category-card:hover {
            transform: scale(1.05);
        }

        .category-card.protected::after {
            content: ' 🔒';
        }

        .loading {
            text-align: center;
            padding: 40px;
            color: #667eea;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .error-banner {
            background: #fee;
            color: #c33;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
        }

        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            }

            .shop-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🛍️ Assessment Shop</h1>
        <div class="navbar-right">
            <span id="userInfo"></span>
            <a href="/" style="text-decoration: none;"><button>Home</button></a>
            <button id="btnLogin" onclick="goHome()">Login</button>
            <button id="btnLogout" onclick="logout()" style="background: #e74c3c; display: none;">Logout</button>
        </div>
    </div>

    <div class="container">
        <div class="error-banner" id="errorBanner"></div>

        <div class="shop-header">
            <h2>Shop</h2>
            <div id="loggedInInfo"></div>
        </div>

        <div id="categoriesSection" class="categories-section" style="display: none;">
            <h3>Categories</h3>
            <div class="category-grid" id="categoriesGrid"></div>
            <p style="margin-top: 10px; font-size: 12px; color: #666;">Click a category to filter products. <button type="button" id="btnShowAll" onclick="loadShop()" style="margin-left: 8px; padding: 4px 12px; font-size: 12px;">Show all</button></p>
        </div>

        <div id="loadingSpinner" class="loading">Loading products...</div>
        <div id="productsContainer"></div>
    </div>

    <script>
        const API_URL = '/api';

        async function loadShop() {
            try {
                const token = localStorage.getItem('token');
                const user = localStorage.getItem('user') ? JSON.parse(localStorage.getItem('user')) : null;

                // Nav: show Login or User + Logout
                const userInfo = document.getElementById('userInfo');
                const btnLogin = document.getElementById('btnLogin');
                const btnLogout = document.getElementById('btnLogout');
                if (user) {
                    userInfo.innerHTML = `${user.display_name} <span class="user-badge ${user.role}">${user.role.toUpperCase()}</span> `;
                    btnLogin.style.display = 'none';
                    btnLogout.style.display = 'inline-block';
                } else {
                    userInfo.textContent = 'Guest';
                    btnLogin.style.display = 'inline-block';
                    btnLogout.style.display = 'none';
                }

                const headers = {
                    'Content-Type': 'application/json',
                };

                if (token) {
                    headers['Authorization'] = `Bearer ${token}`;
                }

                const response = await fetch(`${API_URL}/shop`, { headers });
                const data = await response.json();

                if (!data.success) {
                    showError(data.message);
                    return;
                }

                document.getElementById('loadingSpinner').style.display = 'none';

                // Display categories
                if (data.data.categories.length > 0) {
                    displayCategories(data.data.categories);
                }

                // Display products (role from API or 'customer' for guest)
                currentRole = data.logged_in && user ? user.role : 'customer';
                allProducts = data.data.products || [];
                displayProducts(allProducts, currentRole);

                // Show login/guest info
                const infoEl = document.getElementById('loggedInInfo');
                if (data.logged_in && user) {
                    infoEl.innerHTML = `<p>👤 Logged in: <strong>${user.display_name}</strong> | Role: <strong>${user.role}</strong> (public + protected categories)</p>`;
                } else {
                    infoEl.innerHTML = '<p>👤 Guest – showing public categories only. <a href="/">Login</a> to see protected categories and tier pricing.</p>';
                }
            } catch (error) {
                showError('Error loading shop: ' + error.message);
            }
        }

        let allProducts = [];
        let currentRole = 'customer';

        function displayCategories(categories) {
            const section = document.getElementById('categoriesSection');
            section.style.display = 'block';
            const grid = document.getElementById('categoriesGrid');
            grid.innerHTML = '';

            categories.forEach(cat => {
                const div = document.createElement('div');
                div.className = `category-card ${cat.visibility === 'protected' ? 'protected' : ''}`;
                div.textContent = cat.name;
                div.dataset.categoryId = cat.id;
                div.onclick = () => loadCategory(cat.id);
                grid.appendChild(div);
            });
        }

        function displayProducts(products, userRole) {
            const container = document.getElementById('productsContainer');
            
            if (products.length === 0) {
                container.innerHTML = '<div class="empty">No products available</div>';
                return;
            }

            const html = products.map(product => `
                <div style="display: inline-block; width: calc(25% - 15px); margin-right: 20px; margin-bottom: 20px; vertical-align: top;">
                    <div class="product-card" onclick="viewProduct(${product.id})">
                        <div class="product-image">📦</div>
                        <div class="product-info">
                            <div class="product-title">${product.title}</div>
                            <div class="product-meta">
                                <span>Stock: ${product.stock}</span>
                                <span class="stock-badge ${product.stock < 10 ? 'low' : ''}">${product.stock_status}</span>
                            </div>
                            <div class="product-price">$${parseFloat(product.price).toFixed(2)}</div>
                            <div class="tier-prices">
                                Applied Price: <strong>${product.role_applied}</strong> tier
                            </div>
                            <button class="view-product-btn">View Details</button>
                        </div>
                    </div>
                </div>
            `).join('');

            container.innerHTML = `<div>${html}</div>`;
        }

        function viewProduct(productId) {
            window.location.href = `/product/${productId}`;
        }

        async function loadCategory(categoryId) {
            const token = localStorage.getItem('token');
            const headers = { 'Content-Type': 'application/json' };
            if (token) headers['Authorization'] = `Bearer ${token}`;

            try {
                document.getElementById('loadingSpinner').style.display = 'block';
                document.getElementById('productsContainer').innerHTML = '';
                const response = await fetch(`${API_URL}/shop/category/${categoryId}`, { headers });
                const data = await response.json();

                if (!data.success) {
                    showError(data.message || 'Could not load category');
                    document.getElementById('loadingSpinner').style.display = 'none';
                    return;
                }
                document.getElementById('loadingSpinner').style.display = 'none';
                displayProducts(data.products || [], data.products && data.products[0] ? data.products[0].role_applied : currentRole);
            } catch (err) {
                showError('Error loading category: ' + err.message);
                document.getElementById('loadingSpinner').style.display = 'none';
            }
        }

        function goHome() {
            window.location.href = '/';
        }

        function logout() {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            window.location.href = '/';
        }

        function showError(msg) {
            const banner = document.getElementById('errorBanner');
            banner.textContent = msg;
            banner.style.display = 'block';
        }

        // Load shop on page load
        window.addEventListener('DOMContentLoaded', loadShop);
    </script>
</body>
</html>
