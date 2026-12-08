<?php if($_SERVER['REQUEST_METHOD']=='POST'){ header('Location: report.php?id='.(int)$_POST['id'].'&phone='.urlencode($_POST['phone'])); exit; } ?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Get your report</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head><body>
<div class="container" style="max-width:420px;margin-top:10vh"><div class="card p-4"><h4 style="color:var(--teal)">Get your report online</h4>
<p class="text-muted">Enter the booking number from your receipt and the phone number you registered with.</p>
<form method="post"><input class="form-control mb-2" name="id" type="number" placeholder="Booking number" required>
<input class="form-control mb-3" name="phone" placeholder="Phone number" required><button class="btn w-100 text-white" style="background:var(--teal)">View report</button></form></div></div></body></html>
