<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/functions.php'; require_once __DIR__.'/../config/database.php';
$user=require_role('employer'); verify_csrf();
$id=(int)($_POST['job_id']??0); $title=post('title'); $description=post('description'); $skills=post('skills'); $qualification=post('qualification'); $location=post('location'); $type=post('employment_type'); $salary=post('salary_range'); $deadline=post('deadline'); $status=post('status','Open');
if (!in_array($status,['Open','Closed'],true)) $status='Open';
$stmt=$db->prepare('UPDATE jobs SET title=?,description=?,skills=?,qualification=?,location=?,employment_type=?,salary_range=?,deadline=?,status=? WHERE id=? AND employer_id=?');
$stmt->bind_param('sssssssssii',$title,$description,$skills,$qualification,$location,$type,$salary,$deadline,$status,$id,$user['id']);$stmt->execute();
flash('success','Job updated.');
redirect('/CareerConnect/manage_jobs.php');
