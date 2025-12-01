<?php
require_once 'php_action/db_connect.php';
session_start();

$message = '';
$error = '';
if(isset($_SESSION['reset_link'])) {
    $message = $_SESSION['reset_link'];
    unset($_SESSION['reset_link']);
}
if(isset($_SESSION['fp_message'])){
    $message = $_SESSION['fp_message'];
    unset($_SESSION['fp_message']);
}
if(isset($_SESSION['fp_error'])){
    $error = $_SESSION['fp_error'];
    unset($_SESSION['fp_error']);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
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
                    <h3 class="panel-title">Forgot Password</h3>
                </div>
                <div class="panel-body">
                    <?php if($error) { ?>
                        <div class="alert alert-danger" role="alert"><?php echo $error; ?></div>
                    <?php } ?>
                    <?php if($message) { ?>
                        <div class="alert alert-success" role="alert">
                            <strong>Reset link / message:</strong>
                            <div style="word-break:break-all;margin-top:8px;"><?php echo $message; ?></div>
                            <p class="small text-muted" style="margin-top:8px;">(No email configured — link is shown here.)</p>
                        </div>
                    <?php } ?>

                    <form action="php_action/forgotPassword.php" method="post">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Generate Reset Link</button>
                        <a href="index.php" class="btn btn-default">Back to login</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
