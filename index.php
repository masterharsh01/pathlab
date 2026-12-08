<?php require 'includes/db.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $s = $pdo->prepare('SELECT * FROM staff WHERE username=?'); $s->execute([$_POST['username']]); $u = $s->fetch();
  if ($u && password_verify($_POST['password'], $u['password'])) {
    $_SESSION['uid']=$u['staff_id']; $_SESSION['name']=$u['full_name']; $_SESSION['role']=$u['role'];
    header('Location: dashboard.php'); exit;
  }
  $err = 'Wrong username or password.';
} ?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>PathLab login</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet"></head><body>
<div class="container" style="max-width:420px;margin-top:10vh"><div class="card p-4">
<h3 class="fw-bold" style="color:var(--teal)">PathLab</h3><p class="text-muted">Pathology management system. Staff sign in.</p>
<?php if ($err): ?><div class="alert alert-danger"><?= e($err) ?></div><?php endif; ?>
<form method="post"><input class="form-control mb-2" name="username" placeholder="Username" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
<button class="btn w-100 text-white" style="background:var(--teal)">Sign in</button></form>
<hr><a href="track.php">Patient? Get your report online</a></div></div></body></html>
