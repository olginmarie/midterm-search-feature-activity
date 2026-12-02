# Euxcos Lipstick Shop

Euxcos Lipstick Shop is a PHP and MySQL application for managing lipstick inventory and customer orders.

## Features

- User registration, login, and logout with hashed passwords.
- Product catalog with name, shade, finish, price, stock, and description.
- Customer orders linked to a lipstick product.
- Search active products and orders by ID or their descriptive/customer details.
- Create, view, edit, and soft-delete products and orders.
- User and timestamp tracking for record creation, updates, and deletion, including visible audit IDs.
- Deleted-record audit pages for products and orders.
- Login protection and CSRF validation for forms that change data.

## Run with XAMPP

1. Copy `Rubio_Midterm_Exam` into the XAMPP `htdocs` folder. A standard path is `C:\xampp\htdocs\Rubio_Midterm_Exam`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, choose **Import**, select `sql/schema.sql`, and run the import. The SQL script creates the `euxcos_lipstick_shop` database and its tables, including `date_added` on products and orders.
4. The default database connection is host `127.0.0.1`, database `euxcos_lipstick_shop`, user `root`, and an empty password. Configure `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in the PHP environment if your local MySQL credentials differ.
5. Open **http://localhost/Rubio_Midterm_Exam/login.php** and register a user account.

For an existing database, select `euxcos_lipstick_shop` in phpMyAdmin, choose **Import**, select `sql/migration_add_date_added.sql`, and run it. The migration uses MariaDB's `ADD COLUMN IF NOT EXISTS`, so it is safe to run when either column is already present. Existing rows receive the column's default timestamp when the column is added. Do not re-import the fresh-install schema into a database with records you need to keep.

## Tables and relationship

- `users` stores login credentials and user profile details. Passwords are stored as hashes.
- `products` stores lipstick products, shades, finishes, prices, stock, and audit fields.
- `orders` stores customer orders and references one product through `product_id`. One product can have many orders.

Both `products` and `orders` have `date_added TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP`, `last_updated`, and nullable user foreign keys for `added_by`, `last_updated_by`, and `deleted_by`. Product and order tables display the insertion timestamp, last update timestamp (including seconds), and updater username with their numeric user ID. Editing refreshes `last_updated` and assigns the current user even when no business field changed. A `deleted_at` value marks a soft-deleted record; active lists and search results exclude these records. Deleting a product soft-deletes its active orders in the same transaction.

The Products and Orders pages have GET search forms. Product searches match an exact numeric ID or product name, shade, finish, and description; order searches match an exact numeric ID or customer name/email, status, product name, and shade. Search terms are parameterized and wildcard characters are treated literally. Edit links retain the search query after a successful update.

## Project layout

```text
core/       PDO connection, authentication, queries, form handling, shared header
docs/       Activity steps, screenshot checklist, and demo script
sql/        MySQL schema and existing-database migration
*.php       Registration, login, products, orders, edit/delete, and audit pages
styles.css  Responsive shop interface
```

## GitHub

Create an empty GitHub repository first. Add the project files from this folder to the repository, then use the repository's instructions to commit and push. Paste the repository URL into the final section of `docs/SCREENSHOT_CHECKLIST.md` and make the repository Public or give your instructor access.
