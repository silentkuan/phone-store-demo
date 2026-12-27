# Phone store demo

A student project from 2023: a phone shop in plain PHP and MySQL, with product pages, search, reviews, a contact form and an admin area.

This is a cleaned copy. The database holds made-up products, the pictures are placeholders, and sign-in, queries, uploads and admin forms were made safer than in the original. It is **not connected with Xiaomi**.

## Run it

You need PHP 8 and MySQL or MariaDB (XAMPP works).

1. Create a database called `phone_store` and import `database.sql`.
2. Copy `config.example.php` to `config.local.php` and fill in your database login. This file is never committed.
3. Add yourself as admin: `php create_admin.php yourname`
4. Open `index.php`. The admin area is at `admin/login.php`.

## Good to know

This is a learning project, not a finished shop: there is no payment, no limit on sign-in attempts, and the public forms (reviews, contact, sign-up) have no protection against cross-site requests. Do not run it as a real shop without adding these.
