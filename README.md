# HRM System

A simplified Human Resource Management (HRM) system built using Laravel MVC architecture, Tailwind CSS, and jQuery.

---

## 🚀 Features
- Laravel MVC architecture
- Authentication using Laravel Breeze
- Employee CRUD operations
- Department & Skill management
- One-to-Many and Many-to-Many relationships
- Server-side validations
- AJAX-based UI interactions
- Tailwind CSS UI
- Clean Blade templates

---

## 🛠 Tech Stack
- Laravel 12
- PHP 8+
- MySQL
- Blade
- Tailwind CSS
- jQuery

---

## 📊 Relationships
- Employee belongsTo Department
- Employee belongsToMany Skills
- Department hasMany Employees
- Skill belongsToMany Employees

---

## ⚙️ Installation
```bash
git clone https://github.com/alamgircsejnu/laravel-hrm.git
cd laravel-hrm
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm install && npm run dev
php artisan serve
