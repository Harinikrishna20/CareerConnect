<?php
$title='Applicant Details';require __DIR__.'/includes/header.php';$user=require_role('employer');require __DIR__.'/config/database.php';
$id=(int)($_GET['id']??0);
$stmt=$db->prepare('SELECT ja.*,j.title,j.employer_id,u.name AS applicant_name,u.email,u.mobile,js.seeker_id,js.date_of_birth,js.gender,js.address,js.qualification AS profile_qualification,js.department,js.skills AS profile_skills,js.work_experience FROM job_applications ja JOIN jobs j ON j.id=ja.job_id JOIN job_seekers js ON js.id=ja.job_seeker_id JOIN users u ON u.id=js.user_id WHERE ja.id=? AND j.employer_id=?');
$stmt->bind_param('ii',$id,$user['id']);$stmt->execute();$row=$stmt->get_result()->fetch_assoc();
if(!$row){echo '<div class="empty-state"><h2>Applicant not found or unauthorized</h2></div>';require __DIR__.'/includes/footer.php';exit;}
?>
<div class="page-heading"><div><span class="eyebrow"><?=e($row['reference_number'])?></span><h1><?=e($row['applicant_name'])?></h1><p><?=e($row['title'])?></p></div></div>
<div class="detail-layout"><section class="detail-main"><h2>Application information</h2><p><strong>Email:</strong> <?=e($row['email'])?></p><p><strong>Mobile:</strong> <?=e($row['mobile'])?></p><p><strong>Qualification:</strong> <?=e($row['qualification'])?></p><p><strong>Department:</strong> <?=e($row['department'])?></p><p><strong>Skills:</strong> <?=e($row['skills'])?></p><p><strong>Work experience:</strong> <?=nl2br(e($row['work_experience']))?></p><h3>Cover letter</h3><p><?=nl2br(e($row['cover_letter']))?></p></section><aside class="detail-side"><span class="status <?=strtolower(str_replace(' ','-',$row['status']))?>"><?=e($row['status'])?></span><?php if($row['resume_path']):?><a class="button primary" href="/CareerConnect/actions/download_resume.php?application=<?=$row['id']?>" target="_blank">Download resume</a><?php endif;?></aside></div>
<?php require __DIR__.'/includes/footer.php'; ?>
