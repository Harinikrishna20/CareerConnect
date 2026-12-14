<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
$user = require_role('jobseeker');
verify_csrf();
$jobId = filter_input(INPUT_POST, 'job_id', FILTER_VALIDATE_INT);
$stmt = $db->prepare('SELECT id FROM job_seekers WHERE user_id=?');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$seeker = $stmt->get_result()->fetch_assoc();
if (!$jobId || !$seeker) redirect('/CareerConnect/jobs.php');
$action = post('action', 'save');
if ($action === 'remove') {
    $stmt = $db->prepare('DELETE FROM saved_jobs WHERE job_seeker_id=? AND job_id=?');
} else {
    $stmt = $db->prepare('INSERT IGNORE INTO saved_jobs (job_seeker_id,job_id) VALUES (?,?)');
}
$stmt->bind_param('ii', $seeker['id'], $jobId);
$stmt->execute();
redirect('/CareerConnect/saved_jobs.php');
