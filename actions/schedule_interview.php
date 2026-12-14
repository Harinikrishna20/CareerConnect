<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
$user=require_role('employer'); verify_csrf();
$appId=(int)($_POST['application_id']??0); $date=post('interview_date'); $mode=post('mode'); $location=post('location'); $notes=post('notes');
if ($date==='' || strtotime($date)===false || strtotime($date)<time()) {
    flash('error','Choose a valid future interview date and time.');
    redirect('/CareerConnect/interview_management.php');
}
$stmt=$db->prepare('SELECT ja.id FROM job_applications ja JOIN jobs j ON j.id=ja.job_id WHERE ja.id=? AND j.employer_id=?');
$stmt->bind_param('ii',$appId,$user['id']); $stmt->execute();
if(!$stmt->get_result()->fetch_assoc()) redirect('/CareerConnect/interview_management.php');
$stmt=$db->prepare('INSERT INTO interviews (application_id,interview_date,mode,location,notes) VALUES (?,?,?,?,?)');
$stmt->bind_param('issss',$appId,$date,$mode,$location,$notes); $stmt->execute();
$stmt=$db->prepare('UPDATE job_applications SET status="Interview Scheduled" WHERE id=?');
$stmt->bind_param('i',$appId); $stmt->execute();
flash('success','Interview scheduled.');
redirect('/CareerConnect/interview_management.php');
