<?php require 'includes/db.php'; auth();
if ($_SERVER['REQUEST_METHOD']=='POST') {
  $tests=$_POST['tests']??[]; $pid=(int)$_POST['patient_id'];
  if(!$pid||!$tests){ flash('Choose a patient and at least one test.'); header('Location: booking.php'); exit; }
  try {
    $pdo->beginTransaction();
    $pdo->prepare('INSERT INTO booking(patient_id,doctor_id,staff_id,home_collection,discount) VALUES(?,?,?,?,?)')
        ->execute([$pid,$_POST['doctor_id']?:null,$_SESSION['uid'],isset($_POST['home'])?1:0,(float)$_POST['discount']]);
    $bid=$pdo->lastInsertId();
    $ins=$pdo->prepare('INSERT INTO booking_test(booking_id,test_id,price) SELECT ?,test_id,price FROM test WHERE test_id=?');
    foreach($tests as $t) $ins->execute([$bid,(int)$t]);
    if((float)$_POST['paid']>0) $pdo->prepare('INSERT INTO payment(booking_id,amount,mode) VALUES(?,?,?)')->execute([$bid,(float)$_POST['paid'],$_POST['mode']]);
    $pdo->commit(); flash("Booking #$bid created."); header("Location: bill.php?id=$bid"); exit;
  } catch (Exception $ex) { $pdo->rollBack(); flash('Could not save booking: '.$ex->getMessage()); header('Location: booking.php'); exit; }
}
$title='New booking'; require 'includes/header.php';
$docs=$pdo->query('SELECT * FROM doctor ORDER BY name')->fetchAll();
$tests=$pdo->query('SELECT t.*,c.name cat FROM test t JOIN test_category c USING(category_id) ORDER BY c.name,t.name')->fetchAll(); ?>
<h4 class="mb-3">New booking</h4>
<form method="post"><input type="hidden" name="patient_id" id="pid">
<div class="row g-4"><div class="col-lg-5"><div class="card p-3 mb-3"><h6>1. Patient</h6>
<input id="pq" class="form-control" placeholder="Type name or phone" autocomplete="off"><div id="plist" class="list-group mt-2"></div>
<div id="chosen" class="mt-2 fw-bold text-success"></div><a href="patients.php" class="small">Not registered? Add patient</a></div>
<div class="card p-3"><h6>2. Details</h6>
<select name="doctor_id" class="form-select mb-2"><option value="">Referred by: self</option><?php foreach($docs as $d): ?><option value="<?= $d['doctor_id'] ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select>
<div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="home" id="h"><label for="h" class="form-check-label">Home sample collection</label></div>
<input class="form-control mb-2" type="number" min="0" step="0.01" name="discount" id="disc" value="0" placeholder="Discount">
<div class="d-flex gap-2"><input class="form-control" type="number" min="0" step="0.01" name="paid" value="0" placeholder="Paid now">
<select name="mode" class="form-select"><option>Cash</option><option>UPI</option><option>Card</option></select></div></div></div>
<div class="col-lg-7"><div class="card p-3"><h6>3. Tests</h6><div class="row">
<?php foreach($tests as $t): ?><div class="col-md-6"><label class="d-block border rounded p-2 mb-2"><input type="checkbox" class="tchk" name="tests[]" value="<?= $t['test_id'] ?>" data-p="<?= $t['price'] ?>"> <?= e($t['name']) ?> <span class="float-end text-muted"><?= money($t['price']) ?></span></label></div><?php endforeach; ?></div>
<div class="d-flex justify-content-between align-items-center mt-2"><div>Total <b id="tot">₹0.00</b> · Payable <b id="net">₹0.00</b></div><button class="btn btn-success">Create booking</button></div></div></div></div></form>
<?php $scripts='<script>
$("#pq").on("keyup",function(){$.getJSON("ajax/patients.php",{q:this.value},function(d){$("#plist").html(d.map(p=>`<button type="button" class="list-group-item list-group-item-action" data-id="${p.patient_id}" data-n="${$("<i>").text(p.name).html()}">${$("<i>").text(p.name).html()} · ${p.phone}</button>`).join(""))})});
$("#plist").on("click","button",function(){$("#pid").val($(this).data("id"));$("#chosen").text("Selected: "+$(this).data("n"));$("#plist").empty()});
function calc(){let s=0;$(".tchk:checked").each(function(){s+=+$(this).data("p")});$("#tot").text("₹"+s.toFixed(2));$("#net").text("₹"+Math.max(0,s-(+$("#disc").val()||0)).toFixed(2))}
$(".tchk,#disc").on("input change",calc);</script>'; require 'includes/footer.php';
