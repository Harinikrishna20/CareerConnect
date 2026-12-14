<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/database.php';
verify_csrf();

$email = strtolower(post('email'));
$password = (string) ($_POST['password'] ?? '');
$stmt = $db->prepare('SELECT id,name,email,role,password_hash FROM users WHERE email=?');
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user || !password_verify($password, $user['password_hash'])) {
    flash('error', 'Invalid email or password. Use the account email and the password created during registration.');
    redirect('/CareerConnect/login.php');
}
session_regenerate_id(true);
$_SESSION['user'] = ['id'=>(int)$user['id'], 'name'=>$user['name'], 'email'=>$user['email'], 'role'=>$user['role']];
redirect($user['role'] === 'employer' ? '/CareerConnect/employer_dashboard.php' : '/CareerConnect/dashboard.php');
