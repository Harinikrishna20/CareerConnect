<?php
require_once __DIR__ . '/functions.php';
$user = $_SESSION['user'] ?? null;
$employerPages = ['employer_dashboard.php','manage_jobs.php','manage_applicants.php','employer_profile.php','post_job.php','applicant_details.php','interview_management.php'];
$isEmployerPage = $user && $user['role'] === 'employer' && in_array(basename($_SERVER['SCRIPT_NAME'] ?? ''), $employerPages, true);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'CareerConnect') ?></title>
    <link rel="stylesheet" href="/CareerConnect/css/style.css?v=<?=filemtime(__DIR__.'/../css/style.css')?>">
</head>
<body<?= $isEmployerPage ? ' class="employer-theme"' : '' ?>>
<header class="topbar">
    <a class="brand" href="/CareerConnect/index.php"><span>CC</span> CareerConnect</a>
    <?php if ($user): ?>
    <nav class="topnav">
        <a href="/CareerConnect/jobs.php">Find Jobs</a>
        <?php if ($user['role'] === 'employer'): ?>
            <a href="/CareerConnect/employer_dashboard.php">Employer Dashboard</a>
            <a href="/CareerConnect/manage_jobs.php">Manage Jobs</a>
            <a href="/CareerConnect/manage_applicants.php">Applicants</a>
            <a href="/CareerConnect/employer_profile.php">Company</a>
        <?php else: ?>
            <a href="/CareerConnect/dashboard.php">Dashboard</a>
            <a href="/CareerConnect/saved_jobs.php">Saved Jobs</a>
            <a href="/CareerConnect/profile.php">Profile</a>
        <?php endif; ?>
        <span class="profile-name"><?= e($user['name']) ?></span>
        <a class="button ghost small" href="/CareerConnect/actions/logout.php">Logout</a>
    </nav>
    <?php else: ?>
    <nav class="topnav"><a href="/CareerConnect/jobs.php">Find Jobs</a><a href="/CareerConnect/login.php">Login</a><a class="button primary small" href="/CareerConnect/register.php">Register</a></nav>
    <?php endif; ?>
</header>
<main class="container">
