<?php

use CodeIgniter\Pager\PagerRenderer;

/** @var PagerRenderer $pager */
$pager->setSurroundCount(2);
?>
<p>
    Pages:
    <?php if ($pager->hasPrevious()): ?>
        <a href="<?= esc($pager->getFirst()) ?>">First</a>
        <a href="<?= esc($pager->getPrevious()) ?>">Previous</a>
    <?php endif; ?>

    <?php foreach ($pager->links() as $link): ?>
        <?php if ($link['active']): ?>
            <strong>[<?= esc((string) $link['title']) ?>]</strong>
        <?php else: ?>
            <a href="<?= esc($link['uri']) ?>"><?= esc((string) $link['title']) ?></a>
        <?php endif; ?>
    <?php endforeach; ?>

    <?php if ($pager->hasNext()): ?>
        <a href="<?= esc($pager->getNext()) ?>">Next</a>
        <a href="<?= esc($pager->getLast()) ?>">Last</a>
    <?php endif; ?>
</p>
