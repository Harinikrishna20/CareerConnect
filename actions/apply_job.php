<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
header('Content-Type: application/json');
$user = require_role('jobseeker');
verify_csrf();
$jobId = filter_input(INPUT_POST, 'job_id', FILTER_VALIDATE_INT);
$stmt = $db->prepare('SELECT id,qualification,skills FROM job_seekers WHERE user_id=?');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$seeker = $stmt->get_result()->fetch_assoc();
if (!$jobId || !$seeker) {
    http_response_code(400);
    exit('Invalid applicant or job.');
}
$requiredFields = ['applicant_name','email','mobile','qualification','skills'];
foreach ($requiredFields as $field) {
    if (trim((string)($_POST[$field] ?? '')) === '') {
        http_response_code(422);
        exit('Please complete all required fields.');
    }
}
$name = post('applicant_name');
$email = strtolower(post('email'));
$mobile = post('mobile');
$qualification = post('qualification');
$skills = post('skills');
$experience = post('work_experience');
$cover = post('cover_letter');

if (!isset($_FILES['resume']) || $_FILES['resume']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(422);
    exit('A PDF resume is required.');
}
if ($_FILES['resume']['size'] > 2 * 1024 * 1024) {
    http_response_code(422);
    exit('Resume must be 2 MB or smaller.');
}
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($_FILES['resume']['tmp_name']);
if ($mime !== 'application/pdf') {
    http_response_code(422);
    exit('Only PDF resume files are accepted.');
}
$resumeDir = dirname(__DIR__) . '/resumes';
if (!is_dir($resumeDir)) mkdir($resumeDir, 0755, true);
$filename = 'resume_' . bin2hex(random_bytes(12)) . '.pdf';
if (!move_uploaded_file($_FILES['resume']['tmp_name'], $resumeDir . '/' . $filename)) {
    http_response_code(500);
    exit('Resume upload failed.');
}
$resumePath = 'resumes/' . $filename;
$reference = reference_number('APP');

try {
    $stmt = $db->prepare('INSERT INTO job_applications (reference_number,job_id,job_seeker_id,applicant_name,email,mobile,qualification,skills,work_experience,resume_path,cover_letter) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
    $stmt->bind_param('siissssssss', $reference, $jobId, $seeker['id'], $name, $email, $mobile, $qualification, $skills, $experience, $resumePath, $cover);
    $stmt->execute();
    echo json_encode(['success'=>true,'reference'=>$reference]);
} catch (mysqli_sql_exception $e) {
    @unlink(dirname(__DIR__) . '/' . $resumePath);
    if ($e->getCode() === 1062) http_response_code(409);
    else http_response_code(500);
    echo json_encode(['success'=>false,'message'=>$e->getCode() === 1062 ? 'You have already applied for this job.' : 'Application could not be submitted.']);
}
