<?php
$pdo = new PDO('mysql:host=localhost;dbname=student_managements;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$email = 'pich.brak@student.passerellesnumeriques.org';
$admins = $pdo->query("SELECT * FROM admins WHERE email = '$email'")->fetchAll(PDO::FETCH_ASSOC);
$users = $pdo->query("SELECT * FROM users WHERE email = '$email'")->fetchAll(PDO::FETCH_ASSOC);
file_put_contents('debug_registration.txt', json_encode([
    'admins' => $admins,
    'users' => $users,
], JSON_PRETTY_PRINT));
echo 'done';
