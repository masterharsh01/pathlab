<?php require 'includes/db.php'; $title='Bookings'; require 'includes/header.php';
$st=$_GET['status']??''; $sql="SELECT b.booking_id,b.booking_dt,b.status,b.home_collection,p.name,v.balance FROM booking b JOIN patient p USING(patient_id) JOIN v_bill v USING(booking_id)".($st?" WHERE b.status=".$pdo->quote($st):'')." ORDER BY b.booking_id DESC LIMIT 100";
$rows=$pdo->query($sql)->fetchAll(); ?>
<div class="d-flex justify-content-between mb-3"><h4>Bookings</h4><div class="btn-group">
<?php foreach([''=>'All','Booked'=>'Booked','Sample Collected'=>'Collected','Completed'=>'Completed'] as $k=>$l): ?><a class="btn btn-sm btn-outline-success <?= $st==$k?'active':'' ?>" href="?status=<?= urlencode($k) ?>"><?= $l ?></a><?php endforeach; ?></div></div>
<div class="card"><table class="table mb-0"><thead><tr><th>#</th><th>Patient</th><th>Date</th><th>Status</th><th>Due</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= $r['booking_id'] ?></td><td><?= e($r['name']) ?><?= $r['home_collection']?' <span class="badge bg-info">Home</span>':'' ?></td><td><?= e($r['booking_dt']) ?></td><td><?= e($r['status']) ?></td><td><?= money($r['balance']) ?></td>
<td><a href="results.php?id=<?= $r['booking_id'] ?>">Results</a> · <a href="bill.php?id=<?= $r['booking_id'] ?>">Bill</a></td></tr><?php endforeach; ?></tbody></table></div>
<?php require 'includes/footer.php';
