<?php
// ===== CUSTOMER HEADER  ->  save as: sub-views/header.php =====
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('el_nav_active')) {
    function el_nav_active($file) {
        return basename($_SERVER['PHP_SELF']) === $file ? ' active' : '';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="theme-color" content="#07594F">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/earlines-site.css?v=11">
    <link rel="stylesheet" href="assets/css/earlines-home.css?v=1">
    <link rel="stylesheet" href="assets/css/earlines-booking.css?v=1">
    <link rel="stylesheet" href="assets/css/earlines-redesign.css?v=1">
    <title>Earlines &mdash; Book Flights Across the Philippines</title>
    <link rel="icon" type="image/svg+xml" href="assets/images/earlines-logo.svg">
</head>
<body>
<nav class="el-navbar navbar navbar-expand-lg navbar-light">
    <div class="el-container d-flex align-items-center justify-content-between w-100">
        <a class="navbar-brand" href="index.php">
            <span class="el-brand-mark"><img src="assets/images/earlines-logo.svg" alt="Earlines logo"></span>
            <span class="el-brand-word">Ear<b>lines</b></span>
        </a>

        <button class="navbar-toggler" type="button" data-toggle="collapse"
            data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mr-auto ml-lg-4">
                <li class="nav-item<?php echo el_nav_active('index.php'); ?>">
                    <a class="nav-link" href="index.php"><h5>Flights</h5></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php#destinations"><h5>Destinations</h5></a>
                </li>
                <?php if (isset($_SESSION['userId'])) { ?>
                <li class="nav-item<?php echo el_nav_active('my_flights.php'); ?>">
                    <a class="nav-link" href="my_flights.php"><h5>My Flights</h5></a>
                </li>
                <li class="nav-item<?php echo el_nav_active('ticket.php'); ?>">
                    <a class="nav-link" href="ticket.php"><h5>Tickets</h5></a>
                </li>
                <?php } ?>
                <li class="nav-item<?php echo el_nav_active('feedback.php'); ?>">
                    <a class="nav-link" href="feedback.php"><h5>Feedback</h5></a>
                </li>
                <li class="nav-item<?php echo el_nav_active('about.php'); ?>">
                    <a class="nav-link" href="about.php"><h5>About</h5></a>
                </li>
            </ul>

            <?php if (isset($_SESSION['userId'])) { ?>
            <div class="el-nav-actions">
                <div class="el-nav-user">
                    <span class="el-avatar"><?php echo htmlspecialchars(mb_substr($_SESSION['userUid'], 0, 1)); ?></span>
                    <span class="el-uname"><?php echo htmlspecialchars($_SESSION['userUid']); ?></span>
                </div>
                <form action="includes/logout.inc.php" class="logout_form m-0 p-0" method="POST">
                    <button class="el-btn-ghost" type="submit"><i class="fa fa-sign-out mr-1"></i> Logout</button>
                </form>
            </div>
            <?php } else { ?>
            <div class="el-nav-actions">
                <div class="dropdown">
                    <button class="btn-login dropdown-toggle" type="button" id="dropdownMenuButton"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Log in
                    </button>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                        <a class="dropdown-item" href="login.php"><i class="fa fa-user mr-2"></i>Passenger</a>
                        <a class="dropdown-item" href="admin/login.php"><i class="fa fa-lock mr-2"></i>Administrator</a>
                    </div>
                </div>
                <a class="el-btn-solid" href="register.php">Sign up</a>
            </div>
            <?php } ?>
        </div>
    </div>
</nav>