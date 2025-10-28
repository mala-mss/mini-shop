<?php
require 'db.php';
session_start();
include 'header.php';

$res = $mysqli->query("SELECT * FROM products ORDER BY id DESC");
?>
<h2>Products</h2>
<div class="grid">
<?php while($p = $res->fetch_assoc()): ?>
  <div class="card">
    <h3><?= htmlspecialchars($p['name']) ?></h3>
    <p><strong><?= number_format($p['price'],2) ?> DZD</strong></p>
    <p>Stock: <?= (int)$p['stock'] ?></p>
    <form action="add_to_cart.php" method="post">
      <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
      <input type="number" name="qty" value="1" min="1" max="<?= (int)$p['stock'] ?>">
      <button type="submit">Add to cart</button>
    </form>
  </div>
<?php endwhile; ?>
</div>
<?php include 'footer.php'; ?>
