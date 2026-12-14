<?php
$title='Saved Jobs';require __DIR__.'/includes/header.php';$user=require_role('jobseeker');require __DIR__.'/config/database.php';
$stmt=$db->prepare('SELECT id FROM job_seekers WHERE user_id=?');$stmt->bind_param('i',$user['id']);$stmt->execute();$seeker=$stmt->get_result()->fetch_assoc();
$stmt=$db->prepare('SELECT j.* FROM saved_jobs s JOIN jobs j ON j.id=s.job_id WHERE s.job_seeker_id=? ORDER BY s.saved_at DESC');$stmt->bind_param('i',$seeker['id']);$stmt->execute();$rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<div class="page-heading"><div><span class="eyebrow">Bookmarked</span><h1>Saved jobs</h1></div></div>
<div class="job-grid"><?php if(!$rows):?><div class="empty-state">No saved jobs.</div><?php endif;?><?php foreach($rows as $job):?><article class="job-card"><div class="job-card-head"><div class="logo"><?=e(substr($job['company_name'],0,1))?></div><span><?=e($job['employment_type'])?></span></div><h3><?=e($job['title'])?></h3><p><?=e($job['company_name'])?></p><div class="meta"><span><?=e($job['location'])?></span></div><a class="text-link" href="/CareerConnect/job_details.php?id=<?=$job['id']?>">View role</a><form method="post" action="/CareerConnect/actions/save_job.php"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="job_id" value="<?=$job['id']?>"><input type="hidden" name="action" value="remove"><button class="link-button" type="submit">Remove</button></form></article><?php endforeach;?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
