<?php include 'db.php'; ?>
<?php include 'auth.php'; ?>
<?php include 'db.php'; ?>

<?php

$haircut_price   = isset($_POST['haircut_price'])   ? $_POST['haircut_price']   : 150;
$haircolor_price = isset($_POST['haircolor_price']) ? $_POST['haircolor_price'] : 300;

if(isset($_POST['add'])){
  $name = $_POST['service_name'];
  $type = $_POST['service_type'];
  $price = $type === 'Haircut' ? $haircut_price : ($type === 'Hair Color' ? $haircolor_price : $_POST['price']);
  mysqli_query($conn,"INSERT INTO services (service_name,price,service_type) VALUES ('$name','$price','$type')");
}
if(isset($_GET['delete'])) mysqli_query($conn,"DELETE FROM services WHERE service_id='{$_GET['delete']}'");

$totalServices = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) c FROM services"))['c'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Services — TrimTrack</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
  <h2>✂ TrimTrack</h2>
  <ul>
    <li><a href="index.php">🏠 Dashboard</a></li>
    <li><a href="customers.php">👤 Customers</a></li>
    <li><a href="barbers.php">💈 Employees</a></li>
    <li><a href="services.php" class="active">🗂 Services</a></li>
    <li><a href="appointments.php">📅 Appointments</a></li>
    <li><a href="transactions.php">💳 Transactions</a></li>
    <li><a href="analytics.php">📊 Analytics</a></li>
    <li><a href="logout.php">🚪 Logout</a></li>
  </ul>
</div>

<div class="main">

  <div class="page-header">
    <div><h1>Services</h1><p>Manage your service menu & pricing</p></div>
    <span class="pill pill-gold"><?= $totalServices ?> Services</span>
  </div>

  <!-- PRICE SETTINGS -->
  <div class="card">
    <div class="card-header">
      <div><h2>Default Price Settings</h2><p>Auto-fills when adding Haircut or Hair Color</p></div>
      <span class="pill pill-gold">Settings</span>
    </div>
    <form method="POST">
      <div class="form-grid" style="grid-template-columns:1fr 1fr auto">
        <div class="form-group">
          <label>Haircut Price (₱)</label>
          <input type="number" name="haircut_price" value="<?= $haircut_price ?>">
        </div>
        <div class="form-group">
          <label>Hair Color Price (₱)</label>
          <input type="number" name="haircolor_price" value="<?= $haircolor_price ?>">
        </div>
        <div class="form-group" style="justify-content:flex-end">
          <button class="btn btn-ghost" type="submit">💾 Update Prices</button>
        </div>
      </div>
    </form>
  </div>

  <!-- ADD SERVICE -->
  <div class="card">
    <div class="card-header">
      <div><h2>Add Service</h2><p>Price auto-fills for Haircut & Hair Color</p></div>
      <span class="pill pill-gold">New Service</span>
    </div>
    <form method="POST">
      <div class="form-grid" style="grid-template-columns:1fr 1fr 1fr auto">
        <div class="form-group">
          <label>Category</label>
          <select name="service_type" id="service_type" required onchange="updateForm()">
            <option value="">Select Category</option>
            <option value="Haircut">Haircut</option>
            <option value="Hair Color">Hair Color</option>
            <option value="Others">Others</option>
          </select>
        </div>
        <div class="form-group">
          <label>Service Name</label>
          <input type="text" id="service_name" name="service_name" placeholder="Service Name" required>
        </div>
        <div class="form-group">
          <label>Price (₱)</label>
          <input type="number" id="price" name="price" placeholder="Auto or enter">
        </div>
        <div class="form-group" style="justify-content:flex-end">
          <button class="btn btn-gold" name="add">🗂 Add Service</button>
        </div>
      </div>
    </form>
  </div>

  <!-- SERVICES TABLE -->
  <div class="card">
    <div class="card-header">
      <div><h2>All Services</h2><p>Full service menu</p></div>
      <span class="pill pill-gold"><?= $totalServices ?> Total</span>
    </div>
    <?php $q = mysqli_query($conn,"SELECT * FROM services ORDER BY service_type, service_name"); ?>
    <?php if(!mysqli_num_rows($q)): ?>
      <div class="empty-state"><span>🗂</span>No services added yet.</div>
    <?php else: ?>
    <table class="trim-table">
      <thead><tr><th>#</th><th>Service</th><th>Category</th><th>Price</th><th>Action</th></tr></thead>
      <tbody>
      <?php while($r = mysqli_fetch_assoc($q)): ?>
      <tr>
        <td style="color:var(--muted)"><?= $r['service_id'] ?></td>
        <td class="td-name"><?= htmlspecialchars($r['service_name']) ?></td>
        <td><span class="pill <?= $r['service_type']==='Haircut' ? 'pill-green' : ($r['service_type']==='Hair Color' ? 'pill-gold' : 'pill-red') ?>"><?= $r['service_type'] ?></span></td>
        <td>₱<?= number_format($r['price'], 2) ?></td>
        <td><a class="btn btn-danger" href="?delete=<?= $r['service_id'] ?>" onclick="return confirm('Delete this service?')">Delete</a></td>
      </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </div>

</div>

<script>
function updateForm(){
  const type  = document.getElementById('service_type').value;
  const name  = document.getElementById('service_name');
  const price = document.getElementById('price');

  if(type === 'Haircut'){
    name.placeholder  = 'Haircut Name';
    price.value       = <?= $haircut_price ?>;
    price.readOnly    = true;
  } else if(type === 'Hair Color'){
    name.placeholder  = 'Color Palette Name';
    price.value       = <?= $haircolor_price ?>;
    price.readOnly    = true;
  } else {
    name.placeholder  = 'Type of Service';
    price.value       = '';
    price.readOnly    = false;
    price.placeholder = 'Enter Price';
  }
}
</script>
</body>
</html>