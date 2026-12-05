<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title ?? 'MatiSmile') ?> | MatiSmile</title>
<link rel="icon" href="<?= asset('assets/logo.svg') ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<?= $head ?? '' ?>
</head>
<body>
<header class="nav">
  <a class="brand" href="<?= url('home/index') ?>"><img src="<?= asset('assets/logo.svg') ?>" alt="" width="36" height="36"><span>MatiSmile</span></a>
  <nav>
    <a href="<?= url('clinic/index') ?>">Clinics</a>
    <?php if ($user): ?>
      <?php if ($user['role'] === 'user'): ?><a href="<?= url('appointment/index') ?>">My appointments</a><?php endif; ?>
      <a href="<?= url('dashboard/index') ?>">Dashboard</a>
      <a href="<?= url('auth/logout') ?>">Log out</a>
    <?php else: ?>
      <a href="<?= url('auth/login') ?>">Log in</a>
      <a class="btn" href="<?= url('auth/register') ?>">Create account</a>
    <?php endif; ?>
  </nav>
</header>
<?php if (!empty($adminNav)): ?>
<nav class="subnav" aria-label="Admin">
  <a href="<?= url('dashboard/index') ?>">Overview</a>
  <a href="<?= url('adminclinic/index') ?>">Clinics</a>
  <a href="<?= url('adminappointment/index') ?>">Appointments</a>
  <a href="<?= url('adminuser/index') ?>">Users</a>
  <a href="<?= url('adminpayment/index') ?>">Payments</a>
</nav>
<?php endif; ?>
<main>
<?php if ($flash): ?><div class="alert flash" role="status"><?= e($flash) ?></div><?php endif; ?>
<?= $content ?>
</main>
<footer class="foot">MatiSmile &middot; Dental clinics in Mati City</footer>
<?= $scripts ?? '' ?>
</body>
</html>
