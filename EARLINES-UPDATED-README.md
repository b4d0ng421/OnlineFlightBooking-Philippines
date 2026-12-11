# Earlines — Consolidated Improvement Build

This package includes read-only flight search (no automatic fake flight creation), safer passenger detail validation, server-calculated fares, transactional simulated checkout, payment records that do not store card data, ticket ownership checks, transactional cancellation with seat inventory restoration, session ID regeneration after login, reusable CSRF helpers, improved connection handling, shared responsive/accessibility CSS, and a refreshed Earlines mark.

## Fresh installation (new database)
1. Back up your current project and database.
2. Extract this folder into `C:\xampp\htdocs\OnlineFlightBooking-PHP`.
3. In phpMyAdmin, create/select database `ofbsphp` and import `DATABASE FILE/ofbsphp.sql`.
4. Configure database settings with environment variables if needed: `EARLINES_DB_HOST`, `EARLINES_DB_USER`, `EARLINES_DB_PASS`, `EARLINES_DB_NAME`. Local XAMPP defaults remain `localhost`, `root`, blank password, `ofbsphp`.
5. Start Apache and MySQL, then visit `http://localhost/OnlineFlightBooking-PHP/`.

## Existing database upgrade
If you are keeping your existing database, back it up first, then run `DATABASE FILE/upgrade-payment-security.sql` once in phpMyAdmin. This migration removes the legacy `card_no` column because the old application stored full card numbers. Do not run it more than once. Do not import the fresh-install SQL over a live database.

## Payment behavior
The checkout is intentionally a **simulated demonstration payment**. It does not process real money and does not collect card number, expiry date, or CVV. A real payment gateway requires a separate provider integration and test-mode credentials; never store raw card details.

## Important testing still required on your computer
- Test passenger registration/login and admin login.
- Test one-way booking and round-trip booking for one and multiple passengers.
- Test two simultaneous attempts for the last seat.
- Test payment rollback by temporarily interrupting the DB during checkout.
- Test cancellation for one leg and round-trip bookings.
- Test mobile layout at phone/tablet widths.
- Verify admin roles, every admin POST action, password reset email delivery, and database backup/restore.

The source was syntax-checked with PHP CLI in the build environment. It was not run against your local XAMPP database, browser, email server, or a live payment provider. Treat this as a strengthened project build, not a production airline reservation/payment platform.
