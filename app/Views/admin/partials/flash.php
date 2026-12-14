<?php
$success = session()->getFlashdata('success');
$error   = session()->getFlashdata('error');
?>
<?php if ($success) : ?>
    <div data-flash class="flash-success mb-5">
        <span class="mt-0.5"><?= icon('check-circle', 'h-4.5 w-4.5 shrink-0') ?></span>
        <span class="flex-1"><?= esc($success) ?></span>
        <button type="button" data-flash-close class="-my-1 rounded-md p-1 text-forest-600 transition hover:bg-forest-100" aria-label="Tutup notifikasi"><?= icon('x', 'h-3.5 w-3.5') ?></button>
    </div>
<?php endif; ?>
<?php if ($error) : ?>
    <div data-flash class="flash-error mb-5">
        <span class="mt-0.5"><?= icon('alert-circle', 'h-4.5 w-4.5 shrink-0') ?></span>
        <span class="flex-1"><?= esc($error) ?></span>
        <button type="button" data-flash-close class="-my-1 rounded-md p-1 text-red-500 transition hover:bg-red-100" aria-label="Tutup notifikasi"><?= icon('x', 'h-3.5 w-3.5') ?></button>
    </div>
<?php endif; ?>
