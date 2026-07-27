# Sales CRM System

A Sales CRM application developed with **Laravel 12** that manages products, customers, employees, sales, inventory, and customer relationship management (CRM).

---

# Features

## Authentication

- Laravel Breeze Authentication
- Login
- Registration
- Logout

## Dashboard

- Total Products
- Total Customers
- Total Employees
- Lost Customers
- Total Sales
- Recent Sales
- Low Stock Products
- Employee KPI Leaderboard

## Product Management

- Create Product
- View Product
- Update Product
- Delete Product

## Customer Management

- Create Customer
- View Customer
- Update Customer
- Delete Customer

## Employee Management

- Create Employee
- View Employee
- Update Employee
- Delete Employee

## Sales

- Create Sales Invoice
- Multiple Products Per Sale
- Automatic Invoice Number
- Inventory Deduction
- Stock Validation
- Customer Purchase Tracking

## CRM

- Lost Customer Detection
- Customer Assignment
- Employee KPI Tracking

---

# Technologies

- Laravel 12
- PHP 8+
- MySQL
- Blade
- Tailwind CSS
- Vite

---

# Requirements

- PHP 8.2+
- Composer
- Node.js
- MySQL

---

# Installation

Clone the repository

```bash
git clone https://github.com/your-username/sales-crm.git
```

Move into the project

```bash
cd sales-crm
```

Install PHP dependencies

```bash
composer install
```

Install Node packages

```bash
npm install
```

Copy the environment file

```bash
cp .env.example .env
```

Generate the application key

```bash
php artisan key:generate
```

---

# Environment Configuration

Update the `.env` file with your database information.

Example:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sales_crm
DB_USERNAME=root
DB_PASSWORD=
```

---

# Database Migration

Run:

```bash
php artisan migrate
```

---

# Seed Database

Populate the database with sample data:

```bash
php artisan db:seed
```

or

```bash
php artisan migrate:fresh --seed
```

The seeders generate sample:

- Products
- Customers
- Employees
- Sales
- Sale Items (Transaction Records)

---

# Running the Project

Start the Laravel server

```bash
php artisan serve
```

Start Vite

```bash
npm run dev
```

Visit

```
http://127.0.0.1:8000
```

---

# Project Structure

```
app/
├── Http/
├── Models/
├── Services/
├── Mail/

database/
├── migrations/
├── factories/
└── seeders/

resources/
├── views/
│   ├── dashboard
│   ├── products
│   ├── customers
│   ├── employees
│   ├── sales
│   └── crm

routes/
```

---

# Business Workflow

1. Login
2. Create Products
3. Create Customers
4. Create Employees
5. Create Sales
6. Inventory updates automatically
7. Lost customers are identified
8. Assign lost customers to employees
9. Employee KPI is updated after a returning customer purchases again

---

# Future Improvements

- Promotional Email (Mailtrap)
- Sales Analytics Charts
- Reports Export
- Advanced CRM Automation

---

# Author

Talukder Makid Uddin Moulin