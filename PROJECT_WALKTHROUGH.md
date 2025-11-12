# 📱 Phone Store - Project Walkthrough

## Overview
This document provides a detailed explanation of how the Phone Store e-commerce website works, focusing on key components and functionality.

## 🏗️ Architecture

### Frontend
- **HTML5**: Semantic structure
- **CSS3**: Modern styling with CSS variables, flexbox, and grid
- **JavaScript (ES6+)**: Client-side interactivity, cart management, theme toggle

### Backend
- **PHP**: Server-side logic and database operations
- **MySQL**: Relational database for data storage
- **Session Management**: User authentication and state management

## 🔑 Key Components

### 1. Database Connection (`config/db.php`)
- Establishes MySQL connection using mysqli
- Provides helper functions:
  - `getDBConnection()`: Returns database connection object
  - `isLoggedIn()`: Checks if user is authenticated
  - `isAdmin()`: Checks if user has admin privileges
  - `getCurrentUserId()`: Returns current user's ID

### 2. Shopping Cart System

#### How It Works:
1. **Storage**: Cart data is stored in browser's `localStorage`
2. **Structure**: JSON array of items with `id`, `name`, `price`, `image`, `quantity`
3. **Functions** (in `assets/js/main.js`):
   - `addToCart()`: Adds product to cart or increments quantity
   - `removeFromCart()`: Removes product from cart
   - `updateCartQuantity()`: Updates item quantity
   - `updateCartCount()`: Updates cart badge in header
   - `getCartTotal()`: Calculates total cart value

#### Cart Flow:
```
Product Page → Add to Cart → localStorage → Cart Page → Checkout → Order Creation
```

### 3. Checkout Process (`pages/checkout.php`)

#### Step-by-Step:
1. **User Authentication**: Checks if user is logged in
2. **Cart Retrieval**: JavaScript sends cart data from localStorage via POST
3. **Order Creation**:
   - Calculates total (subtotal + shipping + tax)
   - Generates unique order number
   - Creates order record in `orders` table
   - Creates order items in `order_items` table
4. **Cart Clearing**: Cart is cleared after successful order
5. **Redirect**: User is redirected to order success page

#### Payment Simulation:
- Two payment methods: "Cash on Delivery" and "Card Payment (Simulated)"
- No actual payment processing - just stores payment method in database

### 4. CRUD Operations (Admin Panel)

#### Create (`pages/admin/add_product.php`):
```php
INSERT INTO products (name, brand, model, description, price, image, stock, rating)
VALUES (?, ?, ?, ?, ?, ?, ?, ?)
```
- Uses prepared statements for security
- Validates required fields
- Redirects to product list after success

#### Read (`pages/admin/manage_products.php`):
```php
SELECT * FROM products ORDER BY created_at DESC
```
- Displays all products in a table
- Shows product details, stock, rating
- Provides edit/delete actions

#### Update (`pages/admin/edit_product.php`):
```php
UPDATE products SET name = ?, brand = ?, ... WHERE id = ?
```
- Pre-fills form with existing data
- Updates all product fields
- Uses prepared statements

#### Delete (`pages/admin/manage_products.php`):
```php
DELETE FROM products WHERE id = ?
```
- Confirms deletion with JavaScript `confirm()`
- Removes product from database
- Foreign key constraints handle related data

### 5. User Authentication

#### Registration (`pages/register.php`):
1. Validates input (username, email, password)
2. Checks for duplicate username/email
3. Hashes password using `password_hash()`
4. Inserts user with role 'user'
5. Redirects to login page

#### Login (`pages/login.php`):
1. Retrieves user by username/email
2. Verifies password using `password_verify()`
3. Creates session variables:
   - `user_id`, `username`, `email`, `role`, `full_name`
4. Redirects based on role (admin → dashboard, user → home)

#### Security:
- Passwords are hashed with bcrypt (PASSWORD_DEFAULT)
- Prepared statements prevent SQL injection
- Session-based authentication
- Role-based access control

### 6. Order Management

#### Order Creation:
- Triggered from checkout page
- Creates order with status 'pending'
- Links order items to products
- Stores shipping address and payment method

#### Order Tracking:
- Users can view all orders in `pages/orders.php`
- Each order shows:
  - Order number
  - Date
  - Status (pending, processing, shipped, delivered, cancelled)
  - Total amount
- Order details page shows individual items

### 7. Search & Filter System

#### Implementation (`pages/products.php`):
- **Server-side filtering**: Brand filter via SQL WHERE clause
- **Client-side filtering**: Search and price filter via JavaScript
- **Search**: Filters by product name or description
- **Price Filter**: 
  - Low: < $500
  - Medium: $500 - $800
  - High: > $800

#### JavaScript Filter Logic:
```javascript
function filterProducts() {
    // Gets search term, brand, price
    // Loops through product cards
    // Shows/hides based on criteria
}
```

### 8. Dark/Light Mode Toggle

#### Implementation (`assets/js/main.js`):
- Uses CSS custom properties (variables)
- Toggles `data-theme` attribute on `<html>`
- Stores preference in `localStorage`
- Updates theme icon (🌙/☀️)

#### CSS Variables:
```css
:root {
    --bg-color: #ffffff;  /* Light theme */
}

[data-theme="dark"] {
    --bg-color: #0f172a;  /* Dark theme */
}
```

### 9. Quick View Modal

#### How It Works:
1. User clicks "Quick View" button
2. JavaScript `openQuickView()` function:
   - Creates modal if it doesn't exist
   - Populates modal with product details
   - Shows modal with animation
3. User can add to cart directly from modal
4. Close button or background click closes modal

### 10. Responsive Design

#### Breakpoints:
- **Desktop**: Full layout with sidebar navigation
- **Tablet**: Adjusted grid columns
- **Mobile**: 
  - Hamburger menu
  - Single column layout
  - Stacked forms

#### CSS Grid & Flexbox:
- Product grid: `grid-template-columns: repeat(auto-fill, minmax(280px, 1fr))`
- Responsive navigation: Flexbox with media queries
- Mobile menu: Fixed position overlay

## 🔄 Data Flow Examples

### Adding Product to Cart:
```
User clicks "Add to Cart" 
→ JavaScript addToCart() called
→ Product data added to localStorage
→ Cart count updated in header
→ Notification shown
```

### Placing Order:
```
User fills checkout form
→ JavaScript sends cart data via POST
→ PHP processes order
→ Order created in database
→ Order items created
→ Cart cleared
→ Redirect to success page
```

### Admin Adding Product:
```
Admin fills add product form
→ Form submitted to add_product.php
→ PHP validates and sanitizes input
→ INSERT query with prepared statement
→ Product added to database
→ Redirect to manage products page
```

## 🛡️ Security Features

1. **SQL Injection Prevention**: All queries use prepared statements
2. **Password Security**: Bcrypt hashing with cost factor
3. **XSS Prevention**: `htmlspecialchars()` on all user input
4. **Session Security**: Session-based authentication
5. **Access Control**: Role-based permissions (admin vs user)
6. **Input Validation**: Server-side validation on all forms

## 📊 Database Relationships

```
users (1) ──< (many) orders
orders (1) ──< (many) order_items
products (1) ──< (many) order_items
products (1) ──< (many) reviews
users (1) ──< (many) reviews
users (1) ──< (many) cart
products (1) ──< (many) cart
```

## 🎨 UI/UX Features

1. **Animations**: Fade-in, slide-up effects
2. **Hover Effects**: Card elevation, button scaling
3. **Loading States**: Smooth transitions
4. **Feedback**: Toast notifications, success/error messages
5. **Accessibility**: ARIA labels, semantic HTML
6. **Typography**: Google Fonts (Poppins)

## 🚀 Performance Optimizations

1. **CSS Variables**: Efficient theme switching
2. **LocalStorage**: Fast cart operations
3. **Prepared Statements**: Database query optimization
4. **Minimal Dependencies**: No external libraries (except Google Fonts)
5. **Responsive Images**: Placeholder system ready for optimization

## 📝 File Responsibilities

- `index.php`: Homepage with featured products
- `pages/products.php`: Product listing with filters
- `pages/cart.php`: Shopping cart display and management
- `pages/checkout.php`: Order placement
- `pages/admin/dashboard.php`: Admin statistics and overview
- `pages/admin/manage_products.php`: Product CRUD interface
- `assets/js/main.js`: All client-side JavaScript functionality
- `assets/css/style.css`: Complete styling system
- `config/db.php`: Database connection and helpers

## 🔧 Customization Guide

### Adding New Product Fields:
1. Update database schema (ALTER TABLE products)
2. Update add_product.php form
3. Update edit_product.php form
4. Update product display pages
5. Update admin manage_products.php table

### Changing Theme Colors:
1. Edit CSS variables in `assets/css/style.css`
2. Update `:root` and `[data-theme="dark"]` sections
3. Colors will automatically apply throughout site

### Adding Payment Gateway:
1. Create payment processing function
2. Update checkout.php to call payment API
3. Handle payment responses
4. Update order status based on payment result

---

**This walkthrough covers the core functionality. For specific implementation details, refer to the code comments in each file.**

