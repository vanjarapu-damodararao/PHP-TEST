# Assessment Implementation Plan

## 1. High-Level Implementation Plan

### Goals (from ASSESSMENT_TASK.md + EVALUATION_STRATEGY.md)
- **JWT authentication** using `wp_users` / `wp_usermeta`; role from `wp_capabilities` (customer, silver, gold).
- **Front-end** (Blade) that adapts to logged-in user role (menus, labels, layout).
- **Clear data model**: User, Category, Product, Order with relationships.
- **Shop API**: visibility = public (guest) vs public + protected (logged in); role-based pricing and stock.
- **Single product API**: product + categories + variants + stock + role-based pricing; guest = customer price only.
- **Code quality**: Clear structure, Eloquent ORM, query optimization (eager load, no N+1), security (JWT validation, auth checks).

### Architecture Overview
- **Models**: `User`, `Category`, `Product`, `Order` — map to WordPress tables; use Eloquent relationships and accessors.
- **Services**: `AuthService` (JWT issue/validate, password verify), `ShopService` (visibility + pricing logic), `ProductService` (single product + variants).
- **Controllers**: Thin API controllers that delegate to services; return consistent JSON and status codes.
- **Front-end**: Blade layout with role-based sections; login form posts to API, token stored in session; pages call API or use session for user/role.

### Assumptions
- Database name from `.env` (e.g. `DB_DATABASE=assessment`). Import `assessment_database.sql` manually.
- WordPress password hashes in sample data are placeholders (`$P$B...`). For testing login, we support **bcrypt** hashes; optional seeder can set test passwords.
- Guest = not logged in; no JWT. Logged in = valid JWT; role from token/capabilities.
- Tier prices: `_customer_price`, `_silver_price`, `_gold_price` in `wp_postmeta`; fallback to `_regular_price`.
- Category visibility: `wp_termmeta.category_visibility` = `public` | `protected` for `product_cat` terms only.

---

## 2. Folder Structure

```
app/
├── Http/
│   └── Controllers/
│       └── Api/
│           ├── AuthController.php    # POST login, GET me, POST validate-token
│           ├── ShopController.php    # GET shop, GET shop/category/{id}
│           └── ProductController.php # GET products/{id|slug}
├── Models/
│   ├── User.php                     # wp_users + wp_capabilities → role
│   ├── Category.php                 # wp_terms + wp_term_taxonomy (product_cat) + visibility
│   ├── Product.php                  # wp_posts (product + product_variation)
│   └── Order.php                    # wp_posts (shop_order)
├── Services/
│   ├── AuthService.php              # JWT + password verification
│   ├── ShopService.php              # Visible categories/products, role-based pricing
│   └── ProductService.php           # Single product with categories/variants, pricing
routes/
├── web.php                          # Home, shop, product pages (Blade)
├── api.php                          # API routes (auth, shop, product)
bootstrap/
└── app.php                          # Register api routes
resources/views/
├── layouts/
│   └── app.blade.php                # Role-aware layout
├── index.blade.php                  # Home
├── shop.blade.php                   # Shop page
├── product.blade.php                # Single product
└── auth/
    └── login.blade.php              # Login form
```

---

## 3. Step-by-Step Implementation

### Step 1: Database & config
- Ensure `.env` has MySQL connection and `DB_DATABASE` matching imported DB.
- No migrations (we use existing WordPress schema).

### Step 2: Models
- **User**: `wp_users`; primary key `ID`; role from `wp_usermeta` where `meta_key = 'wp_capabilities'` (unserialize); accessor `primary_role` (gold > silver > customer).
- **Category**: `wp_terms` + join `wp_term_taxonomy` where `taxonomy = 'product_cat'`; visibility from `wp_termmeta` (`category_visibility`).
- **Product**: `wp_posts` where `post_type in ('product','product_variation')`; categories via `wp_term_relationships` → term_taxonomy → terms; meta for price/stock from `wp_postmeta`.
- **Order**: `wp_posts` where `post_type = 'shop_order'`; customer from `wp_postmeta._customer_user`.
- Define relationships: Category ↔ Product (many-to-many), Product ↔ Variants (parent/children), User ↔ Order (hasMany).

### Step 3: AuthService + JWT
- Issue JWT on login (payload: sub=user_id, role, exp, iss).
- Validate token (signature, expiry); extract user and role.
- Password: support bcrypt via `password_verify`; document that sample DB has placeholder hashes; optional seeder to set bcrypt passwords for test users.

### Step 4: ShopService
- **Visible categories**: For guest, only `category_visibility = 'public'`; for logged-in, public + protected. Single query with termmeta join.
- **Products**: Only products in visible categories (via term_relationships); one query with eager load of meta for price/stock; compute price by role in service (no N+1).

### Step 5: ProductService
- Resolve product by ID or slug; check visibility (any category public or, if logged in, protected); load categories and variants; return base + categories + variants with role-based price/stock; guest = customer price only.

### Step 6: API controllers & routes
- Auth: POST `/api/auth/login`, GET `/api/auth/me` (optional auth middleware), POST `/api/auth/validate-token`.
- Shop: GET `/api/shop`, GET `/api/shop/category/{categoryId}` (visibility check).
- Product: GET `/api/products/{identifier}` (id or slug).
- Consistent JSON: `{ success, message?, data? }`; 200/401/403/404.

### Step 7: Front-end (Blade)
- Layout: if session has user/role, show role-specific menu/labels (e.g. “Gold Member”, “Shop”, “My Account”); else show “Login”, “Shop”.
- Login page: form to API login; on success store token + user in session; redirect to shop or home.
- Shop page: fetch `/api/shop` (with optional token from session); render categories and products.
- Product page: fetch `/api/products/{id}`; render product, categories, variants, price by role.

### Step 8: API documentation
- Brief API_DOCUMENTATION.md: endpoints, auth (Bearer token), visibility rules, pricing rules (guest vs role).

### Step 9: Final notes
- List assumptions, how to run (import DB, set .env, `php artisan serve`), how to test login (seeder or manual bcrypt update).

---

## 4. Final Notes and Assumptions

- **DB**: Use MySQL; import `assessment_database.sql`; set `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` in `.env`.
- **Passwords**: Sample data uses placeholder hashes. For functional login, run: `php artisan db:seed --class=AssessmentPasswordSeeder` so all test users get password **"password"**.
- **Security**: JWT secret = `APP_KEY`; token expiry 24h; protected endpoints validate Bearer token and role where needed.
- **Evaluation**: Code structure (folders, services, thin controllers), Eloquent and relationships, fewer queries (eager load, bulk meta), consistent API and status codes, functionality (login, visibility, tier pricing, shop + product API) as specified.

---

## 5. What to Do on Your Side

1. **Database**
   - Create a MySQL database (e.g. `assessment`).
   - Import the provided schema and data: `mysql -u root -p assessment < assessment_database.sql` (or use phpMyAdmin).
   - In `.env`, set:
     - `DB_CONNECTION=mysql`
     - `DB_DATABASE=assessment` (or your DB name)
     - `DB_USERNAME=...`
     - `DB_PASSWORD=...`

2. **Application key**
   - Ensure `APP_KEY` is set: `php artisan key:generate` if needed.

3. **Test login**
   - Run: `php artisan db:seed --class=AssessmentPasswordSeeder`
   - Use username: `john_customer`, `jane_customer`, or `bob_customer` with password: **password**.

4. **Run the app**
   - `php artisan serve`
   - Open `http://127.0.0.1:8000` for the front-end; use `/api/health` or `/api/shop` to verify the API.
