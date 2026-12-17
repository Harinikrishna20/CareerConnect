<?php
$title='Manage Jobs';require __DIR__.'/includes/header.php';$user=require_role('employer');require __DIR__.'/config/database.php';
$stmt=$db->prepare('SELECT * FROM jobs WHERE employer_id=? ORDER BY posted_at DESC');$stmt->bind_param('i',$user['id']);$stmt->execute();$jobs=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$success=flash('success'); ?>
<section class="employer-manage-jobs">
  <header class="employer-manage-header">
    <div><span class="employer-eyebrow">JOB MANAGEMENT</span><h1>Manage Your Job Listings</h1><p>Create, update and monitor your recruitment opportunities.</p></div>
    <div class="employer-manage-header-actions"><span class="employer-list-count"><?=count($jobs)?> <?=count($jobs)===1?'listing':'listings'?></span><a class="button primary" href="/CareerConnect/post_job.php">Post Job <span aria-hidden="true">→</span></a></div>
  </header>
  <?php if($success):?><div class="alert success"><?=e($success)?></div><?php endif;?>
  <div class="employer-job-grid">
    <?php foreach($jobs as $job): $companyInitial=strtoupper(substr(trim((string)$job['company_name']),0,1));?>
      <article class="manage-job-card">
        <span class="manage-job-company-mark" aria-hidden="true"><?=e($companyInitial)?></span>
        <h2><?=e($job['title'])?></h2>
        <p class="manage-job-company"><?=e($job['company_name'])?></p>
        <div class="manage-job-information">
          <div class="manage-job-info-row"><span>Location</span><strong><?=e($job['location']?:'Not specified')?></strong></div>
          <div class="manage-job-info-row"><span>Employment</span><strong class="manage-job-type"><?=e($job['employment_type'])?></strong></div>
          <div class="manage-job-info-row"><span>Status</span><strong class="status <?=strtolower(str_replace(' ','-',$job['status']))?>"><?=e($job['status'])?></strong></div>
          <div class="manage-job-info-row"><span>Salary</span><strong><?=e($job['salary_range']?:'Not specified')?></strong></div>
          <div class="manage-job-info-row"><span>Qualification</span><strong><?=e($job['qualification']?:'Not specified')?></strong></div>
          <div class="manage-job-info-row"><span>Deadline</span><strong><?=e($job['deadline']?:'Not set')?></strong></div>
          <div class="manage-job-info-row manage-job-long-info"><span>Required skills</span><strong><?=e($job['skills']?:'Not specified')?></strong></div>
          <div class="manage-job-info-row manage-job-long-info"><span>Description</span><strong><?=e($job['description']?:'No description provided')?></strong></div>
        </div>
        <div class="manage-job-actions">
          <details class="manage-job-edit">
            <summary class="button ghost">Edit Job</summary>
            <form class="manage-job-form" method="post" action="/CareerConnect/actions/update_job.php">
              <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
              <input type="hidden" name="job_id" value="<?=$job['id']?>">
              <div class="form-grid">
                <label>Job title<input name="title" value="<?=e($job['title'])?>" required></label>
                <label>Location<input name="location" value="<?=e($job['location'])?>"></label>
                <label>Employment type<select name="employment_type"><option <?=($job['employment_type']==='Full-time'?'selected':'')?>>Full-time</option><option <?=($job['employment_type']==='Part-time'?'selected':'')?>>Part-time</option><option <?=($job['employment_type']==='Internship'?'selected':'')?>>Internship</option></select></label>
                <label>Salary<input name="salary_range" value="<?=e($job['salary_range'])?>"></label>
                <label>Qualification<input name="qualification" value="<?=e($job['qualification'])?>"></label>
                <label>Deadline<input type="date" name="deadline" value="<?=e($job['deadline'])?>"></label>
                <label>Status<select name="status"><option <?=($job['status']==='Open'?'selected':'')?>>Open</option><option <?=($job['status']==='Closed'?'selected':'')?>>Closed</option></select></label>
                <label class="wide">Skills<textarea name="skills"><?=e($job['skills'])?></textarea></label>
                <label class="wide">Description<textarea name="description"><?=e($job['description'])?></textarea></label>
              </div>
              <div class="manage-job-form-actions"><button class="button primary" type="submit">Update Job</button><button class="button ghost manage-job-cancel" type="button">Cancel</button></div>
            </form>
          </details>
          <form class="manage-job-delete" method="post" action="/CareerConnect/actions/delete_job.php" onsubmit="return confirm('Delete this job?')">
            <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
            <input type="hidden" name="job_id" value="<?=$job['id']?>">
            <button class="button manage-delete-button" type="submit">Delete Job</button>
          </form>
        </div>
      </article>
    <?php endforeach;?>
    <?php if(!$jobs):?><div class="employer-job-empty">No jobs posted yet.</div><?php endif;?>
  </div>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
