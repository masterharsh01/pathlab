<?php require 'includes/db.php'; auth(); $id=(int)$_GET['id'];
if ($_SERVER['REQUEST_METHOD']=='POST') {
  if(isset($_POST['collect'])) { $pdo->prepare("UPDATE booking SET status='Sample Collected' WHERE booking_id=? AND status='Booked'")->execute([$id]); flash('Sample marked as collected.'); }
  else { $u=$pdo->prepare('UPDATE booking_test SET result_value=? WHERE bt_id=? AND booking_id=?');
    foreach($_POST['r']??[] as $bt=>$v) if($v!=='') $u->execute([$v,(int)$bt,$id]); flash('Results saved. Abnormal values are flagged automatically.'); }
  header("Location: results.php?id=$id"); exit;
}
$title='Enter results'; require 'includes/header.php';
$b=$pdo->prepare('SELECT b.*,p.name,p.phone FROM booking b JOIN patient p USING(patient_id) WHERE booking_id=?'); $b->execute([$id]); $b=$b->fetch(); if(!$b){echo 'Not found';exit;}
$t=$pdo->prepare('SELECT bt.*,t.name,t.unit,t.ref_low,t.ref_high FROM booking_test bt JOIN test t USING(test_id) WHERE booking_id=?'); $t->execute([$id]); $t=$t->fetchAll(); ?>
<h4>Booking #<?= $id ?> · <?= e($b['name']) ?> <span class="badge bg-secondary"><?= e($b['status']) ?></span></h4>
<?php if($b['status']=='Booked'): ?><form method="post" class="my-3"><button name="collect" value="1" class="btn btn-outline-success">Mark sample collected</button></form><?php endif; ?>
<form method="post"><div class="card my-3"><table class="table mb-0 align-middle"><thead><tr><th>Test</th><th>Result</th><th>Normal range</th><th>Flag</th></tr></thead><tbody>
<?php foreach($t as $r): ?><tr><td><?= e($r['name']) ?></td><td style="width:180px"><div class="input-group"><input class="form-control" type="number" step="any" name="r[<?= $r['bt_id'] ?>]" value="<?= e($r['result_value']) ?>"><span class="input-group-text"><?= e($r['unit']) ?></span></div></td>
<td><?= e($r['ref_low'].' – '.$r['ref_high']) ?></td><td class="flag-<?= $r['flag'] ?>"><?= $r['flag'] ?></td></tr><?php endforeach; ?></tbody></table></div>
<button class="btn btn-success">Save results</button>
<?php if($b['status']=='Completed'): ?> <a class="btn btn-outline-dark" href="report.php?id=<?= $id ?>">Open report</a>
<a class="btn btn-outline-success" target="_blank" href="https://wa.me/91<?= e($b['phone']) ?>?text=<?= urlencode('Your lab report #'.$id.' is ready. View: http://YOUR-SITE/track.php') ?>">Share on WhatsApp</a><?php endif; ?></form>
<?php require 'includes/footer.php';
