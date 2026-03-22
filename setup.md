# Fitness Academy Setup Instructions

## Requirements
- PHP 8.x
- MySQL (via XAMPP/WAMP or Hostinger)

## Local Installation (XAMPP)
1. Drop the `/gym` folder into your `c:\xampp\htdocs\` directory.
2. Open XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open your browser and navigate to `http://localhost/phpmyadmin/`.
4. Click "New" on the left sidebar to create a new database. Name it `gym_db`.
5. Select the `gym_db` database, click the **Import** tab at the top.
6. Choose the `database.sql` file located in `c:\xampp\htdocs\gym\database.sql`.
7. Click **Import** (Go) at the bottom.
8. Visit the app in your browser at `http://localhost/gym/`.

## Hosting Installation (e.g. Hostinger / cPanel)
1. Use File Manager to upload the contents of the `/gym` folder into your `public_html/` folder.
2. Go to **MySQL Databases** on your hosting dashboard and create a new database, username, and password.
3. Open `app/config/database.php` and update the `$host`, `$db_name`, `$username`, and `$password` fields to match your newly created hosting credentials.
4. Go to **phpMyAdmin** in your hosting dashboard, select your database, and import the `database.sql` file.
5. Visit your domain!

## Default Test Accounts
All test accounts share the same password: `password123`

- Admin: `admin@fit.test`
- Trainer: `marcus@fit.test`
- User: `james@fit.test`
