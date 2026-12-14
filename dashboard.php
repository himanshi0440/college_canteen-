<?php
// Dummy Data
$todayOrders = 415;
$totalRevenue = 425000;
$totalCustomers = 985;
$totalSessions = 845;
$revenueGrowth = 12.5;

$trendingItems = [
  ["name" => "Pani Puri", "sales" => 158, "category" => "snacks"],
  ["name" => "Sev Puri", "sales" => 18, "category" => "Snacks"],
  ["name" => "Dahi Puri", "sales" => 258, "category" => "Snacks"],
  ["name" => "Bhel Puri", "sales" => 58, "category" => "Snacks"],
  ["name" => "chat Tikki", "sales" => 215, "category" => "Snacks"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Chaat Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
    background: linear-gradient(135deg, #f6d365 0%, #fda085 100%);
      display: flex;
    }
 
.sidebar {
      position: fixed;
      width: 220px;
      height: 100vh;
      background: linear-gradient(to bottom right, #f39c12, #e74c3c);
      box-shadow: 2px 0 12px rgba(0, 0, 0, 0.1);
      padding-top: 20px;
      color: #fff;
    }

    .sidebar h2 {
      text-align: center;
      color: #fff;
      font-weight: 600;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      padding: 12px 25px;
      color: #fff;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s, padding-left 0.3s;
    }

    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.15);
      padding-left: 30px;
    }

    .main {
      margin-left: 240px;
      padding: 30px;
      width: 100%;
    }

    .dashboard-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }

    .dashboard-header h1 {
      margin: 0;
    }

    .kpi-cards {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      margin-bottom: 30px;
    }

    .card {
      flex: 1;
      min-width: 220px;
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    .card h3 {
      margin: 0;
      font-size: 16px;
      color: #999;
    }

    .card p {
      font-size: 22px;
      font-weight: bold;
      color: #333;
    }

    .content {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
    }

    .content .left,
    .content .right {
      flex: 1;
      min-width: 300px;
    }

    .trending {
      margin-top: 20px;
    }

    .trending ul {
      list-style: none;
      padding: 0;
    }

    .trending li {
      background: #fff;
      padding: 10px 15px;
      margin-bottom: 10px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      display: flex;
      justify-content: space-between;
    }

    canvas {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }

    @media (max-width: 768px) {
      .kpi-cards {
        flex-direction: column;
      }

      .content {
        flex-direction: column;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h2>CHAAT BHANDAR</h2>
<a href="dashboard.php">📊 Dashboard</a>
  <a href="orders.php">🛒 Orders</a>
  <a href="menu.php">🍴 Menu</a>
  <a href="analytics.php">📈 Analytics</a>
  <a href="feedback.php">💬 Feedback</a>
  <a href="settings.php">⚙️ Settings</a>
  <a href="logout.php" style="color:red;">🚪 Log Out</a>
  </div>

  <!-- Main Dashboard -->
  <div class="main">
    <div class="dashboard-header">
      <h1>Chaat Dashboard</h1>
    </div>

    <!-- KPI Cards -->
    <div class="kpi-cards">
      <div class="card">
        <h3>Today’s Orders</h3>
        <p><?= $todayOrders ?></p>
      </div>
      <div class="card">
        <h3>Total Revenue</h3>
        <p>₹<?= number_format($totalRevenue) ?></p>
      </div>
      <div class="card">
        <h3>Total Customers</h3>
        <p><?= $totalCustomers ?></p>
      </div>
      <div class="card">
        <h3>Sessions</h3>
        <p><?= $totalSessions ?></p>
      </div>
      <div class="card">
        <h3>Growth</h3>
        <p><?= $revenueGrowth ?>%</p>
      </div>
    </div>

    <!-- Content -->
    <div class="content">
      <!-- Left side -->
      <div class="left">
        <h3>Revenue Overview</h3>
        <canvas id="revenueChart" height="180"></canvas>

        <div class="trending">
          <h3>Trending Items</h3>
          <ul>
            <?php foreach ($trendingItems as $item): ?>
              <li>
                <span><?= $item['name'] ?> (<?= $item['category'] ?>)</span>
                <strong><?= $item['sales'] ?> Sales</strong>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <!-- Right side -->
      <div class="right">
        <h3>Customer Sessions</h3>
        <canvas id="sessionChart" height="180"></canvas>

        <h3 style="margin-top: 30px;">Order Status</h3>
        <canvas id="statusChart" height="180"></canvas>
      </div>
    </div>
  </div>

  <script>
    // Revenue Chart
    new Chart(document.getElementById('revenueChart'), {
      type: 'line',
      data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
          label: 'Revenue ₹',
          data: [5000, 7000, 6000, 10000, 9500, 12000, 15000],
          borderColor: '#f39c12',
          backgroundColor: 'rgba(243, 156, 18, 0.2)',
          fill: true,
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } }
      }
    });

    // Session Chart
    new Chart(document.getElementById('sessionChart'), {
      type: 'bar',
      data: {
        labels: ['10 AM', '12 PM', '2 PM', '4 PM', '6 PM', '8 PM'],
        datasets: [{
          label: 'Sessions',
          data: [30, 45, 60, 40, 70, 90],
          backgroundColor: '#3498db'
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } }
      }
    });

    // Order Status Chart
    new Chart(document.getElementById('statusChart'), {
      type: 'doughnut',
      data: {
        labels: ['Pending', 'Completed', 'Cancelled'],
        datasets: [{
          label: 'Orders',
          data: [10, 80, 10],
          backgroundColor: ['#e67e22', '#2ecc71', '#e74c3c']
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
      }
    });
  </script>
</body>
</html>
``