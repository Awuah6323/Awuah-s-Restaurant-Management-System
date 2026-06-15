# 🍽️ Awuah's Restaurant Management System

A full-featured restaurant management web application built with PHP and MySQL. It provides both a customer-facing interface for browsing menus, placing orders, and making reservations, and a comprehensive admin panel for managing operations.

---

## ✨ Features

### Customer Portal
- **User Authentication** — Register, login, and manage profiles securely with hashed passwords
- **Menu Browsing** — Browse categorized menu items (Breakfast, Lunch, Dinner) with search functionality
- **Order Placement** — Select meals by category and place orders with delivery details
- **Order Management** — View and track order status and history
- **Table Reservations** — Book tables by selecting date, time, and number of guests
- **Reviews & Feedback** — Submit reviews and feedback about dining experiences
- **Profile Management** — View and edit personal profile information

### Admin Panel
- **Dashboard** — Overview with live stats (total customers, orders, revenue, pending orders, reviews)
- **Order Management** — View, approve, complete, or cancel customer orders
- **Customer Management** — View, edit, and delete customer accounts
- **Inventory Management** — Track and update stock levels for ingredients
- **Menu Management** — Add new menu items with images, descriptions, and pricing
- **Reservations** — View and manage all table reservations with search and pagination
- **Reports** — Generate sales, customer activity, and feedback reports with date filtering and CSV/PDF export
- **Reviews & Feedback** — Monitor customer reviews and feedback with search and pagination

---

## 🛠️ Tech Stack

| Layer              | Technology                                         |
|--------------------|-----------------------------------------------------|
| **Backend**        | PHP 7+ (Procedural)                                |
| **Database**       | MySQL / MariaDB                                    |
| **Frontend**       | HTML5, CSS3, JavaScript (ES6)                      |
| **CSS Framework**  | Bootstrap 4.5 / 5                                  |
| **Icons**          | Font Awesome 6                                     |
| **Fonts**          | Playfair Display, Poppins (Google Fonts)            |
| **Charts**         | Chart.js (Admin Reports)                           |
| **Server**         | Apache (XAMPP)                                     |

---

## 📋 Prerequisites

- [XAMPP](https://www.apachefriends.org/) (or any Apache + PHP + MySQL stack)
- PHP 7.4 or higher
- MySQL 5.7+ / MariaDB 10.3+
- A modern web browser

---

## 🚀 Setup & Installation

### 1. Clone or Copy the Project

Place the project folder inside your XAMPP `htdocs` directory:

```
C:\xampp\htdocs\rdbase\
```

### 2. Start XAMPP Services

Open XAMPP Control Panel and start:
- **Apache**
- **MySQL**

### 3. Create the Database

1. Open phpMyAdmin at [http://localhost/phpmyadmin](http://localhost/phpmyadmin)
2. Import the SQL schema:
   - Click the **Import** tab
   - Select the file `database codes.sql` from the project root
   - Click **Go** to execute
   - This will automatically create the `restaurant_management_system` database and populate it with sample data

### 4. Configure Database Connection

Open `db_connect.php` and verify the connection settings match your environment:

```php
$servername = "localhost";
$username   = "bday";                       // Your MySQL username
$password   = "bday";                       // Your MySQL password
$dbname     = "restaurant_management_system";
```

> **Note:** If you're using a fresh XAMPP installation with default credentials, update the username to `root` and the password to `""` (empty string).

### 5. Access the Application

| Page               | URL                                           |
|---------------------|-----------------------------------------------|
| **Landing Page**    | `http://localhost/rdbase/index.html`          |
| **Customer Login**  | `http://localhost/rdbase/login.php`           |
| **Register**        | `http://localhost/rdbase/register.php`        |
| **Admin Login**     | `http://localhost/rdbase/admin_login.php`     |
| **Admin Register**  | `http://localhost/rdbase/admin_register.php`  |

---

## 📁 Project Structure

```
rdbase/
│
├── images/                        # Image assets (menu photos, backgrounds, logo, video)
├── bootstrap-5.0.2-dist/          # Local Bootstrap 5 distribution
│
│── ─── PUBLIC PAGES ───
├── index.html                     # Landing page with hero slideshow
├── login.php                      # Customer login
├── register.php                   # Customer registration
├── logout.php                     # Session destroy & redirect
├── welcome.html                   # Customer dashboard with action cards
│
│── ─── MENU & ORDERING ───
├── menu.php                       # Browse menu items with search
├── place_order.php                # Order placement form
├── process_order.php              # Order processing logic
├── submit_order.php               # Order submission handler
├── manage_orders.php              # Customer order history & tracking
├── edit_order.php                 # Edit an existing order
├── update_order.php               # Update order status
├── delete_order.php               # Delete an order
├── order_confirmation.php         # Order confirmation page
├── order_list.php                 # Order listing view
├── orders_list.php                # Alternative order listing
├── fetch_menu_items.php           # AJAX endpoint for menu item data
│
│── ─── CUSTOMER FEATURES ───
├── reservation.php                # Make a reservation
├── reservation_process.php        # Reservation processing logic
├── view_profile.php               # View customer profile
├── edit_profile.php               # Edit customer profile
├── submit_review.php              # Submit a review
├── submit_feedback.php            # Submit feedback
├── my_reports.php                 # Customer reports
│
│── ─── ADMIN PANEL ───
├── admin_login.php                # Admin authentication
├── admin_register.php             # Admin registration
├── admin_dashboard.php            # Admin home with live stats & quick actions
├── admin_order_list.php           # Manage all orders
├── approve_order.php              # Approve / complete / cancel orders
├── admin_customers.php            # Manage customers
├── edit_customer.php              # Edit customer details
├── delete_customer.php            # Delete a customer
├── admin_reservations.php         # View all reservations (paginated)
├── admin_reports.php              # Generate reports interface
├── generate_report.php            # Report generation logic
├── export_csv.php                 # Export reports as CSV
├── export_pdf.php                 # Export reports as PDF
├── admin_reviews.php              # View reviews (paginated + search)
├── admin_feedback.php             # View customer feedback
├── inventory.php                  # Inventory management
├── update_stock.php               # Update stock levels
├── add_item.php                   # Add new menu items
│
│── ─── SHARED ASSETS ───
├── db_connect.php                 # Database connection configuration
├── styles.css                     # Global stylesheet (premium dark + gold theme)
├── scripts.js                     # Shared JavaScript utilities
├── database codes.sql             # Full database schema & sample data
└── README.md                      # This file
```

---

## 🗄️ Database Schema

**Database name:** `restaurant_management_system`

The system uses the following tables:

| Table              | Description                                                         |
|--------------------|---------------------------------------------------------------------|
| `Users`            | Staff/admin accounts (username, password_hash, role, blocked)       |
| `Customers`        | Customer accounts (name, email, password, phone, address, loyalty)  |
| `Orders`           | Order records (customer_id, total, status, order_date)              |
| `Order_Items`      | Individual items within each order (item_id, quantity, price)       |
| `Menu_Items`       | Menu items (name, description, price, category, image_url)          |
| `Reservations`     | Table reservations (date, time, guests, name, email, table_status)  |
| `Reviews`          | Customer reviews (customer_id, rating 1-5, review_text, date)      |
| `Reports`          | Customer reports (title, description, date)                         |
| `Feedback`         | Customer feedback submissions (feedback text, date)                 |
| `Inventory`        | Stock tracking (item_name, stock_quantity, price)                   |

### Order Statuses

Orders follow this lifecycle:

```
pending → approved → completed
    └──────────────→ cancelled
```

### Menu Categories

```
breakfast | lunch | dinner
```

### Reservation Statuses

```
reserved | available | occupied
```

---

## 👥 User Roles

### Customer
- Register and log in with email/password
- Browse menus, place orders, make reservations
- Submit reviews and feedback
- View and edit personal profile
- Track order history and status

### Admin
- Log in via separate admin authentication (`admin_login.php`)
- Full CRUD access to customers, orders, inventory, and menu items
- View reports with date-range filtering and export options (CSV/PDF)
- Monitor reviews and feedback with pagination
- Approve, complete, or cancel customer orders
- Manage table reservations

---

## 🔒 Security Features

- **Password Hashing** — All passwords stored using `password_hash()` with bcrypt
- **Prepared Statements** — All database queries use parameterized queries (`bind_param`) to prevent SQL injection
- **Session Management** — Authentication state managed via PHP sessions with `session_start()`
- **XSS Prevention** — All user-generated output escaped with `htmlspecialchars()`
- **Input Validation** — Server-side validation on all form submissions
- **Admin Route Protection** — Admin pages verify `$_SESSION['admin_logged_in']` before granting access
- **Customer Route Protection** — Sensitive customer pages verify `$_SESSION['user_id']` before granting access
- **Clickjacking Protection** — Frame-busting script on the landing page

---

## 🎨 Design

The application features a premium dark theme with warm gold accents:

- **Typography** — Playfair Display (headings) + Poppins (body text)
- **Color Palette** — Dark surfaces (`#0d0d0d` – `#2a2a2a`) with gold (`#c8a96e`) accents
- **Micro-animations** — Hover effects, fade-ins, card lift transitions, and smooth page loads
- **Glassmorphism** — Frosted glass effects on navbars, welcome panels, and cards
- **Custom Scrollbar** — Styled scrollbar matching the dark theme
- **Animated Hero** — Full-screen image slideshow with gradient overlay and staggered text animations
- **Responsive** — Fully responsive across desktop, tablet, and mobile viewports

---

## 📄 License

This project is for educational purposes.

---

## 👨‍💻 Author

**Awuah** — Awuah's Restaurant Management System
