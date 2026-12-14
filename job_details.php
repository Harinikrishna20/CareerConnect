<?php
require __DIR__.'/includes/header.php';
require __DIR__.'/config/database.php';
$id=(int)($_GET['id']??0);
$stmt=$db->prepare('SELECT * FROM jobs WHERE id=?');
$stmt->bind_param('i',$id);$stmt->execute();$job=$stmt->get_result()->fetch_assoc();
if(!$job){echo '<div class="empty-state"><h2>Job not found</h2></div>';require __DIR__.'/includes/footer.php';exit;}
?>
<article class="detail-layout">
  <section class="detail-main"><span class="eyebrow"><?=e($job['employment_type'])?></span><h1><?=e($job['title'])?></h1><p class="company"><?=e($job['company_name'])?> &bull; <?=e($job['location'])?></p><h3>Job description</h3><p><?=nl2br(e($job['description']))?></p><h3>Requirements</h3><ul><li>Qualification: <?=e($job['qualification'])?></li><li>Experience: <?=e($job['experience_level'])?></li><li>Skills: <?=e($job['skills'])?></li></ul></section>
  <aside class="detail-side"><strong><?=e($job['salary_range'])?></strong><p>Apply by <?=e(date('d M Y',strtotime($job['deadline'])))?></p>
  <?php if($job['status']==='Open' && strtotime($job['deadline'])>=strtotime(date('Y-m-d'))): ?><a class="button primary" href="/CareerConnect/apply_job.php?id=<?=$job['id']?>">Apply now</a><?php else:?><span class="status rejected">Expired or closed</span><?php endif;?>
  <?php if(!empty($_SESSION['user'])&&$_SESSION['user']['role']==='jobseeker'): ?><form method="post" action="/CareerConnect/actions/save_job.php"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="job_id" value="<?=$job['id']?>"><button class="button ghost" type="submit">Save job</button></form><?php endif;?>
  </aside>
</article>
<?php require __DIR__.'/includes/footer.php'; ?>
