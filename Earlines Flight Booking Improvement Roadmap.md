# Earlines Flight Booking: Improvement Roadmap

A phased plan for improving the Earlines online flight booking system (PHP and MySQL). Work through the phases in order, since each one builds on the one before it.

## Phase 1: Fix what's broken (a few days)

These are the bugs confirmed in the code review. Fix them before adding anything new.

- **Ticket ownership check.** In `ticket.php` and `e_ticket.php`, add `AND user_id = ?` to the ticket lookup so people can only view or cancel their own tickets.
- **Payment table.** Add an auto-increment `payment_id` as the primary key instead of using `card_no`. Check that the INSERT succeeded before creating tickets.
- **Ticket cost.** Store one passenger's share, not the whole booking total.
- **Seat restore on cancel.** Add 1 back to `Seats` or `bus_seats` when a ticket is cancelled.
- **Server-side price.** Recalculate the fare from the `flight` table instead of trusting the hidden form field.
- **Date-of-birth check.** Compare the full date with `DateTime` and require it to be in the past.

## Phase 2: Make booking reliable (about a week)

- **Wrap the booking in a transaction.** Use `mysqli_begin_transaction` around payment, seat update, and ticket creation, and roll back on any failure. This also fixes the half-finished round trip.
- **Check seats before booking.** Use `SELECT ... FOR UPDATE` on the flight row so two people can't take the same seat.
- **Replace the `last_seat` trick.** Check `seat_no` against existing tickets (or use a seats table) so seat assignment doesn't depend on one counter.
- **Fix column types.** `Seats` is a varchar and should be an int. Add proper foreign keys and an index on `flight(source, Destination, departure)`.
- **Stop auto-creating flights on search.** Search results shouldn't write to the database. Show "no flights found" or let admins schedule routes instead.
- **Show real return flights.** Let users pick the return flight instead of grabbing the first match on that date.

## Phase 3: Security (about a week)

- **CSRF tokens** on every POST form (book, pay, cancel, admin forms).
- **Session hardening.** Call `session_regenerate_id(true)` after login and set secure cookie flags.
- **Admin protection.** Put one `require_admin()` check at the top of every `admin/*.php` page.
- **Rate-limit logins** and the password reset request.
- **Payments.** Stop storing card numbers. For a demo, store only the last 4 digits and say clearly that it is simulated. For a real product, use a gateway such as PayMongo.
- **Config out of the code.** Move database and SMTP credentials into a `.env` or config file that isn't committed. The project includes a `.git` folder, so check history for anything sensitive before pushing anywhere public.

## Phase 4: User features (2 to 3 weeks)

- **Seat map** before booking (a user feedback entry already asked for this).
- **Booking reference code** (like `EAR7K2P`) and a "find my booking" page.
- **Email confirmation** with the e-ticket, using the PHPMailer already in the project.
- **PDF e-ticket** download.
- **Flight filters and sorting** (price, time, airline) and a date calendar.
- **Delay and status notifications** by email, since a user asked for push notifications.
- **Profile page** to edit email and password, plus saved passenger details to avoid retyping.
- **Refund rules** on cancellation (for example, full refund more than 24 hours before departure).

## Phase 5: Admin tools (about 2 weeks)

- Edit and delete flights and airlines (currently the admin side mostly adds).
- Revenue by route and by day from the `payment` table, and a passengers-per-flight report.
- Recurring schedules ("every Monday") instead of generating N days at once.
- Export to CSV.
- Roles: separate super-admin from staff.

## Phase 6: Code quality and deployment (ongoing)

- **Move shared logic into functions or classes:** fare calculation, seat assignment, and one database helper. Seat logic is currently copy-pasted twice in `payment.inc.php`.
- **One layout and routing structure,** so pages stop repeating setup code.
- **Tests** for fare and seat logic, which are the easiest to test and the most costly to get wrong.
- **Version the database.** Keep migration files rather than only one `.sql` dump.
- **Deploy** on a small host with HTTPS, and turn `display_errors` off in production.
- Keep using Git, with a branch per phase.

## If time is short

For a school defense or demo, Phases 1 and 2 are enough to make the system solid. Add the seat map, e-ticket PDF, and booking reference from Phase 4, since they look impressive and are quick to build.

## Suggested next step

Start with Phase 1: patch the affected files and add a SQL migration for the `payment` table.
