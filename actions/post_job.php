<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
$user = require_role('employer');
verify_csrf();
$title=post('title'); $company=post('company_name'); $description=post('description'); $skills=post('skills');
$qualification=post('qualification'); $experience=post('experience_level'); $location=post('location');
$type=post('employment_type'); $salary=post('salary_range'); $deadline=post('deadline');
if ($title==='' || $company==='' || $description==='' || $location==='' || $deadline==='') {
    flash('error','Complete all required job posting fields.');
    redirect('/CareerConnect/post_job.php');
}
$stmt=$db->prepare('INSERT INTO jobs (employer_id,title,company_name,description,skills,qualification,experience_level,location,employment_type,salary_range,deadline) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
$stmt->bind_param('issssssssss',$user['id'],$title,$company,$description,$skills,$qualification,$experience,$location,$type,$salary,$deadline);
$stmt->execute();
flash('success','Job posted successfully.');
redirect('/CareerConnect/manage_jobs.php');
