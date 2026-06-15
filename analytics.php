<?php include 'db.php'; ?>
<?php include 'auth.php'; ?>
<?php include 'db.php'; ?>

<?php

// Monthly Sales
$result = mysqli_query($conn,"SELECT DATE_FORMAT(created_at,'%Y-%m') AS month, SUM(amount) AS total FROM transactions GROUP BY month ORDER BY month ASC");
$months = []; $sales = [];
while($r = mysqli_fetch_assoc($result)){ $months[] = $r['month']; $sales[] = $r['total']; }
$totalSales = array_sum($sales);
$avgSale    = count($sales) ? $totalSales / count($sales) : 0;
$latest     = end($sales);
$prev       = count($sales) > 1 ? $sales[count($sales)-2] : 0;
$growth     = $prev ? (($latest - $prev) / $prev) * 100 : 0;

// Service Categories
$result = mysqli_query($conn,"SELECT COALESCE(s.service_type,'Others') AS type, COUNT(a.appointment_id) AS cnt FROM appointments a JOIN services s ON a.service_id=s.service_id GROUP BY type");
$cats = []; $catData = [];
while($r = mysqli_fetch_assoc($result)){ $cats[] = $r['type']; $catData[] = $r['cnt']; }
$totalAppts = array_sum($catData);

// Top Services
$result = mysqli_query($conn,"SELECT s.service_name, COUNT(a.appointment_id) AS cnt FROM appointments a JOIN services s ON a.service_id=s.service_id GROUP BY s.service_name ORDER BY cnt DESC");
$svcNames = []; $svcData = [];
while($r = mysqli_fetch_assoc($result)){ $svcNames[] = $r['service_name']; $svcData[] = $r['cnt']; }

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Analytics — TrimTrack</title>
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
    <li><a href="transactions.php">💳 Transactions</a></li>
    <li><a href="analytics.php" class="active">📊 Analytics</a></li>
    <li><a href="logout.php">🚪 Logout</a></li>
  </ul>
</div>

<div class="main">

  <div class="page-header">
    <div><h1>Analytics</h1><p>Business performance & service insights</p></div>
    <span class="pill pill-gold">Live Data</span>
  </div>

  <!-- KPI CARDS -->
  <div class="kpi-row col-4">
    <div class="kpi-card">
      <div class="kpi-icon">₱</div>
      <div class="kpi-label">Total Revenue</div>
      <div class="kpi-value">₱<?= number_format($totalSales,0) ?></div>
      <div class="kpi-sub">All time</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">📈</div>
      <div class="kpi-label">Avg Monthly Sales</div>
      <div class="kpi-value">₱<?= number_format($avgSale,0) ?></div>
      <div class="kpi-sub">
        <span class="<?= $growth >= 0 ? 'up' : 'down' ?>">
          <?= $growth >= 0 ? '▲' : '▼' ?> <?= number_format(abs($growth),1) ?>%
        </span> vs last month
      </div>
      <div class="sparkline-wrap"><canvas id="sparkline"></canvas></div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">📅</div>
      <div class="kpi-label">Total Appointments</div>
      <div class="kpi-value"><?= number_format($totalAppts) ?></div>
      <div class="kpi-sub">Across all services</div>
    </div>
    <div class="kpi-card">
      <div class="kpi-icon">✂</div>
      <div class="kpi-label">Top Service</div>
      <div class="kpi-value" style="font-size:16px"><?= htmlspecialchars($svcNames[0] ?? 'N/A') ?></div>
      <div class="kpi-sub">Most booked</div>
    </div>
  </div>

  <!-- CHARTS -->
  <div class="charts-grid">

    <div class="card chart-full">
      <div class="card-header">
        <div><h2>Monthly Sales Trend</h2><p>Revenue over time</p></div>
        <span class="pill pill-gold">Line</span>
      </div>
      <canvas id="salesChart" height="90"></canvas>
    </div>

    <div class="card">
      <div class="card-header">
        <div><h2>Service Categories</h2><p>Appointments by type</p></div>
        <span class="pill pill-gold">Bar</span>
      </div>
      <canvas id="catChart" height="200"></canvas>
    </div>

    <div class="card">
      <div class="card-header">
        <div><h2>Service Distribution</h2><p>Most booked services</p></div>
        <span class="pill pill-gold">Doughnut</span>
      </div>
      <canvas id="svcChart" height="200"></canvas>
      <div class="legend-row" id="svcLegend"></div>
    </div>

  </div>

  <!-- LEADERBOARD -->
  <div class="card">
    <div class="card-header">
      <div><h2>Service Leaderboard</h2><p>Ranked by total bookings</p></div>
      <span class="pill pill-gold">Top <?= count($svcNames) ?></span>
    </div>
    <table class="trim-table">
      <thead><tr><th>#</th><th>Service</th><th>Bookings</th><th>Share</th></tr></thead>
      <tbody>
      <?php
      $max = count($svcData) ? max($svcData) : 1;
      foreach($svcNames as $i => $name):
        $pct     = round($svcData[$i] / $max * 100);
        $sharePct = $totalAppts ? round($svcData[$i] / $totalAppts * 100, 1) : 0;
      ?>
      <tr>
        <td><span class="rank-badge <?= $i===0?'gold':'' ?>"><?= $i+1 ?></span></td>
        <td class="td-name"><?= htmlspecialchars($name) ?></td>
        <td><?= $svcData[$i] ?> <small style="color:var(--muted)">(<?= $sharePct ?>%)</small></td>
        <td style="width:200px"><div class="bar-track"><div class="bar-fill" style="width:<?= $pct ?>%"></div></div></td>
      </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

</div><!-- /main -->

<script>
Chart.defaults.color = '#7a7880';
Chart.defaults.borderColor = '#2a2a2e';
Chart.defaults.font.family = 'DM Sans, sans-serif';

const G  = '#c9a84c', GL = '#e4c87a';
const PAL = ['#c9a84c','#4caf82','#e05c5c','#6a8fc8','#b87fc4','#e08c5c','#5cb8b2'];
const TIP = { backgroundColor:'#1e1e21', borderColor:'#2a2a2e', borderWidth:1, titleColor:G, bodyColor:'#b0acb8', padding:12 };

const months = <?= json_encode($months) ?>;
const sales  = <?= json_encode($sales) ?>;
const cats   = <?= json_encode($cats) ?>;
const catData= <?= json_encode($catData) ?>;
const svcNames=<?= json_encode($svcNames) ?>;
const svcData= <?= json_encode($svcData) ?>;

// Sparkline
new Chart('sparkline',{ type:'line', data:{ labels:months, datasets:[{ data:sales, borderColor:G, borderWidth:2, pointRadius:0, fill:true, backgroundColor:'rgba(201,168,76,.08)', tension:.4 }]}, options:{ plugins:{legend:{display:false},tooltip:{enabled:false}}, scales:{x:{display:false},y:{display:false}}, animation:{duration:600} }});

// Sales line
new Chart('salesChart',{ type:'line', data:{ labels:months, datasets:[{ label:'Sales (₱)', data:sales, borderColor:G, borderWidth:2.5, pointBackgroundColor:G, pointBorderColor:'#0e0e0f', pointBorderWidth:2, pointRadius:5, pointHoverRadius:7, fill:true, backgroundColor:ctx=>{ const gr=ctx.chart.ctx.createLinearGradient(0,0,0,ctx.chart.height); gr.addColorStop(0,'rgba(201,168,76,.25)'); gr.addColorStop(1,'rgba(201,168,76,0)'); return gr; }, tension:.4 }]}, options:{ responsive:true, interaction:{mode:'index',intersect:false}, plugins:{legend:{display:false},tooltip:{...TIP,callbacks:{label:c=>' ₱'+c.parsed.y.toLocaleString()}}}, scales:{ x:{grid:{color:'#1e1e21'},ticks:{color:'#7a7880'}}, y:{grid:{color:'#1e1e21'},ticks:{color:'#7a7880',callback:v=>'₱'+v.toLocaleString()}} }, animation:{duration:900,easing:'easeInOutQuart'} }});

// Category bar
new Chart('catChart',{ type:'bar', data:{ labels:cats, datasets:[{ label:'Appointments', data:catData, backgroundColor:PAL.map(c=>c+'99'), borderColor:PAL, borderWidth:1.5, borderRadius:6, borderSkipped:false }]}, options:{ plugins:{legend:{display:false},tooltip:TIP}, scales:{ x:{grid:{display:false},ticks:{color:'#7a7880'}}, y:{grid:{color:'#1e1e21'},ticks:{color:'#7a7880',stepSize:1}} }, animation:{duration:900} }});

// Service doughnut
new Chart('svcChart',{ type:'doughnut', data:{ labels:svcNames, datasets:[{ data:svcData, backgroundColor:PAL.map(c=>c+'cc'), borderColor:'#161618', borderWidth:3, hoverOffset:8 }]}, options:{ cutout:'65%', plugins:{legend:{display:false},tooltip:TIP}, animation:{duration:900,animateScale:true} }});

// Custom legend
svcNames.forEach((l,i)=>{
  const el=document.createElement('div'); el.className='legend-item';
  el.innerHTML=`<span class="legend-dot" style="background:${PAL[i%PAL.length]}"></span>${l}`;
  document.getElementById('svcLegend').appendChild(el);
});
</script>
</body>
</html>