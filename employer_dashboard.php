<?php
$title='Employer Dashboard';require __DIR__.'/includes/header.php';$user=require_role('employer');require __DIR__.'/config/database.php';
$stmt=$db->prepare('SELECT COUNT(*) c FROM jobs WHERE employer_id=? AND status="Open" AND deadline>=CURDATE()');$stmt->bind_param('i',$user['id']);$stmt->execute();$jobs=$stmt->get_result()->fetch_assoc()['c'];
$stmt=$db->prepare('SELECT COUNT(*) c FROM job_applications ja JOIN jobs j ON j.id=ja.job_id WHERE j.employer_id=?');$stmt->bind_param('i',$user['id']);$stmt->execute();$apps=$stmt->get_result()->fetch_assoc()['c'];
$stmt=$db->prepare('SELECT COUNT(*) c FROM job_applications ja JOIN jobs j ON j.id=ja.job_id WHERE j.employer_id=? AND ja.status="Interview Scheduled"');$stmt->bind_param('i',$user['id']);$stmt->execute();$interviews=$stmt->get_result()->fetch_assoc()['c'];
$stmt=$db->prepare('SELECT ja.*,j.title,u.name AS applicant_name FROM job_applications ja JOIN jobs j ON j.id=ja.job_id JOIN job_seekers js ON js.id=ja.job_seeker_id JOIN users u ON u.id=js.user_id WHERE j.employer_id=? ORDER BY ja.applied_at DESC LIMIT 5');$stmt->bind_param('i',$user['id']);$stmt->execute();$recent=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<section class="employer-dashboard">
  <header class="employer-dashboard-header">
    <div><span class="employer-eyebrow">EMPLOYER WORKSPACE</span><h1>Manage Your Recruitment</h1><p>Track job listings, discover talented candidates, and manage your hiring process from one place.</p></div>
    <a class="button primary employer-dashboard-cta" href="/CareerConnect/post_job.php">Post a Job <span aria-hidden="true">→</span></a>
  </header>
  <section class="employer-stats" aria-label="Recruitment statistics">
    <article class="employer-stat-card"><span class="employer-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="5" y="4" width="14" height="17" rx="2"></rect><path d="M9 4.5h6M9 10h6M9 14h6"></path></svg></span><div><span>Active Listings</span><strong><?=$jobs?></strong></div></article>
    <article class="employer-stat-card"><span class="employer-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"></circle><path d="M3.5 19v-1a5.5 5.5 0 0 1 11 0v1zM16 5.5a3 3 0 0 1 0 5.8M17 14a4.5 4.5 0 0 1 3.5 4.4v.6h-3"></path></svg></span><div><span>Applicants</span><strong><?=$apps?></strong></div></article>
    <article class="employer-stat-card"><span class="employer-stat-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="16" rx="2"></rect><path d="M8 3v4M16 3v4M4 10h16M8 14h2M14 14h2"></path></svg></span><div><span>Interviews</span><strong><?=$interviews?></strong></div></article>
  </section>
  <section class="employer-recent-applicants">
    <header class="employer-section-header"><div><span class="employer-eyebrow">TALENT PIPELINE</span><h2>Recent Applicants</h2></div><a href="/CareerConnect/manage_applicants.php">Manage Applicants <span aria-hidden="true">→</span></a></header>
    <div class="employer-applicant-grid">
      <?php foreach($recent as $row): $initial=strtoupper(substr(trim((string)$row['applicant_name']),0,1));?>
        <article class="employer-applicant-card">
          <span class="employer-applicant-avatar" aria-hidden="true"><?=e($initial)?></span>
          <h3><?=e($row['applicant_name'])?></h3>
          <p><?=e($row['title'])?></p>
          <span class="status <?=strtolower(str_replace(' ','-',$row['status']))?>"><?=e($row['status'])?></span>
          <a href="/CareerConnect/applicant_details.php?id=<?=$row['id']?>">View Details <span aria-hidden="true">→</span></a>
        </article>
      <?php endforeach;if(!$recent):?>
        <div class="employer-applicant-empty">No applicants yet.</div>
      <?php endif;?>
    </div>
  </section>
</section>
<?php require __DIR__.'/includes/footer.php'; ?>
