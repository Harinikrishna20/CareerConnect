<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
verify_csrf();

$role = post('role');
if (!in_array($role, ['jobseeker', 'employer'], true)) redirect('/CareerConnect/register.php');
$name = post('name');
$email = strtolower(post('email'));
$mobile = post('mobile');
$password = (string) ($_POST['password'] ?? '');
$confirm = (string) ($_POST['confirm_password'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/^[0-9+\-\s]{10,15}$/', $mobile)) {
    flash('error', 'Please provide valid name, email, and mobile details.');
    redirect('/CareerConnect/register.php');
}
if (strlen($password) < 8 || $password !== $confirm) {
    flash('error', 'Password must be at least 8 characters and match confirmation.');
    redirect('/CareerConnect/register.php');
}
if ($role === 'employer' && post('company_name') === '') {
    flash('error', 'Company name is required for employer registration.');
    redirect('/CareerConnect/register.php');
}

try {
    $db->begin_transaction();
    $stmt = $db->prepare('SELECT id FROM users WHERE email=?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows) throw new RuntimeException('An account with this email already exists.');

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare('INSERT INTO users (name,email,mobile,password_hash,role) VALUES (?,?,?,?,?)');
    $stmt->bind_param('sssss', $name, $email, $mobile, $hash, $role);
    $stmt->execute();
    $userId = $db->insert_id;

    if ($role === 'jobseeker') {
        $seekerId = 'JS-' . strtoupper(bin2hex(random_bytes(5)));
        $dob = post('date_of_birth');
        $gender = post('gender');
        $address = post('address');
        $qualification = post('qualification');
        $department = post('department');
        $skills = post('skills');
        $experience = post('experience_level');
        $stmt = $db->prepare('INSERT INTO job_seekers (user_id,seeker_id,date_of_birth,gender,address,qualification,department,skills,experience_level) VALUES (?,?,?,?,?,?,?,?,?)');
        $stmt->bind_param('issssssss', $userId, $seekerId, $dob, $gender, $address, $qualification, $department, $skills, $experience);
        $stmt->execute();
    } else {
        $companyName = post('company_name');
        $website = post('website');
        $description = post('company_description');
        $stmt = $db->prepare('INSERT INTO companies (name,website,description) VALUES (?,?,?)');
        $stmt->bind_param('sss', $companyName, $website, $description);
        $stmt->execute();
        $companyId = $db->insert_id;
        $designation = post('designation');
        $stmt = $db->prepare('INSERT INTO employers (user_id,company_id,designation) VALUES (?,?,?)');
        $stmt->bind_param('iis', $userId, $companyId, $designation);
        $stmt->execute();
    }
    $db->commit();
    flash('success', 'Registration successful. You can now sign in.');
    redirect('/CareerConnect/login.php');
} catch (Throwable $e) {
    $db->rollback();
    flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'Registration could not be completed.');
    redirect('/CareerConnect/register.php');
}
