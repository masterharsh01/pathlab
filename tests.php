<?php require 'includes/db.php'; auth();
if ($_SERVER['REQUEST_METHOD']=='POST') {
  $n=fn($k)=>$_POST[$k]===''?null:$_POST[$k];
  $pdo->prepare('INSERT INTO test(category_id,name,sample_type,unit,ref_low,ref_high,price,tat_hours) VALUES(?,?,?,?,?,?,?,?)')
      ->execute([$_POST['category_id'],$_POST['name'],$_POST['sample_type'],$_POST['unit'],$n('ref_low'),$n('ref_high'),$_POST['price'],$_POST['tat_hours']]);
  flash('Test added.'); header('Location: tests.php'); exit;
}
$title='Tests'; require 'includes/header.php';
$cats=$pdo->query('SELECT * FROM test_category')->fetchAll();
$tests=$pdo->query('SELECT t.*,c.name cat FROM test t JOIN test_category c USING(category_id) ORDER BY c.name,t.name')->fetchAll(); ?>
<div class="row g-4"><div class="col-lg-4"><div class="card p-3"><h6>Add test</h6><form method="post">
<select class="form-select mb-2" name="category_id"><?php foreach($cats as $c): ?><option value="<?= $c['category_id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select>
<input class="form-control mb-2" name="name" placeholder="Test name" required>
<input class="form-control mb-2" name="sample_type" value="Blood">
<input class="form-control mb-2" name="unit" placeholder="Unit (mg/dL)">
<div class="d-flex gap-2 mb-2"><input class="form-control" name="ref_low" placeholder="Low" type="number" step="any"><input class="form-control" name="ref_high" placeholder="High" type="number" step="any"></div>
<input class="form-control mb-2" name="price" type="number" step="0.01" min="0" placeholder="Price" required>
<input class="form-control mb-3" name="tat_hours" type="number" value="24" min="1" title="Report time (hours)">
<button class="btn btn-success w-100">Save test</button></form></div></div>
<div class="col-lg-8"><div class="card"><table class="table mb-0"><thead><tr><th>Test</th><th>Category</th><th>Normal range</th><th>Price</th><th>Report in</th></tr></thead><tbody>
<?php foreach($tests as $t): ?><tr><td><?= e($t['name']) ?></td><td><?= e($t['cat']) ?></td><td><?= e($t['ref_low'].' – '.$t['ref_high'].' '.$t['unit']) ?></td><td><?= money($t['price']) ?></td><td><?= $t['tat_hours'] ?> h</td></tr><?php endforeach; ?>
</tbody></table></div></div></div>
<?php require 'includes/footer.php';
