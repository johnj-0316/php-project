<?php

// public/components/header.php
// Interacts with ../index.php, ../views/logic/menu.php, cart.php, login.php, logout.php,
// ../assets/css/app.css.
?>
<header class="site-header">
    <nav class="site-nav">
        <a class="site-logo" href="/">
            <img
                class="site-logo__image"
                src="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/logo.png'), ENT_QUOTES, 'UTF-8') ?>"
                alt=""
            >
            meluvfud
        </a>

        <div class="site-nav__actions">
            <a class="button site-nav__button" href="/views/logic/login.php">Order Now</a>
        </div>
    </nav>
</header>

