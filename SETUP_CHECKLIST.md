# Setup Checklist – Get the Project Working

Follow these steps in order. The project uses the **assessment** database and the schema from `assessment_database.sql`.

---

## 1. MySQL running

- Start **MySQL** in XAMPP Control Panel (or your MySQL server).

---

## 2. Create and import the database

1. Create a MySQL database named **assessment** (phpMyAdmin or CLI: `CREATE DATABASE assessment;`).
2. Import the schema and data:
   - **phpMyAdmin:** Select database `assessment` → **Import** → Choose file `assessment_database.sql` → **Go**.
   - **CLI:**  
     `mysql -u root -p assessment < assessment_database.sql`
3. Confirm tables exist: `wp_users`, `wp_usermeta`, `wp_terms`, `wp_term_taxonomy`, `wp_term_relationships`, `wp_termmeta`, `wp_posts`, `wp_postmeta`, `wp_options`.

---

## 3. Configure `.env`

- `DB_CONNECTION=mysql`
- `DB_DATABASE=assessment`
- `DB_USERNAME=root` (or your MySQL user)
- `DB_PASSWORD=` (empty for default XAMPP, or your password)
- `APP_KEY` must be set. If empty, run: `php artisan key:generate`

---

## 4. Set test passwords (for login)

Run:

```bash
php artisan db:seed --class=AssessmentPasswordSeeder
```

This sets password **"password"** for: `admin`, `john_customer`, `jane_customer`, `bob_customer`.

---

## 5. Run the app

```bash
php artisan serve
```

- **Front-end:** http://127.0.0.1:8000  
- **API health:** http://127.0.0.1:8000/api/health  
- **Shop (guest):** http://127.0.0.1:8000/api/shop  

---

## 6. Test login (front-end or API)

- **Front-end:** Open http://127.0.0.1:8000 → use username `john_customer` and password `password` → Sign In.
- **API:**  
  `POST http://127.0.0.1:8000/api/auth/login`  
  Body (JSON): `{"username":"john_customer","password":"password"}`  
  → Response includes `token` and `user` (with `role`).

---

## If something fails

- **"Table 'assessment.wp_users' doesn't exist"** → Database not imported. Do step 2 again.
- **"No connection could be made"** → MySQL not running. Do step 1.
- **"No application encryption key"** → Run `php artisan key:generate` (step 3).
- **"Invalid credentials" on login** → Run step 4 (seeder) so passwords are set to `password`.
