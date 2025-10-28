<?php
require 'db.php';
session_start();
include 'header.php';

$cart = $_SESSION['cart'] ?? [];
if(!$cart){ echo "<p>Your cart is empty.</p>"; include 'footer.php'; exit; }

$ids = implode(',', array_map('intval', array_keys($cart)));
$res = $mysqli->query("SELECT * FROM products WHERE id IN ($ids)");
$products = [];
$total = 0;
while($row = $res->fetch_assoc()){
    $pid = (int)$row['id'];
    $qty = (int)($cart[$pid] ?? 0);
    $line = $row['price'] * $qty;
    $total += $line;
    $products[] = ['row'=>$row,'qty'=>$qty,'line'=>$line];
}
?>
<h2>Cart</h2>
<table>
  <tr><th>Product</th><th>Price</th><th>Qty</th><th>Line</th><th>Action</th></tr>
  <?php foreach($products as $it): ?>
  <tr>
    <td><?= htmlspecialchars($it['row']['name']) ?></td>
    <td><?= number_format($it['row']['price'],2) ?> DZD</td>
    <td><?= (int)$it['qty'] ?></td>
    <td><?= number_format($it['line'],2) ?> DZD</td>
    <td><a class="button" href="remove.php?id=<?= (int)$it['row']['id'] ?>">Remove</a></td>
  </tr>
  <?php endforeach; ?>
</table>
<p><strong>Total: <?= number_format($total,2) ?> DZD</strong></p>
<p><a class="button" href="checkout.php">Checkout (demo)</a></p>
<?php include 'footer.php'; ?>
