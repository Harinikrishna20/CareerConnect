<?php
declare(strict_types=1);
require_once __DIR__.'/../includes/functions.php';
require_once __DIR__.'/../config/database.php';
verify_csrf();
$email=strtolower(post('email'));
$password=(string)($_POST['password']??'');
$confirm=(string)($_POST['confirm_password']??'');
if (!filter_var($email,FILTER_VALIDATE_EMAIL)) {
    flash('error','Enter a valid email address.');
    redirect('/CareerConnect/reset_password.php');
}
if (strlen($password)<8 || $password!==$confirm) {
    flash('error','New password must be at least 8 characters and passwords must match.');
    redirect('/CareerConnect/reset_password.php');
}
$stmt=$db->prepare('SELECT id FROM users WHERE email=?');
$stmt->bind_param('s',$email);
$stmt->execute();
$user=$stmt->get_result()->fetch_assoc();
if (!$user) {
    flash('error','No account was found for this email.');
    redirect('/CareerConnect/reset_password.php');
}
$hash=password_hash($password,PASSWORD_DEFAULT);
$stmt=$db->prepare('UPDATE users SET password_hash=? WHERE id=?');
$stmt->bind_param('si',$hash,$user['id']);
$stmt->execute();
flash('success','Password updated successfully. You can now sign in.');
redirect('/CareerConnect/login.php');
