<?php
/*
 * Shared footer for all ADMIN pages. Closes the tags opened in admin-header.php.
 */
?>
    </div>
</main>

<footer class="admin-footer">
    <div class="container-fluid px-3 px-lg-4">
        &copy; <?= date('Y') ?> <?= e(SITE_NAME) ?> &middot; Admin Panel
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
<!-- Same script as the public site: form validation, back-to-top button -->
<script src="<?= BASE_URL ?>assets/js/main.js"></script>
<script>
    /* Ask before deleting: add data-confirm="Delete this item?" to a delete
       button or form (used by the delete buttons in Steps 6 and 7). */
    document.addEventListener('submit', function (event) {
        var message = event.target.getAttribute('data-confirm');
        if (message && !window.confirm(message)) {
            event.preventDefault();
        }
    });
</script>
</body>
</html>
