<?php

// public/components/favicon.php
// Sets ../assets/logo.png as the browser tab icon for public page templates.
?>
<link rel="icon" type="image/png" href="<?= htmlspecialchars(assetUrl($publicRoot, '/assets/logo.png'), ENT_QUOTES, 'UTF-8') ?>">
