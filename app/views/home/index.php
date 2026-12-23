<section class="hero reveal">
  <div>
    <p class="eyebrow">Campus pickup without the wait</p>
    <h1>skip the lines and saunter straight to your food.</h1>
    <p class="hero-copy">Browse live campus vendors, choose your menu items, and check out for a smooth pickup between classes.</p>
    <div class="actions"><a class="button" href="#vendors">Browse vendors</a><a class="button ghost" href="?route=about">Meet the team</a></div>
  </div>
  <div class="pickup-card tilt-card">
    <span class="tag">Ready soon</span>
    <h2>Falcon Tacos</h2>
    <p>Engineering Quad · 10-15 min</p>
    <div class="ticket"><span>Birria Taco Box</span><strong>$9.50</strong></div>
    <div class="ticket"><span>Horchata Cold Cup</span><strong>$3.50</strong></div>
  </div>
</section>
<section id="vendors" class="section">
  <div class="section-head"><p class="eyebrow">Open now</p><h2>Food trucks & restaurants</h2></div>
  <div class="vendor-grid">
    <?php foreach ($vendors as $vendor): ?>
      <article class="vendor-card reveal">
        <div class="vendor-art <?= htmlspecialchars($vendor['image']) ?>"></div>
        <div class="vendor-body">
          <div class="row"><span class="tag"><?= htmlspecialchars($vendor['type']) ?></span><span>★ <?= htmlspecialchars($vendor['rating']) ?></span></div>
          <h3><?= htmlspecialchars($vendor['name']) ?></h3>
          <p><?= htmlspecialchars($vendor['location']) ?> · <?= htmlspecialchars($vendor['eta']) ?></p>
          <div class="row"><strong><?= htmlspecialchars($vendor['status']) ?></strong><a href="?route=vendor&id=<?= $vendor['id'] ?>">View menu →</a></div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
