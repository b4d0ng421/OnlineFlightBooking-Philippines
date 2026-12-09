<?php include_once 'helpers/helper.php'; ?>
<?php subview('header.php');
require 'helpers/init_conn_db.php';

/* ---------- friendly error banner (replaces the old alert() popups) ---------- */
$el_error = '';
if (isset($_GET['error'])) {
    if ($_GET['error'] === 'sameval') {
        $el_error = 'Please pick two different cities for your departure and arrival.';
    } else if ($_GET['error'] === 'seldep') {
        $el_error = 'Please choose where you are flying from.';
    } else if ($_GET['error'] === 'selarr') {
        $el_error = 'Please choose where you are flying to.';
    }
}

/* ---------- data for the page ---------- */
$cities = [];
$res = mysqli_query($conn, 'SELECT city FROM Cities ORDER BY city ASC');
while ($res && ($r = mysqli_fetch_assoc($res))) {
    $cities[] = $r['city'];
}

// cheapest fare per destination, for the "from ₱X" badge on the cards
$min_prices = [];
$res = mysqli_query($conn, 'SELECT Destination, MIN(Price) AS p FROM Flight GROUP BY Destination');
while ($res && ($r = mysqli_fetch_assoc($res))) {
    $min_prices[$r['Destination']] = (int) $r['p'];
}

function el_count($conn, $table) {
    $r = @mysqli_query($conn, 'SELECT COUNT(*) AS c FROM ' . $table);
    if ($r && ($row = mysqli_fetch_assoc($r))) {
        return (int) $row['c'];
    }
    return 0;
}
$stat_cities = el_count($conn, 'Cities');
$stat_airlines = el_count($conn, 'Airline');
$stat_flights = el_count($conn, 'Flight');
$stat_tickets = el_count($conn, 'Ticket');

// values coming back from "Modify search" on the results page
$pre_from = (isset($_GET['from']) && in_array($_GET['from'], $cities, true)) ? $_GET['from'] : '';
$pre_to = (isset($_GET['to']) && in_array($_GET['to'], $cities, true)) ? $_GET['to'] : '';
$pre_date = (isset($_GET['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'])) ? $_GET['date'] : '';
$pre_ret = (isset($_GET['ret']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['ret'])) ? $_GET['ret'] : '';
$pre_pax = isset($_GET['pax']) ? max(1, min(9, (int) $_GET['pax'])) : 1;
$pre_class = (isset($_GET['class']) && $_GET['class'] === 'B') ? 'B' : 'E';
$pre_type = (isset($_GET['type']) && $_GET['type'] === 'one') ? 'one' : 'round';

$destinations = [
    ['Manila', 'Rizal Park & Intramuros', 'rizal park.jpg'],
    ['Cebu City', "Magellan's Cross", 'magellan cross.jpg'],
    ['Puerto Princesa', 'Underground River', 'underground river puerto princesa.jpg'],
    ['Baguio City', 'Session Road', 'session road baguio.jpg'],
    ['Davao City', 'Philippine Eagle Center', 'philippine eagle center davao city.webp'],
    ['Legazpi City', 'Mayon Volcano', 'mayon volcano legazpi city.jpg'],
    ['Caticlan', 'White Beach, Boracay', 'white beach boracay caticlan.jpg'],
    ['Dumaguete City', 'Rizal Boulevard', 'rizal boulevard dumaguete city.jpg'],
];

$quick_routes = [];
foreach ([['Manila', 'Cebu City'], ['Manila', 'Caticlan'], ['Manila', 'Davao City'], ['Cebu City', 'Manila'], ['Manila', 'Puerto Princesa']] as $q) {
    if (in_array($q[0], $cities, true) && in_array($q[1], $cities, true)) {
        $quick_routes[] = $q;
    }
}

function el_city_options($cities, $selected) {
    $out = '<option value="0"' . ($selected === '' ? ' selected' : '') . ' disabled>Select city</option>';
    foreach ($cities as $c) {
        $out .= '<option value="' . htmlspecialchars($c) . '"' . ($c === $selected ? ' selected' : '') . '>' . htmlspecialchars($c) . '</option>';
    }
    return $out;
}
$pax_label = $pre_pax . ($pre_pax === 1 ? ' Traveller' : ' Travellers') . ' · ' . ($pre_class === 'B' ? 'Business' : 'Economy');
?>

<section class="el-hero el-hero--home">
    <div class="el-hero-bg" aria-hidden="true">
        <div class="el-hero-img" style="background-image:url('assets/images/rizal%20park.jpg');"></div>
        <div class="el-plane"><i class="fa fa-plane"></i></div>
    </div>

    <div class="el-container">
        <span class="el-hero-chip"><i class="fa fa-bolt"></i> Domestic flights across the Philippines</span>
        <h1 class="el-hero-title">Where will you <em>fly</em> next?</h1>
        <p class="el-hero-sub">Compare real fares, pick your seat and get your e-ticket in minutes &mdash; from Manila to every island.</p>

        <?php if ($el_error !== '') { ?>
            <div class="el-alert" role="alert"><i class="fa fa-exclamation-circle"></i> <?php echo htmlspecialchars($el_error); ?></div>
        <?php } ?>

        <form action="book_flight.php" method="post" class="el-booker" id="bookerForm">
            <input type="hidden" name="type" id="tripType" value="<?php echo $pre_type; ?>">

            <div class="el-booker-top">
                <div class="el-trip-toggle" id="tripToggle" data-mode="<?php echo $pre_type; ?>" role="tablist">
                    <span class="el-trip-pill"></span>
                    <button type="button" data-trip="round" class="<?php echo $pre_type === 'round' ? 'active' : ''; ?>">Round trip</button>
                    <button type="button" data-trip="one" class="<?php echo $pre_type === 'one' ? 'active' : ''; ?>">One way</button>
                </div>
                <span class="el-booker-note"><i class="fa fa-check-circle"></i> Instant e-ticket &middot; No booking fees</span>
            </div>

            <div class="el-booker-grid">
                <div class="el-route">
                    <div class="el-field">
                        <label for="dep_city"><i class="fa fa-plane"></i> From</label>
                        <select name="dep_city" id="dep_city" required><?php echo el_city_options($cities, $pre_from); ?></select>
                    </div>
                    <button type="button" class="el-swap" id="swapBtn" aria-label="Swap departure and arrival"><i class="fa fa-exchange"></i></button>
                    <div class="el-field">
                        <label for="arr_city"><i class="fa fa-map-marker"></i> To</label>
                        <select name="arr_city" id="arr_city" required><?php echo el_city_options($cities, $pre_to); ?></select>
                    </div>
                </div>

                <div class="el-field">
                    <label for="dep_date"><i class="fa fa-calendar"></i> Depart</label>
                    <input type="date" name="dep_date" id="dep_date" value="<?php echo htmlspecialchars($pre_date); ?>" required>
                </div>

                <div class="el-field<?php echo $pre_type === 'one' ? ' is-disabled' : ''; ?>" id="retField">
                    <label for="ret_date"><i class="fa fa-calendar-check-o"></i> Return</label>
                    <input type="date" name="ret_date" id="ret_date" value="<?php echo htmlspecialchars($pre_ret); ?>"<?php echo $pre_type === 'one' ? ' disabled' : ' required'; ?>>
                </div>

                <div class="el-field el-field-trav el-trav" id="travField">
                    <label for="travBtn"><i class="fa fa-user"></i> Travellers &amp; class</label>
                    <button type="button" class="el-trav-btn" id="travBtn" aria-haspopup="true" aria-expanded="false">
                        <span id="travSummary"><?php echo $pax_label; ?></span>
                        <i class="fa fa-chevron-down"></i>
                    </button>
                    <div class="el-trav-pop" id="travPop">
                        <div class="el-pop-row">
                            <div class="el-pop-title">Travellers<small>Maximum of 9</small></div>
                            <div class="el-stepper">
                                <button type="button" class="el-stepper-minus" aria-label="Fewer travellers">&minus;</button>
                                <span class="el-stepper-value" id="paxValue"><?php echo $pre_pax; ?></span>
                                <button type="button" class="el-stepper-plus" aria-label="More travellers">&plus;</button>
                            </div>
                        </div>
                        <div class="el-pop-label">Cabin class</div>
                        <div class="el-class-opts">
                            <button type="button" class="el-class-opt<?php echo $pre_class === 'E' ? ' active' : ''; ?>" data-class="E">Economy<small>Standard fare</small></button>
                            <button type="button" class="el-class-opt<?php echo $pre_class === 'B' ? ' active' : ''; ?>" data-class="B">Business<small>+50% fare</small></button>
                        </div>
                        <button type="button" class="el-pop-done" id="travDone">Done</button>
                        <input type="hidden" name="passengers" id="paxInput" value="<?php echo $pre_pax; ?>">
                        <input type="hidden" name="f_class" id="classInput" value="<?php echo $pre_class; ?>">
                    </div>
                </div>

                <button type="submit" name="search_but" class="el-search-submit">
                    <i class="fa fa-search"></i> Search flights
                </button>
            </div>

            <?php if (count($quick_routes) > 0) { ?>
            <div class="el-quick">
                <span>Popular routes:</span>
                <?php foreach ($quick_routes as $q) { ?>
                    <button type="button" class="el-chip" data-from="<?php echo htmlspecialchars($q[0]); ?>" data-to="<?php echo htmlspecialchars($q[1]); ?>">
                        <?php echo htmlspecialchars($q[0]); ?> <i class="fa fa-long-arrow-right"></i> <?php echo htmlspecialchars($q[1]); ?>
                    </button>
                <?php } ?>
            </div>
            <?php } ?>
        </form>
    </div>
</section>

<!-- TRUST STRIP -->
<section class="el-section el-section--first el-section--tight">
    <div class="el-container">
        <div class="el-trust">
            <div class="el-trust-item reveal">
                <span class="el-trust-icon"><i class="fa fa-tag"></i></span>
                <div><b>Honest fares</b><span>The price you see is the price you pay</span></div>
            </div>
            <div class="el-trust-item reveal">
                <span class="el-trust-icon"><i class="fa fa-bolt"></i></span>
                <div><b>Instant e-ticket</b><span>Boarding pass ready right after payment</span></div>
            </div>
            <div class="el-trust-item reveal">
                <span class="el-trust-icon"><i class="fa fa-map-signs"></i></span>
                <div><b><?php echo $stat_cities > 0 ? $stat_cities : 'Many'; ?> destinations</b><span>Island-hop the whole archipelago</span></div>
            </div>
            <div class="el-trust-item reveal">
                <span class="el-trust-icon"><i class="fa fa-headphones"></i></span>
                <div><b>We read feedback</b><span>Tell us how we can fly better</span></div>
            </div>
        </div>
    </div>
</section>

<!-- DESTINATIONS -->
<section class="el-section" id="destinations">
    <div class="el-container">
        <div class="el-section-head">
            <div>
                <span class="el-eyebrow">Popular destinations</span>
                <h2 class="el-section-title">Pick an island, we'll handle the flight</h2>
                <p class="el-section-sub">Tap a destination to start your search &mdash; fares shown are the lowest currently available.</p>
            </div>
        </div>

        <div class="el-dest-grid">
            <?php foreach ($destinations as $d) { ?>
                <button type="button" class="el-dest-card reveal" data-city="<?php echo htmlspecialchars($d[0], ENT_QUOTES); ?>">
                    <span class="el-dest-img" style="background-image:url('assets/images/<?php echo rawurlencode($d[2]); ?>');"></span>
                    <?php if (isset($min_prices[$d[0]])) { ?>
                        <span class="el-dest-price">from <b>&#8369;<?php echo number_format($min_prices[$d[0]]); ?></b></span>
                    <?php } ?>
                    <span class="el-dest-body">
                        <span class="el-dest-landmark"><?php echo htmlspecialchars($d[1]); ?></span>
                        <span class="el-dest-city d-block"><?php echo htmlspecialchars($d[0]); ?></span>
                        <span class="el-dest-go"><i class="fa fa-arrow-right"></i> Search flights</span>
                    </span>
                </button>
            <?php } ?>
        </div>
    </div>
</section>

<!-- WHY EARLINES -->
<section class="el-section" style="padding-top:20px;">
    <div class="el-container">
        <div class="el-section-head">
            <div>
                <span class="el-eyebrow">Why Earlines</span>
                <h2 class="el-section-title">Flying between islands, made easy</h2>
            </div>
        </div>
        <div class="el-feature-grid">
            <div class="el-feature reveal">
                <div class="el-feature-icon"><img src="assets/images/beach.svg" alt=""></div>
                <h3>Top destinations</h3>
                <p>What's on your bucket list? From Palawan's lagoons to Siargao's waves, find the flight that gets you there.</p>
            </div>
            <div class="el-feature reveal">
                <div class="el-feature-icon"><img src="assets/images/wallet.svg" alt=""></div>
                <h3>The best prices</h3>
                <p>Visit your favourite islands at a fare that makes sense &mdash; compare airlines and sort by cheapest in one tap.</p>
            </div>
            <div class="el-feature reveal">
                <div class="el-feature-icon"><img src="assets/images/suitcase.svg" alt=""></div>
                <h3>Amazing service</h3>
                <p>Great trips begin with knowing what passengers need. Manage your bookings, tickets and flight status in one place.</p>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="el-section el-section--tight">
    <div class="el-container">
        <div class="el-stats reveal">
            <div><div class="el-stat-num" data-count="<?php echo $stat_cities; ?>">0</div><div class="el-stat-label">Destinations</div></div>
            <div><div class="el-stat-num" data-count="<?php echo $stat_airlines; ?>">0</div><div class="el-stat-label">Partner airlines</div></div>
            <div><div class="el-stat-num" data-count="<?php echo $stat_flights; ?>">0</div><div class="el-stat-label">Flights scheduled</div></div>
            <div><div class="el-stat-num" data-count="<?php echo $stat_tickets; ?>">0</div><div class="el-stat-label">Tickets booked</div></div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="el-section">
    <div class="el-container">
        <div class="el-section-head" style="justify-content:center;text-align:center;">
            <div>
                <span class="el-eyebrow">How it works</span>
                <h2 class="el-section-title">Book in four easy steps</h2>
            </div>
        </div>
        <div class="el-how">
            <div class="el-how-step reveal"><div class="el-how-num">1</div><b>Search</b><span>Choose your route, dates and travellers</span></div>
            <div class="el-how-step reveal"><div class="el-how-num">2</div><b>Select a flight</b><span>Compare airlines, times and fares</span></div>
            <div class="el-how-step reveal"><div class="el-how-num">3</div><b>Add passenger details</b><span>Tell us who's flying</span></div>
            <div class="el-how-step reveal"><div class="el-how-num">4</div><b>Pay &amp; fly</b><span>Get your e-ticket instantly</span></div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="el-section" style="padding-top:0;">
    <div class="el-container">
        <div class="el-cta reveal">
            <div>
                <h2>Ready for take-off?</h2>
                <p>Your next island is just one search away.</p>
            </div>
            <a href="#bookerForm" class="el-btn el-btn-cta" data-focus-search>Search flights <i class="fa fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<?php subview('footer.php'); ?>