<section class="page-head reveal">
  <p class="eyebrow"><?= htmlspecialchars($vendor['type']) ?> · <?= htmlspecialchars($vendor['location']) ?></p>
  <h1><?= htmlspecialchars($vendor['name']) ?></h1>
  <p><?= htmlspecialchars($vendor['status']) ?> · Pickup in <?= htmlspecialchars($vendor['eta']) ?> · ★ <?= htmlspecialchars($vendor['rating']) ?></p>
</section>
<section class="menu-list">
  <?php foreach ($vendor['menu'] as $item): ?>
    <article class="menu-item reveal">
      <div><span class="tag"><?= htmlspecialchars($item['category']) ?></span><h3><?= htmlspecialchars($item['name']) ?></h3><p><?= $item['available'] ? 'Available today' : 'Temporarily sold out' ?></p></div>
      <div class="menu-action"><strong>$<?= number_format($item['price'], 2) ?></strong>
        <form method="post" action="?route=cart.add"><input type="hidden" name="vendor_id" value="<?= $vendor['id'] ?>"><input type="hidden" name="item_id" value="<?= $item['id'] ?>"><button <?= !$item['available'] ? 'disabled' : '' ?>>Add</button></form>
      </div>
    </article>
  <?php endforeach; ?>
</section>
