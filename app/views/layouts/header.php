<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars(($title ?? 'Home') . ' | ' . APP_NAME) ?></title>
  <meta name="description" content="University pickup system for food trucks, restaurants, menus, carts, checkout, and admin management.">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <a class="brand" href="?route=home"><span>UP</span> UniPickup</a>
  <nav class="nav">
    <a href="?route=home">Home</a>
    <a href="?route=cart">Cart</a>
    <a href="?route=about">About Us</a>
    <?php if (($currentUser['role'] ?? '') === 'admin'): ?><a href="?route=admin">Admin</a><?php endif; ?>
    <?php if ($currentUser): ?><a href="?route=logout">Logout</a><?php else: ?><a href="?route=login">Login</a><a class="pill" href="?route=signup">Sign Up</a><?php endif; ?>
  </nav>
</header>
<main>
