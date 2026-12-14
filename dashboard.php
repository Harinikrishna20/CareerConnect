<?php
$title='Dashboard';
require __DIR__.'/includes/header.php';
$user=require_role('jobseeker');
require __DIR__.'/config/database.php';

$stmt=$db->prepare('SELECT id,seeker_id,skills,qualification FROM job_seekers WHERE user_id=?');
$stmt->bind_param('i',$user['id']);
$stmt->execute();
$seeker=$stmt->get_result()->fetch_assoc();
$seekerId=(int)$seeker['id'];

$counts=[];
foreach(['Applied','Under Review','Shortlisted','Interview Scheduled','Selected','Rejected','Withdrawn'] as $status){
    $stmt=$db->prepare('SELECT COUNT(*) c FROM job_applications WHERE job_seeker_id=? AND status=?');
    $stmt->bind_param('is',$seekerId,$status);
    $stmt->execute();
    $counts[$status]=(int)$stmt->get_result()->fetch_assoc()['c'];
}
$stmt=$db->prepare('SELECT COUNT(*) c FROM saved_jobs WHERE job_seeker_id=?');
$stmt->bind_param('i',$seekerId);
$stmt->execute();
$saved=(int)$stmt->get_result()->fetch_assoc()['c'];

$stmt=$db->prepare('SELECT ja.*,j.title,j.company_name,j.location FROM job_applications ja JOIN jobs j ON j.id=ja.job_id WHERE ja.job_seeker_id=? ORDER BY ja.applied_at DESC LIMIT 5');
$stmt->bind_param('i',$seekerId);
$stmt->execute();
$recent=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt=$db->prepare('SELECT * FROM jobs WHERE status="Open" AND deadline>=CURDATE() ORDER BY posted_at DESC LIMIT 6');
$stmt->execute();
$recommended=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$firstName=explode(' ',trim($user['name']))[0];
?>
<div class="dashboard-layout">
  <aside class="dashboard-rail">
    <div class="rail-profile">
      <div class="rail-avatar"><?=e(strtoupper(substr($user['name'],0,1)))?></div>
      <strong><?=e($user['name'])?></strong>
      <span>Job seeker</span>
      <small><?=e($seeker['seeker_id'])?></small>
    </div>
    <span class="rail-caption">WORKSPACE</span>
    <a class="rail-link active" href="/CareerConnect/dashboard.php"><span class="rail-icon">⌂</span>Overview</a>
    <a class="rail-link" href="/CareerConnect/jobs.php"><span class="rail-icon">⌕</span>Find a job</a>
    <a class="rail-link" href="/CareerConnect/application_status.php"><span class="rail-icon">▤</span>Applications</a>
    <a class="rail-link" href="/CareerConnect/saved_jobs.php"><span class="rail-icon">♡</span>Saved jobs</a>
    <a class="rail-link" href="/CareerConnect/profile.php"><span class="rail-icon">◉</span>My profile</a>
    <div class="rail-tip">
      <span class="tip-spark">✦</span>
      <strong>Make your next move</strong>
      <p>Discover roles that match your goals and experience.</p>
      <a href="/CareerConnect/jobs.php">Explore opportunities <span>→</span></a>
    </div>
  </aside>

  <div class="dashboard-main">
    <section class="dashboard-welcome">
      <div class="welcome-copy">
        <span class="welcome-kicker"><span></span> YOUR CAREER, IN MOTION</span>
        <h1>Good to see you, <?=e($firstName)?>.</h1>
        <p>Your next opportunity could be one search away. Pick up where you left off.</p>
        <a class="welcome-button" href="/CareerConnect/jobs.php">Explore jobs <span>→</span></a>
      </div>
      <div class="welcome-art" aria-hidden="true">
        <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
        <div class="art-star star-one">✦</div><div class="art-star star-two">✧</div>
        <div class="art-card"><span>CAREER<br>JOURNEY</span><strong>↗</strong></div>
      </div>
      <div class="welcome-bottom"><span>CareerConnect <b>•</b> Your professional home</span><span>Keep showing up. Your next chapter is ahead.</span></div>
    </section>

    <section class="dashboard-stats" aria-label="Application overview">
      <a class="dashboard-stat stat-blue" href="/CareerConnect/application_status.php" aria-label="View all applications"><span class="stat-icon">↗</span><span class="stat-label">Applications</span><strong><?=array_sum($counts)-$counts['Withdrawn']?></strong><small>Roles you have applied to</small></a>
      <a class="dashboard-stat stat-amber" href="/CareerConnect/application_status.php?status=Under%20Review" aria-label="View applications under review"><span class="stat-icon">◷</span><span class="stat-label">Under review</span><strong><?=$counts['Under Review']?></strong><small>Being considered by employers</small></a>
      <a class="dashboard-stat stat-violet" href="/CareerConnect/application_status.php?status=Shortlisted" aria-label="View shortlisted applications"><span class="stat-icon">✦</span><span class="stat-label">Shortlisted</span><strong><?=$counts['Shortlisted']?></strong><small>Employers want to know more</small></a>
      <a class="dashboard-stat stat-green" href="/CareerConnect/application_status.php?status=Interview%20Scheduled" aria-label="View interview invitations"><span class="stat-icon">▣</span><span class="stat-label">Interviews</span><strong><?=$counts['Interview Scheduled']?></strong><small>Invitations to meet employers</small></a>
      <a class="dashboard-stat stat-coral" href="/CareerConnect/saved_jobs.php" aria-label="View saved jobs"><span class="stat-icon">♡</span><span class="stat-label">Saved jobs</span><strong><?=$saved?></strong><small>Roles bookmarked for later</small></a>
    </section>

    <section class="dashboard-section">
      <div class="dashboard-section-head"><div><span class="section-kicker">KEEP TRACK</span><h2>Recent applications</h2><p>Your latest steps toward something new.</p></div><a href="/CareerConnect/application_status.php">All applications <span>→</span></a></div>
      <?php if($recent): ?>
        <div class="list-card dashboard-applications"><?php foreach($recent as $index=>$row):?><article class="application-row"><div class="application-company-mark"><?=e(strtoupper(substr($row['company_name'],0,1)))?></div><div class="application-title"><strong><?=e($row['title'])?></strong><span><?=e($row['company_name'])?> <b>·</b> <?=e($row['location'])?></span></div><div class="application-date"><span class="status <?=strtolower(str_replace(' ','-',$row['status']))?>"><?=e($row['status'])?></span><small><?=e(date('d M Y',strtotime($row['applied_at'])))?></small></div></article><?php endforeach;?></div>
      <?php else: ?>
        <div class="dashboard-empty">
          <div class="empty-illustration" aria-hidden="true"><span class="empty-sun"></span><span class="empty-page"></span><span class="empty-spark">✦</span><span class="empty-dot"></span></div>
          <div><strong>Your next step starts with one application.</strong><p>When you apply for a role, you’ll see its progress and updates here.</p></div>
          <a class="empty-action" href="/CareerConnect/jobs.php">Find your first role <span>→</span></a>
        </div>
      <?php endif; ?>
    </section>

    <section class="dashboard-section recommendation-section">
      <div class="dashboard-section-head"><div><span class="section-kicker">HANDPICKED FOR YOU</span><h2>Fresh opportunities</h2><p>The latest openings from employers on CareerConnect.</p></div><a href="/CareerConnect/jobs.php">Browse all jobs <span>→</span></a></div>
      <?php if($recommended): ?><div class="job-grid"><?php foreach($recommended as $job):?><article class="job-card"><div class="job-card-head"><div class="logo"><?=e(substr($job['company_name'],0,1))?></div><span><?=e($job['employment_type'])?></span></div><h3><?=e($job['title'])?></h3><p><?=e($job['company_name'])?></p><div class="meta"><span><?=e($job['location'])?></span><span><?=e($job['salary_range'])?></span></div><a class="text-link" href="/CareerConnect/job_details.php?id=<?=$job['id']?>">Explore role <span>→</span></a></article><?php endforeach;?></div>
      <?php else: ?><div class="recommendation-empty"><span class="recommendation-empty-icon">✧</span><div><strong>New roles are on the way.</strong><p>There aren’t any open listings just yet. Check back soon or browse the job board.</p></div><a class="button ghost small" href="/CareerConnect/jobs.php">Open job board</a></div><?php endif;?>
    </section>
  </div>
</div>
<?php require __DIR__.'/includes/footer.php'; ?>
