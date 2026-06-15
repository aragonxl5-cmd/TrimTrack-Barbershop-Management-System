<?php include 'db.php'; ?>
<?php include 'auth.php'; ?>
<?php include 'db.php'; ?>

<?php

if(isset($_POST['add'])){
  $appt = $_POST['appointment_id'];
  $tip  = $_POST['tip_amount'] ?? 0;
  $data = mysqli_fetch_assoc(mysqli_query($conn,"SELECT services.price FROM appointments JOIN services ON appointments.service_id=services.service_id WHERE appointments.appointment_id='$appt'"));
  $price = $data['price'];
  $total = $price + $tip;
  mysqli_query($conn,"INSERT INTO transactions (appointment_id,amount,tip_amount,total_amount) VALUES ('$appt','$price','$tip','$total')");
}
if(isset($_GET['delete'])) mysqli_query($conn,"DELETE FROM transactions WHERE transaction_id='{$_GET['delete']}'");

$totalRevenue = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(total_amount) t FROM transactions"))['t'] ?? 0;
$totalTips    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT SUM(tip_amount) t FROM transactions"))['t'] ?? 0;
$totalCount   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM transactions"))['c'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transactions — TrimTrack</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
  <h2>✂ TrimTrack</h2>
  <ul>
    <li><a href="index.php">🏠 Dashboard</a></li>
    <li><a href="customers.php">👤 Customers</a></li>
    <li><a href="barbers.php">💈 Employees</a></li>
    <li><a href="services.php">🗂 Services</a></li>
    <li><a href="appointments.php">📅 Appointments</a></li>
    <li><a href="transactions.php" class="active">💳 Transactions</a></li>
    <li><a href="analytics.php">📊 Analytics</a></li>
    <li><a href="logout.php">🚪 Logout</a></li>
  </ul>
</div>

<div class="main">

  <div class="page-header">
    <div><h1>Transactions</h1><p>Record and review all payments</p></div>
  </div>

  <!-- KPI -->
  <div class="kpi-row col-3">
    <div class="kpi-card">
      <div class="kpi-icon">₱</div>
      <div class="kpi-label">Total Revenue</div>
      <div class="kpi-value">₱<?= number_format($totalRevenue, 2) ?></div>
      <div class="kpi-sub">All time</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">🤝</div>
      <div class="kpi-label">Total Tips</div>
      <div class="kpi-value">₱<?= number_format($totalTips, 2) ?></div>
      <div class="kpi-sub">From all transactions</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">🧾</div>
      <div class="kpi-label">Transactions</div>
      <div class="kpi-value"><?= $totalCount ?></div>
      <div class="kpi-sub">Total recorded</div>
    </div>
  </div>

  <!-- PAYMENT FORM -->
  <div class="card">
    <div class="card-header">
      <div><h2>Confirm Payment</h2><p>Select an appointment and add tip if any</p></div>
      <span class="pill pill-gold">New Payment</span>
    </div>
    <form method="POST">
      <div class="form-grid" style="grid-template-columns:2fr 1fr auto">
        <div class="form-group">
          <label>Appointment</label>
          <select name="appointment_id" required>
            <option value="">Select Appointment</option>
            <?php
            $q = mysqli_query($conn,"SELECT a.appointment_id, c.fullname, s.service_name, s.price FROM appointments a JOIN customers c ON a.customer_id=c.customer_id JOIN services s ON a.service_id=s.service_id ORDER BY a.appointment_id DESC");
            while($r = mysqli_fetch_assoc($q)): ?>
            <option value="<?= $r['appointment_id'] ?>">
              #<?= $r['appointment_id'] ?> — <?= htmlspecialchars($r['fullname']) ?> · <?= htmlspecialchars($r['service_name']) ?> (₱<?= number_format($r['price'],2) ?>)
            </option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Tip Amount (₱)</label>
          <input type="number" name="tip_amount" value="0" min="0">
        </div>
        <div class="form-group" style="justify-content:flex-end">
          <button class="btn btn-gold" name="add">💳 Confirm Payment</button>
        </div>
      </div>
    </form>
  </div>

  <!-- TRANSACTION HISTORY -->
  <div class="card">
    <div class="card-header">
      <div><h2>Transaction History</h2><p>All recorded payments</p></div>
      <span class="pill pill-gold"><?= $totalCount ?> Records</span>
    </div>
    <?php $q = mysqli_query($conn,"SELECT * FROM transactions ORDER BY payment_date DESC"); ?>
    <?php if(!mysqli_num_rows($q)): ?>
      <div class="empty-state"><span>🧾</span>No transactions recorded yet.</div>
    <?php else: ?>
    <table class="trim-table">
      <thead>
        <tr><th>#</th><th>Appt ID</th><th>Base Price</th><th>Tip</th><th>Total</th><th>Date</th><th>Action</th></tr>
      </thead>
      <tbody>
      <?php while($r = mysqli_fetch_assoc($q)): ?>
      <tr>
        <td style="color:var(--muted)"><?= $r['transaction_id'] ?></td>
        <td><?= $r['appointment_id'] ?></td>
        <td>₱<?= number_format($r['amount'], 2) ?></td>
        <td>₱<?= number_format($r['tip_amount'], 2) ?></td>
        <td class="td-name">₱<?= number_format($r['total_amount'], 2) ?></td>
        <td><?= date('M d, Y', strtotime($r['payment_date'])) ?></td>
        <td><a class="btn btn-danger" href="?delete=<?= $r['transaction_id'] ?>" onclick="return confirm('Delete transaction?')">Delete</a></td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

</div>
</body>
</html>