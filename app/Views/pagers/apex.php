<?php

use CodeIgniter\Pager\PagerRenderer;

/**
 * @var PagerRenderer $pager
 */
$pager->setSurroundCount(1);
?>
<?php if ($pager->getPageCount() > 1) : ?>
<nav aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-4 border-t border-stone-200 pt-8">
    <p class="text-[11px] font-semibold text-stone-400">
        Halaman <span class="font-extrabold text-forest-900"><?= $pager->getCurrentPageNumber() ?></span> dari <?= $pager->getPageCount() ?>
    </p>
    <div class="flex items-center gap-1.5">
        <a href="<?= $pager->hasPrevious() ? $pager->getPrevious() : '#' ?>" class="pagination-link <?= $pager->hasPrevious() ? '' : 'is-disabled' ?>" aria-label="Halaman sebelumnya">
            <?= icon('chevron-left', 'h-4 w-4') ?>
        </a>
        <?php foreach ($pager->links() as $link) : ?>
            <a href="<?= $link['uri'] ?>" class="pagination-link <?= $link['active'] ? 'is-active' : '' ?>" <?= $link['active'] ? 'aria-current="page"' : '' ?>>
                <?= $link['title'] ?>
            </a>
        <?php endforeach; ?>
        <a href="<?= $pager->hasNext() ? $pager->getNext() : '#' ?>" class="pagination-link <?= $pager->hasNext() ? '' : 'is-disabled' ?>" aria-label="Halaman berikutnya">
            <?= icon('chevron-right', 'h-4 w-4') ?>
        </a>
    </div>
</nav>
<?php endif; ?>
