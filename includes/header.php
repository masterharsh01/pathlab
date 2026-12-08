<?php auth(); $page = basename($_SERVER['PHP_SELF']); ?>
<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'PathLab') ?> · PathLab</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-dark pl-nav no-print"><div class="container">
<a class="navbar-brand fw-bold" href="dashboard.php">PathLab</a>
<button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nv"><span class="navbar-toggler-icon"></span></button>
<div class="collapse navbar-collapse" id="nv"><ul class="navbar-nav me-auto">
<?php foreach (['dashboard.php'=>'Dashboard','patients.php'=>'Patients','booking.php'=>'New booking','bookings.php'=>'Bookings','tests.php'=>'Tests','reports.php'=>'Reports'] as $f=>$l): ?>
<li class="nav-item"><a class="nav-link <?= $page==$f?'active':'' ?>" href="<?= $f ?>"><?= $l ?></a></li>
<?php endforeach; ?></ul>
<span class="navbar-text me-3"><?= e($_SESSION['name']) ?> (<?= e($_SESSION['role']) ?>)</span>
<a class="btn btn-sm btn-outline-light" href="logout.php">Log out</a></div></div></nav>
<main class="container py-4">
<?php if ($m = flash()): ?><div class="alert alert-success no-print"><?= e($m) ?></div><?php endif; ?>
