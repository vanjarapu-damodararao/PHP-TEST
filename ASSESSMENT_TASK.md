# Assessment Task

## Overview
Develop a backend (and front-end theme behaviour) that uses the provided WordPress assessment database. The database includes users with roles (customer, silver, gold), product categories with visibility (public/protected), and products with tier-based pricing.

---

## 1. JWT Login
- Implement JWT-based authentication.
- User credentials and identity come from `wp_users` / `wp_usermeta`.
- After login, derive the **user role** from `wp_usermeta` (meta_key: `wp_capabilities`). Roles in scope: **customer**, **silver**, **gold** (and admin if needed).
- Front-end theme/UI must change based on the logged-in user’s role (e.g. different menus, labels, or layout per role).

---

## 2. Data Model & Relationships
Design a clear model (conceptual or ORM) that reflects:

- **User** – from `wp_users`; role from `wp_usermeta`.
- **Category** – from `wp_terms` + `wp_term_taxonomy` (taxonomy: `product_cat`); visibility from `wp_termmeta` (e.g. `category_visibility`: public / protected).
- **Product** – from `wp_posts` (post_type: `product`); link to categories via `wp_term_relationships`. For variable products, variants are in `wp_posts` (post_type: `product_variation`, post_parent = product ID).
- **Order** – from `wp_posts` (post_type: `shop_order`); link to user (e.g. post_author or order meta `_customer_user`).

Show how Category ↔ Product, User ↔ Order, and Product ↔ Variants relate.

---

## 3. Shop Page API
- **Purpose:** List products and categories for the “shop” view.
- **Visibility:**
  - **Not logged in:** Return only products in **public** categories (use category’s `category_visibility` in term meta).
  - **Logged in:** Return products in **public + protected** categories.
- **Pricing & stock:** For each product (and variant if applicable), expose price and stock **according to the user’s role** (customer / silver / gold) using the tier price meta (`_customer_price`, `_silver_price`, `_gold_price`) and stock meta. If not logged in, use regular/default (customer) price and normal stock.

---

## 4. Single Product Page API
- **Purpose:** Full details for one product (by ID or slug).
- **Response must include:**
  - Product base data (title, description, etc.).
  - Its **categories** (with visibility: public/protected).
  - **Variants** (if variable product): e.g. size/option, stock, and **role-based price** (customer / silver / gold).
  - **Stock** per product/variant, and **prices by role** (customer / silver / gold).
- **Not logged in:** Expose only **regular/default (customer) price** and normal stock; do not expose silver/gold prices if you want to keep them “logged-in only” (or expose same as customer—state the rule clearly in your API docs).
- **Logged in:** Expose the price tier matching the user’s role and corresponding stock.

---

## 5. Deliverables (High-Level)
- JWT login that reads user and role from DB.
- Front-end theme that adapts to user role.
- A clear model showing relationships: Category, Product, User, Order (and product variants).
- **Shop page API:** visibility = public (guest) vs public + protected (logged in); role-based pricing and stock.
- **Single product API:** product + categories + variants + stock + role-based pricing; guest sees regular price only.
- Brief API documentation (endpoints, auth, and main response rules for visibility and pricing).

---

## 6. Reference Data (Reminder)
- **User roles:** stored in `wp_usermeta.wp_capabilities` (e.g. customer, silver, gold).
- **Category visibility:** in `wp_termmeta` for product_cat terms (e.g. `category_visibility` = public | protected).
- **Tier prices:** in `wp_postmeta`: `_customer_price`, `_silver_price`, `_gold_price` per product/variation; `_stock`, `_stock_status` for stock.
- Use the provided `assessment_database.sql` for schema and sample data.

---

