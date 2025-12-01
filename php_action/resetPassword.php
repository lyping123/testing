<?php
require_once 'db_connect.php';
session_start();

if($_POST){
    $token = isset($_POST['token']) ? $_POST['token'] : '';
    $npassword = isset($_POST['npassword']) ? $_POST['npassword'] : '';
    $cpassword = isset($_POST['cpassword']) ? $_POST['cpassword'] : '';

    if($token == '' || $npassword == '' || $cpassword == ''){
        $_SESSION['fp_error'] = 'All fields are required.';
        header('Location: ../forgot_password.php');
        exit;
    }

    if($npassword !== $cpassword){
        $_SESSION['fp_error'] = 'Passwords do not match.';
        header('Location: ../reset_password.php?token=' . urlencode($token));
        exit;
    }

    // find token
    $stmt = $connect->prepare("SELECT id, user_id, expires_at FROM password_resets WHERE token = ? LIMIT 1");
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $res = $stmt->get_result();
    if($res->num_rows != 1){
        $_SESSION['fp_error'] = 'Invalid or used token.';
        header('Location: ../forgot_password.php');
        exit;
    }

    $row = $res->fetch_assoc();
    if(strtotime($row['expires_at']) < time()){
        $_SESSION['fp_error'] = 'Reset token has expired.';
        header('Location: ../forgot_password.php');
        exit;
    }

    $user_id = $row['user_id'];

    // update user's password (note: this app stores plaintext passwords; follow existing convention)
    $upd = $connect->prepare("UPDATE users SET password = ? WHERE user_id = ?");
    $upd->bind_param('si', $npassword, $user_id);
    if($upd->execute()){
        // remove all tokens for this user
        $del = $connect->prepare("DELETE FROM password_resets WHERE user_id = ?");
        $del->bind_param('i', $user_id);
        $del->execute();

        $_SESSION['reset_success'] = 'Password has been reset. You can now log in.';
        header('Location: ../index.php');
        exit;
    } else {
        $_SESSION['fp_error'] = 'Unable to update password. Try again.';
        header('Location: ../reset_password.php?token=' . urlencode($token));
        exit;
    }

}

header('Location: ../forgot_password.php');
exit;
