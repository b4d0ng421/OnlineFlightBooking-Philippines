# Earlines Flight Booking System — Admin UI Update

This package is based on the latest `OnlineFlightBooking-PHP` project ZIP supplied for this update.

## What changed

- Added `assets/css/earlines-admin-final.css` as the final admin design layer.
- Updated the admin sidebar and sign-in branding to use the Earlines SVG logo asset instead of the old paper-plane font icon.
- Applied a consistent ocean-teal, midnight-navy, soft-mint and warm-sand palette across the admin dashboard, tables, forms, status labels, review cards and login screen.
- Improved spacing, card surfaces, table readability, focus states, button sizing and responsive behavior.
- Kept existing PHP page logic, form names, routes, database queries and JavaScript hooks intact.

## Install in XAMPP

1. Stop Apache only if you are replacing the project folder.
2. Make a backup copy of your current `C:\xampp\htdocs\OnlineFlightBooking-PHP` folder.
3. Extract this ZIP. It contains the `OnlineFlightBooking-PHP` project folder.
4. Copy/replace the extracted project folder into `C:\xampp\htdocs\`.
5. Start Apache and MySQL in XAMPP.
6. Open `http://localhost/OnlineFlightBooking-PHP/` and `http://localhost/OnlineFlightBooking-PHP/admin/`.
7. If the browser shows old styling, press `Ctrl + F5` to hard-refresh.

## Database safety

- No database schema or database records were changed in this UI update.
- Do not drop your existing `ofbsphp` database to install this ZIP.
- The current connection settings remain in `helpers/init_conn_db.php` and point to MySQL database `ofbsphp` with the standard local XAMPP `root` account and blank password. Adjust that file only if your local MySQL credentials differ.
- Back up your database before making any future schema changes.

## Package hygiene

The ZIP intentionally excludes the `.git` history, the local `.env` file, and `01 LOGIN DETAILS & PROJECT INFO.txt` because they can contain private credentials or local-only data. These are not required by the current PHP database connection file. Keep your private copies stored securely outside the web root.

## Validation performed

- Ran PHP syntax checks across the project's PHP files; no syntax errors were reported.
- Confirmed the new admin stylesheet is linked from `admin/header.php` after the previous admin styles.
- Confirmed both admin brand locations use the existing `assets/images/earlines-logo-icon.svg` asset.

A live browser/database end-to-end test was not possible in this packaging step. Please test login, add/edit flight, passenger list, status updates, reviews and logout in your local XAMPP environment.
