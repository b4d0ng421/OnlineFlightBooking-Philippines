EARLINES BATCH 2 - PASSENGER BOOKING EXPERIENCE UPDATE

WHAT CHANGED
- Added assets/css/earlines-booking.css.
- Added its stylesheet link in sub-views/header.php.
- Improved flight search result cards and the search summary bar.
- Refined booking progress, passenger detail forms, payment form presentation, login, registration, flight status tracking, and e-ticket presentation.

FUNCTIONALITY PRESERVED
- No PHP booking handlers, SQL queries, database schema, session logic, payment handler, or form field names were changed.
- Existing page templates and JavaScript behavior remain in place.
- This is a visual/design update only. It does not add a payment gateway or change payment processing.

INSTALLATION
1. Make a backup of your current OnlineFlightBooking-PHP folder.
2. Extract this ZIP.
3. Copy the included OnlineFlightBooking-PHP folder into C:\xampp\htdocs\ and allow it to replace the existing project files, or copy the changed files into your existing project.
4. Confirm assets/css/earlines-booking.css exists in the project.
5. Start Apache and MySQL in XAMPP.
6. Open http://localhost/OnlineFlightBooking-PHP/ and hard-refresh with Ctrl+Shift+R.
7. Test flight search, login, registration, passenger details, payment page display, My Flights, and Tickets.

IMPORTANT
The payment page is a UI form in the existing project. This update does not make card payments live or connect a payment processor. Use test data only unless your project has a separately configured payment provider.
