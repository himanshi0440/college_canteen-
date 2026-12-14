<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "customer");

if (!isset($_SESSION['cusid'])) {
  header("Location: login1.php");
  exit;
}
$cusid = $_SESSION['cusid'];

// Fetch user's current orders with their status
$res = $mysqli->query("SELECT name, qty, order_status FROM chaat WHERE cusid = $cusid");
$orders = [];
while ($row = $res->fetch_assoc()) {
  $orders[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Order Progress</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css?family=Poppins:400,600&display=swap" rel="stylesheet">
 <style>
  body {
    font-family: 'Poppins', Arial, sans-serif;
    margin: 0;
    padding: 0;
    background-image: url("bg7.jpg");
    background-size: cover;
    background-repeat: no-repeat;
    background-attachment: fixed;
    background-position: center;
    /* fallback color */
    background-color: #f8b500;
  }
  .progress-container {
    max-width: 900px;
    min-width: 340px;
    margin: 48px auto;
    background-color: #4d4b46c7;
    border-radius: 22px;
    box-shadow: 0 16px 48px #f8b50033;
    padding: 38px 64px 36px 64px;
  }
  h2 {
    text-align: center;
    color: #fdbe2b;
    margin-bottom: 30px;
    font-size: 2.2rem;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-shadow: 0 2px 8px #fad57d55;
  }
  .order-list {
    margin-bottom: 32px;
  }
  .order-card {
    background: linear-gradient(97deg,#fffbe8 90%,#fffccf 100%);
    border-left: 8px solid #f8b500;
    padding: 22px 34px 22px 18px;
    border-radius: 15px;
    box-shadow: 0 4px 16px #fdbe2b12;
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 22px;
    font-size: 1.09rem;
    transition: box-shadow .15s, border .18s;
  }
  .order-card:hover {
    box-shadow: 0 8px 32px #fdbe2b22;
    border-left: 8px solid #faad1a;
  }
  .order-info {
    flex: 1;
  }
  .item-name {
    font-weight: 700;
    color: #f7a71a;
    font-size: 1.17rem;
    margin-bottom: 7px;
    letter-spacing: 1px;
    text-shadow: 0 2px 6px #ffeabc55;
  }
  .qty {
    color: #7a6619;
    font-size: 1.03rem;
    margin-bottom: 2px;
    font-weight: 600;
  }
  .status-badge {
    padding: 10px 32px;
    border-radius: 27px;
    font-weight: 700;
    color: #fff;
    font-size: 1.07rem;
    letter-spacing: 1px;
    box-shadow: 0 2px 10px #fdbe2b44;
    margin-left: 32px;
    margin-right: 12px;
    text-shadow: 1px 2px 7px #564f3455;
    border: 2px solid #fff2c1;
    position: relative;
    transition: background .15s, color .15s;
  }
  .status-preparing { background: linear-gradient(97deg,#ffcb50 80%,#f8b500 100%);}
  .status-ready { background: linear-gradient(97deg,#46bf7f 80%,#27ae60 100%);}
  .status-completed { background: linear-gradient(97deg,#72b6ff 75%,#3498db 100%);}
  @media (max-width: 800px) {
    .progress-container { padding: 22px 10px;}
    .order-card { flex-direction: column; align-items: flex-start; padding:18px 13px 18px 13px;}
    h2 { font-size: 1.3rem;}
    .item-name { font-size: 1rem;}
    .status-badge { margin-left: 0; margin-top: 10px;}
  }
  .back-link {
    text-align: center;
    margin-top: 40px;
  }
  .back-link a {
    color: #bf6b1703;
    font-weight: 600;
    text-decoration: none;
    font-size: 1.13rem;
    border-bottom: 1.5px dashed #f8b600ff;
    transition: color 0.21s;
  }
  .back-link a:hover {
    color: #222;
    text-decoration: underline;
    border-bottom: 1.5px solid #faad1a;
  }
</style>

</head>
<body>
  <div class="progress-container">
    <h2>Your Order Progress</h2>
    <div class="order-list">
      <?php if (count($orders) == 0): ?>
        <div style="text-align:center; color:#b99000; font-weight:600; margin:37px 0;">
          You do not have any active orders yet.
        </div>
      <?php endif; ?>
      <?php foreach ($orders as $order): 
        $status_class = 'status-preparing';
        if (strtolower($order['order_status']) === 'ready') $status_class = 'status-ready';
        if (strtolower($order['order_status']) === 'completed') $status_class = 'status-completed';
      ?>
        <div class="order-card">
          <div class="order-info">
            <div class="item-name"><?= htmlspecialchars($order['name']) ?></div>
            <div class="qty">Quantity: <?= (int)$order['qty'] ?></div>
          </div>
          <div class="status-badge <?= $status_class ?>">
            <?= htmlspecialchars($order['order_status']) ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="back-link">
      <a href="homepage.html">← Back to Homepage</a>
    </div>
  </div>
</body>
</html>
