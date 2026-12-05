<?php
$title = 'Book at ' . $clinic['name'];
$scripts = '<script src="' . asset('js/book.js') . '"></script>';
?>
<div class="card wide">
  <h1>Book at <?= e($clinic['name']) ?></h1>
  <p class="muted"><?= e($clinic['address']) ?></p>
  <?php if (!$services): ?>
    <p>This clinic has not listed any services yet. Please check back soon.</p>
    <?php $scripts = ''; ?>
  <?php else: ?>
  <form method="post" action="<?= url('booking/store') ?>" id="bookform" data-clinic="<?= (int)$clinic['id'] ?>" novalidate>
    <?= csrf_field() ?><input type="hidden" name="clinic" value="<?= (int)$clinic['id'] ?>">
    <label for="service">Service</label>
    <select id="service" name="service" required>
      <?php foreach ($services as $s): ?>
        <option value="<?= $s['id'] ?>"><?= e($s['name']) ?> (<?= number_format($s['price'], 2) ?> PHP, <?= (int)$s['duration_minutes'] ?> min)</option>
      <?php endforeach; ?>
    </select>
    <label for="date">Date</label>
    <input id="date" name="date" type="date" min="<?= date('Y-m-d') ?>" required>
    <label for="time">Time</label>
    <select id="time" name="time" required></select>
    <p id="slotmsg" class="muted" role="status">Pick a date to see open times.</p>
    <p class="muted">Reservation fee: <?= peso(RESERVATION_FEE) ?>, paid online after you book.</p>
    <button class="btn" type="submit" disabled>Book and pay reservation fee</button>
  </form>
  <?php endif; ?>
</div>
