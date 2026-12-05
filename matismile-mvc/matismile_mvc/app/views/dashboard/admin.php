<?php $title = 'Admin dashboard'; ?>
<section class="page">
  <h1>Admin dashboard</h1>
  <p>Signed in as <?= e($user['name']) ?>.</p>
  <div class="stats">
    <?php foreach ($stats as $label => $n): ?><div class="stat"><b><?= $n ?></b><?= e($label) ?></div><?php endforeach; ?>
  </div>
</section>
