# Earlines Flight Booking System --- Improvement Roadmap

## Project Goal

Improve the Earlines PHP flight booking system in a structured way.
Prioritize reliable booking, payment handling, security, and usability
before adding extra features or making more visual changes.

## Roadmap Overview

1.  Fix booking and payment problems.
2.  Improve application and account security.
3.  Improve the passenger website experience.
4.  Upgrade the admin dashboard.
5.  Improve visual design and mobile responsiveness.
6.  Test the system and prepare for deployment.

------------------------------------------------------------------------

## Phase 1 --- Fix the Booking System

**Priority: Critical**

Make the existing booking workflow reliable before adding new features.

  -----------------------------------------------------------------------
  Area                                Recommended improvement
  ----------------------------------- -----------------------------------
  Ticket ownership                    Ensure passengers can only view,
                                      print, or cancel their own tickets.

  Payment records                     Assign each payment a unique
                                      reference.

  Seat availability                   Prevent two passengers from booking
                                      the same seat.

  Cancellation                        Restore seat availability when a
                                      valid cancellation is completed.

  Flight prices                       Calculate and verify prices on the
                                      server; do not trust values
                                      submitted by the browser.

  Round-trip booking                  Ensure the return journey is
                                      selected and booked as an actual
                                      flight.

  Booking errors                      Use database transactions so
                                      incomplete bookings can be rolled
                                      back safely.
  -----------------------------------------------------------------------

**Files to review first:** - `includes/payment.inc.php` -
`includes/pass_detail.inc.php` - `ticket.php` - `e_ticket.php` -
`book_flight.php` - `pass_form.php` - `DATABASE FILE/ofbsphp.sql`

> Review the actual source code and database schema before changing
> these files. Preserve existing booking and payment behavior unless a
> change is required and tested.

## Phase 2 --- Security Improvements

**Priority: Critical**

-   Add CSRF protection to state-changing forms.
-   Secure login sessions and regenerate session IDs after login.
-   Check authorization on every admin page and action.
-   Add rate limits or lockout protections for repeated login failures.
-   Validate and sanitize user input on the server.
-   Use prepared SQL statements.
-   Never store full payment-card numbers or security codes.
-   Keep database credentials and secrets out of public source control.
-   Remove exposed credentials from public Git history when necessary.

**Files to review:** - `login.php` - `register.php` -
`helpers/init_conn_db.php` - `includes/login.inc.php` -
`includes/admin/` - `admin/`

For demonstrations, use simulated payments or a properly integrated
payment provider and test credentials. Do not use real card details.

## Phase 3 --- Passenger Website Improvements

**Priority: High**

### 1. Flight search

-   Make departure and destination fields easy to understand.
-   Provide clear date pickers and passenger selectors.
-   Support one-way and round-trip searches.
-   Validate that departure and destination are different.
-   Show useful messages when no flights are available.

### 2. Flight results

-   Allow sorting by cheapest, earliest, and latest.
-   Add filters for airline and travel class where supported.
-   Show flight times, duration, available seats, and total price
    clearly.
-   Make the next action obvious.

### 3. Seat selection

-   Provide an interactive seat map if the database and booking logic
    support seat-level inventory.
-   Clearly distinguish available, selected, and occupied seats.
-   Recheck seat availability on the server before confirming a booking.

### 4. E-ticket

-   Show a unique booking reference.
-   Display passenger, flight, and payment information clearly.
-   Provide a printable or downloadable ticket.
-   Add a QR code only if it can be validated securely by the system.

### 5. Passenger account

-   Add a useful passenger profile.
-   Show booking history.
-   Provide clear cancellation and refund information.
-   Send booking confirmation notifications if email delivery is
    configured.

## Phase 4 --- Admin Dashboard Improvements

**Priority: High**

Make common administrative tasks easier to find and complete.

  -----------------------------------------------------------------------
  Feature                             Recommended improvement
  ----------------------------------- -----------------------------------
  Dashboard                           Show useful booking, passenger,
                                      flight, and revenue summaries.

  Flight management                   Add, edit, and manage flight
                                      status.

  Airline management                  Add, edit, and manage airline
                                      records.

  Passenger management                Search and view passenger records
                                      with appropriate access controls.

  Booking management                  View and manage reservations.

  Reports                             Provide daily and monthly
                                      summaries.

  Export                              Allow authorized staff to export
                                      reports, such as CSV files.

  Admin accounts                      Use appropriate roles and
                                      permissions for administrators and
                                      staff.
  -----------------------------------------------------------------------

**Files to review:** - `admin/index.php` - `admin/flight.php` -
`admin/all_flights.php` - `admin/list_airlines.php` -
`admin/pass_list.php` - `admin/review.php`

## Phase 5 --- Design and Mobile Responsiveness

**Priority: Medium to High**

Keep the Earlines brand consistent across passenger and admin pages.

### Design checklist

-   Use one consistent, readable font family.
-   Maintain strong text/background contrast.
-   Standardize buttons, cards, form fields, icons, and spacing.
-   Use clear labels and helpful validation messages.
-   Remove unnecessary empty space and crowded layouts.
-   Add loading, success, and error states.
-   Keep navigation consistent.
-   Make pages usable on phones, tablets, and desktop screens.
-   Ensure interactive controls have comfortable touch targets.
-   Check keyboard navigation and visible focus states.

### Suggested visual direction

-   Keep the teal and mint identity if it suits the project.
-   Use white and light neutral backgrounds for content.
-   Reserve accent colors for important actions and statuses.
-   Prioritize readability and task completion over decorative effects.

## Phase 6 --- Testing and Deployment

**Priority: Critical before release**

Use this checklist to track testing:

-   [ ] Register a new passenger account.
-   [ ] Log in and log out.
-   [ ] Search for available flights.
-   [ ] Search for a route with no available flights.
-   [ ] Book a one-way flight.
-   [ ] Book a round-trip flight.
-   [ ] Book for multiple passengers, if supported.
-   [ ] Verify that an occupied seat cannot be booked again.
-   [ ] Complete a simulated or test-mode payment.
-   [ ] Generate and download or print an e-ticket.
-   [ ] Verify that a passenger cannot access another passenger's
    ticket.
-   [ ] Cancel a booking and verify seat availability.
-   [ ] Test admin flight management.
-   [ ] Test the website on mobile and desktop.
-   [ ] Test database backup and recovery.

Do not consider a feature complete just because its page loads. Test
successful, failed, repeated, and unauthorized actions.

------------------------------------------------------------------------

## Recommended Implementation Order

    Order Deliverable                                     Priority
  ------- ----------------------------------------------- ----------
        1 Booking and payment fixes                       Critical
        2 Database and inventory improvements             Critical
        3 Security improvements                           Critical
        4 Seat selection and booking reference            High
        5 Passenger dashboard and e-ticket improvements   High
        6 Admin dashboard and reports                     High
        7 Final UI/UX improvements                        Medium
        8 Full testing and deployment preparation         Critical

## Working Rules

1.  Back up the project and database before each major phase.
2.  Inspect the existing PHP files and database schema before editing.
3.  Make changes in small, focused batches.
4.  Preserve existing PHP routes, form field names, sessions, and
    database relationships unless intentionally changing them.
5.  Test each change locally using XAMPP before moving to the next task.
6.  Do not claim a feature is complete until its important scenarios
    have been tested.
7.  Keep credentials and private configuration files out of shared ZIP
    files and public repositories.

## First Recommended Task

Start with **Phase 1: booking, payment, seat availability, and ticket
ownership**. Fix and test the core workflow without changing the current
visual design. Once that foundation is reliable, continue to security
and the passenger/admin experience.
