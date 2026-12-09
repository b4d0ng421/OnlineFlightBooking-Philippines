<?php /* ===== CUSTOMER FOOTER  ->  save as: sub-views/footer.php  (no session_start here) ===== */ ?>
<footer class="el-footer">
    <div class="el-container">
        <div class="el-footer-grid">
            <div>
                <div class="d-flex align-items-center" style="gap:10px;">
                    <span class="el-brand-mark"><i class="fa fa-paper-plane"></i></span>
                    <span class="el-brand-word">Ear<b>lines</b></span>
                </div>
                <p>Domestic flights across the Philippines &mdash; simple search, honest fares, instant e-tickets.</p>
            </div>
            <div>
                <h6>Explore</h6>
                <ul>
                    <li><a href="index.php">Search flights</a></li>
                    <li><a href="index.php#destinations">Destinations</a></li>
                    <li><a href="about.php">About Earlines</a></li>
                </ul>
            </div>
            <div>
                <h6>My account</h6>
                <ul>
                    <?php if (isset($_SESSION['userId'])) { ?>
                    <li><a href="my_flights.php">My flights</a></li>
                    <li><a href="ticket.php">My tickets</a></li>
                    <?php } else { ?>
                    <li><a href="login.php">Log in</a></li>
                    <li><a href="register.php">Create account</a></li>
                    <?php } ?>
                </ul>
            </div>
            <div>
                <h6>Help</h6>
                <ul>
                    <li><a href="feedback.php">Send feedback</a></li>
                    <li><a href="admin/login.php">Staff portal</a></li>
                </ul>
            </div>
        </div>
        <div class="el-footer-bottom">
            <span class="el-credit">&copy; <?php echo date('Y'); ?> Earlines &mdash; Developed by Earl Lawrence Llego</span>
            <span>All fares shown in Philippine peso (&#8369;)</span>
        </div>
    </div>
</footer>

    <script
      src="https://code.jquery.com/jquery-3.5.1.js"
      integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc="
      crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous"></script>
    <script src="assets/js/earlines-site.js?v=8"></script>
  </body>
</html>