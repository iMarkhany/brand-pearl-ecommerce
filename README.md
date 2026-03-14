# 💎 Brand Pearl - Full-Stack E-Commerce Platform

A custom-built, full-stack e-commerce web application developed from scratch using **PHP** and **MySQL**, featuring a modern UI styled with **Tailwind CSS**. 

This project demonstrates core backend web development concepts, including user authentication, session management, relational database design, and secure data handling without reliance on heavy frameworks or CMS platforms.

## 🚀 Key Features

### 🛍️ Customer Facing (Storefront)
* **Dynamic Product Catalog:** Products are fetched from the database and displayed in a responsive grid.
* **Category Filtering:** Users can filter products by category (Necklaces, Bags, Bracelets, Earrings) instantly.
* **Shopping Cart (Session-based):** Add to cart, adjust quantities, and remove items dynamically using PHP `$_SESSION`.
* **User Authentication:** Secure user registration and login system utilizing `password_hash()` and `password_verify()`.
* **Frictionless Checkout:** A clean, Shopify-style checkout form calculating subtotals, standard shipping, and total costs.

### 🔒 Admin Panel (Backend)
* **Secure Login:** Protected route accessible only to the store administrator.
* **Product Management (CRUD):** Add, Edit, and Delete products directly from the browser.
* **Image Upload System:** Automatically renames and uploads product images (with a 4-image gallery support) to the server.
* **Order Management:** View incoming orders, customer details, total amounts, and specific order items.

---

## 💻 Tech Stack

* **Backend:** PHP 8+
* **Database:** MySQL (Relational Database)
* **Frontend:** HTML5, CSS3
* **Styling:** Tailwind CSS (via CDN for rapid prototyping)
* **Icons:** FontAwesome

---

## 🗄️ Database Architecture

The application relies on a relational database structured across 4 main tables:

1. **`users`**: Manages customer accounts (`id`, `name`, `email`, secure `password`).
2. **`products`**: Stores catalog data (`id`, `name`, `price`, `category`, `image_urls`, `description`).
3. **`orders`**: Stores checkout data (`id`, `customer_name`, `address`, `total_amount`, `payment_method`).
4. **`order_items`**: Links specific products to their parent order (`id`, `order_id`, `product_name`, `quantity`, `price`).

---

## 📸 Screenshots

*(Upload screenshots to your repo and add the links here)*

![Home Page](link-to-screenshot-1.jpg)
*Modern, responsive storefront.*

![Admin Panel](link-to-screenshot-2.jpg)
*Custom-built admin dashboard for inventory management.*

---

## 🛠️ How to Run Locally

If you want to run this project on your local machine, follow these steps:

1. **Clone the repository:**
   ```bash
   git clone [https://github.com/YourUsername/brand-pearl-ecommerce.git](https://github.com/YourUsername/brand-pearl-ecommerce.git)

2.Setup your environment

Install a local server environment like XAMPP, MAMP, or WAMP.

Move the cloned folder into your server's root directory (htdocs for XAMPP).

3. Database Setup:

Open phpMyAdmin (localhost/phpmyadmin).

Create a new database named brandpearl.

Import the provided .sql file (if applicable) or run the SQL commands to create the users, products, orders, and order_items tables.

4. Configure Database Connection:

Open db.php and update the $servername, $username, $password, and $dbname variables to match your local setup.

5. Launch:

Open your browser and navigate to http://localhost/brand-pearl-ecommerce
