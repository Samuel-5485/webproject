<?php
/*
 * Page links for admin lists.
 *
 * Set before including:
 *     $page        current page number (1, 2, ...)
 *     $totalPages  number of pages
 *     $pageParams  (optional) other GET values to keep, e.g. ['show' => 'past']
 */
if (($totalPages ?? 1) <= 1) {
    return;   // only one page: no links needed
}

$pageLink = function ($number) use ($pageParams) {
    return '?' . http_build_query(($pageParams ?? []) + ['page' => $number]);
};
?>
<nav aria-label="Pages" class="mt-3">
    <ul class="pagination pagination-sm flex-wrap mb-0">
        <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
            <a class="page-link" href="<?= e($pageLink($page - 1)) ?>">Previous</a>
        </li>
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item<?= $i === $page ? ' active' : '' ?>">
                <a class="page-link" href="<?= e($pageLink($i)) ?>" <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
            </li>
        <?php endfor; ?>
        <li class="page-item<?= $page >= $totalPages ? ' disabled' : '' ?>">
            <a class="page-link" href="<?= e($pageLink($page + 1)) ?>">Next</a>
        </li>
    </ul>
</nav>
