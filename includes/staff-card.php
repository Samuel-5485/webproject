<?php
/*
 * One staff card. Used by staff.php and department.php so the
 * card looks the same everywhere.
 *
 * Expects $person (a row from the staff table) to be set before include.
 * $person['department_name'] is optional (shown only when present).
 */
?>
<div class="col-12 col-sm-6 col-lg-3">
    <div class="card staff-card h-100 text-center">
        <div class="card-body p-4">
            <?php if (!empty($person['photo'])): ?>
                <img src="uploads/<?= e($person['photo']) ?>" class="staff-photo" alt="Photo of <?= e($person['full_name']) ?>" loading="lazy">
            <?php else: ?>
                <!-- No photo: show the person's initial instead -->
                <span class="staff-photo staff-initial" aria-hidden="true"><?= e(mb_substr($person['full_name'], 0, 1)) ?></span>
            <?php endif; ?>
            <h3 class="card-title mt-3 mb-1"><?= e($person['full_name']) ?></h3>
            <?php if (!empty($person['title'])): ?>
                <p class="text-muted small mb-1"><?= e($person['title']) ?></p>
            <?php endif; ?>
            <?php if (!empty($person['department_name'])): ?>
                <p class="small mb-1"><?= e($person['department_name']) ?></p>
            <?php endif; ?>
            <?php if (!empty($person['email'])): ?>
                <a href="mailto:<?= e($person['email']) ?>" class="small text-break"><?= e($person['email']) ?></a>
            <?php endif; ?>
        </div>
    </div>
</div>
