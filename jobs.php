<?php
$title='Find Jobs'; require __DIR__.'/includes/header.php'; require __DIR__.'/config/database.php';
?>
<section class="job-search-hero">
  <span class="search-kicker">YOUR CAREER STARTS HERE</span>
  <h1>Find Your Next Opportunity</h1>
  <p>Explore exciting career opportunities and find the right role for your skills.</p>
  <form class="job-search-form" id="jobSearchForm" role="search">
    <label><span>Job title</span><input id="jobSearch" type="search" placeholder="e.g. Product designer" aria-label="Job title"></label>
    <label><span>Company</span><input id="companyFilter" type="search" placeholder="Company name" aria-label="Company"></label>
    <label><span>Skills</span><input id="skillsFilter" type="search" placeholder="e.g. Figma, SQL" aria-label="Skills"></label>
    <label><span>Location</span><input id="locationFilter" type="search" placeholder="City or remote" aria-label="Location"></label>
    <button type="submit">Search Jobs <span aria-hidden="true">→</span></button>
  </form>
</section>
<div class="job-board">
  <aside class="job-filters">
    <details class="job-filter-disclosure" open>
      <summary class="filter-heading"><div><span class="section-kicker">FILTERS</span><h2>Filter Jobs</h2></div><span class="filter-toggle" aria-hidden="true"></span></summary>
      <button id="clearJobFilters" type="button">Clear filters</button>
      <label class="filter-field">Job type<select id="typeFilter"><option value="">Any employment type</option><option>Full-time</option><option>Part-time</option><option>Internship</option></select></label>
      <label class="filter-field">Experience<select id="experienceFilter"><option value="">Any experience</option><option>Fresher</option><option>Experienced</option></select></label>
      <label class="filter-field">Location<input id="locationFilterSidebar" placeholder="City or region"></label>
      <label class="filter-field">Listing status<select id="availabilityFilter"><option value="available">Available jobs</option><option value="expired">Expired jobs</option><option value="all">All listings</option></select></label>
      <label class="filter-field">Sort by<select id="sortFilter"><option value="recent">Most recent</option><option value="oldest">Oldest first</option></select></label>
    </details>
  </aside>

  <section class="job-board-main">
    <div class="results-heading"><div><span class="section-kicker">OPPORTUNITIES</span><h2>Open Positions</h2></div><span id="jobCount" class="results-count">Searching…</span></div>
    <div id="jobResults" class="job-results-list" aria-live="polite"></div>
  </section>
</div>
<script>document.documentElement.classList.add('jobs-page');</script>
<?php require __DIR__.'/includes/footer.php'; ?>
