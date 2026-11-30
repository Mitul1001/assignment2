# Factory Rewards — Setup
## Requirements
XAMPP (Apache, MySQL, PHP 8+), browser. QR camera scanner requires internet for its CDN and localhost/HTTPS camera permissions.
## Install
1. Copy folder to `C:\xampp\htdocs\factory-rewards`.
2. Start Apache and MySQL.
3. Visit phpMyAdmin and import `database.sql`.
4. Check `config/database.php` credentials (default XAMPP root / blank password).
5. Visit `http://localhost/factory-rewards/create_admin.php` once.
6. Admin: `admin@factory.com` / `Admin@123`.
7. DELETE `create_admin.php` immediately.
8. Open `http://localhost/factory-rewards/`.
## Demo
Admin login → add product → generate QR batch → copy raw codes or scan generated QR label → customer register → verify code → wallet gets 10 points → create a reward with cost 10 → customer requests it → admin approves/rejects. Rejection refunds points.
## Security
PDO prepared statements, password_hash, session regeneration, role checks, CSRF, random 128-bit codes, SHA-256 hashes at rest, unique constraints, row locks and transactions, ledger-based balance, fraud logs.
## Limitations and production hardening
A leaked visible QR can be claimed by whoever submits it first; conceal codes under scratch-off labels. Add receipt/retailer verification for proof of sale, HTTPS, OTP, rate limiting, admin MFA, secure cookie settings, backups, CSP, privacy controls and independent security testing. The current project is a local educational prototype.
## Troubleshooting
Database error: start MySQL and check config. Camera fails: allow permission/use localhost or HTTPS; manual entry works. Missing QR scanner script: check internet. PHP errors: inspect XAMPP PHP error log.
