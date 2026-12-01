# LifeConnect – Advanced Blood Bank Management System

PHP + MySQL project with role-based Admin, Donor and Hospital accounts and responsive dashboards.

## Requirements
- Windows with XAMPP (Apache + MySQL)
- A browser (Brave/Chrome/Edge)
- VS Code (optional, for editing)

## Install
1. Copy the `LifeConnect` folder into `C:\\xampp\\htdocs\\`.
2. Open XAMPP Control Panel. Start **Apache** and **MySQL**.
3. Visit `http://localhost/phpmyadmin`.
4. Choose **Import**, select `database/lifeconnect.sql`, and click **Go**.
5. Open `config/db.php`. Default XAMPP settings are host `localhost`, database `lifeconnect`, user `root`, empty password. Change them if your MySQL password is different.
6. Open `http://localhost/LifeConnect/`.

## Demo admin login
- Email: `admin@lifeconnect.test`
- Password: `Admin@123`

If the demo admin password does not work on your PHP/MySQL setup, create a new admin password hash locally with PHP:
`php -r "echo password_hash('Admin@123', PASSWORD_DEFAULT), PHP_EOL;"`
Then replace the password value for the demo admin row in phpMyAdmin.

## Register
Use the registration page to create Donor and Hospital accounts. Admin is seeded by the SQL file.

## GitHub upload
1. Extract this ZIP.
2. Create a new GitHub repository named `LifeConnect`.
3. In the repository page choose **Add file → Upload files**.
4. Drag the extracted project files/folders into the page and commit.
5. Do not upload real donor personal data, database passwords, or production credentials.

## Notes
This is an educational project starter, not a certified blood-bank or clinical system. Validate donor eligibility, blood compatibility, and inventory workflows with qualified staff before any real-world use. For a public GitHub demo, use synthetic data only.
