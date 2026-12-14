<?php
$title='Create Account';
require __DIR__.'/includes/header.php';
$error=flash('error');
?>
<div class="register-layout">
  <aside class="register-story">
    <span class="register-brand-mark">CC</span>
    <span class="register-eyebrow">WELCOME TO CAREERCONNECT</span>
    <h1>Your next chapter starts here.</h1>
    <p>One profile brings your job search, applications, and career opportunities together.</p>
    <div class="register-art" aria-hidden="true">
      <div class="register-art-ring ring-back"></div><div class="register-art-ring ring-front"></div>
      <div class="register-art-card"><span>YOUR CAREER<br>IS GOING PLACES</span><b>↗</b></div>
      <i class="register-art-star star-a">✦</i><i class="register-art-star star-b">✧</i>
    </div>
    <div class="register-benefits">
      <div><span>01</span><p><strong>Build your profile</strong><small>Show employers who you are.</small></p></div>
      <div><span>02</span><p><strong>Find your fit</strong><small>Explore roles that match your goals.</small></p></div>
      <div><span>03</span><p><strong>Move forward</strong><small>Track every step of your search.</small></p></div>
    </div>
    <div class="register-story-footer">A little closer to work you love.</div>
  </aside>

  <section class="register-panel">
    <div class="register-panel-heading">
      <span class="register-eyebrow">GET STARTED FOR FREE</span>
      <h2>Create your account</h2>
      <p>Choose your account type and tell us a little about yourself.</p>
    </div>
    <?php if($error): ?><div class="alert error" role="alert"><?=e($error)?></div><?php endif; ?>
    <div id="registerClientError" class="alert error" role="alert" hidden></div>

    <form id="registerForm" method="post" action="/CareerConnect/actions/register.php" novalidate>
      <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
      <fieldset class="register-role-picker">
        <legend>I'm here as</legend>
        <div class="register-role-options">
          <label class="register-role-card selected">
            <input type="radio" name="role" value="jobseeker" checked>
            <span class="role-card-icon">⌕</span>
            <span class="role-card-copy"><strong>Job seeker</strong><small>Find your next role</small></span>
            <span class="role-radio"></span>
          </label>
          <label class="register-role-card">
            <input type="radio" name="role" value="employer">
            <span class="role-card-icon employer-icon">✦</span>
            <span class="role-card-copy"><strong>Employer</strong><small>Find great people</small></span>
            <span class="role-radio"></span>
          </label>
        </div>
      </fieldset>

      <section class="register-form-section">
        <div class="register-section-title"><span>01</span><div><strong>Your details</strong><small>How can we reach you?</small></div></div>
        <div class="form-grid register-grid">
          <label>Full name<input name="name" autocomplete="name" placeholder="e.g. Alex Morgan" required></label>
          <label>Email address<input type="email" name="email" autocomplete="email" placeholder="you@example.com" required></label>
          <label>Mobile number<input name="mobile" autocomplete="tel" inputmode="tel" placeholder="+1 555 123 4567" required></label>
          <label>Password
            <span class="password-control"><input id="registerPassword" type="password" name="password" autocomplete="new-password" minlength="8" placeholder="At least 8 characters" required><button type="button" class="password-toggle" data-password-toggle="registerPassword" aria-label="Show password">Show</button></span>
          </label>
          <label>Confirm password
            <span class="password-control"><input id="registerConfirmPassword" type="password" name="confirm_password" autocomplete="new-password" placeholder="Enter it again" required><button type="button" class="password-toggle" data-password-toggle="registerConfirmPassword" aria-label="Show confirmation password">Show</button></span>
          </label>
        </div>
        <div class="password-meter" aria-live="polite"><div class="password-meter-track"><i></i><i></i><i></i><i></i></div><span id="passwordStrength">Use 8 or more characters for a stronger password.</span></div>
      </section>

      <section class="register-form-section jobseeker-fields">
        <div class="register-section-title"><span>02</span><div><strong>Professional profile</strong><small>Optional now—you can complete this later.</small></div></div>
        <div class="form-grid register-grid">
          <label>Date of birth<input type="date" name="date_of_birth"></label>
          <label>Gender<select name="gender"><option value="">Select if you wish</option><option>Female</option><option>Male</option><option>Non-binary</option><option>Prefer not to say</option></select></label>
          <label>Qualification<input name="qualification" placeholder="e.g. Bachelor's degree"></label>
          <label>Department / specialization<input name="department" placeholder="e.g. Computer Science"></label>
          <label>Experience level<select name="experience_level"><option>Fresher</option><option>Experienced</option></select></label>
          <label class="wide">Skills<textarea name="skills" rows="2" placeholder="Add skills separated by commas"></textarea></label>
          <label class="wide">Address<textarea name="address" rows="2" placeholder="City, region, or address"></textarea></label>
        </div>
      </section>

      <section class="register-form-section employer-fields" hidden>
        <div class="register-section-title"><span>02</span><div><strong>Company profile</strong><small>Help candidates get to know your organization.</small></div></div>
        <div class="form-grid register-grid">
          <label>Company name<input name="company_name" autocomplete="organization" placeholder="Your company" data-employer-required></label>
          <label>Website<input type="url" name="website" placeholder="https://example.com"></label>
          <label>Your designation<input name="designation" placeholder="e.g. Talent Partner"></label>
          <label class="wide">Company description<textarea name="company_description" rows="3" placeholder="What does your company do?"></textarea></label>
        </div>
      </section>

      <button class="button primary register-submit" type="submit">Create my account <span>→</span></button>
      <p class="register-signin">Already have an account? <a href="/CareerConnect/login.php">Sign in</a></p>
    </form>
  </section>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
