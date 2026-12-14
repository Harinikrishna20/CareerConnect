<?php
$title='Find Jobs'; require __DIR__.'/includes/header.php'; require __DIR__.'/config/database.php';
$spotlight=$db->query('SELECT j.id,j.title,j.company_name,j.location,j.employment_type,c.logo_path AS company_logo FROM jobs j LEFT JOIN employers e ON e.user_id=j.employer_id LEFT JOIN companies c ON c.id=e.company_id WHERE j.status="Open" AND j.deadline>=CURDATE() ORDER BY j.posted_at DESC LIMIT 3')->fetch_all(MYSQLI_ASSOC);
?>
<div class="job-board">
  <aside class="job-filters">
    <div class="filter-heading"><div><span class="section-kicker">REFINE YOUR SEARCH</span><h2>Filters</h2></div><button id="clearJobFilters" type="button">Clear all</button></div>
    <label class="filter-field">Job type<select id="typeFilter"><option value="">Any employment type</option><option>Full-time</option><option>Part-time</option><option>Internship</option></select></label>
    <label class="filter-field">Experience level<select id="experienceFilter"><option value="">Any experience</option><option>Fresher</option><option>Experienced</option></select></label>
    <label class="filter-field">Job location<input id="locationFilterSidebar" placeholder="City or region"></label>
    <label class="filter-field">Listing status<select id="availabilityFilter"><option value="available">Available jobs</option><option value="expired">Expired jobs</option><option value="all">All listings</option></select></label>
    <label class="filter-field">Sort by<select id="sortFilter"><option value="recent">Most recent</option><option value="oldest">Oldest first</option></select></label>
    <div class="filter-note"><span>✦</span><div><strong>Good things take searching.</strong><p>Try a different title, skill, or location to find your fit.</p></div></div>
  </aside>

  <section class="job-board-main">
    <div class="job-search-hero">
      <span class="search-kicker">YOUR NEXT CHAPTER STARTS HERE</span>
      <h1>Find Your Next Opportunity</h1>
      <p>Discover meaningful roles from employers ready to meet their next great teammate.</p>
      <form class="job-search-form" id="jobSearchForm" role="search">
        <label><span>Job title</span><input id="jobSearch" type="search" placeholder="e.g. Product designer" aria-label="Job title"></label>
        <label><span>Company</span><input id="companyFilter" type="search" placeholder="Company name" aria-label="Company"></label>
        <label><span>Skills</span><input id="skillsFilter" type="search" placeholder="e.g. Figma, SQL" aria-label="Skills"></label>
        <label><span>Location</span><input id="locationFilter" type="search" placeholder="City or remote" aria-label="Location"></label>
        <button type="submit">Search jobs <span>→</span></button>
      </form>
      <div class="search-hero-decoration" aria-hidden="true"><span>✦</span><i></i><b></b></div>
    </div>
    <div class="results-heading"><div><span class="section-kicker">OPPORTUNITIES</span><h2>Open positions</h2></div><span id="jobCount" class="results-count">Searching…</span></div>
    <div id="jobResults" class="job-results-list" aria-live="polite"></div>
  </section>

  <aside class="job-spotlight">
    <div class="spotlight-heading"><span class="section-kicker">RECENTLY POSTED</span><h2>Fresh on the board</h2><p>The latest openings, straight from employers.</p></div>
    <?php if($spotlight): foreach($spotlight as $index=>$job):?>
      <a class="spotlight-card" href="/CareerConnect/job_details.php?id=<?=$job['id']?>">
        <?php if(!empty($job['company_logo']) && preg_match('/^[a-zA-Z0-9_\/.-]+$/',$job['company_logo'])): ?><img class="spotlight-mark" src="/CareerConnect/<?=e(ltrim($job['company_logo'],'/'))?>" alt=""><?php else: ?><span class="spotlight-mark mark-<?=$index+1?>"><?=e(strtoupper(substr($job['company_name'],0,1)))?></span><?php endif;?>
        <span class="spotlight-info"><strong><?=e($job['company_name'])?></strong><small><?=e($job['title'])?></small><span><?=e($job['location'])?> <b>·</b> <?=e($job['employment_type'])?></span></span>
        <span class="spotlight-arrow">↗</span>
      </a>
    <?php endforeach; else:?>
      <div class="spotlight-empty"><span>✧</span><strong>New openings soon</strong><small>There are no active listings yet.</small></div>
    <?php endif;?>
    <a class="spotlight-link" href="/CareerConnect/jobs.php">See all opportunities <span>→</span></a>
    <div class="board-prompt"><span>CAREERCONNECT</span><strong>A better role is out there.</strong><p>Keep exploring. Your next opportunity could be closer than you think.</p><span class="prompt-star">✦</span></div>
  </aside>
</div>
<script>document.documentElement.classList.add('jobs-page');</script>
<?php require __DIR__.'/includes/footer.php'; ?>
