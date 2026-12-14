<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", customer"); // Use your real credentials

// Handle quantity update POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['change'])) {
    $id = intval($_POST['id']);
    $change = intval($_POST['change']);
    // Ensure quantity does not go below 1
    $mysqli->query("UPDATE inner SET qty = GREATEST(qty + $change, 1) WHERE id = $id AND cusid = $cusid");
}
$cusid = $_SESSION['cusid'];
// Fetch all cart items
$res = $mysqli->query("SELECT id, name, price, qty FROM nescafe WHERE cusid = $cusid");
if (!$res) {
    // Output detailed SQL error for debugging
    die("Query error: " . $mysqli->error);
}
$cartData = [];
while ($row = $res->fetch_assoc()) {
    $cartData[] = $row;
}

// Calculate totals
$subtotal = 0;
foreach ($cartData as $item) {
    $subtotal += $item['price'] * $item['qty'];
}
$salesTax = round($subtotal * 0.10, 2);
$grandTotal = $subtotal + $salesTax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart (<?= count($cartData) ?> items)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #f8f8f8; margin: 0; padding: 0; background-image: url("bg4.jpg"); }
    .cart-container { background: #fff; max-width: 700px; margin: 40px auto 0 auto; box-shadow: 0 4px 18px rgba(0,0,0,0.09); border-radius: 16px; padding: 36px; }
    h2 { text-align: center; margin-bottom: 32px; letter-spacing: .5px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
    th, td { text-align: left; padding: 12px 8px; }
    th { color: #666; font-weight: 600; font-size: 1rem; border-bottom: 2px solid #e2e2e2; }
    td { font-size: 1rem; vertical-align: middle; }
    .item-title { font-weight: 600; font-size: 1.12rem; }
    .quantity-control { display: flex; align-items: center; }
    .qty-btn { background: none; border: 1px solid #222; width: 28px; height: 28px; border-radius: 6px; font-size: 1.12rem; cursor: pointer; transition: background 0.2s; }
    .qty-btn:hover { background: #ededed; }
    .qty-value { margin: 0 10px; font-weight: 600; }
    .cart-summary { margin-top: 14px; background: #f6f4f2; border-radius: 12px; padding: 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    .summary-row { display: flex; justify-content: space-between; font-size: 1.02rem; margin: 9px 0; }
    .summary-row.grand-total { font-weight: 700; font-size: 1.13rem; }
    .coupon-row input { border: 1px solid #dedede; border-radius: 4px; padding: 4px 7px; font-size: 1rem; outline: none; }
    .shipping-msg { margin: 15px 0 9px 0; color: #333; font-size: .97rem; }
    .free-ship { color: #31813e; font-weight: 600; }
    .checkout-btn { display: block; width: 100%; padding: 13px; font-size: 1.07rem; font-weight: bold; border: none; border-radius: 8px; background: #222; color: #fff; margin-top: 8px; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.13); transition: background .17s; }
    .checkout-btn:hover { background: #f5831d; color: #fff; }
    @media (max-width: 500px) {
      .cart-container { padding: 12px; max-width: 97vw; }
      th, td { padding: 7px 2px; font-size: 0.93rem; }
      .cart-summary { padding: 12px; }
      .checkout-btn { font-size: .98rem; padding: 10px; }
    }
  </style>
</head>
<body>
  <div class="cart-container">
    <h2>Your Cart (<?= count($cartData) ?> items)</h2>
    <table>
      <thead>
        <tr>
          <th>Item</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cartData as $item): ?>
        <tr>
          <td>
            <div class="item-title"><?= htmlspecialchars($item['name']) ?></div>
          </td>
          <td>$<?= number_format($item['price'], 2) ?></td>
          <td>
            <div class="quantity-control">
              <form method="post" style="display:inline;">
                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                <input type="hidden" name="change" value="-1">
                <button class="qty-btn" type="submit">−</button>
              </form>
              <span class="qty-value"><?= $item['qty'] ?></span>
              <form method="post" style="display:inline;">
                <input type="hidden" name="id" value="<?= $item['id'] ?>">
                <input type="hidden" name="change" value="1">
                <button class="qty-btn" type="submit">+</button>
              </form>
            </div>
          </td>
          <td>$<?= number_format($item['price'] * $item['qty'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="cart-summary">
      <div class="summary-row"><span>Subtotal:</span><span id="subtotal">$<?= number_format($subtotal, 2) ?></span></div>
      <div class="summary-row"><span>Sales Tax:</span><span id="sales-tax">$<?= number_format($salesTax, 2) ?></span></div>
      <div class="summary-row coupon-row">
        <span>Coupon Code:</span>
        <input type="text" id="coupon" placeholder="Add Coupon">
      </div>
      <div class="summary-row grand-total"><span>Grand total:</span><span id="grand-total">$<?= number_format($grandTotal, 2) ?></span></div>
      <div class="shipping-msg">Congrats, you're eligible for <span class="free-ship">Free Shipping</span></div>
      <button class="checkout-btn">Check out</button>
    </div>
  </div>
</body>
</html>
