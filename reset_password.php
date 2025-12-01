<?php
require_once 'php_action/db_connect.php';
session_start();

$token = isset($_GET['token']) ? $_GET['token'] : '';
$valid = false;
$message = '';

if($token != ''){
    $stmt = $connect->prepare("SELECT pr.id, pr.user_id, pr.expires_at, u.username FROM password_resets pr JOIN users u ON pr.user_id = u.user_id WHERE pr.token = ? LIMIT 1");
    if($stmt){
        $stmt->bind_param('s', $token);
        $stmt->execute();
        $res = $stmt->get_result();
        if($res->num_rows == 1){
            $row = $res->fetch_assoc();
            if(strtotime($row['expires_at']) >= time()){
                $valid = true;
            } else {
                $message = 'This reset link has expired.';
            }
        } else {
            $message = 'Invalid reset token.';
        }
    } else {
        $message = 'Invalid request.';
    }
} else {
    $message = 'No token provided.';
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link rel="stylesheet" href="assests/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assests/bootstrap/css/bootstrap-theme.min.css">
    <link rel="stylesheet" href="assests/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="custom/css/custom.css">
</head>
<body>
<div class="container">
    <div class="row vertical">
        <div class="col-md-6 col-md-offset-3">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h3 class="panel-title">Reset Password</h3>
                </div>
                <div class="panel-body">
                    <?php if(!$valid) { ?>
                        <div class="alert alert-danger"><?php echo $message; ?></div>
                        <a href="forgot_password.php" class="btn btn-default">Request new link</a>
                    <?php } else { ?>
                        <form action="php_action/resetPassword.php" method="post">
                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                            <div class="form-group">
                                <label for="npassword">New password</label>
                                <input type="password" class="form-control" id="npassword" name="npassword" required>
                            </div>
                            <div class="form-group">
                                <label for="cpassword">Confirm password</label>
                                <input type="password" class="form-control" id="cpassword" name="cpassword" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Reset Password</button>
                        </form>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
