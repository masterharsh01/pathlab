<?php require 'includes/db.php'; $id=(int)$_GET['id'];
$b=$pdo->prepare('SELECT b.*,p.name,p.gender,p.dob,p.phone,d.name doc FROM booking b JOIN patient p USING(patient_id) LEFT JOIN doctor d USING(doctor_id) WHERE b.booking_id=?'); $b->execute([$id]); $b=$b->fetch();
$ok = $b && $b['status']=='Completed' && (!empty($_SESSION['uid']) || (($_GET['phone']??'')===$b['phone']));
if(!$ok){ http_response_code(403); echo 'Report not available. Check the booking number and phone, or wait until results are complete.'; exit; }
$t=$pdo->prepare('SELECT bt.result_value,bt.flag,t.name,t.unit,t.ref_low,t.ref_high FROM booking_test bt JOIN test t USING(test_id) WHERE booking_id=?'); $t->execute([$id]); $t=$t->fetchAll(); ?>
<!doctype html><html><head><meta charset="utf-8"><title>Report #<?= $id ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head><body><div class="paper my-3">
<h3 style="color:var(--teal)">PathLab Diagnostics</h3><hr>
<div class="row"><div class="col-6"><b><?= e($b['name']) ?></b><br><?= e($b['gender']) ?> · DOB <?= e($b['dob']) ?></div>
<div class="col-6 text-end">Report #<?= $id ?><br><?= e($b['booking_dt']) ?><br>Referred by: <?= e($b['doc']?:'Self') ?></div></div>
<table class="table mt-3"><thead><tr><th>Test</th><th>Result</th><th>Normal range</th></tr></thead><tbody>
<?php foreach($t as $r): ?><tr><td><?= e($r['name']) ?></td><td class="flag-<?= $r['flag'] ?>"><?= e($r['result_value'].' '.$r['unit']) ?><?= $r['flag']!='Normal'?' ('.$r['flag'].')':'' ?></td><td><?= e($r['ref_low'].' – '.$r['ref_high']) ?></td></tr><?php endforeach; ?></tbody></table>
<p class="small text-muted">High / Low values fall outside the reference range. Please consult your doctor.</p>
<button class="btn btn-outline-dark no-print" onclick="print()">Print / Save PDF</button></div></body></html>
