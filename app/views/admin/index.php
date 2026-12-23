<section class="page-head reveal"><p class="eyebrow">Admin dashboard</p><h1>Manage vendors, menus, and orders</h1></section>
<section class="admin-grid">
  <div class="admin-panel"><h2>Vendors</h2><?php foreach ($vendors as $vendor): ?><div class="admin-row"><span><?= htmlspecialchars($vendor['name']) ?><small><?= htmlspecialchars($vendor['location']) ?></small></span><strong><?= htmlspecialchars($vendor['status']) ?></strong></div><?php endforeach; ?></div>
  <div class="admin-panel"><h2>Menu counts</h2><?php foreach ($vendors as $vendor): ?><div class="admin-row"><span><?= htmlspecialchars($vendor['name']) ?></span><strong><?= count($vendor['menu']) ?> items</strong></div><?php endforeach; ?></div>
  <div class="admin-panel wide"><h2>Orders</h2><?php foreach ($orders as $order): ?><div class="admin-row"><span><?= htmlspecialchars($order['id']) ?> · <?= htmlspecialchars($order['student']) ?><small><?= htmlspecialchars($order['vendor']) ?></small></span><strong><?= htmlspecialchars($order['status']) ?></strong></div><?php endforeach; ?></div>
</section>
