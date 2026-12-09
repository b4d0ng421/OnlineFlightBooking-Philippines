<?php include_once 'helpers/helper.php'; ?>
<?php
/* ---------- validate BEFORE any HTML is sent so the redirects always work ---------- */
if (!isset($_POST['search_but'])) {
    header('Location: index.php');
    exit();
}
$dep_date = isset($_POST['dep_date']) ? $_POST['dep_date'] : '';
$ret_date = isset($_POST['ret_date']) ? $_POST['ret_date'] : '';
$dep_city = isset($_POST['dep_city']) ? $_POST['dep_city'] : '0';
$arr_city = isset($_POST['arr_city']) ? $_POST['arr_city'] : '0';
$type = isset($_POST['type']) ? $_POST['type'] : 'round';
$f_class = isset($_POST['f_class']) ? $_POST['f_class'] : 'E';
$passengers = isset($_POST['passengers']) ? $_POST['passengers'] : 1;

if ($dep_city === '0') {
    header('Location: index.php?error=seldep');
    exit();
}
if ($arr_city === '0') {
    header('Location: index.php?error=selarr');
    exit();
}
if ($dep_city === $arr_city) {
    header('Location: index.php?error=sameval');
    exit();
}

subview('header.php');
require 'helpers/init_conn_db.php';

/* ---------- helpers ---------- */
function el_duration($mins) {
    $h = (int) floor($mins / 60);
    $m = $mins % 60;
    if ($h > 0 && $m > 0) {
        return $h . 'h ' . str_pad((string) $m, 2, '0', STR_PAD_LEFT) . 'm';
    }
    return $h > 0 ? $h . 'h' : $m . 'm';
}

function el_flight_price($row, $passengers, $type, $f_class) {
    $price = (int) $row['Price'] * (int) $passengers;
    if ($type === 'round') {
        $price = $price * 2;
    }
    if ($f_class == 'B') {
        $price += 0.5 * $price;
    }
    return $price;
}

function displayFlightCard($row, $passengers, $type, $f_class, $ret_date, $is_best) {
    $price = el_flight_price($row, $passengers, $type, $f_class);
    $price_txt = number_format($price, $price == floor($price) ? 0 : 2);

    if ($row['status'] === '') {
        $status = 'Not yet Departed';
        $pill = 'el-status-scheduled';
    } else if ($row['status'] === 'dep') {
        $status = 'Departed';
        $pill = 'el-status-dep';
    } else if ($row['status'] === 'issue') {
        $status = 'Delayed';
        $pill = 'el-status-issue';
    } else {
        $status = 'Arrived';
        $pill = 'el-status-arr';
    }

    $dep_ts = strtotime($row['departure']);
    $arr_ts = strtotime($row['arrivale']);
    $mins = ($dep_ts && $arr_ts) ? max(0, (int) round(($arr_ts - $dep_ts) / 60)) : 0;
    $pax = (int) $passengers;
    $logo = mb_strtoupper(mb_substr($row['airline'], 0, 1));
    $cabin = $f_class === 'B' ? 'Business cabin' : 'Economy cabin';
    ?>
    <article class="el-flight-card reveal"
        data-price="<?php echo $price; ?>"
        data-dep="<?php echo (int) $dep_ts; ?>"
        data-dur="<?php echo $mins; ?>"
        data-hour="<?php echo $dep_ts ? (int) date('G', $dep_ts) : 0; ?>"
        data-airline="<?php echo htmlspecialchars($row['airline'], ENT_QUOTES); ?>">
        <div class="el-fc-main">
            <div class="el-fc-airline">
                <span class="el-fc-logo"><?php echo htmlspecialchars($logo); ?></span>
                <div>
                    <b><?php echo htmlspecialchars($row['airline']); ?></b>
                    <small><?php echo $cabin; ?></small>
                </div>
                <div class="el-fc-tags">
                    <?php if ($is_best) { ?><span class="el-tag good"><i class="fa fa-tag"></i> Best price</span><?php } ?>
                    <span class="el-tag">Non-stop</span>
                    <span class="el-status-pill <?php echo $pill; ?>"><?php echo $status; ?></span>
                </div>
            </div>

            <div class="el-fc-route">
                <div class="el-fc-point">
                    <strong><?php echo $dep_ts ? date('g:i A', $dep_ts) : htmlspecialchars($row['departure']); ?></strong>
                    <span><?php echo htmlspecialchars($row['source']); ?></span>
                    <small><?php echo $dep_ts ? date('D, M j', $dep_ts) : ''; ?></small>
                </div>
                <div class="el-fc-path">
                    <?php echo el_duration($mins); ?>
                    <div class="el-fc-line"><i class="fa fa-plane"></i></div>
                    Direct
                </div>
                <div class="el-fc-point right">
                    <strong><?php echo $arr_ts ? date('g:i A', $arr_ts) : htmlspecialchars($row['arrivale']); ?></strong>
                    <span><?php echo htmlspecialchars($row['Destination']); ?></span>
                    <small><?php echo $arr_ts ? date('D, M j', $arr_ts) : ''; ?></small>
                </div>
            </div>
        </div>

        <div class="el-fc-side">
            <div class="el-fc-price">
                <small>Total for <?php echo $pax; ?> traveller<?php echo $pax === 1 ? '' : 's'; ?><?php echo $type === 'round' ? ' &middot; round trip' : ''; ?></small>
                <strong>&#8369;<?php echo $price_txt; ?></strong>
            </div>
            <?php if (isset($_SESSION['userId'])) {
                if ($row['status'] === '') { ?>
                    <form action="pass_form.php" method="post" class="mt-1">
                        <input name="flight_id" type="hidden" value="<?php echo $row['flight_id']; ?>">
                        <input name="type" type="hidden" value="<?php echo htmlspecialchars($type); ?>">
                        <input name="passengers" type="hidden" value="<?php echo htmlspecialchars($passengers); ?>">
                        <input name="price" type="hidden" value="<?php echo $price; ?>">
                        <input name="ret_date" type="hidden" value="<?php echo htmlspecialchars($ret_date); ?>">
                        <input name="class" type="hidden" value="<?php echo htmlspecialchars($f_class); ?>">
                        <button name="book_but" type="submit" class="el-btn el-btn-cta el-btn-block">
                            Select <i class="fa fa-arrow-right"></i>
                        </button>
                    </form>
                <?php } else { ?>
                    <p class="el-fc-na">Not available</p>
                <?php }
            } else { ?>
                <a href="login.php" class="el-btn el-btn-outline el-btn-block"><i class="fa fa-lock"></i> Log in to book</a>
            <?php } ?>
        </div>
    </article>
    <?php
}

/* ---------- Step 1: look for scheduled flights on or after the requested date ---------- */
$flights = [];
$auto_generated = false;

$sql = 'SELECT * FROM Flight WHERE source=? AND Destination =? AND DATE(departure) >= ? ORDER BY departure ASC, Price ASC';
$stmt = mysqli_stmt_init($conn);
mysqli_stmt_prepare($stmt, $sql);
mysqli_stmt_bind_param($stmt, 'sss', $dep_city, $arr_city, $dep_date);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $flights[] = $row;
    }
} else {
    // Step 2: Auto-Generate Mode - create a dynamic realistic flight
    $default_admin = 1;

    $air_sql = "SELECT * FROM Airline ORDER BY RAND() LIMIT 1";
    $air_stmt = mysqli_stmt_init($conn);
    mysqli_stmt_prepare($air_stmt, $air_sql);
    mysqli_stmt_execute($air_stmt);
    $air_result = mysqli_stmt_get_result($air_stmt);

    if ($air_row = mysqli_fetch_assoc($air_result)) {
        $default_airline = $air_row['name'];
        $default_seats = $air_row['seats'];
    } else {
        $default_airline = 'Earlines';
        $default_seats = '150';
    }

    // random departure time (05:00 - 20:00)
    $rand_hour = str_pad(rand(5, 20), 2, "0", STR_PAD_LEFT);
    $mins_opts = ['00', '15', '30', '45'];
    $rand_min = $mins_opts[array_rand($mins_opts)];
    $dep_datetime = $dep_date . ' ' . $rand_hour . ':' . $rand_min . ':00';

    // realistic domestic duration (1 to 2 hours, plus random minutes)
    $duration_hours = rand(1, 2);
    $duration_mins = rand(0, 45);
    $default_duration = (string) $duration_hours;

    $arr_time_obj = new DateTime($dep_datetime);
    $arr_time_obj->add(new DateInterval('PT' . $duration_hours . 'H' . $duration_mins . 'M'));
    $arr_datetime = $arr_time_obj->format('Y-m-d H:i:s');

    $default_price = rand(1899, 4599);

    $insert_sql = "INSERT INTO Flight(admin_id, arrivale, departure, Destination, source, airline, Seats, duration, Price, status, issue) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, '', '')";
    $insert_stmt = mysqli_stmt_init($conn);
    mysqli_stmt_prepare($insert_stmt, $insert_sql);
    mysqli_stmt_bind_param($insert_stmt, 'isssssssi', $default_admin, $arr_datetime, $dep_datetime, $arr_city, $dep_city, $default_airline, $default_seats, $default_duration, $default_price);
    mysqli_stmt_execute($insert_stmt);

    $new_flight_id = mysqli_insert_id($conn);

    $fetch_sql = "SELECT * FROM Flight WHERE flight_id = ?";
    $fetch_stmt = mysqli_stmt_init($conn);
    mysqli_stmt_prepare($fetch_stmt, $fetch_sql);
    mysqli_stmt_bind_param($fetch_stmt, 'i', $new_flight_id);
    mysqli_stmt_execute($fetch_stmt);
    $new_result = mysqli_stmt_get_result($fetch_stmt);

    if ($new_row = mysqli_fetch_assoc($new_result)) {
        $flights[] = $new_row;
        $auto_generated = true;
    }
}

/* ---------- page header values ---------- */
$dep_ts_search = strtotime($dep_date);
$ret_ts_search = $ret_date !== '' ? strtotime($ret_date) : false;
$pax_n = (int) $passengers;
$back_qs = http_build_query([
    'from' => $dep_city, 'to' => $arr_city, 'date' => $dep_date, 'ret' => $ret_date,
    'pax' => $pax_n, 'class' => $f_class, 'type' => $type,
]);

$best_price = null;
foreach ($flights as $f) {
    $p = el_flight_price($f, $passengers, $type, $f_class);
    if ($best_price === null || $p < $best_price) {
        $best_price = $p;
    }
}

$el_step = 2;
subview('steps.php');
?>

<section class="el-resbar">
    <div class="el-container">
        <div class="el-resbar-top">
            <div>
                <div class="el-resbar-route">
                    <?php echo htmlspecialchars($dep_city); ?>
                    <i class="fa <?php echo $type === 'round' ? 'fa-exchange' : 'fa-long-arrow-right'; ?>"></i>
                    <?php echo htmlspecialchars($arr_city); ?>
                </div>
                <div class="el-resbar-chips">
                    <span class="el-rchip"><i class="fa fa-calendar"></i> <?php echo $dep_ts_search ? date('D, M j, Y', $dep_ts_search) : htmlspecialchars($dep_date); ?></span>
                    <?php if ($type === 'round' && $ret_ts_search) { ?>
                        <span class="el-rchip"><i class="fa fa-calendar-check-o"></i> Return <?php echo date('D, M j', $ret_ts_search); ?></span>
                    <?php } ?>
                    <span class="el-rchip"><i class="fa fa-user"></i> <?php echo $pax_n; ?> traveller<?php echo $pax_n === 1 ? '' : 's'; ?></span>
                    <span class="el-rchip"><i class="fa fa-suitcase"></i> <?php echo $f_class === 'B' ? 'Business' : 'Economy'; ?></span>
                    <span class="el-rchip"><i class="fa fa-retweet"></i> <?php echo $type === 'round' ? 'Round trip' : 'One way'; ?></span>
                </div>
            </div>
            <a class="el-modify" href="index.php?<?php echo htmlspecialchars($back_qs); ?>"><i class="fa fa-pencil mr-1"></i> Modify search</a>
        </div>
    </div>
</section>

<section class="el-results">
    <div class="el-container">
        <div class="el-results-layout">
            <aside class="el-filters" id="filters"></aside>

            <div>
                <?php if ($auto_generated) { ?>
                    <div class="el-notice"><i class="fa fa-star"></i> A new direct route has been found for your travel dates!</div>
                <?php } ?>

                <div class="el-results-top">
                    <div class="el-results-count" id="resCount"><?php echo count($flights); ?> flight<?php echo count($flights) === 1 ? '' : 's'; ?> <span>found</span></div>
                    <button type="button" class="el-filter-toggle" id="filterToggle"><i class="fa fa-sliders"></i> Filters</button>
                </div>

                <div class="el-sort-tabs" id="sortTabs"></div>

                <div id="flightList">
                    <?php
                    foreach ($flights as $f) {
                        $is_best = count($flights) > 1 && el_flight_price($f, $passengers, $type, $f_class) == $best_price;
                        displayFlightCard($f, $passengers, $type, $f_class, $ret_date, $is_best);
                    }
                    ?>
                </div>

                <div class="el-empty" id="noResults">
                    <i class="fa fa-plane"></i>
                    <p class="mb-3">No flights match your filters.</p>
                    <button type="button" class="el-btn el-btn-outline" id="resetFilters">Reset filters</button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php subview('footer.php'); ?>