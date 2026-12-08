<?php require 'includes/db.php'; auth();
if ($_SERVER['REQUEST_METHOD']=='POST') {
  $pdo->prepare('INSERT INTO patient(name,gender,dob,phone,email,address) VALUES(?,?,?,?,?,?)')
      ->execute([$_POST['name'],$_POST['gender'],$_POST['dob'],$_POST['phone'],$_POST['email'],$_POST['address']]);
  flash('Patient registered.'); header('Location: patients.php'); exit;
}
$title='Patients'; require 'includes/header.php'; ?>
<div class="row g-4"><div class="col-lg-4"><div class="card p-3"><h6>Register patient</h6>
<form method="post"><input class="form-control mb-2" name="name" placeholder="Full name" required>
<select class="form-select mb-2" name="gender"><option value="M">Male</option><option value="F">Female</option><option value="O">Other</option></select>
<input class="form-control mb-2" type="date" name="dob" required>
<input class="form-control mb-2" name="phone" placeholder="Phone" pattern="[0-9]{10}" title="10 digits" required>
<input class="form-control mb-2" type="email" name="email" placeholder="Email (optional)">
<input class="form-control mb-3" name="address" placeholder="Address">
<button class="btn btn-success w-100">Save patient</button></form></div></div>
<div class="col-lg-8"><input id="q" class="form-control mb-3" placeholder="Search by name or phone">
<div class="card"><table class="table mb-0"><thead><tr><th>Name</th><th>Gender</th><th>Phone</th><th></th></tr></thead><tbody id="rows"></tbody></table></div></div></div>
<?php $scripts = '<script>
function load(){$.getJSON("ajax/patients.php",{q:$("#q").val()},function(d){
 $("#rows").html(d.length?d.map(p=>`<tr><td>${$("<i>").text(p.name).html()}</td><td>${p.gender}</td><td>${p.phone}</td><td><a href="patient.php?id=${p.patient_id}">History</a></td></tr>`).join(""):"<tr><td colspan=4 class=text-muted>No patient found. Register one on the left.</td></tr>")})}
$("#q").on("keyup",load);load();</script>'; require 'includes/footer.php';
