<?php
require_once 'db_connect.php';
session_start();

if($_POST) {
    $username = trim($_POST['username']);
    if($username == ''){
        $_SESSION['fp_error'] = 'Username is required';
        header('Location: ../forgot_password.php');
        exit;
    }

    // find user
    $sql = "SELECT * FROM users WHERE username = '" . $connect->real_escape_string($username) . "' LIMIT 1";
    $result = $connect->query($sql);
    if($result->num_rows != 1){
        $_SESSION['fp_error'] = 'No user found with that username';
        header('Location: ../forgot_password.php');
        exit;
    }

    $user = $result->fetch_assoc();
    $user_id = $user['user_id'];

    // create password_resets table if not exists
    $createTable = "CREATE TABLE IF NOT EXISTS password_resets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        token VARCHAR(255) NOT NULL,
        expires_at DATETIME NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $connect->query($createTable);

    // generate token
    try {
        $token = bin2hex(random_bytes(16));
    } catch (Exception $e) {
        $token = bin2hex(openssl_random_pseudo_bytes(16));
    }

    $expires = date('Y-m-d H:i:s', time() + 60*60); // 1 hour

    $ins = $connect->prepare("INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)");
    $ins->bind_param('iss', $user_id, $token, $expires);
    $ins->execute();

    // build reset link — since email isn't configured, show link on screen
    $reset_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https://" : "http://") . 
        
        // use host and script path
        $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']) . "/../reset_password.php?token=" . $token;

    // store link in session for display
    $_SESSION['reset_link'] = $reset_link;
    $_SESSION['fp_message'] = 'A reset link has been generated. Use the link below to reset your password.';

    header('Location: ../forgot_password.php');
    exit;
}

// if accessed directly
header('Location: ../forgot_password.php');
exit;
