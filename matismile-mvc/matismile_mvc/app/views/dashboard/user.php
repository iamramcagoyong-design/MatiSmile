<?php $title = 'My dashboard'; ?>
<section class="page">
  <h1>Hello, <?= e($user['name']) ?></h1>
  <h2>Upcoming visits</h2>
  <?php if (!$next): ?>
    <p>No upcoming appointments. Find a clinic and book a time that works for you.</p>
  <?php else: foreach ($next as $n): ?>
    <p><b><?= e($n['service']) ?></b> at <?= e($n['clinic']) ?><br><?= fdate($n['appointment_date']) ?> at <?= ftime($n['appointment_time']) ?> <?= badge($n['status']) ?></p>
  <?php endforeach; endif; ?>
  <div class="row"><a class="btn" href="<?= url('clinic/index') ?>">Find a clinic</a><a class="btn ghost" href="<?= url('appointment/index') ?>">All appointments</a></div>
</section>
