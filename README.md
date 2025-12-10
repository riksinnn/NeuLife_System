# **NeuLife System**

A Laravel 11 platform designed to handle product browsing, inventory management, user accounts, and order tracking for the NeuLife ecosystem. Includes authentication, admin dashboard, real-time stock updates, and responsive UI.

---

# **Features**

### 🔐 User Authentication

* Login, registration, password reset
* Role-based access (Admin / User)

### 🛍 Product & Category Management

* Browse by categories
* View product details
* Search & filter items

### 📦 Inventory Management

* Automatically decreases when users order
* Admin can restock or adjust quantities

### 🛒 Ordering System

* Users can place orders
* Order summary + activity history

### 🚚 Order Tracking

* Pending
* Processing
* Shipped
* Delivered
* Cancelled

### 📱 Responsive UI

* Tailwind CSS
* Blade components

### 🛠 Admin Dashboard

* Manage products
* Manage orders
* Manage users
* Manage categories

---

# **Installation**

### **1. Clone the repository**

```sh
git clone <repository-url>
cd NeuLife_System
```

### **2. Install backend dependencies**

```sh
composer install
```

### **3. Install frontend**

```sh
npm install
```

### **4. Set environment**

```sh
cp .env.example .env
php artisan key:generate
```

### **5. Configure DB in `.env`**

```
DB_DATABASE=neulife_db
DB_USERNAME=root
DB_PASSWORD=
```

### **6. Run migrations + seeders**

```sh
php artisan migrate:fresh 
php artisan db:seed --class=UsersSeeder
php artisan db:seed --class=ProductSeeder
```

### **7. Build assets**

```sh
npm run build
```

### **8. Serve app**

```sh
php artisan serve
npm run dev
```

---

# ℹ️ **Project Structure (Simplified)**

```
NeuLife_System/
│
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       ├── ProductController.php
│   │       ├── CategoryController.php
│   │       ├── OrderController.php
│   │       ├── DashboardController.php
│   │       └── Admin/
│   │           ├── AdminProductController.php
│   │           ├── AdminCategoryController.php
│   │           └── AdminOrderController.php
│   ├── Models/
│       ├── User.php
│       ├── Product.php
│       ├── Category.php
│       ├── Order.php
│       └── OrderItem.php
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── resources/
│   ├── views/
│   │   ├── products/
│   │   ├── categories/
│   │   ├── orders/
│   │   ├── admin/
│   │   └── layouts/
│   └── css/js
│
├── routes/
│   ├── web.php
│   └── api.php
│
└── public/
```

---

# 📘 **Models & Controllers**

### **Models**

| Model       | Description                               |
| ----------- | ----------------------------------------- |
| `User`      | Customer + Admin accounts                 |
| `Product`   | Product details                           |
| `Category`  | Product category                          |
| `Order`     | User order                                |
| `OrderItem` | Many-to-many link between Order → Product |

---

# 🗃 **Database Schema Overview**

## **Users Table**

```
id
name
email
password
role (admin/user)
timestamps
```

## **Products Table**

```
id
name
description
price
stock
category_id
image_path
timestamps
```

## **Categories Table**

```
id
name
slug
timestamps
```

## **Orders Table**

```
id
user_id
total_amount
status (pending/processing/shipped/delivered/cancelled)
timestamps
```

## **Order Items Table**

```
id
order_id
product_id
quantity
price
timestamps
```

---

# 🌐 **API & Web Route Endpoints**

## **Web Routes**

| Method | Endpoint         | Description        |
| ------ | ---------------- | ------------------ |
| GET    | `/`              | Home               |
| GET    | `/products`      | Product list       |
| GET    | `/products/{id}` | Product details    |
| POST   | `/order`         | Place order        |
| GET    | `/orders`        | User order history |

## **Admin Routes**

| Method | Endpoint               | Description       |
| ------ | ---------------------- | ----------------- |
| GET    | `/admin`               | Dashboard         |
| GET    | `/admin/products`      | Manage products   |
| POST   | `/admin/products`      | Add product       |
| PUT    | `/admin/products/{id}` | Update            |
| DELETE | `/admin/products/{id}` | Delete            |
| GET    | `/admin/orders`        | Manage orders     |
| GET    | `/admin/categories`    | Manage categories |

---

# 🧭 **Admin Dashboard Layout**

### **Dashboard Panels**

* Quick overview (total users, products, orders)
* Recent orders
* Low-stock alerts

### **Modules**

#### **Products**

* Add product
* Edit product
* Delete product
* Restock product

#### **Categories**

* Add category
* Edit category
* Delete category

#### **Orders**

* Update order status
* View full order details

#### **Users**

* View users
* Promote / demote roles
