<?php
session_start();

include('includes/config.php');

if(isset($_POST['login'])) {
    // WARNING: This code passes the password directly from POST to the query, 
    // which is INSECURE if the userregistration table is storing plaintext passwords.
    // Assuming the database comparison method matches the code.
    $email=$_POST['email'];
    $password=$_POST['password'];
    $stmt=$mysqli->prepare("SELECT email,password,id FROM userregistration WHERE email=? and password=? ");
    $stmt->bind_param('ss',$email,$password);
    $stmt->execute();
    $stmt -> bind_result($email,$password,$id);
    $rs=$stmt->fetch();
    $stmt->close();
    
    // Set user ID and email after successful fetch
    $_SESSION['id']=$id;
    $_SESSION['login']=$email;

    // Log the successful login (assuming you have this logic in another file or snippet you didn't provide here)
    // For consistency with login.php, the log logic is added here.
    $uip=$_SERVER['REMOTE_ADDR'];
    $ldate=date('d/m/Y h:i:s', time());
    
    if($rs) {
        $uid=$_SESSION['id'];
        $uemail=$_SESSION['login'];
        $ip=$_SERVER['REMOTE_ADDR'];
        
        $geopluginURL='http://www.geoplugin.net/php.gp?ip='.$ip;
        $addrDetailsArr = @unserialize(file_get_contents($geopluginURL));
        $city = $addrDetailsArr['geoplugin_city'] ?? 'Unknown';
        $country = $addrDetailsArr['geoplugin_countryName'] ?? 'Unknown';
        
        $log="insert into userLog(userId,userEmail,userIp,city,country) values('$uid','$uemail','$ip','$city','$country')";
        $mysqli->query($log);
        
        header("location:dashboard.php");
        exit();
    } else {
        // FIXED: Key changed to 'invalid_username_or_password'
        echo "<script>alert('"._t('invalid_username_or_password')."');</script>";
    }
}
?>
<!doctype html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="theme-color" content="#3e454c">
    <title><?php echo _t('user_login'); ?></title>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="login-page">
    <?php 
    include('includes/header.php');?>
    <div class="ts-main-content">
        <?php include('includes/sidebar.php');?> 
        <div class="content-wrapper">
            <div class="login-box-container">
                <div class="login-box">
                    <h2 class="page-title"><?php echo _t('user_login'); ?></h2>
                    <form action="" class="mt" method="post">
                        <div class="form-group">
                            <label for="email" class="text-uppercase text-sm"><?php echo _t('email'); ?></label>
                            <input type="email" placeholder="<?php echo _t('email'); ?>" name="email" id="email" class="form-control mb" required>
                        </div>
                        <div class="form-group">
                            <label for="password" class="text-uppercase text-sm"><?php echo _t('password'); ?></label>
                            <input type="password" placeholder="<?php echo _t('password'); ?>" name="password" id="password" class="form-control mb" required>
                        </div>
                        <input type="submit" name="login" class="btn btn-primary btn-block" value="<?php echo _t('login_button'); ?>">
                    </form>
                    <div class="text-center mt-3 forgot-password">
                        <a href="forgot-password.php"><?php echo _t('forgot_password_question'); ?></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>