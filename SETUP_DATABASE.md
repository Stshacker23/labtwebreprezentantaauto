# AutoElite — XAMPP Database Setup Guide

## What was added

| File | Purpose |
|------|---------|
| `php/database.sql` | Run once to create the MySQL database & tables |
| `php/config.php`   | Database connection settings |
| `php/save_order.php` | Receives orders from the website and saves them |
| `admin/index.php`  | Admin panel to view and manage all orders |
| `js/cart.js`       | Updated — now sends orders to MySQL instead of EmailJS |

---

## Step 1 — Copy the site into XAMPP

Copy the entire `autosite/` folder into your XAMPP `htdocs` directory:

```
C:\xampp\htdocs\autosite\
```

---

## Step 2 — Create the database

1. Open your browser and go to: **http://localhost/phpmyadmin**
2. Click **"New"** in the left sidebar
3. In the top menu bar, click **SQL**
4. Open the file `php/database.sql` in Notepad, copy everything, paste it into the SQL box, then click **Go**

That's it — the `autoelite` database and all tables are created automatically.

---

## Step 3 — Check the config (optional)

Open `php/config.php`. The defaults work for a standard XAMPP install:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');        // empty = XAMPP default
define('DB_NAME', 'autoelite');
```

If you set a MySQL password, add it to `DB_PASS`.

---

## Step 4 — Open the website

Go to: **http://localhost/autosite/index.html**

Add some cars to the cart, fill in your name and phone, and click **Finalizează comanda**. The order will be saved to the database instantly.

---

## Step 5 — Admin panel

Go to: **http://localhost/autosite/admin/**

| Field | Value |
|-------|-------|
| Username | `admin` |
| Password | `autoelite2025` |

> ⚠️ **Change the password after first login!** See below.

In the admin panel you can:
- See all orders with client details and products
- Search by name, phone, or order code
- Filter by status (Nouă / În procesare / Confirmată / Anulată)
- Update order status with one click
- See total revenue at a glance

---

## Changing the admin password

Run this in phpMyAdmin → SQL tab:

```sql
USE autoelite;
UPDATE admin_users
SET password = '$2y$12$YOUR_NEW_HASH'
WHERE username = 'admin';
```

Generate a bcrypt hash at: https://bcrypt-generator.com (cost factor 12)

Or add a second admin via PHP:
```php
echo password_hash('your_new_password', PASSWORD_BCRYPT);
```

---

## Database structure

### `orders` table
| Column | Type | Description |
|--------|------|-------------|
| id | INT | Auto-increment primary key |
| order_code | VARCHAR | Unique code e.g. `AE-20250504-0042` |
| client_name | VARCHAR | Customer's full name |
| client_phone | VARCHAR | Phone number |
| client_email | VARCHAR | Email (optional) |
| total_price | DECIMAL | Order total in EUR |
| status | ENUM | noua / in_procesare / confirmata / anulata |
| created_at | DATETIME | When the order was placed |

### `order_items` table
| Column | Type | Description |
|--------|------|-------------|
| id | INT | Auto-increment primary key |
| order_id | INT | Foreign key → orders.id |
| item_name | VARCHAR | Product or service name |
| item_price | DECIMAL | Price in EUR |
