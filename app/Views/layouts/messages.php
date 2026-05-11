<?php

use App\Core\Flash;

?>

<?php if ($msg = Flash::get('success')): ?>

    <div class="alert alert-success">
        <?= htmlspecialchars($msg); ?>
    </div>

<?php endif; ?>

<?php if ($msg = Flash::get('error')): ?>

    <div class="alert alert-danger">
        <?= htmlspecialchars($msg); ?>
    </div>

<?php endif; ?>

<?php if ($msg = Flash::get('warning')): ?>

    <div class="alert alert-warning">
        <?= htmlspecialchars($msg); ?>
    </div>

<?php endif; ?>
