<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
$user = require_role('jobseeker');
verify_csrf();
$stmt = $db->prepare('SELECT id,resume_path FROM job_seekers WHERE user_id=?');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$seeker = $stmt->get_result()->fetch_assoc();
if (!$seeker || !isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) redirect('/CareerConnect/profile.php');
if ($_FILES['resume']['size'] > 2*1024*1024 || (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['resume']['tmp_name']) !== 'application/pdf') {
    flash('error','Upload a PDF resume smaller than 2 MB.');
    redirect('/CareerConnect/profile.php');
}
$dir = dirname(__DIR__) . '/resumes';
if (!is_dir($dir)) mkdir($dir, 0755, true);
$filename = 'resume_' . bin2hex(random_bytes(12)) . '.pdf';
move_uploaded_file($_FILES['resume']['tmp_name'], $dir.'/'.$filename);
$path = 'resumes/'.$filename;
$db->begin_transaction();
$stmt = $db->prepare('UPDATE job_seekers SET resume_path=? WHERE id=?');
$stmt->bind_param('si', $path, $seeker['id']);
$stmt->execute();
$stmt = $db->prepare('INSERT INTO resumes (job_seeker_id,original_name,file_path) VALUES (?,?,?)');
$original = basename($_FILES['resume']['name']);
$stmt->bind_param('iss', $seeker['id'],$original,$path);
$stmt->execute();
$db->commit();
if (!empty($seeker['resume_path']) && str_starts_with($seeker['resume_path'], 'resumes/')) @unlink(dirname(__DIR__).'/'.$seeker['resume_path']);
flash('success','Resume replaced successfully.');
redirect('/CareerConnect/profile.php');
