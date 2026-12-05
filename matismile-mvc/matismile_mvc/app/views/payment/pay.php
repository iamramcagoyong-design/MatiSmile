<?php $title = 'Pay reservation fee'; ?>
<div class="card">
  <h1>Reservation fee</h1>
  <p><b><?= e($a['service']) ?></b> at <?= e($a['clinic']) ?><br><?= fdate($a['appointment_date']) ?> at <?= ftime($a['appointment_time']) ?></p>
  <p>Amount due: <b><?= peso($a['amount']) ?></b></p>
  <?php if ($error): ?>
    <div class="alert" role="alert"><?= e($error) ?></div>
    <a class="btn" href="<?= url('payment/pay', ['appt' => $a['id']]) ?>">Try again</a>
  <?php else: ?>
    <div class="alert">Demo mode: no real payment is made. Add a PayMongo test key in config/app.php for GCash, Maya, and card checkout.</div>
    <form method="post" action="<?= url('payment/pay') ?>"><?= csrf_field() ?><input type="hidden" name="appt" value="<?= (int)$a['id'] ?>"><button class="btn" type="submit">Pay now (demo)</button></form>
  <?php endif; ?>
  <p class="alt"><a href="<?= url('appointment/index') ?>">Pay later</a></p>
</div>
