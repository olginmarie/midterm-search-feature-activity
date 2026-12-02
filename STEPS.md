# How I added the USER ENTITY

## STEP 1 — I created the database tables

I created a `users` table for accounts and personal information. I also made `products` the parent table and `orders` the child table, connected through `orders.product_id`. Both business tables have user tracking fields so I can identify who added, updated, or deleted a record.

**Code to show:** `sql/schema.sql` — the `users`, `products`, and `orders` table definitions  
**Screenshot to attach:** the SQL schema open in VS Code, with the users table and the product/order relationship visible

## STEP 2 — I added account registration and login

I made forms to register an account and sign in with a username or email. The application stores a password hash instead of a plain-text password and checks it when the user logs in. I also added a logout action that clears the session.

**Code to show:** `register.php`, `login.php`, and the register/login/logout actions in `core/handleForms.php`  
**Screenshot to attach:** a completed registration flow, the login page, and the logged-in page

## STEP 3 — I protected pages and tracked record changes

I used a session check to protect the product, order, and audit pages. When a signed-in user adds a product or order, the application records that user's ID. On edits it records the updater, while MySQL refreshes the `last_updated` timestamp. Deletion is a soft delete, so the record remains available for the audit page.

**Code to show:** `core/auth.php`, `core/models.php`, and `core/handleForms.php`  
**Screenshot to attach:** the product and order tables with Added By, Last Updated By, and Last Updated columns, plus the deleted-records page

## GitHub repository

Paste the repository URL here: __________________________________________

Make the repository Public or give the instructor access.
