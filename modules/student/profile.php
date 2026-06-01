<?php
require_once __DIR__ . '/../../includes/Auth.php';
Auth::requireRole(['student']);
$title = 'Profile';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="app-shell"><?php require_once __DIR__ . '/../../includes/sidebar.php'; ?><main class="main"><header class="topbar"><h1>Profile</h1><button class="icon-btn" data-theme-toggle title="Toggle dark mode">D</button></header><form class="card" method="post" enctype="multipart/form-data"><div class="field"><label>Profile Photo</label><input type="file" name="photo" accept="image/*"></div><button>Update profile photo</button></form></main></div><?php require_once __DIR__ . '/../../includes/footer.php'; ?>

