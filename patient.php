<?php require 'includes/db.php'; auth(); $id=(int)$_GET['id'];
$p=$pdo->prepare('SELECT * FROM patient WHERE patient_id=?'); $p->execute([$id]); $p=$p->fetch(); if(!$p){header('Location: patients.php');exit;}
$title='Patient history'; require 'includes/header.php';
$h=$pdo->prepare("SELECT b.booking_id,b.booking_dt,b.status,t.name test,bt.result_value,t.unit,bt.flag FROM booking b JOIN booking_test bt USING(booking_id) JOIN test t USING(test_id) WHERE b.patient_id=? ORDER BY b.booking_dt DESC"); $h->execute([$id]); $h=$h->fetchAll();
$tr=[]; foreach(array_reverse($h) as $r) if($r['result_value']!==null) $tr[$r['test']][]=['d'=>substr($r['booking_dt'],0,10),'v'=>(float)$r['result_value']]; ?>
<h4><?= e($p['name']) ?> <small class="text-muted"><?= e($p['phone']) ?> · <?= e($p['gender']) ?> · DOB <?= e($p['dob']) ?></small></h4>
<div class="card p-3 my-3"><div class="d-flex gap-2 mb-2"><b>Result trend</b>
<select id="ts" class="form-select form-select-sm w-auto"><?php foreach($tr as $k=>$_): ?><option><?= e($k) ?></option><?php endforeach; ?></select></div>
<?php if(!$tr): ?><span class="text-muted">No results yet.</span><?php endif; ?><canvas id="c" height="80"></canvas></div>
<div class="card"><table class="table mb-0"><thead><tr><th>Booking</th><th>Date</th><th>Test</th><th>Result</th><th>Flag</th></tr></thead><tbody>
<?php foreach($h as $r): ?><tr><td><a href="results.php?id=<?= $r['booking_id'] ?>">#<?= $r['booking_id'] ?></a></td><td><?= e(substr($r['booking_dt'],0,10)) ?></td><td><?= e($r['test']) ?></td>
<td><?= $r['result_value']===null?'—':e($r['result_value'].' '.$r['unit']) ?></td><td class="flag-<?= $r['flag'] ?>"><?= $r['flag'] ?></td></tr><?php endforeach; ?></tbody></table></div>
<?php $scripts='<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script><script>const T='.json_encode($tr).';let ch;
function draw(){const k=$("#ts").val();if(!k)return;const d=T[k];if(ch)ch.destroy();ch=new Chart($("#c"),{type:"line",data:{labels:d.map(x=>x.d),datasets:[{label:k,data:d.map(x=>x.v),borderColor:"#0f766e",tension:.2}]}})}
$("#ts").on("change",draw);draw();</script>'; require 'includes/footer.php';
