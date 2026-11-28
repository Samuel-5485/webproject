<?php
/*
 * Shared footer for all PUBLIC pages.
 * Closes the <main> tag opened in header.php.
 */
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <!-- About -->
            <div class="col-12 col-md-5">
                <h5>About the School</h5>
                <p>
                    <?= e(SITE_NAME) ?>.
                    <!-- TODO: replace with real school info (one or two sentences). -->
                    TODO: replace with real school info – a short description of the school.
                </p>
            </div>

            <!-- Quick links -->
            <div class="col-6 col-md-3">
                <h5>Quick Links</h5>
                <ul class="list-unstyled footer-links">
                    <li><a href="<?= BASE_URL ?>about.php">About</a></li>
                    <li><a href="<?= BASE_URL ?>departments.php">Departments</a></li>
                    <li><a href="<?= BASE_URL ?>staff.php">Staff</a></li>
                    <li><a href="<?= BASE_URL ?>news.php">News</a></li>
                    <li><a href="<?= BASE_URL ?>events.php">Events</a></li>
                    <li><a href="<?= BASE_URL ?>contact.php">Contact</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div class="col-6 col-md-4">
                <h5>Contact</h5>
                <ul class="list-unstyled">
                    <li><?= e(SITE_ADDRESS) ?></li>
                    <li>Phone: <?= e(SITE_PHONE) ?></li>
                    <li>Email: <?= e(SITE_EMAIL) ?></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.
        </div>
    </div>
</footer>

<!-- Bootstrap JS (includes Popper, needed for the mobile menu) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
<script src="<?= BASE_URL ?>assets/js/main.js"></script>
</body>
</html>
