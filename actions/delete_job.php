<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
$user=require_role('employer'); verify_csrf();
$id=(int)($_POST['job_id']??0);
$stmt=$db->prepare('DELETE FROM jobs WHERE id=? AND employer_id=?');
$stmt->bind_param('ii',$id,$user['id']); $stmt->execute();
redirect('/CareerConnect/manage_jobs.php');
