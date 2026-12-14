# CareerConnect

CareerConnect is a database-driven job recruitment portal built with HTML, CSS, JavaScript, jQuery, PHP, MySQLi, and MySQL.

## Local setup with XAMPP

1. Install XAMPP and start Apache and MySQL.
2. Copy the `CareerConnect` folder into `C:\xampp\htdocs\`.
3. Open `http://localhost/phpmyadmin`.
4. Import `CareerConnect/database/career_connect.sql`.
5. If MySQL credentials differ from `root` with no password, update `CareerConnect/config/database.php`.
6. Open `http://localhost/CareerConnect/index.php`.
7. Create one job seeker account and one employer account through the registration page.

## MySQL access

The default database configuration is:

- Host: `127.0.0.1`
- Port: `3307` in the included local config. Change `DB_PORT` in `config/database.php` to `3306` if your MySQL server uses the standard XAMPP port.
- Database: `career_connect`
- User: `root`
- Password: empty

## VS Code

Open `C:\xampp\htdocs\CareerConnect` in VS Code. Run PHP files only through the Apache server; opening them directly from VS Code will not execute PHP.

## Optional demo data

To add sample employer and job seeker accounts, a company, three job listings, and example saved/application records, import `database/demo_seed.sql` into the `career_connect` database.

Both demo accounts use the password `DemoCareerConnect!2026`:

- Employer: `employer@northstar-demo.test`
- Job seeker: `seeker@careerconnect-demo.test`

These are clearly labeled demonstration records using reserved `.test` email domains. The seed can be imported again without duplicating its demo jobs or application.

## Security and storage

- Passwords use `password_hash()` and `password_verify()`.
- Database writes use MySQLi prepared statements.
- Employer and job seeker pages enforce session role checks.
- Resume uploads are restricted to PDF files up to 2 MB.
- CSRF tokens protect state-changing forms.
