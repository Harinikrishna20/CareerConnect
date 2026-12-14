<?php
$title='Application Status';require __DIR__.'/includes/header.php';$user=require_role('jobseeker');require __DIR__.'/config/database.php';
$stmt=$db->prepare('SELECT id FROM job_seekers WHERE user_id=?');$stmt->bind_param('i',$user['id']);$stmt->execute();$seeker=$stmt->get_result()->fetch_assoc();
$allowedStatuses=['Applied','Under Review','Shortlisted','Interview Scheduled','Selected','Rejected','Withdrawn'];
$statusFilter=trim((string)($_GET['status']??''));
if(in_array($statusFilter,$allowedStatuses,true)){
    $stmt=$db->prepare('SELECT ja.*,j.title,j.company_name,j.location FROM job_applications ja JOIN jobs j ON j.id=ja.job_id WHERE ja.job_seeker_id=? AND ja.status=? ORDER BY ja.applied_at DESC');
    $stmt->bind_param('is',$seeker['id'],$statusFilter);
}else{
    $statusFilter='';
    $stmt=$db->prepare('SELECT ja.*,j.title,j.company_name,j.location FROM job_applications ja JOIN jobs j ON j.id=ja.job_id WHERE ja.job_seeker_id=? ORDER BY ja.applied_at DESC');
    $stmt->bind_param('i',$seeker['id']);
}
$stmt->execute();$rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<div class="page-heading"><div><span class="eyebrow">Tracking</span><h1><?= $statusFilter ? e($statusFilter).' applications' : 'My applications' ?></h1></div><?php if($statusFilter):?><a class="button ghost small" href="/CareerConnect/application_status.php">All applications</a><?php endif;?></div>
<div class="list-card"><?php if(!$rows):?><div class="empty-state">No applications yet.</div><?php endif;?><?php foreach($rows as $row):?><article class="application-row"><div><strong><?=e($row['title'])?></strong><span><?=e($row['company_name'])?> &bull; <?=e($row['location'])?></span><small>Reference: <?=e($row['reference_number'])?></small></div><div><span class="status <?=strtolower(str_replace(' ','-',$row['status']))?>"><?=e($row['status'])?></span><a class="text-link" href="/CareerConnect/application_details.php?id=<?=$row['id']?>">View details</a><?php if(in_array($row['status'],['Applied','Under Review'],true)):?><form method="post" action="/CareerConnect/actions/withdraw_application.php" onsubmit="return confirm('Withdraw this application?')"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="application_id" value="<?=$row['id']?>"><button class="link-button" type="submit">Withdraw</button></form><?php endif;?></div></article><?php endforeach;?></div>
<?php require __DIR__.'/includes/footer.php'; ?>
