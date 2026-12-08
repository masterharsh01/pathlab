<?php require 'includes/db.php'; $title='Reports'; require 'includes/header.php';
$rev=$pdo->query("SELECT DATE_FORMAT(paid_at,'%Y-%m') m,SUM(amount) s FROM payment GROUP BY m ORDER BY m DESC LIMIT 6")->fetchAll();
$top=$pdo->query("SELECT t.name,COUNT(*) n,SUM(bt.price) s FROM booking_test bt JOIN test t USING(test_id) GROUP BY t.test_id ORDER BY n DESC LIMIT 5")->fetchAll();
$com=$pdo->query("SELECT d.name,COUNT(*) n,SUM(b.total_amount-b.discount) bus,SUM(b.total_amount-b.discount)*d.commission_pct/100 c FROM booking b JOIN doctor d USING(doctor_id) GROUP BY d.doctor_id HAVING n>0")->fetchAll();
$due=$pdo->query("SELECT p.name,p.phone,v.booking_id,v.balance FROM v_bill v JOIN patient p USING(patient_id) WHERE v.balance>0 ORDER BY v.balance DESC")->fetchAll();
function tbl($h,$rows,$f){ echo '<div class="card mb-4"><div class="card-header bg-white fw-bold">'.$h.'</div><table class="table mb-0"><tbody>'; foreach($rows as $r) echo '<tr>'.$f($r).'</tr>'; if(!$rows) echo '<tr><td class="text-muted">No data yet.</td></tr>'; echo '</tbody></table></div>'; } ?>
<div class="row"><div class="col-lg-6"><?php
tbl('Monthly collection',$rev,fn($r)=>'<td>'.e($r['m']).'</td><td class="text-end">'.money($r['s']).'</td>');
tbl('Most booked tests',$top,fn($r)=>'<td>'.e($r['name']).'</td><td>'.$r['n'].' bookings</td><td class="text-end">'.money($r['s']).'</td>'); ?></div>
<div class="col-lg-6"><?php
tbl('Referring doctor commission',$com,fn($r)=>'<td>'.e($r['name']).'</td><td>'.$r['n'].' bookings</td><td class="text-end">'.money($r['c']).'</td>');
tbl('Pending payments',$due,fn($r)=>'<td>'.e($r['name']).' ('.e($r['phone']).')</td><td><a href="bill.php?id='.$r['booking_id'].'">#'.$r['booking_id'].'</a></td><td class="text-end">'.money($r['balance']).'</td>'); ?></div></div>
<?php require 'includes/footer.php';
