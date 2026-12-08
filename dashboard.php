<?php require 'includes/db.php'; $title='Dashboard'; require 'includes/header.php';
$q = fn($sql) => $pdo->query($sql)->fetchColumn();
$today = $q("SELECT COUNT(*) FROM booking WHERE DATE(booking_dt)=CURDATE()");
$pending = $q("SELECT COUNT(*) FROM booking WHERE status<>'Completed'");
$rev = $q("SELECT IFNULL(SUM(amount),0) FROM payment WHERE DATE(paid_at)=CURDATE()");
$dues = $q("SELECT IFNULL(SUM(balance),0) FROM v_bill WHERE balance>0");
$abn = $q("SELECT COUNT(*) FROM booking_test bt JOIN booking b USING(booking_id) WHERE bt.flag IN ('High','Low') AND DATE(b.booking_dt)=CURDATE()");
$days = $pdo->query("SELECT DATE(paid_at) d, SUM(amount) s FROM payment WHERE paid_at>=CURDATE()-INTERVAL 6 DAY GROUP BY d ORDER BY d")->fetchAll(); ?>
<h4 class="mb-3">Dashboard</h4>
<div class="row g-3 mb-4">
<?php foreach ([['Bookings today',$today],['Reports pending',$pending],['Collected today',money($rev)],['Outstanding dues',money($dues)],['Abnormal results today',$abn]] as [$l,$v]): ?>
<div class="col-6 col-lg"><div class="stat"><b><?= $v ?></b><?= $l ?></div></div><?php endforeach; ?></div>
<div class="card p-3"><h6>Collections, last 7 days</h6><canvas id="c" height="90"></canvas></div>
<?php $scripts = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script><script>new Chart(document.getElementById("c"),{type:"bar",data:{labels:'.json_encode(array_column($days,'d')).',datasets:[{label:"Rs",data:'.json_encode(array_map("floatval",array_column($days,'s'))).',backgroundColor:"#0f766e"}]},options:{plugins:{legend:{display:false}}}})</script>';
require 'includes/footer.php';
