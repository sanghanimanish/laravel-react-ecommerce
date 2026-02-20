# Laravel + React E-commerce Project

A full-stack **e-commerce application** built with **Laravel (API)** backend and **React.js** frontend.  
Includes **customer registration, login, product listing, cart, checkout, and admin panel**.

---

## 🛠 Features

### Customer
- Register & login
- Browse products
- Add products to cart
- Checkout

### Admin
- Manage products (Add / Edit / Delete)
- Admin dashboard
- Role-based access control


---

## ⚡ Requirements

- PHP >= 8.1
- Composer
- Node.js & npm
- MySQL
- Laravel >= 10
- React >= 18

---

## 🚀 Installation

### 1. Clone the repository

```bash
git clone https://github.com/sanghanimanish/laravel-react-ecommerce.git
cd laravel-react-ecommerce

cd backend
composer install
cp .env.example .env
php artisan key:generate

php artisan migrate --seed
php artisan serve

Frontend Setup
cd frontend
npm install
npm start

🧪 Dummy Credentials
| Role     | Email                                         | Password |
| -------- | --------------------------------------------- | -------- |
| Admin    | [admin@example.com](mailto:admin@example.com) | password |
| Customer | [user@example.com](mailto:user@example.com)   | password |

📦 API Endpoints (Laravel)
| Method | Endpoint                 | Description                 | Auth        |
| ------ | ------------------------ | --------------------------- | ----------- |
| POST   | /api/register            | User registration           | No          |
| POST   | /api/login               | User login                  | No          |
| GET    | /api/products            | List all products           | No          |
| POST   | /api/cart/add            | Add product to cart         | Yes         |
| GET    | /api/cart                | View cart items             | Yes         |
| POST   | /api/checkout            | Place order                 | Yes         |
| POST   | /api/admin/products      | Add product (admin only)    | Yes / Admin |
| PUT    | /api/admin/products/{id} | Update product (admin only) | Yes / Admin |
| DELETE | /api/admin/products/{id} | Delete product (admin only) | Yes / Admin |


