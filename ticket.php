<?php include_once 'helpers/helper.php'; ?>
<?php subview('header.php'); ?>

<div class="el-page">
  <div class="el-container" style="max-width:900px;">
  <?php if (isset($_SESSION['userId'])) {
    require 'helpers/init_conn_db.php';

    if (isset($_POST['cancel_but'])) {
        $ticket_id = (int) $_POST['ticket_id'];

        // 1. Find the passenger for this ticket -- ONLY if the ticket belongs
        //    to the logged-in user (stops people cancelling other users' tickets).
        $stmt = mysqli_stmt_init($conn);
        $sql = 'SELECT passenger_id FROM Ticket WHERE ticket_id=? AND user_id=?';
        if (!mysqli_stmt_prepare($stmt, $sql)) {
            header('Location: ticket.php?error=sqlerror');
            exit();
        }
        mysqli_stmt_bind_param($stmt, 'ii', $ticket_id, $_SESSION['userId']);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            $passenger_id = (int) $row['passenger_id'];

            // 2. Deleting the passenger also deletes ALL of that passenger's
            //    tickets (ON DELETE CASCADE) -- a round trip has two. So collect
            //    them all first, then give every seat back.
            $to_free = array();
            $stmt_all = mysqli_stmt_init($conn);
            $sql_all = 'SELECT flight_id, class FROM Ticket WHERE passenger_id=? AND user_id=?';
            if (!mysqli_stmt_prepare($stmt_all, $sql_all)) {
                header('Location: ticket.php?error=sqlerror');
                exit();
            }
            mysqli_stmt_bind_param($stmt_all, 'ii', $passenger_id, $_SESSION['userId']);
            mysqli_stmt_execute($stmt_all);
            $res_all = mysqli_stmt_get_result($stmt_all);
            while ($t = mysqli_fetch_assoc($res_all)) {
                $to_free[] = $t;
            }

            // 3. Do the seat refund + delete as one unit: all or nothing.
            mysqli_begin_transaction($conn);
            $ok = true;

            foreach ($to_free as $t) {
                if ($t['class'] === 'B') {
                    $sql_seat = 'UPDATE Flight SET bus_seats = bus_seats + 1 WHERE flight_id=?';
                } else {
                    $sql_seat = 'UPDATE Flight SET Seats = Seats + 1 WHERE flight_id=?';
                }
                $stmt_seat = mysqli_stmt_init($conn);
                if (!mysqli_stmt_prepare($stmt_seat, $sql_seat)) { $ok = false; break; }
                mysqli_stmt_bind_param($stmt_seat, 'i', $t['flight_id']);
                if (!mysqli_stmt_execute($stmt_seat)) { $ok = false; break; }
            }

            if ($ok) {
                $stmt_pas = mysqli_stmt_init($conn);
                $sql_pas = 'DELETE FROM Passenger_profile WHERE passenger_id=? AND user_id=?';
                if (!mysqli_stmt_prepare($stmt_pas, $sql_pas)) {
                    $ok = false;
                } else {
                    mysqli_stmt_bind_param($stmt_pas, 'ii', $passenger_id, $_SESSION['userId']);
                    if (!mysqli_stmt_execute($stmt_pas)) { $ok = false; }
                }
            }

            if ($ok) {
                mysqli_commit($conn);
            } else {
                mysqli_rollback($conn);
                header('Location: ticket.php?error=sqlerror');
                exit();
            }
        }
    }
    ?>
    <div class="el-page-title">E-Tickets</div>
    <p class="el-page-sub">Every ticket booked under your account.</p>

    <?php
    $has_rows = false;
    $stmt = mysqli_stmt_init($conn);
    $sql = 'SELECT * FROM Ticket WHERE user_id=?';
    $stmt = mysqli_stmt_init($conn);
    if (!mysqli_stmt_prepare($stmt, $sql)) {
        header('Location: ticket.php?error=sqlerror');
        exit();
    } else {
        mysqli_stmt_bind_param($stmt, 'i', $_SESSION['userId']);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $sql_p = 'SELECT * FROM Passenger_profile WHERE passenger_id=?';
            $stmt_p = mysqli_stmt_init($conn);
            if (!mysqli_stmt_prepare($stmt_p, $sql_p)) {
                header('Location: ticket.php?error=sqlerror');
                exit();
            } else {
                mysqli_stmt_bind_param($stmt_p, 'i', $row['passenger_id']);
                mysqli_stmt_execute($stmt_p);
                $result_p = mysqli_stmt_get_result($stmt_p);
                if ($row_p = mysqli_fetch_assoc($result_p)) {
                    $sql_f = 'SELECT * FROM Flight WHERE flight_id=?';
                    $stmt_f = mysqli_stmt_init($conn);
                    if (!mysqli_stmt_prepare($stmt_f, $sql_f)) {
                        header('Location: ticket.php?error=sqlerror');
                        exit();
                    } else {
                        mysqli_stmt_bind_param($stmt_f, 'i', $row['flight_id']);
                        mysqli_stmt_execute($stmt_f);
                        $result_f = mysqli_stmt_get_result($stmt_f);
                        if ($row_f = mysqli_fetch_assoc($result_f)) {
                            $has_rows = true;
                            $date_time_dep = $row_f['departure'];
                            $date_dep = substr($date_time_dep, 0, 10);
                            $time_dep = substr($date_time_dep, 10, 6);
                            $board_time = date('H:i', strtotime($date_time_dep . ' -30 minutes'));
                            $date_time_arr = $row_f['arrivale'];
                            $date_arr = substr($date_time_arr, 0, 10);
                            $time_arr = substr($date_time_arr, 10, 6);
                            $class_txt = $row['class'] === 'E' ? 'ECONOMY' : 'BUSINESS';
                            echo '
                            <div class="el-boardingpass">
                                <div class="el-bp-main">
                                    <div class="el-bp-head">
                                        <span class="el-bp-brand"><i class="fa fa-paper-plane mr-1"></i> Earlines</span>
                                        <span class="el-bp-class">' . $class_txt . ' CLASS</span>
                                    </div>
                                    <hr class="el-bp-divider">
                                    <div class="el-bp-row">
                                        <div class="el-bp-col">
                                            <div class="el-bp-label">Airline</div>
                                            <div class="el-bp-value">' . htmlspecialchars($row_f['airline']) . '</div>
                                        </div>
                                        <div class="el-bp-col">
                                            <div class="el-bp-label">From</div>
                                            <div class="el-bp-value">' . htmlspecialchars($row_f['source']) . '</div>
                                        </div>
                                        <div class="el-bp-col">
                                            <div class="el-bp-label">To</div>
                                            <div class="el-bp-value">' . htmlspecialchars($row_f['Destination']) . '</div>
                                        </div>
                                    </div>
                                    <div class="el-bp-row">
                                        <div class="el-bp-col" style="flex:2;">
                                            <div class="el-bp-label">Passenger</div>
                                            <div class="el-bp-value" style="text-transform:uppercase;">' . htmlspecialchars($row_p['f_name'] . ' ' . $row_p['m_name'] . ' ' . $row_p['l_name']) . '</div>
                                        </div>
                                        <div class="el-bp-col">
                                            <div class="el-bp-label">Board Time</div>
                                            <div class="el-bp-value">' . $board_time . '</div>
                                        </div>
                                    </div>
                                    <div class="el-bp-row mb-0">
                                        <div class="el-bp-col">
                                            <div class="el-bp-label">Departure</div>
                                            <div class="el-bp-value">' . $date_dep . '</div>
                                            <div class="el-bp-value-lg">' . $time_dep . '</div>
                                        </div>
                                        <div class="el-bp-col">
                                            <div class="el-bp-label">Arrival</div>
                                            <div class="el-bp-value">' . $date_arr . '</div>
                                            <div class="el-bp-value-lg">' . $time_arr . '</div>
                                        </div>
                                        <div class="el-bp-col">
                                            <div class="el-bp-label">Gate</div>
                                            <div class="el-bp-value-lg">A22</div>
                                        </div>
                                        <div class="el-bp-col">
                                            <div class="el-bp-label">Seat</div>
                                            <div class="el-bp-value-lg">' . htmlspecialchars($row['seat_no']) . '</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="el-bp-stub">
                                    <i class="fa fa-paper-plane fa-2x mb-2"></i>
                                    <p class="mb-0" style="font-size:13px;color:rgba(255,255,255,0.75);">Thank you for choosing Earlines. Please be at the gate at boarding time.</p>
                                    <div class="dropdown mt-3">
                                        <button class="btn btn-sm" style="background:rgba(255,255,255,0.12);color:#fff;border:1px solid rgba(255,255,255,0.3);border-radius:8px;" type="button" id="dd' . $row['ticket_id'] . '" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Actions <i class="fa fa-caret-down ml-1"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right p-2" aria-labelledby="dd' . $row['ticket_id'] . '">
                                            <form action="e_ticket.php" target="_blank" method="post" class="p-1">
                                                <input type="hidden" name="ticket_id" value="' . $row['ticket_id'] . '">
                                                <button class="el-btn el-btn-outline el-btn-block" name="print_but" type="submit">
                                                    <i class="fa fa-print"></i> Print Ticket
                                                </button>
                                            </form>
                                            <form action="ticket.php" method="post" class="p-1 confirm-delete" data-confirm="Cancel this ticket? This cannot be undone.">
                                                <input type="hidden" name="ticket_id" value="' . $row['ticket_id'] . '">
                                                <button class="el-btn el-btn-danger el-btn-block" name="cancel_but" type="submit">
                                                    <i class="fa fa-trash"></i> Cancel Ticket
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            ';
                        }
                    }
                }
            }
        }
    }
    if (!$has_rows) {
        echo '<div class="el-card text-center"><p class="mb-2" style="color:var(--slate);">No e-tickets yet.</p><a href="index.php" class="el-link">Search flights</a></div>';
    }
    ?>
  <?php } ?>
  </div>
</div>

<?php subview('footer.php'); ?>