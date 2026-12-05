<?php $title = 'Log in'; ?>
<div class="card">
  <h1>Log in</h1>
  <?php if ($error): ?><div class="alert" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" action="<?= url('auth/login') ?>" novalidate>
    <?= csrf_field() ?>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="email" required>
    <label for="password">Password</label>
    <input id="password" name="password" type="password" autocomplete="current-password" required>
    <button class="btn" type="submit">Log in</button>
  </form>
  <p class="alt">New here? <a href="<?= url('auth/register') ?>">Create an account</a></p>
</div>
