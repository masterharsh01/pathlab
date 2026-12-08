<?php require 'includes/db.php'; auth(); $id=(int)$_GET['id'];
if ($_SERVER['REQUEST_METHOD']=='POST' && (float)$_POST['amount']>0) {
  $pdo->prepare('INSERT INTO payment(booking_id,amount,mode) VALUES(?,?,?)')->execute([$id,(float)$_POST['amount'],$_POST['mode']]); flash('Payment recorded.'); header("Location: bill.php?id=$id"); exit; }
$title='Bill'; require 'includes/header.php';
$b=$pdo->prepare('SELECT b.*,p.name,p.phone,v.paid,v.balance FROM booking b JOIN patient p USING(patient_id) JOIN v_bill v USING(booking_id) WHERE b.booking_id=?'); $b->execute([$id]); $b=$b->fetch(); if(!$b){echo 'Not found';exit;}
$t=$pdo->prepare('SELECT t.name,bt.price FROM booking_test bt JOIN test t USING(test_id) WHERE booking_id=?'); $t->execute([$id]); $t=$t->fetchAll(); ?>
<div class="paper card"><h4 style="color:var(--teal)">PathLab · Invoice #<?= $id ?></h4>
<p><?= e($b['name']) ?> · <?= e($b['phone']) ?><br><?= e($b['booking_dt']) ?></p>
<table class="table"><?php foreach($t as $r): ?><tr><td><?= e($r['name']) ?></td><td class="text-end"><?= money($r['price']) ?></td></tr><?php endforeach; ?>
<tr><td>Total</td><td class="text-end"><?= money($b['total_amount']) ?></td></tr><tr><td>Discount</td><td class="text-end">− <?= money($b['discount']) ?></td></tr>
<tr><td>Paid</td><td class="text-end"><?= money($b['paid']) ?></td></tr><tr class="fw-bold"><td>Balance due</td><td class="text-end"><?= money($b['balance']) ?></td></tr></table>
<?php if($b['balance']>0): ?><form method="post" class="d-flex gap-2 no-print"><input class="form-control" type="number" step="0.01" name="amount" value="<?= $b['balance'] ?>"><select name="mode" class="form-select w-auto"><option>Cash</option><option>UPI</option><option>Card</option></select><button class="btn btn-success">Record payment</button></form><?php endif; ?>
<button class="btn btn-outline-dark mt-3 no-print" onclick="print()">Print invoice</button></div>
<?php require 'includes/footer.php';
