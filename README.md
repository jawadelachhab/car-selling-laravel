# 🚗 Car Selling Marketplace - Modern Laravel Platform

[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-8BC0D0?style=for-the-badge&logo=alpine.js&logoColor=white)](https://alpinejs.dev)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)

A premium, fully-functional car selling marketplace built with **Laravel 12**. This platform allows users to list their cars, manage multiple images, and discover their next vehicle through an advanced filtering system.

---

## ✨ Core Features

### 🛒 Listing Management
- **Full Car CRUD**: Create, edit, and delete car listings with detailed specifications.
- **Multiple Image Uploads**: Upload and manage high-quality car galleries with dynamic previews.
- **Feature Checklists**: Comprehensive feature selection (ABS, Air Conditioning, GPS, etc.).
- **Soft Deletes**: Securely archive listings without permanent data loss.

### 🔍 Discovery & Search
- **Advanced Filtering**: Search by Maker, Model, Year, Price, Fuel Type, and City.
- **Smart Sorting**: Order results by price and date to find the best deals.
- **Interactive Watchlist**: Save favourite cars to a personal watchlist with AJAX-powered heart toggles.

### 👤 User Experience
- **Personal Dashboard**: Manage "My Cars" with status tracking and quick actions.
- **Seller Profiles**: View seller information and their current inventory.
- **Responsive Design**: Fully optimized for mobile, tablet, and desktop viewing.

---

## 🛠 Tech Stack

| Technology | Purpose |
| :--- | :--- |
| **Laravel 12.x** | Backend logic and RESTful routing |
| **TailwindCSS** | Modern, utility-first styling |
| **Alpine.js** | Lightweight interactivity for car carousels and forms |
| **MySQL 8.0+** | Relational data management |
| **Vite** | Fast frontend asset bundling |

---

## 🚀 Installation Guide

### 1. Prerequisites
- **PHP 8.2+**
- **Composer**
- **Node.js & NPM**
- **MySQL**

### 2. Setup

```bash
# Clone the repository
git clone https://github.com/jawadelachhab/car-selling-laravel.git
cd car-selling-laravel

# Install dependencies
composer install
npm install && npm run build

# Configure environment
cp .env.example .env
php artisan key:generate
```

### 3. Database Configuration
Update your `.env` file with your credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=car_selling
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Initialize Data
```bash
# Create database and run migrations
php artisan migrate --seed

# Link storage for images
php artisan storage:link
```

---

## 📸 System Architecture

The project utilizes a relational database structure designed for scalability:
- **Makers & Models**: Hierarchical brand management.
- **Locations**: Geographically scoped listings (States & Cities).
- **Features**: Dedicated attributes table for granular car specifications.
- **Media**: Secure storage linking multiple images to a single car entity.

---

## 🎨 Design Philosophy
The UI follows a **Premium Aesthetic**:
- **Clean Typography**: Uses the Ubuntu font family for readability and modern feel.
- **Micro-interactions**: Smooth transitions and hover effects for a responsive feel.
- **High Contrast**: Strategic use of primary and secondary colors for clear Call-to-Actions.

---

## 📜 License
This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
