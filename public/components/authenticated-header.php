<?php

// public/components/authenticated-header.php
// Renders navigation for a signed-in user prepared by a page controller.
// Interacts with ../views/logic/cart.php, orders.php, and the future profile page.
?>
<header class="site-header">
    <nav class="site-nav">
        <a class="site-logo" href="/">meluvfud</a>

        <div class="site-nav__actions">
            <a class="site-nav__link" href="/views/logic/menu.php">Menu</a>
            <a class="site-nav__link" href="/views/logic/cart.php">
                Cart
            </a>
            <a class="site-nav__link" href="/views/logic/orders.php">My Orders</a>
            <a class="site-nav__link" href="#">
                <?= htmlspecialchars($currentUser['email'], ENT_QUOTES, 'UTF-8') ?>
            </a>
        </div>
    </nav>
</header>
