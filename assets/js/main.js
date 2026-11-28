/*
 * Main JavaScript for the public site (plain JavaScript, no libraries
 * except Bootstrap, which is loaded before this file).
 */

document.addEventListener('DOMContentLoaded', function () {

    /* ---------- 1. Navbar shadow when the page is scrolled ---------- */
    var navbar = document.querySelector('.site-navbar');

    /* ---------- 2. Back-to-top button ---------- */
    // The button is created here, so pages do not need extra HTML.
    var backToTop = document.createElement('button');
    backToTop.className = 'back-to-top';
    backToTop.type = 'button';
    backToTop.setAttribute('aria-label', 'Back to top');
    backToTop.innerHTML = '&uarr;';
    document.body.appendChild(backToTop);

    backToTop.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    function onScroll() {
        var scrolled = window.scrollY > 10;
        if (navbar) {
            navbar.classList.toggle('scrolled', scrolled);
        }
        backToTop.classList.toggle('show', window.scrollY > 400);
    }

    window.addEventListener('scroll', onScroll);
    onScroll(); // run once in case the page is loaded already scrolled

    /* ---------- 3. Close the mobile menu after a link is clicked ---------- */
    var navCollapse = document.getElementById('mainNav');
    if (navCollapse) {
        navCollapse.querySelectorAll('.nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (navCollapse.classList.contains('show')) {
                    bootstrap.Collapse.getOrCreateInstance(navCollapse).hide();
                }
            });
        });
    }

    /* ---------- 4. Bootstrap form validation (used by forms in later steps) ----------
     * Add class="needs-validation" and the "novalidate" attribute to a <form>.
     * The browser checks required fields before sending.
     * NOTE: this is only for convenience - the server (PHP) always validates again.
     */
    document.querySelectorAll('form.needs-validation').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
});
