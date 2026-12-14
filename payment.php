<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "customer");

if (!isset($_SESSION['cusid'])) {
  header("Location: login1.php");
  exit;
}
$cusid = $_SESSION['cusid'];

// Fetch all cart items for this user
$res = $mysqli->query("SELECT id, price, qty FROM chaat WHERE cusid = $cusid");
$cartItems = [];
$totalAmount = 0;
$orderIds = [];
while ($row = $res->fetch_assoc()) {
    $cartItems[] = $row;
    $totalAmount += $row['price'] * $row['qty'];
    $orderIds[] = $row['id'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $payment_status = 'Completed';
  $orderIdsJson = json_encode($orderIds);

  $sql = "INSERT INTO payments (cusid, amount, payment_status, chaat_order_ids) VALUES (?, ?, ?, ?)";
  $stmt = $mysqli->prepare($sql);

  if ($stmt) {
    $stmt->bind_param("idss", $cusid, $totalAmount, $payment_status, $orderIdsJson);
    $stmt->execute();
    $stmt->close();

    // Update order_status for all cart items to 'Preparing'
    if (count($orderIds) > 0) {
      $idsStr = implode(',', array_map('intval', $orderIds));
      $mysqli->query("UPDATE chaat SET order_status = 'Preparing' WHERE id IN ($idsStr) AND cusid = $cusid");
    }

    header("Location: progress.php");
    exit;
  } else {
    die("Prepare failed: " . $mysqli->error);
  }
}
?>
<head>
  <title>Checkout Payment</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg,#b8e2ee 0%,#247991 100%);
      font-family: 'Poppins', Arial, sans-serif;
      min-height: 100vh;
      margin: 0;
      padding: 0;
    }
    .payment-container {
      max-width: 420px;
      margin: 64px auto;
      background: #fff;
      border-radius: 18px;
      box-shadow: 0 10px 32px #1b729040, 0 2px 12px #12bbc445;
      padding: 34px 30px 34px 30px;
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .icon-card {
      font-size: 3.2rem;
      color: #12bbc4;
      margin-bottom: 22px;
      background: #eaf7fb;
      padding: 15px 30px 12px 30px;
      border-radius: 50%;
      box-shadow: 0 2px 12px #b0e0f950;
      display: flex; justify-content:center; align-items:center;
      width: 87px; height: 87px;
    }
    h2 {
      color: #247991;
      font-size: 1.87rem;
      font-weight: 700;
      text-align: center;
      letter-spacing: 1px;
      margin-bottom: 14px;
    }
    .amount-label {
      color: #888;
      font-size: 1.03rem;
      margin-bottom: 6px;
      text-align: center;
    }
    .amount-value {
      color: #16a085;
      font-size: 2.6rem;
      font-weight: bold;
      letter-spacing: 2px;
      margin-bottom: 16px;
      text-align: center;
    }
    form {
      width: 100%;
      margin-top: 24px;
      display: flex; flex-direction: column; align-items: center;
    }
    .pay-btn {
      background: linear-gradient(120deg,#16a085 40%,#229bb2 100%);
      color: #fff;
      padding: 16px 0;
      width: 100%;
      border: none;
      border-radius: 10px;
      font-size: 1.17rem;
      font-weight: 700;
      margin-top: 10px;
      box-shadow: 0 2px 12px #1b729044;
      cursor: pointer;
      letter-spacing: 1px;
      transition: background 0.16s, color 0.16s;
    }
    .pay-btn:hover {
      background: linear-gradient(100deg,#22b074 50%,#1794bc 100%);
      color: #fafafa;
    }
    .note {
      color:#888;
      font-size:.97rem;
      margin-top:32px;
      text-align: center;
    }
    @media (max-width: 600px) {
      .payment-container { padding: 16px 7px 24px 7px;}
      h2 { font-size: 1.2rem;}
      .icon-card { font-size:2.6rem; width:68px; height:68px;}
      .amount-value { font-size: 2.1rem;}
    }
  </style>
</head>
<body>
  <div class="payment-container">
    <div class="icon-card">
      <!-- Simple credit card SVG (no external resource!) -->
      <svg width="44" height="28" viewBox="0 0 44 28" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="2" y="4" width="40" height="20" rx="5" fill="#7ee6df"/>
        <rect x="0.7" y="2.7" width="42.6" height="22.6" rx="6.3" stroke="#16a085" stroke-width="2.6"/>
        <rect x="8" y="12" width="28" height="3" rx="1.5" fill="#44b8b1" />
        <rect x="8" y="18" width="9" height="2" rx="1" fill="#b0e0f9" />
      </svg>
    </div>
    <h2>Checkout Payment</h2>
    <div class="amount-label">Total Amount to Pay:</div>
    <div class="amount-value">₹<?= number_format($totalAmount, 2) ?></div>
    <form method="post">
      <button type="submit" class="pay-btn">Pay Now</button>
    </form>
    <div class="note">You will be redirected to your order status after payment.<br>Payments are simulated for demo.</div>
  </div>
</body>

