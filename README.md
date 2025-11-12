# 📱 Phone Store E-Commerce Website

A modern, fully functional e-commerce website for selling smartphones, built with HTML, CSS, JavaScript, PHP, and MySQL. This project demonstrates CRUD operations, shopping cart functionality, user authentication, admin panel, and order management.

## 🎯 Project Overview

This is a complete e-commerce solution for a phone store that includes:
- **Frontend**: Modern, responsive UI with dark/light mode toggle
- **Backend**: PHP with MySQL database
- **Features**: Product listing, search & filter, shopping cart, checkout, user management, admin CRUD panel
- **Design**: Gradient themes, animations, and mobile-first responsive design

## 📁 Folder Structure

```
phone_store/
├── assets/
│   ├── images/          # Product and hero images
│   ├── css/
│   │   └── style.css    # Main stylesheet
│   └── js/
│       └── main.js      # JavaScript functionality
├── config/
│   └── db.php          # Database configuration
├── includes/
│   ├── header.php      # Site header
│   └── footer.php      # Site footer
├── pages/
│   ├── products.php    # Product listing page
│   ├── cart.php        # Shopping cart
│   ├── checkout.php    # Checkout page
│   ├── login.php       # User login
│   ├── register.php    # User registration
│   ├── orders.php      # Order history
│   ├── order_details.php # Order details
│   ├── order_success.php # Order confirmation
│   ├── profile.php     # User profile
│   ├── logout.php      # Logout handler
│   └── admin/
│       ├── dashboard.php      # Admin dashboard
│       ├── manage_products.php # Product management
│       ├── add_product.php    # Add new product
│       └── edit_product.php   # Edit product
├── index.php           # Home page
├── phone_store_db.sql  # Database schema and sample data
└── README.md           # This file
```

## 🚀 Installation Guide

### Prerequisites
- **XAMPP** (or any PHP/MySQL environment)
  - PHP 7.4 or higher
  - MySQL 5.7 or higher
  - Apache Web Server

### Step 1: Install XAMPP
1. Download and install XAMPP from [https://www.apachefriends.org/](https://www.apachefriends.org/)
2. Start Apache and MySQL services from XAMPP Control Panel

### Step 2: Setup Project
1. Copy the entire `phone_store` folder to your XAMPP `htdocs` directory:
   ```
   C:\xampp\htdocs\phone_store\
   ```
   Or if you're using the project root:
   ```
   D:\web\web1\phone_store\
   ```

### Step 3: Create Database
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Click on "Import" tab
3. Choose the `phone_store_db.sql` file
4. Click "Go" to import the database
5. Alternatively, you can manually create the database:
   - Create a new database named `phone_store_db`
   - Copy and paste the SQL from `phone_store_db.sql` into the SQL tab and execute

### Step 4: Configure Database Connection
1. Open `config/db.php`
2. Update database credentials if needed (default XAMPP settings):
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');
   define('DB_PASS', '');  // Usually empty for XAMPP
   define('DB_NAME', 'phone_store_db');
   ```

### Step 5: Access the Website
1. Open your browser and navigate to:
   ```
   http://localhost/phone_store/
   ```
   Or if in project root:
   ```
   http://localhost/web1/phone_store/
   ```

## 👤 Default Credentials

### Admin Account
- **Username**: `admin`
- **Password**: `admin123`
- **Access**: Full admin panel with CRUD operations

### Sample User Account
You can register a new account through the registration page, or create one manually in the database.

## ✨ Features

### 🛒 Customer Features
- **Product Browsing**: View all available phones with details
- **Search & Filter**: Search by name, filter by brand and price range
- **Shopping Cart**: Add/remove items, update quantities
- **Quick View Modal**: View product details without leaving the page
- **User Authentication**: Secure login/registration with password hashing
- **Checkout Process**: Complete order placement with payment simulation
- **Order Tracking**: View order history and order details
- **Profile Management**: Update personal information
- **Dark/Light Mode**: Toggle between themes
- **Responsive Design**: Works on desktop, tablet, and mobile

### ⚙️ Admin Features
- **Dashboard**: View statistics (products, users, orders, revenue)
- **Product Management**: 
  - Create new products
  - Edit existing products
  - Delete products
  - View all products in a table
- **Order Management**: View and manage customer orders
- **User Management**: View registered users

## 🎨 Design Features

- **Modern UI**: Gradient themes, smooth animations, clean layout
- **Hero Slider**: Animated hero section with auto-advancing slides
- **Responsive Grid**: Product cards adapt to screen size
- **Hover Effects**: Interactive elements with smooth transitions
- **Sound Effects**: Subtle audio feedback on button clicks (optional)
- **Notifications**: Toast notifications for user actions

## 🗄️ Database Schema

### Tables
1. **users**: User accounts and authentication
2. **products**: Product catalog
3. **cart**: Shopping cart items (for logged-in users)
4. **orders**: Order information
5. **order_items**: Individual items in each order
6. **reviews**: Product reviews and ratings (bonus feature)

## 🔧 Technical Details

### Frontend Technologies
- **HTML5**: Semantic markup
- **CSS3**: Modern styling with CSS variables, flexbox, grid
- **JavaScript (ES6+)**: Interactive functionality, localStorage for cart

### Backend Technologies
- **PHP 7.4+**: Server-side logic
- **MySQL**: Database management
- **Prepared Statements**: Secure database queries (SQL injection prevention)
- **Password Hashing**: bcrypt password encryption

### Security Features
- Password hashing using `password_hash()` and `password_verify()`
- Prepared statements to prevent SQL injection
- Session management for user authentication
- Input validation and sanitization

## 📝 Usage Guide

### For Customers:
1. **Browse Products**: Visit the Products page to see all available phones
2. **Search/Filter**: Use the search bar and filters to find specific products
3. **Add to Cart**: Click "Add to Cart" on any product
4. **View Cart**: Click the Cart link in the header
5. **Checkout**: Proceed to checkout, fill in shipping details, and place order
6. **Track Orders**: View your order history in the Orders page

### For Admins:
1. **Login**: Use admin credentials to log in
2. **Dashboard**: View statistics and recent orders
3. **Manage Products**: 
   - Click "Manage Products" to view all products
   - Click "Add New Product" to create a product
   - Click "Edit" to modify a product
   - Click "Delete" to remove a product

## 🎯 Key Files Explained

### `config/db.php`
- Database connection configuration
- Helper functions for authentication checks
- Session management

### `assets/js/main.js`
- Cart management (add/remove/update)
- Theme toggle (dark/light mode)
- Quick view modal
- Search and filter functionality
- Sound effects
- Notifications

### `assets/css/style.css`
- Complete styling with CSS variables
- Responsive breakpoints
- Dark theme support
- Animations and transitions

### `pages/admin/manage_products.php`
- CRUD operations for products
- List all products in a table
- Delete functionality with confirmation

### `pages/checkout.php`
- Order processing
- Payment method selection
- Order creation in database

## 🐛 Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check database credentials in `config/db.php`
- Verify database `phone_store_db` exists

### Images Not Showing
- Product images use emoji placeholders (📱) by default
- To use actual images, place them in `assets/images/` and update product records

### Session Issues
- Ensure `session_start()` is called (handled in `config/db.php`)
- Check PHP session configuration

### Cart Not Working
- Ensure JavaScript is enabled
- Check browser console for errors
- Verify localStorage is available

## 🚀 Future Enhancements

Potential features to add:
- Product image upload functionality
- Email notifications for orders
- Payment gateway integration (Stripe, PayPal)
- Product reviews and ratings system
- Wishlist functionality
- Advanced search with multiple filters
- Order status updates via email
- Inventory alerts for low stock

## 📄 License

This project is created for educational purposes. Feel free to use and modify as needed.

## 👨‍💻 Developer Notes

- All passwords are hashed using PHP's `password_hash()` function
- Cart data is stored in browser's localStorage for guest users
- Admin panel requires admin role check on every page
- All database queries use prepared statements for security
- Responsive design tested on mobile, tablet, and desktop

## 📞 Support

For issues or questions:
- Email: support@phonestore.com
- Check the code comments for detailed explanations

---

**Built with ❤️ for Web Development Academic Project**

