<?php include 'db.php'; ?>
<?php include 'auth.php'; ?>
<?php include 'db.php'; ?>

<?php

if(isset($_POST['add'])){
  $name = trim($_POST['fullname']);
  $spec = trim($_POST['specialty']);
  if(preg_match("/^[a-zA-Z\s]+$/", $name))
    mysqli_query($conn,"INSERT INTO barbers (fullname,specialty) VALUES ('$name','$spec')");
}
if(isset($_GET['archive'])) mysqli_query($conn,"UPDATE barbers SET status='Archived' WHERE barber_id='{$_GET['archive']}'");
if(isset($_GET['delete']))  mysqli_query($conn,"DELETE FROM barbers WHERE barber_id='{$_GET['delete']}' AND status='Archived'");

$activeCount   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM barbers WHERE status='Active'"))['c'];
$archivedCount = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM barbers WHERE status='Archived'"))['c'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employees — TrimTrack</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
  <h2>✂ TrimTrack</h2>
  <ul>
    <li><a href="index.php">🏠 Dashboard</a></li>
    <li><a href="customers.php">👤 Customers</a></li>
    <li><a href="barbers.php" class="active">💈 Employees</a></li>
    <li><a href="services.php">🗂 Services</a></li>
    <li><a href="appointments.php">📅 Appointments</a></li>
    <li><a href="transactions.php">💳 Transactions</a></li>
    <li><a href="analytics.php">📊 Analytics</a></li>
    <li><a href="logout.php">🚪 Logout</a></li>
  </ul>
</div>

<div class="main">

  <div class="page-header">
    <div><h1>Employees</h1><p>Manage your barbers and their specialties</p></div>
  </div>

  <!-- KPI -->
  <div class="kpi-row col-3">
    <div class="kpi-card"><div class="kpi-icon">💈</div><div class="kpi-label">Total Staff</div><div class="kpi-value"><?= $activeCount + $archivedCount ?></div></div>
    <div class="kpi-card"><div class="kpi-icon">✅</div><div class="kpi-label">Active</div><div class="kpi-value"><?= $activeCount ?></div></div>
    <div class="kpi-card"><div class="kpi-icon">🗂</div><div class="kpi-label">Archived</div><div class="kpi-value"><?= $archivedCount ?></div></div>
  </div>

  <!-- ADD FORM -->
  <div class="card">
    <div class="card-header">
      <div><h2>Add Employee</h2><p>Letters only for name</p></div>
      <span class="pill pill-gold">New Staff</span>
    </div>
    <form method="POST">
      <div class="form-grid" style="grid-template-columns:1fr 1fr auto">
        <div class="form-group">
          <label>Full Name</label>
          <input type="text" name="fullname" placeholder="e.g. Juan dela Cruz" pattern="[A-Za-z ]+" title="Letters only" required>
        </div>
        <div class="form-group">
          <label>Specialty</label>
          <input type="text" name="specialty" placeholder="e.g. Fade, Color" required>
        </div>
        <div class="form-group" style="justify-content:flex-end">
          <button class="btn btn-gold" name="add">💈 Add Employee</button>
        </div>
      </div>
    </form>
  </div>

  <!-- ACTIVE -->
  <div class="card">
    <div class="card-header">
      <div><h2>Active Employees</h2><p>Currently on the roster</p></div>
      <span class="pill pill-green"><?= $activeCount ?> Active</span>
    </div>
    <?php $q = mysqli_query($conn,"SELECT * FROM barbers WHERE status='Active' ORDER BY fullname"); ?>
    <?php if(!mysqli_num_rows($q)): ?>
      <div class="empty-state"><span>💈</span>No active employees yet.</div>
    <?php else: ?>
    <table class="trim-table">
      <thead><tr><th>#</th><th>Name</th><th>Specialty</th><th>Action</th></tr></thead>
      <tbody>
      <?php while($r = mysqli_fetch_assoc($q)): ?>
      <tr>
        <td style="color:var(--muted)"><?= $r['barber_id'] ?></td>
        <td class="td-name"><?= htmlspecialchars($r['fullname']) ?></td>
        <td><?= htmlspecialchars($r['specialty']) ?></td>
        <td><a class="btn btn-ghost" href="?archive=<?= $r['barber_id'] ?>" onclick="return confirm('Archive this employee?')">Archive</a></td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

  <!-- ARCHIVED -->
  <div class="card">
    <div class="card-header">
      <div><h2>Archived Employees</h2><p>Removed from active roster</p></div>
      <span class="pill pill-red"><?= $archivedCount ?> Archived</span>
    </div>
    <?php $q = mysqli_query($conn,"SELECT * FROM barbers WHERE status='Archived' ORDER BY fullname"); ?>
    <?php if(!mysqli_num_rows($q)): ?>
      <div class="empty-state"><span>🗂</span>No archived employees.</div>
    <?php else: ?>
    <table class="trim-table">
      <thead><tr><th>#</th><th>Name</th><th>Specialty</th><th>Action</th></tr></thead>
      <tbody>
      <?php while($r = mysqli_fetch_assoc($q)): ?>
      <tr>
        <td style="color:var(--muted)"><?= $r['barber_id'] ?></td>
        <td class="td-name"><?= htmlspecialchars($r['fullname']) ?></td>
        <td><?= htmlspecialchars($r['specialty']) ?></td>
        <td><a class="btn btn-danger" href="?delete=<?= $r['barber_id'] ?>" onclick="return confirm('Delete permanently?')">Delete</a></td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

</div>
</body>
</html>