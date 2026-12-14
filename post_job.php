<?php
$title='Post Job';require __DIR__.'/includes/header.php';require_role('employer');
$error=flash('error');
?>
<div class="page-heading"><div><span class="eyebrow">Create listing</span><h1>Post a new job</h1></div></div>
<?php if($error):?><div class="alert error"><?=e($error)?></div><?php endif;?>
<section class="form-card"><form method="post" action="/CareerConnect/actions/post_job.php"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<div class="form-grid"><label>Job title<input name="title" required></label><label>Company name<input name="company_name" required></label><label>Location<input name="location" required></label><label>Employment type<select name="employment_type"><option>Full-time</option><option>Part-time</option><option>Internship</option></select></label><label>Experience level<select name="experience_level"><option>Fresher</option><option>Experienced</option></select></label><label>Salary range<input name="salary_range" placeholder="Example: 6-10 LPA"></label><label>Qualification<input name="qualification"></label><label>Application deadline<input type="date" name="deadline" required></label><label class="wide">Required skills<textarea name="skills"></textarea></label><label class="wide">Description<textarea name="description" rows="8" required></textarea></label></div><button class="button primary" type="submit">Publish job</button></form></section>
<?php require __DIR__.'/includes/footer.php'; ?>
