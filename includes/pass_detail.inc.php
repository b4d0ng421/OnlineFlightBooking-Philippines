<?php
session_start();

// A date of birth must be a real date (YYYY-MM-DD), not in the future,
// and not absurdly old. The old check only compared month and day, so it
// rejected valid birthdays and ignored the year completely.
function valid_dob($value) {
    $d = DateTime::createFromFormat('Y-m-d', $value);
    if (!$d || $d->format('Y-m-d') !== $value) {
        return false;
    }
    $today  = new DateTime('today');
    $oldest = new DateTime('-120 years');
    return $d <= $today && $d >= $oldest;
}

if(isset($_POST['pass_but']) && isset($_SESSION['userId'])) {
    require '../helpers/init_conn_db.php';
    require '../helpers/helper.php';   // calc_fare()

    // ---- 1. Read and sanitise what the browser sent ----------------------
    $flight_id = (int)$_POST['flight_id'];
    $type  = (isset($_POST['type']) && $_POST['type'] === 'round') ? 'round' : 'one';
    $class = (isset($_POST['class']) && $_POST['class'] === 'B') ? 'B' : 'E';
    $ret_date = isset($_POST['ret_date']) ? $_POST['ret_date'] : '';

    // All five passenger fields must be arrays of the same length.
    $fields = array('firstname', 'midname', 'lastname', 'mobile', 'date');
    $n = null;
    foreach ($fields as $f) {
        if (!isset($_POST[$f]) || !is_array($_POST[$f])) {
            header('Location: ../pass_form.php?error=sqlerror');
            exit();
        }
        if ($n === null) {
            $n = count($_POST[$f]);
        } else if (count($_POST[$f]) !== $n) {
            header('Location: ../pass_form.php?error=sqlerror');
            exit();
        }
    }
    if ($n < 1 || $n > 10) {
        header('Location: ../pass_form.php?error=sqlerror');
        exit();
    }

    // ---- 2. Validate every passenger -------------------------------------
    for($i=0;$i<$n;$i++) {
        if(!preg_match('/^[0-9]{11}$/', $_POST['mobile'][$i])) {
            header('Location: ../pass_form.php?error=moblen');
            exit();
        }
        if(!valid_dob($_POST['date'][$i])) {
            header('Location: ../pass_form.php?error=invdate');
            exit();
        }
    }

    // ---- 3. Look up the flight and calculate the price HERE --------------
    // The price the browser posted is ignored on purpose: anyone could edit
    // a hidden form field. We recompute it from the database instead.
    $stmt = mysqli_stmt_init($conn);
    if(!mysqli_stmt_prepare($stmt,'SELECT Price, status FROM Flight WHERE flight_id=?')) {
        header('Location: ../pass_form.php?error=sqlerror');
        exit();
    }
    mysqli_stmt_bind_param($stmt,'i',$flight_id);
    mysqli_stmt_execute($stmt);
    $flight = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    // Flight must exist and not have departed / arrived / been delayed.
    if(!$flight || ($flight['status'] !== '' && $flight['status'] !== null)) {
        header('Location: ../index.php');
        exit();
    }
    $price = calc_fare($flight['Price'], $n, $type, $class);

    // ---- 4. Save the passengers ------------------------------------------
    $pass_ids = array();
    $sql = 'INSERT INTO Passenger_profile (user_id,mobile,dob,f_name,
        m_name,l_name,flight_id) VALUES (?,?,?,?,?,?,?)';
    $stmt = mysqli_stmt_init($conn);
    if(!mysqli_stmt_prepare($stmt,$sql)) {
        header('Location: ../pass_form.php?error=sqlerror');
        exit();
    }
    for($i=0;$i<$n;$i++) {
        // mobile is bound as a string ('s'): binding it as an integer
        // dropped the leading zero (09171234567 became 9171234567).
        mysqli_stmt_bind_param($stmt,'isssssi',$_SESSION['userId'],
            $_POST['mobile'][$i],$_POST['date'][$i],$_POST['firstname'][$i],
            $_POST['midname'][$i],$_POST['lastname'][$i],$flight_id);
        if(!mysqli_stmt_execute($stmt)) {
            header('Location: ../pass_form.php?error=sqlerror');
            exit();
        }
        // Ask MySQL what ID it actually assigned instead of guessing.
        $pass_ids[] = mysqli_insert_id($conn);
    }
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    // ---- 5. Hand over to the payment page --------------------------------
    $_SESSION['flight_id'] = $flight_id;
    $_SESSION['class'] = $class;
    $_SESSION['passengers'] = $n;
    $_SESSION['price'] = $price;
    $_SESSION['type'] = $type;
    $_SESSION['ret_date'] = $ret_date;
    $_SESSION['pass_ids'] = $pass_ids;
    $_SESSION['pass_id'] = $pass_ids[0];
    header('Location: ../payment.php');
    exit();

} else {
    header('Location: ../pass_form.php');
    exit();
}
