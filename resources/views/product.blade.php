<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product - Assessment Store</title>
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
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 30px 20px;
        }

        .product-detail {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .product-image {
            width: 100%;
            height: 300px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 120px;
            margin-bottom: 30px;
            border-radius: 10px;
        }

        h1 {
            font-size: 32px;
            color: #333;
            margin-bottom: 20px;
        }

        .meta-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .meta-item {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
        }

        .meta-label {
            font-size: 12px;
            color: #999;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .meta-value {
            font-size: 18px;
            color: #333;
            font-weight: 600;
        }

        .description {
            color: #666;
            line-height: 1.6;
            margin: 20px 0;
            padding: 20px;
            background: #f9f9f9;
            border-left: 4px solid #667eea;
            border-radius: 5px;
        }

        .categories {
            margin: 20px 0;
        }

        .categories h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .category-badges {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .category-badge {
            background: #e8eaf6;
            color: #667eea;
            padding: 8px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .category-badge.protected {
            background: #fff3e0;
            color: #f39c12;
        }

        .pricing-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }

        .pricing-section h3 {
            margin-bottom: 15px;
            color: #333;
        }

        .price-display {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }

        .tier-pricing {
            font-size: 12px;
            color: #666;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
        }

        .tier-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .tier-role {
            font-weight: 600;
            color: #333;
        }

        .tier-price {
            color: #667eea;
            font-weight: 600;
        }

        .variants-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            display: none;
        }

        .variants-section h3 {
            margin-bottom: 15px;
            color: #333;
        }

        .variants-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
        }

        .variant-card {
            background: white;
            border: 2px solid #e0e0e0;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .variant-card:hover {
            border-color: #667eea;
            background: #f0f2ff;
        }

        .variant-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .variant-price {
            font-size: 16px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 8px;
        }

        .variant-stock {
            font-size: 12px;
            color: #666;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }

        .action-buttons button {
            flex: 1;
            padding: 15px;
            font-size: 16px;
        }

        .loading {
            text-align: center;
            padding: 40px;
            color: #667eea;
        }

        .error-banner {
            background: #fee;
            color: #c33;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: none;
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

        @media (max-width: 768px) {
            .product-detail {
                padding: 15px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h1>🛍️ Assessment Shop</h1>
        <div class="navbar-right">
            <span id="userInfo"></span>
            <button onclick="goShop()">Back to Shop</button>
            <a href="/" id="btnLoginNav" style="display: none; text-decoration: none;"><button>Login</button></a>
            <button id="btnLogoutNav" onclick="logout()" style="background: #e74c3c;">Logout</button>
        </div>
    </div>

    <div class="container">
        <div class="error-banner" id="errorBanner"></div>
        <div id="loadingSpinner" class="loading">Loading product...</div>
        <div id="productContainer"></div>
    </div>

    <script>
        const API_URL = '/api';

        async function loadProduct() {
            try {
                const productId = window.location.pathname.split('/').pop();
                const token = localStorage.getItem('token');
                const user = localStorage.getItem('user') ? JSON.parse(localStorage.getItem('user')) : null;

                // Update user info and nav (Login vs Logout)
                const btnLogin = document.getElementById('btnLoginNav');
                const btnLogout = document.getElementById('btnLogoutNav');
                if (user) {
                    const userInfo = document.getElementById('userInfo');
                    userInfo.innerHTML = `${user.display_name} <span class="user-badge ${user.role}">${user.role.toUpperCase()}</span> `;
                    if (btnLogin) btnLogin.style.display = 'none';
                    if (btnLogout) btnLogout.style.display = 'inline-block';
                } else {
                    if (btnLogin) btnLogin.style.display = 'inline-block';
                    if (btnLogout) btnLogout.style.display = 'none';
                }

                const headers = {
                    'Content-Type': 'application/json',
                };

                if (token) {
                    headers['Authorization'] = `Bearer ${token}`;
                }

                const response = await fetch(`${API_URL}/products/${productId}`, { headers });
                const data = await response.json();

                if (!data.success) {
                    showError(data.message);
                    return;
                }

                document.getElementById('loadingSpinner').style.display = 'none';
                displayProduct(data.product, user?.role);
            } catch (error) {
                showError('Error loading product: ' + error.message);
            }
        }

        function displayProduct(product, userRole) {
            const html = `
                <div class="product-detail">
                    <div class="product-image">📦</div>
                    
                    <h1>${product.title}</h1>
                    
                    <div class="meta-info">
                        <div class="meta-item">
                            <div class="meta-label">Product ID</div>
                            <div class="meta-value">#${product.id}</div>
                        </div>
                        <div class="meta-item">
                            <div class="meta-label">Availability</div>
                            <div class="meta-value">${product.stock} in stock</div>
                        </div>
                        <div class="meta-item">
                            <div class="meta-label">Status</div>
                            <div class="meta-value">${product.stock_status === 'instock' ? '✅ In Stock' : '❌ Out of Stock'}</div>
                        </div>
                    </div>

                    ${product.description ? `<div class="description">${product.description}</div>` : ''}

                    ${product.categories && product.categories.length > 0 ? `
                        <div class="categories">
                            <h3>Categories</h3>
                            <div class="category-badges">
                                ${product.categories.map(cat => `
                                    <span class="category-badge ${cat.visibility === 'protected' ? 'protected' : ''}">
                                        ${cat.visibility === 'protected' ? '🔒 ' : ''}${cat.name}
                                    </span>
                                `).join('')}
                            </div>
                        </div>
                    ` : ''}

                    <div class="pricing-section">
                        <h3>Pricing</h3>
                        <div class="price-display">$${parseFloat(product.price).toFixed(2)}</div>
                        <div style="font-size: 12px; color: #666;">
                            Applied pricing tier: <strong>${product.role_applied.toUpperCase()}</strong>
                        </div>
                        ${product.pricing_note ? `<div style="color: #666; margin-top: 10px;">${product.pricing_note}</div>` : ''}
                        ${product.tier_prices ? `
                            <div class="tier-pricing">
                                <strong>Your Tier Prices:</strong>
                                <div class="tier-row">
                                    <span class="tier-role">Customer:</span>
                                    <span class="tier-price">$${parseFloat(product.tier_prices.customer).toFixed(2)}</span>
                                </div>
                                <div class="tier-row">
                                    <span class="tier-role">Silver:</span>
                                    <span class="tier-price">$${parseFloat(product.tier_prices.silver).toFixed(2)}</span>
                                </div>
                                <div class="tier-row">
                                    <span class="tier-role">Gold:</span>
                                    <span class="tier-price">$${parseFloat(product.tier_prices.gold).toFixed(2)}</span>
                                </div>
                            </div>
                        ` : ''}
                    </div>

                    ${product.variants && product.variants.length > 0 ? `
                        <div class="variants-section" style="display: block;">
                            <h3>Available Variants (${product.variants.length})</h3>
                            <div class="variants-grid">
                                ${product.variants.map(variant => `
                                    <div class="variant-card">
                                        <div class="variant-title">${variant.attribute}</div>
                                        <div class="variant-price">$${parseFloat(variant.price).toFixed(2)}</div>
                                        <div class="variant-stock">Stock: ${variant.stock}</div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    ` : ''}

                    <div class="action-buttons">
                        <button style="background: #667eea;">🛒 Add to Cart</button>
                        <button style="background: #95a5a6;" onclick="goShop()">Continue Shopping</button>
                    </div>
                </div>
            `;

            document.getElementById('productContainer').innerHTML = html;
        }

        function goShop() {
            window.location.href = '/shop';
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
            document.getElementById('loadingSpinner').style.display = 'none';
        }

        // Load product on page load
        window.addEventListener('DOMContentLoaded', loadProduct);
    </script>
</body>
</html>
