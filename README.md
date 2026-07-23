# Webpro Tubes - E-Commerce Web Application

A modern, full-stack E-Commerce web application built with **Laravel (PHP)** and **MySQL/SQLite**, designed for online retail with multi-language support, user management, order processing, and a robust admin dashboard.

---

## 🌟 Features

### 🛒 Customer Features
- **Product Catalog & Details**: Browse products by category, view detailed specifications, select sizes, and search.
- **Shopping Cart & Checkout**: Interactive shopping cart management and seamless checkout process.
- **Order Management & Payment Proof**: Place orders and upload payment proof receipt for admin verification.
- **User Authentication & Profile**: Register, login, and update user profile details.
- **Multi-Language Support**: Switch seamlessly between English (`en`) and Indonesian (`id`).
- **Support Pages**: FAQs, Shipping & Returns policy, and Size Guide.

### 🛡️ Admin Features
- **Dashboard**: High-level overview of total products, categories, orders, and users.
- **Product & Category Management**: Full CRUD capabilities for products (with sizes, images, pricing) and categories.
- **Order Management**: Monitor customer orders and verify uploaded payment receipts.
- **User Management**: View and manage registered users and role permissions.

---

## 🛠️ Tech Stack

- **Backend Framework**: [Laravel 11](https://laravel.com/) (PHP)
- **Database**: MySQL / SQLite
- **Frontend**: HTML5, CSS3, JavaScript, Laravel Blade Templating
- **Build Tool**: Vite

---

## 🚀 Getting Started

### Prerequisites
- PHP >= 8.2
- Composer
- Node.js & npm
- XAMPP / Local Database Server (MySQL or SQLite)

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/YOUR_USERNAME/webpro_tubes.git
   cd webpro_tubes
   ```

2. **Install PHP Dependencies**
   ```bash
   composer install
   ```

3. **Install Frontend Dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   Copy `.env.example` to `.env` and configure your database settings:
   ```bash
   cp .env.example .env
   ```

5. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

6. **Run Migrations & Seeders**
   ```bash
   php artisan migrate --seed
   ```

7. **Link Storage**
   ```bash
   php artisan storage:link
   ```

8. **Start Local Development Server**
   ```bash
   php artisan serve
   ```
   Access the application in your browser at `http://127.0.0.1:8000`.

---

## 📂 Project Structure

```
webpro_tubes/
├── app/                  # Application core logic (Controllers, Models, Middleware)
├── database/             # Database migrations, seeders, and factories
├── public/               # Public assets (images, uploaded payment proofs, CSS/JS)
├── resources/            # Views (Blade templates), CSS, JS, and language files
├── routes/               # Application routes (web.php, console.php)
├── static_frontend/      # Static HTML/CSS prototypes
└── README.md             # Project documentation
```

---

## 📝 License

This project is open-source and available for educational purposes.
