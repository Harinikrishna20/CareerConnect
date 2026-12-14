<?php
$title='Login';
require __DIR__.'/includes/header.php';
$error=flash('error');
$success=flash('success');
?>
<div class="register-layout login-layout">
  <aside class="register-story login-story">
    <span class="register-brand-mark">CC</span>
    <span class="register-eyebrow">YOUR CAREER, IN MOTION</span>
    <h1>Good to have you back.</h1>
    <p>Sign in to pick up where you left off and keep moving toward work that matters to you.</p>
    <div class="register-art" aria-hidden="true">
      <div class="register-art-ring ring-back"></div><div class="register-art-ring ring-front"></div>
      <div class="register-art-card"><span>WELCOME<br>BACK</span><b>↗</b></div>
      <i class="register-art-star star-a">✦</i><i class="register-art-star star-b">✧</i>
    </div>
    <div class="register-benefits">
      <div><span>01</span><p><strong>See your progress</strong><small>Check your latest application updates.</small></p></div>
      <div><span>02</span><p><strong>Find fresh opportunities</strong><small>Explore roles posted by employers.</small></p></div>
      <div><span>03</span><p><strong>Keep your momentum</strong><small>Your next step is waiting.</small></p></div>
    </div>
    <div class="register-story-footer">CareerConnect <b>·</b> Your professional home.</div>
  </aside>

  <section class="register-panel login-panel">
    <div class="register-panel-heading">
      <span class="register-eyebrow">SIGN IN TO CAREERCONNECT</span>
      <h2>Welcome back</h2>
      <p>Enter your account details to continue.</p>
    </div>
    <?php if($success): ?><div class="alert success" role="status"><?=e($success)?></div><?php endif; ?>
    <?php if($error): ?><div class="alert error" role="alert"><?=e($error)?></div><?php endif; ?>
    <form class="login-form" method="post" action="/CareerConnect/actions/login.php">
      <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
      <label>Email address
        <input type="email" name="email" autocomplete="email" placeholder="you@example.com" required>
      </label>
      <label>Password
        <span class="password-control"><input id="loginPassword" type="password" name="password" autocomplete="current-password" placeholder="Enter your password" required><button type="button" class="password-toggle" data-password-toggle="loginPassword" aria-label="Show password">Show</button></span>
      </label>
      <div class="login-helper"><span>Use the email you registered with.</span><a href="/CareerConnect/reset_password.php">Forgot password?</a></div>
      <button class="button primary login-submit" type="submit">Sign in <span>→</span></button>
    </form>
    <div class="login-divider"><span>NEW TO CAREERCONNECT?</span></div>
    <a class="login-create-account" href="/CareerConnect/register.php">Create an account <span>→</span></a>
  </section>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
