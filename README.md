# Customer Loyalty Rewards System

A web-based loyalty management platform that allows customers to earn reward points by scanning unique product QR codes and redeem rewards through a manual approval process.

## Features

- Customer registration and secure login
- Unique product code and QR-based verification
- **10 reward points per successfully verified product**
- Customer points wallet and transaction history
- Reward catalogue and redemption requests
- Manual redemption approval by admin
- Admin dashboard and product management
- Fraud detection for invalid and reused codes
- Secure authentication and database transactions

## Technologies Used

- **Frontend:** HTML, CSS, JavaScript
- **Backend:** Core PHP
- **Database:** MySQL
- **Local Server:** XAMPP

## Installation

1. Download or clone this repository.
2. Place the project folder inside `C:\xampp\htdocs\`.
3. Start Apache and MySQL using XAMPP.
4. Open phpMyAdmin and import `database.sql`.
5. Update database credentials in `config/database.php`.
6. Open the following URL:

   `http://localhost/factory-rewards/`

7. Create the admin account using:

   `http://localhost/factory-rewards/create_admin.php`

8. Delete `create_admin.php` after creating the account.

## Admin Login

- **Email:** `admin@factory.com`
- **Password:** `Admin@123`

## Project Structure

```text
factory-rewards/
├── config/
├── database.sql
├── index.php
├── register.php
├── login.php
├── customer.php
├── scan.php
├── verify.php
├── rewards.php
├── redeem.php
├── admin.php
├── style.css
├── ASSUMPTIONS.md
├── TESTING_GUIDE.md
└── VIVA_EXPLANATION.md
```

## Security

- Password hashing
- PDO prepared statements
- CSRF protection
- Unique product verification codes
- Prevention of duplicate code claims
- Fraud activity logging
- Transaction-based point management

## Important Note

This project is developed for academic and demonstration purposes. Production deployment requires additional security measures, HTTPS, and physical product-code validation.

## Author

Developed as an academic project using PHP and MySQL.
