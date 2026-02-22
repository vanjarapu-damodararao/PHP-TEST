# Assessment Shop API Documentation

## Overview
This is a role-based e-commerce API built with Laravel, featuring JWT authentication, category visibility control, and tier-based pricing for different user roles (customer, silver, gold).

---

## Base URL
```
http://localhost/api
```

---

## Authentication

### JWT Token
All protected endpoints require a JWT token in the `Authorization` header:
```
Authorization: Bearer <your-jwt-token>
```

### Token Format
Tokens are valid for 24 hours and contain the following claims:
- `sub`: User ID
- `email`: User email
- `role`: Primary user role (customer, silver, or gold)
- `iat`: Issued at timestamp
- `exp`: Expiration timestamp

---

## Endpoints

### 1. Authentication

#### Login
**POST** `/auth/login`

Login with username and password to receive a JWT token.

**Request:**
```json
{
  "username": "john_customer",
  "password": "password123"
}
```

**Response (Success - 200):**
```json
{
  "success": true,
  "message": "Login successful",
  "token": "eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9...",
  "user": {
    "id": 2,
    "email": "john@example.com",
    "username": "john_customer",
    "display_name": "John Doe",
    "role": "customer",
    "roles": ["customer"]
  }
}
```

**Response (Failure - 401):**
```json
{
  "success": false,
  "message": "Invalid credentials"
}
```

---

#### Validate Token
**POST** `/auth/validate-token`

Validate if a JWT token is still valid.

**Request:**
```
Authorization: Bearer <token>
```

**Response (Success - 200):**
```json
{
  "success": true,
  "message": "Token is valid",
  "user": {
    "id": 2,
    "email": "john@example.com",
    "username": "john_customer",
    "display_name": "John Doe",
    "role": "customer"
  }
}
```

**Response (Invalid/Expired - 401):**
```json
{
  "success": false,
  "message": "Invalid or expired token"
}
```

---

#### Get Current User
**GET** `/auth/me`

Get information about the currently authenticated user.

**Request:**
```
Authorization: Bearer <token>
```

**Response (Success - 200):**
```json
{
  "success": true,
  "user": {
    "id": 2,
    "email": "john@example.com",
    "username": "john_customer",
    "display_name": "John Doe",
    "role": "customer",
    "roles": ["customer"]
  }
}
```

---

### 2. Shop API

#### Get Shop (All Products & Categories)
**GET** `/shop`

Retrieve all visible products and categories based on the user's authentication status and role.

**Query Parameters:** None

**Request Headers:**
```
Authorization: Bearer <token>  (optional)
```

**Visibility Rules:**
- **Not logged in (Guest):** Only products in `public` categories are returned
- **Logged in:** Products in both `public` and `protected` categories are returned

**Pricing Rules:**
- **Guest:** Receives `customer` tier pricing
- **Customer Role:** Receives `customer` tier pricing
- **Silver Role:** Receives `silver` tier pricing
- **Gold Role:** Receives `gold` tier pricing

**Response (Success - 200):**
```json
{
  "success": true,
  "logged_in": true,
  "user_role": "silver",
  "data": {
    "categories": [
      {
        "id": 7,
        "name": "Blazers",
        "slug": "blazers",
        "visibility": "public"
      },
      {
        "id": 8,
        "name": "T-Shirts",
        "slug": "t-shirts",
        "visibility": "protected"
      },
      {
        "id": 9,
        "name": "Jackets",
        "slug": "jackets",
        "visibility": "public"
      }
    ],
    "products": [
      {
        "id": 6,
        "title": "Classic Navy Blazer",
        "slug": "classic-navy-blazer",
        "description": "Classic navy blazer for formal wear.",
        "price": 79.00,
        "stock": 15,
        "stock_status": "instock",
        "role_applied": "silver"
      },
      {
        "id": 7,
        "title": "Cotton Crew T-Shirt",
        "slug": "cotton-crew-tshirt",
        "description": "Comfortable cotton t-shirt in multiple colors.",
        "price": 21.99,
        "stock": 50,
        "stock_status": "instock",
        "role_applied": "silver"
      }
    ]
  }
}
```

---

#### Get Products by Category
**GET** `/shop/category/{categoryId}`

Retrieve all products in a specific category.

**URL Parameters:**
- `categoryId` (integer): The ID of the category

**Request Headers:**
```
Authorization: Bearer <token>  (optional - required for protected categories)
```

**Response (Success - 200):**
```json
{
  "success": true,
  "category": {
    "id": 8,
    "name": "T-Shirts",
    "visibility": "protected"
  },
  "products": [
    {
      "id": 7,
      "title": "Cotton Crew T-Shirt",
      "slug": "cotton-crew-tshirt",
      "description": "Comfortable cotton t-shirt in multiple colors.",
      "price": 21.99,
      "stock": 50,
      "role_applied": "silver"
    },
    {
      "id": 10,
      "title": "Basic White T-Shirt",
      "slug": "basic-white-tshirt",
      "description": "Basic white t-shirt for everyday wear.",
      "price": 17.99,
      "stock": 60,
      "role_applied": "silver"
    }
  ]
}
```

**Response (Protected Category without Login - 403):**
```json
{
  "success": false,
  "message": "This category is protected. Please login to view."
}
```

---

### 3. Product API

#### Get Single Product
**GET** `/products/{identifier}`

Retrieve detailed information about a single product, including variants and category information.

**URL Parameters:**
- `identifier` (integer or string): Product ID or product slug

**Request Headers:**
```
Authorization: Bearer <token>  (optional)
```

**Response (Success - 200):**
```json
{
  "success": true,
  "logged_in": true,
  "user_role": "gold",
  "product": {
    "id": 14,
    "title": "Premium Polo Shirt",
    "slug": "premium-polo-shirt",
    "description": "Premium polo shirt with size options.",
    "price": 28.99,
    "stock": 30,
    "stock_status": "instock",
    "role_applied": "gold",
    "type": "variable",
    "categories": [
      {
        "id": 8,
        "name": "T-Shirts",
        "visibility": "protected"
      }
    ],
    "variants": [
      {
        "id": 15,
        "title": "Premium Polo Shirt - S",
        "attribute": "SIZE: S",
        "price": 28.99,
        "stock": 30,
        "stock_status": "instock"
      },
      {
        "id": 16,
        "title": "Premium Polo Shirt - M",
        "attribute": "SIZE: M",
        "price": 28.99,
        "stock": 30,
        "stock_status": "instock"
      }
    ],
    "tier_prices": {
      "customer": 34.99,
      "silver": 31.99,
      "gold": 28.99
    }
  }
}
```

**Simple Product (No Variants):**
```json
{
  "success": true,
  "logged_in": false,
  "user_role": "customer",
  "product": {
    "id": 6,
    "title": "Classic Navy Blazer",
    "slug": "classic-navy-blazer",
    "description": "Classic navy blazer for formal wear.",
    "price": 89.00,
    "stock": 15,
    "stock_status": "instock",
    "role_applied": "customer",
    "type": "simple",
    "pricing_note": "Guest pricing shown. Login to see tier pricing.",
    "categories": [
      {
        "id": 7,
        "name": "Blazers",
        "visibility": "public"
      }
    ]
  }
}
```

**Response (Product in Protected Category without Login - 403):**
```json
{
  "success": false,
  "message": "This product is in a protected category. Please login to view."
}
```

**Response (Product Not Found - 404):**
```json
{
  "success": false,
  "message": "Product not found"
}
```

---

## User Roles & Pricing

### Available Roles
1. **Customer** - Base tier, default pricing
2. **Silver** - Gets discount on all prices (typically 10-12% off)
3. **Gold** - Gets highest discount (typically 20-23% off)

### Example Pricing for "Classic Navy Blazer":
| Role | Price |
|------|-------|
| Customer | $89.00 |
| Silver | $79.00 |
| Gold | $69.00 |

---

## Demo Users

### Credentials
| Username | Role | Category Access |
|----------|------|-----------------|
| admin | Administrator | All |
| john_customer | Customer | Public only |
| jane_customer | Customer + Silver | Public + Protected |
| bob_customer | Customer + Gold | Public + Protected |

**Note:** Use appropriate passwords from `wp_users` table in the database.

---

## Status Codes

| Code | Meaning |
|------|---------|
| 200 | Request successful |
| 401 | Unauthorized (invalid/missing token) |
| 403 | Forbidden (protected category without login) |
| 404 | Resource not found |
| 500 | Server error |

---

## Error Responses

All error responses follow this format:
```json
{
  "success": false,
  "message": "Error description"
}
```

---

## Rate Limiting

Currently no rate limiting is implemented. This should be added for production environments.

---

## CORS

CORS is enabled for API endpoints. Adjust as needed in production.

---

## Database Schema Notes

### Key Tables Used
- `wp_users` - User authentication
- `wp_usermeta` - User role and metadata
- `wp_posts` - Products and variants
- `wp_postmeta` - Product pricing and stock
- `wp_terms` - Categories
- `wp_termmeta` - Category visibility settings
- `wp_term_relationships` - Product-category associations

### Key Meta Fields
- `wp_usermeta.wp_capabilities` - User roles (serialized)
- `wp_postmeta._customer_price` - Customer tier price
- `wp_postmeta._silver_price` - Silver tier price
- `wp_postmeta._gold_price` - Gold tier price
- `wp_postmeta._stock` - Product stock quantity
- `wp_postmeta._stock_status` - Stock availability (instock/outofstock)
- `wp_termmeta.category_visibility` - Category access (public/protected)

---

## Frontend Integration

### Login Flow
1. User submits credentials via POST `/auth/login`
2. Receive JWT token and store in localStorage
3. Token is sent with every API request in Authorization header
4. Token expires after 24 hours

### Shop Display Logic
```
if (logged_in):
    show all products from public + protected categories
    apply user's role-based pricing
else:
    show products from public categories only
    apply customer tier pricing
```

### Product Display
- Always show product base information
- Show all tier prices if user is logged in
- Show only customer price if user is not logged in
- Display variants with their individual pricing

---

## Future Enhancements
1. Add shopping cart functionality
2. Implement order creation endpoints
3. Add product filtering and search
4. Implement pagination for product lists
5. Add image/media support
6. Implement wishlist feature
7. Add product reviews and ratings
8. Implement user profile management

---

*Last Updated: February 2026*
