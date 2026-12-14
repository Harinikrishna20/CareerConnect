<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
$user=require_role('employer'); verify_csrf();
$appId=(int)($_POST['application_id']??0); $status=post('status');
$allowed=['Under Review','Shortlisted','Interview Scheduled','Selected','Rejected'];
if(!in_array($status,$allowed,true)) redirect('/CareerConnect/manage_applicants.php');
$stmt=$db->prepare('UPDATE job_applications ja JOIN jobs j ON j.id=ja.job_id SET ja.status=? WHERE ja.id=? AND j.employer_id=?');
$stmt->bind_param('sii',$status,$appId,$user['id']); $stmt->execute();
redirect('/CareerConnect/manage_applicants.php');
