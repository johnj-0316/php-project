<?php

// public/components/empty.php
// Renders the shared empty-state message used by menu, cart, and order pages.
?>
<div class="empty-state" <?= ($emptyStateHidden ?? false) ? 'hidden' : '' ?>>
    <i class="fa-regular fa-folder-open"></i>
    <p>There's nothing here...</p>
</div>
