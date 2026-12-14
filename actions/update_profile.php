<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
$user = require_role('jobseeker');
verify_csrf();
$name = post('name');
$mobile = post('mobile');
$address = post('address');
$qualification = post('qualification');
$department = post('department');
$skills = post('skills');
$experienceLevel = post('experience_level');
$workExperience = post('work_experience');
if ($name==='' || $mobile==='') {
    flash('error','Name and mobile number are required.');
    redirect('/CareerConnect/profile.php');
}

$db->begin_transaction();
$stmt = $db->prepare('UPDATE users SET name=?,mobile=? WHERE id=?');
$stmt->bind_param('ssi',$name,$mobile,$user['id']);
$stmt->execute();
$stmt = $db->prepare('UPDATE job_seekers SET address=?,qualification=?,department=?,skills=?,experience_level=?,work_experience=? WHERE user_id=?');
$stmt->bind_param('ssssssi',$address,$qualification,$department,$skills,$experienceLevel,$workExperience,$user['id']);
$stmt->execute();
$db->commit();
$_SESSION['user']['name'] = $name;
flash('success','Profile updated successfully.');
redirect('/CareerConnect/profile.php');
