<?php if ($pagination['is_visible']): ?>
    <div class="pagination">
        <?php if ($pagination['previous_url'] !== null): ?>
            <a href="<?= htmlspecialchars($pagination['previous_url'], ENT_QUOTES, 'UTF-8') ?>">Previous</a>
        <?php else: ?>
            <span class="pagination__disabled">Previous</span>
        <?php endif; ?>

        <?php foreach ($pagination['pages'] as $page): ?>
            <?php if ($page['is_current']): ?>
                <span class="pagination__current"><?= $page['number'] ?></span>
            <?php else: ?>
                <a href="<?= htmlspecialchars($page['url'], ENT_QUOTES, 'UTF-8') ?>"><?= $page['number'] ?></a>
            <?php endif; ?>
        <?php endforeach; ?>

        <?php if ($pagination['next_url'] !== null): ?>
            <a href="<?= htmlspecialchars($pagination['next_url'], ENT_QUOTES, 'UTF-8') ?>">Next</a>
        <?php else: ?>
            <span class="pagination__disabled">Next</span>
        <?php endif; ?>
    </div>
<?php endif; ?>
