<?php
$title='Application Details';require __DIR__.'/includes/header.php';$user=require_role('jobseeker');require __DIR__.'/config/database.php';
$id=(int)($_GET['id']??0);
$stmt=$db->prepare('SELECT ja.*,j.title,j.company_name,j.location,j.description,j.deadline FROM job_applications ja JOIN jobs j ON j.id=ja.job_id JOIN job_seekers js ON js.id=ja.job_seeker_id WHERE ja.id=? AND js.user_id=?');
$stmt->bind_param('ii',$id,$user['id']);$stmt->execute();$row=$stmt->get_result()->fetch_assoc();
if(!$row){echo '<div class="empty-state"><h2>Application not found</h2></div>';require __DIR__.'/includes/footer.php';exit;}
?>
<div class="page-heading"><div><span class="eyebrow"><?=e($row['reference_number'])?></span><h1><?=e($row['title'])?></h1><p><?=e($row['company_name'])?> &bull; <?=e($row['location'])?></p></div><span class="status <?=strtolower(str_replace(' ','-',$row['status']))?>"><?=e($row['status'])?></span></div>
<div class="detail-layout"><section class="detail-main"><h3>Submitted information</h3><p><strong>Name:</strong> <?=e($row['applicant_name'])?></p><p><strong>Email:</strong> <?=e($row['email'])?></p><p><strong>Mobile:</strong> <?=e($row['mobile'])?></p><p><strong>Qualification:</strong> <?=e($row['qualification'])?></p><p><strong>Skills:</strong> <?=e($row['skills'])?></p><p><strong>Experience:</strong> <?=nl2br(e($row['work_experience']))?></p><h3>Cover letter</h3><p><?=nl2br(e($row['cover_letter']))?></p></section><aside class="detail-side"><p><strong>Submitted</strong><br><?=e(date('d M Y, H:i',strtotime($row['applied_at'])))?></p><a class="button ghost" href="/CareerConnect/actions/download_resume.php?application=<?=$row['id']?>" target="_blank">View submitted resume</a></aside></div>
<?php require __DIR__.'/includes/footer.php'; ?>
