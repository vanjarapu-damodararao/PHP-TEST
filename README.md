# Assessment Shop - Role-Based E-Commerce Platform

A Laravel-based e-commerce API with JWT authentication, role-based access control, and tier-based pricing. Built for the PHP Assessment task.

---

## 🎯 Features

✅ **JWT Authentication** - Secure token-based login system  
✅ **Role-Based Access** - Customer, Silver, and Gold tiers  
✅ **Category Visibility** - Public and protected categories  
✅ **Tier-Based Pricing** - Different prices per user role  
✅ **Product Variants** - Support for variable products  
✅ **Responsive Frontend** - Role-aware UI for different users  
✅ **Stock Management** - Track product availability  
✅ **API Documentation** - Complete endpoint documentation  

---

## 🏗️ Project Structure

```
assessment-app/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── Api/
│   │           ├── AuthController.php      # JWT authentication
│   │           ├── ShopController.php      # Shop listings
│   │           └── ProductController.php   # Product details
│   └── Models/
│       ├── User.php                        # User model with roles
│       ├── Category.php                    # Category model
│       └── Product.php                     # Product model
├── routes/
│   ├── api.php                             # API routes
│   └── web.php                             # Web routes
├── resources/
│   └── views/
│       ├── index.blade.php                 # Login page
│       ├── shop.blade.php                  # Shop listing
│       └── product.blade.php               # Product detail
├── API_DOCUMENTATION.md                    # Full API docs
└── README.md                               # This file
```

---

## 📋 Requirements

- PHP 8.2+
- Laravel 11
- MySQL 5.7+
- Composer

---

## 🚀 Installation & Setup

### 1. Navigate to Project
```bash
cd c:\xampp\PHP-Assesment\assessment-app
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Configuration
Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=assessment
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key
```bash
php artisan key:generate
```

### 5. Create Database & Import Schema
```bash
# Create database
mysql -u root -e "CREATE DATABASE IF NOT EXISTS assessment"

# Import assessment schema
mysql -u root assessment < ..\assessment_database.sql
```

### 6. Run Laravel Server
```bash
php artisan serve
```

Access at: `http://localhost:8000`

---

## 🔐 Quick Start: Login

### Demo Users
| Username | Role | Access |
|----------|------|--------|
| john_customer | Customer | Public categories |
| jane_customer | Silver | Public + Protected |
| bob_customer | Gold | Public + Protected |

### Login Endpoint
```bash
POST /api/auth/login

{
  "username": "jane_customer",
  "password": "password123"
}
```

Response includes JWT token to use in subsequent requests.

---

## 📚 API Endpoints

### Authentication
- `POST /api/auth/login` - Login and get JWT token
- `GET /api/auth/me` - Get current user info
- `POST /api/auth/validate-token` - Validate token

### Shop
- `GET /api/shop` - All products and categories
- `GET /api/shop/category/{id}` - Products by category

### Products
- `GET /api/products/{id|slug}` - Single product with variants

See `API_DOCUMENTATION.md` for full details.

---

## 🎨 Frontend Pages

- **`/`** - Login page with demo user buttons
- **`/shop`** - Product listing with filters
- **`/product/{id}`** - Product detail with variants

---

## 💰 Pricing System

Each product has 3 tier prices:
- **Customer**: Base price
- **Silver**: ~10-12% discount
- **Gold**: ~20-23% discount

Example - "Classic Navy Blazer":
- Customer: $89.00
- Silver: $79.00
- Gold: $69.00

---

## 👁️ Visibility Control

### By Login Status
- **Not Logged In**: See public categories only
- **Logged In**: See public + protected categories

### By Role  
- **Customer Role**: Same pricing as guest
- **Silver Role**: Discounted prices + protected access
- **Gold Role**: Best pricing + protected access

---

## 🛡️ Security Features

- JWT tokens (HS256, 24-hour expiry)
- WordPress password hashing
- Role-based access control
- Protected endpoints require authentication
- Tokens validated on each API request

---

## 📊 Database Tables Used

- `wp_users` - User accounts
- `wp_usermeta` - User roles and metadata
- `wp_posts` - Products, variants, orders
- `wp_postmeta` - Pricing, stock data
- `wp_terms` - Categories
- `wp_termmeta` - Category visibility
- `wp_term_relationships` - Product-category links

---

## 📈 Key Implementation Highlights

### Query Optimization
✓ No N+1 queries  
✓ Efficient eager loading  
✓ Single-pass role resolution  

### Code Quality

✓ Clean MVC architecture  
✓ Separation of concerns  
✓ Reusable controller methods  
✓ DRY principles applied  

### API Design
✓ RESTful endpoints  
✓ Consistent JSON responses  
✓ Proper HTTP status codes  
✓ Clear error messages  

---

## 🧪 Testing Example

### Get Token
```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{"username":"jane_customer","password":"password123"}'
```

### Get Shop with Token
```bash
curl -X GET http://localhost:8000/api/shop \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### Get Product Details
```bash
curl -X GET http://localhost:8000/api/products/14 \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

---

## 🚨 Common Issues

| Issue | Solution |
|-------|----------|
| Database connection error | Ensure MySQL running, check `.env` |
| Class not found | Run `composer dump-autoload` |
| No APP_KEY | Run `php artisan key:generate` |
| Protected content blocked | Login with valid credentials |

---

## 📝 Evaluation Checklist

- ✅ JWT authentication implemented
- ✅ Role-based access control
- ✅ Category visibility (public/protected)
- ✅ Tier-based pricing (customer/silver/gold)
- ✅ Product variants support
- ✅ Shop API with filtering
- ✅ Single product API
- ✅ Role-aware frontend UI
- ✅ Comprehensive API documentation
- ✅ Clean code structure
- ✅ Optimized queries

---

For detailed API documentation, see `API_DOCUMENTATION.md`

**Status:** ✅ Complete & Ready for Assessment

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
