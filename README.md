DR WEB Wallet — Digital Wallet & Mini Banking System (Offline MVP)

What this is
An offline digital wallet and mini banking prototype built with PHP, MySQL, HTML, inline CSS, and JavaScript, designed strictly for local development, demonstrations, and portfolio use.
This project simulates a basic fintech system including user registration, authentication, wallet creation, mock deposits, internal transfers, and transaction history.
It follows real-world backend logic and security practices, but does NOT connect to real banking or payment rails.
⚠️ This system is NOT for production use.
Core Features
User registration with fullname, email, phone, and password
Secure login using hashed passwords
Automatic wallet creation on registration (NGN wallet)
Wallet balance tracking
Mock deposit functionality
Internal wallet-to-wallet transfer
Transaction history log
Session-based authentication
Inline CSS for clean, self-contained UI
Prepared SQL statements to prevent SQL injection
Runs entirely on XAMPP (localhost)
Technology Stack
Frontend: HTML, inline CSS, minimal JavaScript
Backend: PHP (procedural)
Database: MySQL
Server: Apache (XAMPP)
Environment: Localhost / Offline only
Setup (exact)
Follow these steps strictly and in order.
1. Install XAMPP
Download and install XAMPP
Open XAMPP Control Panel
Start Apache and MySQL
Ensure both services are running before proceeding.
2. Create Project Folder
Create the project directory:


C:\xampp\htdocs\drweb_wallet\
Copy all project files into this folder:


db.php
helpers.php
register.php
login.php
dashboard.php
deposit.php
transfer.php
history.php
logout.php
drweb_wallet.sql
README.md
3. Create and Import Database
Open your browser and visit:


http://localhost/phpmyadmin
Click New
Create a database named:


drweb_wallet
Click the database name
Click Import
Select the file:


drweb_wallet.sql
Click Go
Confirm the following tables are created:
users
wallets
transactions
4. Configure Database Connection
Open the file:


db.php
Confirm the database credentials:

Php
$mysqli = new mysqli("localhost","root","","drweb_wallet");
If your MySQL credentials are different, update them accordingly.
5. Run the Application
Open your browser and visit:


http://localhost/drweb_wallet/register.php
From there:
Create a new user account, or
Login if already registered
After successful login, you will be redirected to the dashboard.
Application Flow
Registration
User provides fullname, email, phone, and password
System checks for duplicate email or phone
Password is hashed using password_hash()
User account is created
A default NGN wallet with balance 0.00 is automatically created
User is redirected to login page
Login
User logs in with email and password
Password is verified using password_verify()
Session is created
User is redirected to dashboard
Dashboard
Displays wallet balance
Provides navigation to:
Deposit
Transfer
Transaction history
Logout
Deposit (Mock)
Simulates adding money to wallet
No real payment gateway is involved
Balance is updated
Transaction is recorded
Transfer
User can transfer funds to another registered user
System checks sufficient balance
Sender balance is debited
Receiver balance is credited
Transaction is logged
Transaction History
Displays all wallet activities
Includes deposits and transfers
Sorted by date
Security Notes (Must Follow for Production)
This project is NOT production-ready.
For real-world deployment, you must:
Use HTTPS (SSL)
Use strong database credentials
Restrict database user privileges
Add CSRF protection
Validate and sanitize all inputs
Implement rate limiting
Add email verification
Implement KYC and AML compliance
Partner with licensed banks or payment processors
Add audit logs and monitoring
✔ Passwords are never stored in plain text
✔ Prepared statements are used for database queries
Project Limitations
No real money movement
No payment gateway integration
No KYC document upload
No admin dashboard
No email notifications
No multi-currency support
No transaction reversal
These limitations are intentional to keep the MVP simple and focused.
Next Steps You Can Ask Me to Implement
Admin dashboard for user and wallet management
Email verification and OTP login
KYC document upload and approval flow
Multi-currency wallets (USD, BTC, USDT)
Payment gateway integration (Paystack / Flutterwave sandbox)
Wallet funding via API (mock)
Export transaction history to CSV
Printable statements
Improved UI and responsiveness
Quick Testing Checklist
Start XAMPP and confirm Apache and MySQL are running
Import drweb_wallet.sql successfully
Visit:


http://localhost/drweb_wallet/register.php
Register a new user
Login at:


http://localhost/drweb_wallet/login.php
Confirm dashboard loads
Test mock deposit
Create a second user and test transfer
Check transaction history
Logout successfully
Disclaimer
This project is for learning, demonstration, and portfolio purposes only.
Do NOT use this code for real financial transactions.
© 2026 DR WEB INSTITUTE
Built as a professional offline MVP for fintech, crypto, blockchain, and forex concepts.