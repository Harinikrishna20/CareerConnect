<?php
$title='My Applications';require __DIR__.'/includes/header.php';$user=require_role('jobseeker');require __DIR__.'/config/database.php';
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
<section class="applications-tracking">
  <header class="tracking-header">
    <div><span class="tracking-eyebrow">TRACKING</span><h1><?= $statusFilter ? e($statusFilter).' applications' : 'My Applications' ?></h1></div>
    <?php if($statusFilter):?><a class="tracking-all-link" href="/CareerConnect/application_status.php">All applications <span aria-hidden="true">→</span></a><?php endif;?>
  </header>
  <div class="application-card-list">
    <?php if(!$rows):?><div class="applications-empty"><span aria-hidden="true">✦</span><strong>No applications yet</strong><p>Your applications will appear here once you apply for a role.</p><a href="/CareerConnect/jobs.php">Explore open jobs <span aria-hidden="true">→</span></a></div><?php endif;?>
    <?php foreach($rows as $row):
      $location=trim((string)$row['location']);
      $workMode='';
      if(preg_match('/^remote(?:\s*[-–—]\s*(.*))?$/i',$location,$matches)){
          $workMode='Remote';
          $location=trim($matches[1]??'');
      }elseif(preg_match('/^(.*?)\s*[-–—]\s*(hybrid|on[- ]?site)$/i',$location,$matches)){
          $location=trim($matches[1]);
          $workMode=preg_replace('/\s+/',' ',ucwords(strtolower($matches[2])));
      }elseif(preg_match('/^(hybrid|on[- ]?site)\s*[-–—]\s*(.+)$/i',$location,$matches)){
          $workMode=preg_replace('/\s+/',' ',ucwords(strtolower($matches[1])));
          $location=trim($matches[2]);
      }
    ?>
      <article class="application-card">
        <div class="application-card-heading">
          <span class="application-card-mark" aria-hidden="true">CC</span>
          <div class="application-card-title"><h2><?=e($row['title'])?></h2><p><?=e($row['company_name'])?></p></div>
        </div>
        <div class="application-card-status">
          <span class="status application-status <?=strtolower(str_replace(' ','-',$row['status']))?>"><?=e($row['status'])?></span>
        </div>
        <div class="application-card-details">
          <div><span>Location</span><strong><?=e($location!==''?$location:'Not provided')?></strong></div>
          <div><span>Work mode</span><strong><?=e($workMode!==''?$workMode:'Not specified')?></strong></div>
          <div><span>Reference</span><strong><?=e($row['reference_number'])?></strong></div>
        </div>
        <div class="application-card-actions">
          <a class="application-view-link" href="/CareerConnect/application_details.php?id=<?=$row['id']?>">View details <span aria-hidden="true">→</span></a>
          <?php if(in_array($row['status'],['Applied','Under Review'],true)):?>
            <form method="post" action="/CareerConnect/actions/withdraw_application.php" onsubmit="return confirm('Withdraw this application?')">
              <input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
              <input type="hidden" name="application_id" value="<?=$row['id']?>">
              <button class="application-withdraw-link" type="submit">Withdraw</button>
            </form>
          <?php endif;?>
        </div>
      </article>
    <?php endforeach;?>
  </div>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
