<section class="page-head reveal"><h1>Your cart</h1><p>Review your pickup items before checkout.</p></section>
<section class="cart-layout">
  <div class="menu-list">
  <?php if (!$cart): ?><article class="menu-item"><h3>Your cart is empty</h3><a href="?route=home">Browse vendors →</a></article><?php endif; ?>
  <?php foreach ($cart as $item): ?><article class="menu-item"><div><h3><?= htmlspecialchars($item['name']) ?></h3><p><?= htmlspecialchars($item['vendor']) ?> · Qty <?= $item['qty'] ?></p></div><div class="menu-action"><strong>$<?= number_format($item['line_total'], 2) ?></strong><form method="post" action="?route=cart.remove"><input type="hidden" name="item_id" value="<?= $item['id'] ?>"><button>Remove</button></form></div></article><?php endforeach; ?>
  </div>
  <aside class="summary"><h2>Order summary</h2><p>Subtotal <strong>$<?= number_format($totals['subtotal'], 2) ?></strong></p><p>Tax <strong>$<?= number_format($totals['tax'], 2) ?></strong></p><p>Total <strong>$<?= number_format($totals['total'], 2) ?></strong></p><a class="button" href="?route=checkout">Checkout</a></aside>
</section>
