<?php include 'db.php'; ?>
<?php include 'auth.php'; ?>
<?php include 'db.php'; ?>

<?php

$totalSales    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(amount) total FROM transactions"))['total'] ?? 0;
$totalAppts    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM appointments"))['c'];
$totalCustomers= mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM customers"))['c'];
$totalBarbers  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM barbers WHERE status='Active'"))['c'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard — TrimTrack</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
  <h2>✂ TrimTrack</h2>
  <ul>
    <li><a href="index.php" class="active">🏠 Dashboard</a></li>
    <li><a href="customers.php">👤 Customers</a></li>
    <li><a href="barbers.php">💈 Employees</a></li>
    <li><a href="services.php">🗂 Services</a></li>
    <li><a href="appointments.php">📅 Appointments</a></li>
    <li><a href="transactions.php">💳 Transactions</a></li>
    <li><a href="analytics.php">📊 Analytics</a></li>
    <li><a href="logout.php">🚪 Logout</a></li>
  </ul>
</div>

<div class="main">

  <div class="page-header">
    <div><h1>Dashboard</h1><p>Welcome back — here's your shop at a glance</p></div>
    <span class="pill pill-gold"><?= date('M d, Y') ?></span>
  </div>

  <!-- KPI ROW -->
  <div class="kpi-row col-4">
    <div class="kpi-card">
      <div class="kpi-icon">₱</div>
      <div class="kpi-label">Total Sales</div>
      <div class="kpi-value">₱<?= number_format($totalSales, 0) ?></div>
      <div class="kpi-sub">All time revenue</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">📅</div>
      <div class="kpi-label">Appointments</div>
      <div class="kpi-value"><?= number_format($totalAppts) ?></div>
      <div class="kpi-sub">Total booked</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">👥</div>
      <div class="kpi-label">Customers</div>
      <div class="kpi-value"><?= number_format($totalCustomers) ?></div>
      <div class="kpi-sub">Registered clients</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">💈</div>
      <div class="kpi-label">Active Barbers</div>
      <div class="kpi-value"><?= $totalBarbers ?></div>
      <div class="kpi-sub">On the roster</div>
    </div>
  </div>

  <!-- AVAILABLE SERVICES -->
  <div class="card">
    <div class="card-header">
      <div><h2>Available Services</h2><p>Current menu & pricing</p></div>
      <a href="services.php" class="pill pill-gold" style="text-decoration:none">View All</a>
    </div>
    <?php $q = mysqli_query($conn,"SELECT * FROM services ORDER BY service_type, service_name"); ?>
    <?php if(!mysqli_num_rows($q)): ?>
      <div class="empty-state"><span>🗂</span>No services added yet.</div>
    <?php else: ?>
    <table class="trim-table">
      <thead><tr><th>Service Name</th><th>Service Type</th><th>Price</th></tr></thead>
      <tbody>
      <?php while($r = mysqli_fetch_assoc($q)): ?>
      <tr>
        <td class="td-name"><?= htmlspecialchars($r['service_name']) ?></td>
        <td><?= htmlspecialchars($r['service_type'] ?? 'Other') ?></td>
        <td>₱<?= number_format($r['price'], 2) ?></td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

  <!-- RECENT TRANSACTIONS -->
  <div class="card">
    <div class="card-header">
      <div><h2>Recent Transactions</h2><p>Latest payments received</p></div>
      <a href="transactions.php" class="pill pill-gold" style="text-decoration:none">View All</a>
    </div>
    <?php $q = mysqli_query($conn,"SELECT * FROM transactions ORDER BY payment_date DESC LIMIT 10"); ?>
    <?php if(!mysqli_num_rows($q)): ?>
      <div class="empty-state"><span>💳</span>No transactions yet.</div>
    <?php else: ?>
    <table class="trim-table">
      <thead><tr><th>#</th><th>Amount</th><th>Date</th></tr></thead>
      <tbody>
      <?php while($r = mysqli_fetch_assoc($q)): ?>
      <tr>
        <td style="color:var(--muted)"><?= $r['transaction_id'] ?></td>
        <td class="td-name">₱<?= number_format($r['amount'], 2) ?></td>
        <td><?= date('M d, Y', strtotime($r['payment_date'])) ?></td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

</div>
</body>
</html>