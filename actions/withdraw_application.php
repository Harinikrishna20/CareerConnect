<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
$user = require_role('jobseeker');
verify_csrf();
$id = filter_input(INPUT_POST, 'application_id', FILTER_VALIDATE_INT);
$stmt = $db->prepare('UPDATE job_applications ja JOIN job_seekers js ON js.id=ja.job_seeker_id SET ja.status="Withdrawn" WHERE ja.id=? AND js.user_id=? AND ja.status IN ("Applied","Under Review")');
$stmt->bind_param('ii', $id, $user['id']);
$stmt->execute();
redirect('/CareerConnect/application_status.php');
