# Screenshot Checklist

Take full-desktop screenshots. Keep the browser address bar, Windows taskbar, and clock visible, and make sure the relevant labels and data can be read. Do not expose real passwords.

## Additional project evidence

- [ ] Show the `users` table and the `products` to `orders` foreign-key relationship in `sql/schema.sql`.
- [ ] Capture the empty registration form and a filled registration form before submission.
- [ ] Show the login page with the registration-complete notice, then the empty login form.
- [ ] Show the successful login and product page. Bonus: log out, request `index.php`, and show the redirect to login.
- [ ] Show the empty Add a Lipstick form and fill in a sample product before submitting.
- [ ] Show the empty Add an Order form and product selector, then fill a sample order before submitting.
- [ ] Show product delete confirmation, then the active products and deleted product in the audit page.
- [ ] Show order delete confirmation, then the active orders and deleted order in the audit page.
- [ ] Capture the logout confirmation prompt and the login page after confirming logout.

## Required activity evidence — Products (parent entity)

- [ ] **A. Date added:** In phpMyAdmin, show a newly inserted `products` row with `date_added` populated.
- [ ] **B. Search:** Show a product search query and its filtered results.
- [ ] **C. Update:** Show the edit form before saving, then the successful update notice after saving.
- [ ] **D. Audit:** Show the updated product in the UI and in phpMyAdmin with the refreshed `last_updated` (including seconds) and `last_updated_by` integer ID.

## Required activity evidence — Orders (child entity)

- [ ] **A. Date added:** In phpMyAdmin, show a newly inserted `orders` row with `date_added` populated.
- [ ] **B. Search:** Show an order search query and its filtered results.
- [ ] **C. Update:** Show the edit form before saving, then the successful update notice after saving.
- [ ] **D. Audit:** Show the updated order in the UI and in phpMyAdmin with the refreshed `last_updated` (including seconds) and `last_updated_by` integer ID.

## GitHub link

- [ ] Paste the public GitHub repository URL here: __________________________________________

Use at least two accounts if possible so screenshots demonstrate different users in the audit columns.
