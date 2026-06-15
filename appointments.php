<?php include 'db.php'; ?>
<?php include 'auth.php'; ?>
<?php include 'db.php'; ?>

<?php

if(isset($_POST['add'])){
  $c=$_POST['customer_id']; $b=$_POST['barber_id']; $s=$_POST['service_id'];
  $d=$_POST['appointment_date']; $t=$_POST['appointment_time'];
  mysqli_query($conn,"INSERT INTO appointments (customer_id,barber_id,service_id,appointment_date,appointment_time,status) VALUES ('$c','$b','$s','$d','$t','Active')");
}
if(isset($_GET['archive'])) mysqli_query($conn,"UPDATE appointments SET status='Archived' WHERE appointment_id='{$_GET['archive']}'");
if(isset($_GET['delete']))  mysqli_query($conn,"DELETE FROM appointments WHERE appointment_id='{$_GET['delete']}' AND status='Archived'");

$activeCount   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM appointments WHERE status='Active'"))['c'];
$archivedCount = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM appointments WHERE status='Archived'"))['c'];
$todayCount    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM appointments WHERE status='Active' AND appointment_date=CURDATE()"))['c'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Appointments — TrimTrack</title>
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
    <li><a href="appointments.php" class="active">📅 Appointments</a></li>
    <li><a href="transactions.php">💳 Transactions</a></li>
    <li><a href="analytics.php">📊 Analytics</a></li>
    <li><a href="logout.php">🚪 Logout</a></li>
  </ul>
</div>

<div class="main">

  <div class="page-header">
    <div><h1>Appointments</h1><p>Book, manage, and review all appointments</p></div>
  </div>

  <!-- KPI -->
  <div class="kpi-row col-3">
    <div class="kpi-card"><div class="kpi-icon">📅</div><div class="kpi-label">Today</div><div class="kpi-value"><?= $todayCount ?></div></div>
    <div class="kpi-card"><div class="kpi-icon">✅</div><div class="kpi-label">Active</div><div class="kpi-value"><?= $activeCount ?></div></div>
    <div class="kpi-card"><div class="kpi-icon">🗂</div><div class="kpi-label">Archived</div><div class="kpi-value"><?= $archivedCount ?></div></div>
  </div>

  <!-- BOOK FORM -->
  <div class="card">
    <div class="card-header">
      <div><h2>Book an Appointment</h2><p>Fill in the details to schedule</p></div>
      <span class="pill pill-gold">New Booking</span>
    </div>
    <form method="POST">
      <div class="form-grid">
        <div class="form-group">
          <label>Customer</label>
          <select name="customer_id" required>
            <option value="">Select Customer</option>
            <?php $q=mysqli_query($conn,"SELECT * FROM customers WHERE status='Active' ORDER BY fullname"); while($r=mysqli_fetch_assoc($q)): ?>
            <option value="<?= $r['customer_id'] ?>"><?= htmlspecialchars($r['fullname']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Barber</label>
          <select name="barber_id" required>
            <option value="">Select Barber</option>
            <?php $q=mysqli_query($conn,"SELECT * FROM barbers WHERE status='Active' ORDER BY fullname"); while($r=mysqli_fetch_assoc($q)): ?>
            <option value="<?= $r['barber_id'] ?>"><?= htmlspecialchars($r['fullname']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Service</label>
          <select name="service_id" required>
            <option value="">Select Service</option>
            <?php $q=mysqli_query($conn,"SELECT * FROM services ORDER BY service_name"); while($r=mysqli_fetch_assoc($q)): ?>
            <option value="<?= $r['service_id'] ?>"><?= htmlspecialchars($r['service_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Date</label>
          <input type="date" name="appointment_date" min="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group">
          <label>Time</label>
          <input type="time" name="appointment_time" required>
        </div>
        <div class="form-group" style="justify-content:flex-end">
          <button class="btn btn-gold" name="add">📅 Book Appointment</button>
        </div>
      </div>
    </form>
  </div>

  <!-- ACTIVE -->
  <div class="card">
    <div class="card-header">
      <div><h2>Active Appointments</h2><p>Upcoming bookings</p></div>
      <span class="pill pill-green"><?= $activeCount ?> Active</span>
    </div>
    <?php
    $q=mysqli_query($conn,"SELECT a.*,c.fullname AS customer,b.fullname AS barber,s.service_name FROM appointments a JOIN customers c ON a.customer_id=c.customer_id JOIN barbers b ON a.barber_id=b.barber_id JOIN services s ON a.service_id=s.service_id WHERE a.status='Active' ORDER BY a.appointment_date,a.appointment_time");
    if(!mysqli_num_rows($q)): ?>
      <div class="empty-state"><span>📭</span>No active appointments.</div>
    <?php else: ?>
    <table class="trim-table">
      <thead><tr><th>Customer</th><th>Barber</th><th>Service</th><th>Date</th><th>Time</th><th>Action</th></tr></thead>
      <tbody>
      <?php while($r=mysqli_fetch_assoc($q)): ?>
      <tr>
        <td class="td-name"><?= htmlspecialchars($r['customer']) ?></td>
        <td><?= htmlspecialchars($r['barber']) ?></td>
        <td><?= htmlspecialchars($r['service_name']) ?></td>
        <td><?= date('M d, Y',strtotime($r['appointment_date'])) ?></td>
        <td><span class="time-pill"><?= date('h:i A',strtotime($r['appointment_time'])) ?></span></td>
        <td><a class="btn btn-ghost" href="?archive=<?= $r['appointment_id'] ?>" onclick="return confirm('Archive?')">Archive</a></td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

  <!-- HISTORY -->
  <div class="card">
    <div class="card-header">
      <div><h2>Appointment History</h2><p>Archived records</p></div>
      <span class="pill pill-red"><?= $archivedCount ?> Archived</span>
    </div>
    <?php
    $q=mysqli_query($conn,"SELECT a.*,c.fullname AS customer,b.fullname AS barber,s.service_name FROM appointments a JOIN customers c ON a.customer_id=c.customer_id JOIN barbers b ON a.barber_id=b.barber_id JOIN services s ON a.service_id=s.service_id WHERE a.status='Archived' ORDER BY a.appointment_date DESC");
    if(!mysqli_num_rows($q)): ?>
      <div class="empty-state"><span>🗂</span>No archived appointments yet.</div>
    <?php else: ?>
    <table class="trim-table">
      <thead><tr><th>Customer</th><th>Barber</th><th>Service</th><th>Date</th><th>Time</th><th>Action</th></tr></thead>
      <tbody>
      <?php while($r=mysqli_fetch_assoc($q)): ?>
      <tr>
        <td class="td-name"><?= htmlspecialchars($r['customer']) ?></td>
        <td><?= htmlspecialchars($r['barber']) ?></td>
        <td><?= htmlspecialchars($r['service_name']) ?></td>
        <td><?= date('M d, Y',strtotime($r['appointment_date'])) ?></td>
        <td><span class="time-pill"><?= date('h:i A',strtotime($r['appointment_time'])) ?></span></td>
        <td><a class="btn btn-danger" href="?delete=<?= $r['appointment_id'] ?>" onclick="return confirm('Delete permanently?')">Delete</a></td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

</div>
</body>
</html>