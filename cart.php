<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "customer");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Protect page: Redirect if user not logged in
if (!isset($_SESSION['cusid'])) {
    header("Location: login1.php");
    exit;
}

$cusid = intval($_SESSION['cusid']);

// Automatically find all tables in the 'customer' database that have a 'cusid' column
$cartTables = [];
$tableRes = $mysqli->query("SELECT TABLE_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = 'customer' AND COLUMN_NAME = 'cusid'");
if ($tableRes) {
    while ($tRow = $tableRes->fetch_assoc()) {
        $cartTables[] = $tRow['TABLE_NAME'];
    }
}

// Handle quantity update (increase, decrease, or delete at 0)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['change'], $_POST['table'])) {
    $id = intval($_POST['id']);
    $change = intval($_POST['change']);
    $table = $_POST['table'];

    // Security check: Ensure the submitted table is a valid cart table
    if (in_array($table, $cartTables)) {
        // Check current quantity first
        $stmt = $mysqli->prepare("SELECT qty FROM `$table` WHERE id = ? AND cusid = ?");
        $stmt->bind_param("ii", $id, $cusid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $newQty = $row['qty'] + $change;

            if ($newQty <= 0) {
                // Remove the item if quantity drops to 0 or below
                $delStmt = $mysqli->prepare("DELETE FROM `$table` WHERE id = ? AND cusid = ?");
                $delStmt->bind_param("ii", $id, $cusid);
                $delStmt->execute();
                $delStmt->close();
            } else {
                // Otherwise update the quantity
                $updStmt = $mysqli->prepare("UPDATE `$table` SET qty = ? WHERE id = ? AND cusid = ?");
                $updStmt->bind_param("iii", $newQty, $id, $cusid);
                $updStmt->execute();
                $updStmt->close();
            }
        }
        $stmt->close();
    }
    
    // Redirect to prevent form resubmission on page refresh
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Fetch current cart items across ALL matching tables for this user
$cartData = [];
foreach ($cartTables as $table) {
    $stmt = $mysqli->prepare("SELECT id, name, price, qty FROM `$table` WHERE cusid = ? AND qty > 0");
    if ($stmt) {
        $stmt->bind_param("i", $cusid);
        $stmt->execute();
        $res = $stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $row['table_name'] = $table;
            $cartData[] = $row;
        }
        $stmt->close();
    }
}

// Calculate subtotal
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
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .home-btn { display: inline-block; padding: 8px 16px; background: #f0f0f0; color: #222; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 0.95rem; border: 1px solid #ddd; transition: background 0.2s, color 0.2s; }
        .home-btn:hover { background: #222; color: #fff; }
        h2 { margin: 0; letter-spacing: .5px; font-size: 1.5rem; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        th, td { text-align: left; padding: 12px 8px; }
        th { color: #666; font-weight: 600; font-size: 1rem; border-bottom: 2px solid #e2e2e2; }
        td { font-size: 1rem; vertical-align: middle; }
        .item-title { font-weight: 600; font-size: 1.12rem; }
        .item-category { font-size: 0.8rem; color: #888; text-transform: capitalize; }
        .quantity-control { display: flex; align-items: center; }
        .qty-btn { background: none; border: 1px solid #222; width: 28px; height: 28px; border-radius: 6px; font-size: 1.12rem; cursor: pointer; transition: background 0.2s; }
        .qty-btn:hover { background: #ededed; }
        .qty-value { margin: 0 10px; font-weight: 600; }
        .cart-summary { margin-top: 14px; background: #f6f4f2; border-radius: 12px; padding: 22px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .summary-row { display: flex; justify-content: space-between; font-size: 1.02rem; margin: 9px 0; }
        .summary-row.grand-total { font-weight: 700; font-size: 1.13rem; }
        .coupon-row input { border: 1px solid #dedede; border-radius: 4px; padding: 4px 7px; font-size: 1rem; outline: none; width: 200px; }
        .shipping-msg { margin: 15px 0 9px 0; color: #333; font-size: .97rem; }
        .free-ship { color: #31813e; font-weight: 600; }
        .checkout-btn { display: block; width: 100%; padding: 13px; font-size: 1.07rem; font-weight: bold; border: none; border-radius: 8px; background: #222; color: #fff; margin-top: 8px; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.13); transition: background .17s; }
        .checkout-btn:hover { background: #f5831d; }
        .empty-cart { text-align: center; padding: 30px 0; color: #666; font-size: 1.1rem; }
        @media (max-width: 500px) {
            .cart-container { padding: 12px; max-width: 97vw; }
            .top-bar { flex-direction: column; gap: 12px; align-items: flex-start; }
            th, td { padding: 7px 2px; font-size: 0.93rem; }
            .cart-summary { padding: 12px; }
            .checkout-btn { font-size: .98rem; padding: 10px; }
        }
    </style>
</head>
<body>
    <div class="cart-container">
        <div class="top-bar">
            <a href="homepage.html" class="home-btn">&larr; Back to Home</a>
            <h2>Your Cart (<?= count($cartData) ?> items)</h2>
        </div>
        
        <?php if (empty($cartData)): ?>
            <div class="empty-cart">Your cart is currently empty.</div>
        <?php else: ?>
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
                                <div class="item-category"><?= htmlspecialchars($item['table_name']) ?></div>
                            </td>
                            <td>$<?= number_format($item['price'], 2) ?></td>
                            <td>
                                <div class="quantity-control">
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                        <input type="hidden" name="table" value="<?= htmlspecialchars($item['table_name']) ?>">
                                        <input type="hidden" name="change" value="-1">
                                        <button class="qty-btn" type="submit">−</button>
                                    </form>
                                    <span class="qty-value"><?= $item['qty'] ?></span>
                                    <form method="post" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $item['id'] ?>">
                                        <input type="hidden" name="table" value="<?= htmlspecialchars($item['table_name']) ?>">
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
        <?php endif; ?>
    </div>
</body>
<script>
    const checkoutBtn = document.querySelector('.checkout-btn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function() {
            window.location.href = 'payment.php';
        });
    }
</script>
</html>
