<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../config/database.php';
$user=require_login();
$path='';
$application=(int)($_GET['application']??0);

if ($_GET['application']==='profile') {
    $stmt=$db->prepare('SELECT js.resume_path FROM job_seekers js WHERE js.user_id=?');
    $stmt->bind_param('i',$user['id']);$stmt->execute();$row=$stmt->get_result()->fetch_assoc();$path=$row['resume_path']??'';
} elseif ($application>0) {
    if ($user['role']==='jobseeker') {
        $stmt=$db->prepare('SELECT ja.resume_path FROM job_applications ja JOIN job_seekers js ON js.id=ja.job_seeker_id WHERE ja.id=? AND js.user_id=?');
        $stmt->bind_param('ii',$application,$user['id']);
    } else {
        $stmt=$db->prepare('SELECT ja.resume_path FROM job_applications ja JOIN jobs j ON j.id=ja.job_id WHERE ja.id=? AND j.employer_id=?');
        $stmt->bind_param('ii',$application,$user['id']);
    }
    $stmt->execute();$row=$stmt->get_result()->fetch_assoc();$path=$row['resume_path']??'';
}
if ($path==='' || !str_starts_with($path,'resumes/') || !is_file(dirname(__DIR__).'/'.$path)) {
    http_response_code(404);exit('Resume not found.');
}
$file=dirname(__DIR__).'/'.$path;
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="resume.pdf"');
header('X-Content-Type-Options: nosniff');
readfile($file);
