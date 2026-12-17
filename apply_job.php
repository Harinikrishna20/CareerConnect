<?php
require __DIR__.'/includes/header.php';
$user=require_role('jobseeker'); require __DIR__.'/config/database.php';
$jobId=(int)($_GET['id']??0);
$stmt=$db->prepare('SELECT id,title,company_name FROM jobs WHERE id=? AND status="Open" AND deadline>=CURDATE()');
$stmt->bind_param('i',$jobId);$stmt->execute();$job=$stmt->get_result()->fetch_assoc();
if(!$job){echo '<div class="empty-state"><h2>This job is unavailable</h2></div>';require __DIR__.'/includes/footer.php';exit;}
$stmt=$db->prepare('SELECT js.* FROM job_seekers js JOIN users u ON u.id=js.user_id WHERE u.id=?');
$stmt->bind_param('i',$user['id']);$stmt->execute();$seeker=$stmt->get_result()->fetch_assoc();
?>
<section class="application-page">
  <div class="application-glass">
    <header class="application-heading">
      <span class="application-eyebrow">APPLICATION</span>
      <h1><?=e($job['title'])?></h1>
      <p><?=e($job['company_name'])?></p>
    </header>
    <form class="application-form" id="applicationForm" method="post" action="/CareerConnect/actions/apply_job.php" enctype="multipart/form-data">
      <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
      <input type="hidden" name="job_id" value="<?=$job['id']?>">
      <div class="form-grid">
        <label>Applicant name<input name="applicant_name" value="<?=e($user['name'])?>" required></label>
        <label>Email<input type="email" name="email" value="<?=e($user['email'])?>" required></label>
        <label>Mobile number<input name="mobile" required></label>
        <label>Qualification<input name="qualification" value="<?=e($seeker['qualification'])?>" required></label>
        <label class="wide">Skills<textarea name="skills" required><?=e($seeker['skills'])?></textarea></label>
        <label class="wide">Work experience<textarea name="work_experience"><?=e($seeker['work_experience'])?></textarea></label>
        <label class="wide">Resume (PDF, max 2 MB)<input type="file" name="resume" accept=".pdf,application/pdf" required></label>
        <label class="wide">Cover letter<textarea name="cover_letter" rows="5"></textarea></label>
      </div>
      <button class="button primary" type="submit">Submit application</button>
    </form>
    <div id="applicationMessage" class="alert" hidden></div>
  </div>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
