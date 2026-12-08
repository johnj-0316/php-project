<?php

// public/components/order-card.php
// Renders one customer order supplied by orders.php and used by orders.view.php.
?>
<article class="order-card">
    <div class="order-card__heading">
        <h2>#<?= $order['id'] ?></h2>
        <p class="order-card__date">
            <?= htmlspecialchars(
                date('M j, Y', strtotime($order['created_at'])),
                ENT_QUOTES,
                'UTF-8'
            ) ?>
        </p>
    </div>

    <p class="order-card__summary">
        $<?= number_format((float) $order['total_price'], 2) ?>
        for <?= $order['item_count'] ?> items
    </p>

    <div class="order-card__items">
        <ul>
            <?php foreach ($order['items'] as $item): ?>
                <li>
                    <span><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span>&times; <?= (int) $item['quantity'] ?></span>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</article>
