
# OMEGA Shop System

A PHP and MySQL-based online shop management system for browsing and managing home, fashion, and lifestyle products.

## Features

### Customer Features
- Browse the latest products.
- Search products by name.
- Filter products by category.
- View detailed product information and specifications.
- View product images and additional image galleries.
- React to products using Love, Like, and Want.
- Post customer comments.
- Contact the seller through Telegram.
- Browse available product categories.

### Admin Panel
- Administrator login and logout.
- Dashboard.
- Add, edit, and manage products.
- Manage product categories.
- Manage customer comments.
- View customer messages.

## Technologies Used

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- Bootstrap

## Project Structure

```text
shop-system/
├── admin/
├── assets/
│   ├── css/
│   ├── images/
│   └── js/
├── includes/
├── uploads/
│   ├── products/
│   └── gallery/
├── about.php
├── categories.php
├── category.php
├── contact.php
├── index.php
├── product.php
├── shop.php
├── schema.sql
└── README.md
```

## Requirements

- PHP 8.0 or newer
- MySQL or MariaDB
- Apache web server
- WAMP, XAMPP, or another PHP development environment

## Installation

1. Clone or download this repository.
2. Place the project inside your web server directory.
3. Create a MySQL database named `shop_system`.
4. Import `schema.sql` into the database.
5. Configure the database connection in `includes/db.php`.
6. Start Apache and MySQL.
7. Open the application in your browser:

```text
http://localhost/shop-system/
```

## Database Configuration

The database connection is configured in:

`includes/db.php`

Update the database host, username, password, and database name to match your local environment.

**Security:** Do not use development credentials in a production environment.

## Product Images

Product images are stored in:

- `uploads/products/`
- `uploads/gallery/`

Make sure these directories are writable by the web server when uploading images.

## Notes

- This project is configured for local PHP and MySQL development.
- The database schema is provided in `schema.sql`.
- Existing product images are included in the repository.

## License

No license has been specified yet.
