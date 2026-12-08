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
            <a
                class="site-nav__link site-nav__icon-link"
                href="/views/logic/cart.php"
                title="Cart"
            >
                <i class="fa-solid fa-cart-shopping"></i>
            </a>
            <a
                class="site-nav__link site-nav__icon-link"
                href="/views/logic/orders.php"
                title="My Orders"
            >
                <i class="fa-solid fa-receipt"></i>
            </a>
            <a class="site-nav__link" href="#">
                <?= htmlspecialchars($currentUser['email'], ENT_QUOTES, 'UTF-8') ?>
            </a>
            <a
                class="site-nav__link site-nav__icon-link"
                href="/views/logic/logout.php"
                title="Log out"
            >
                <i class="fa-solid fa-right-from-bracket"></i>
            </a>
        </div>
    </nav>
</header>
