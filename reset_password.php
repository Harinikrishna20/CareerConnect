<?php
$title='Reset Password';require __DIR__.'/includes/header.php';
$error=flash('error');$success=flash('success');
?>
<div class="auth-layout"><section class="auth-card narrow">
  <span class="eyebrow">Account recovery</span><h1>Reset password</h1>
  <?php if($success):?><div class="alert success"><?=e($success)?></div><?php endif;?>
  <?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
  <form method="post" action="/CareerConnect/actions/reset_password.php">
    <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
    <label>Email address<input type="email" name="email" required></label>
    <label>New password<input type="password" name="password" minlength="8" required></label>
    <label>Confirm new password<input type="password" name="confirm_password" minlength="8" required></label>
    <button class="button primary" type="submit">Update password</button>
  </form>
  <p class="muted"><a href="/CareerConnect/login.php">Back to login</a></p>
</section></div>
<?php require __DIR__.'/includes/footer.php'; ?>
