<?php
session_start();

// FIXED: INCLUDE config.php FIRST to establish $mysqli and _t()
include('includes/config.php');

if(isset($_POST['login']))
{
    // WARNING: This code passes the password directly from POST to the query. 
    // This is **EXTREMELY INSECURE** as passwords should be hashed (e.g., using MD5 or, preferably, password_hash)
    // and compared against a stored hash. I'm keeping the original logic for direct comparison
    // to preserve functionality, but you should fix this security flaw.
    $email=$_POST['email'];
    $password=$_POST['password']; 
    
    // The $mysqli object is now available here from config.php
    $stmt=$mysqli->prepare("SELECT email,password,id FROM userregistration WHERE email=? and password=? ");
    $stmt->bind_param('ss',$email,$password);
    $stmt->execute();
    $stmt -> bind_result($email,$password,$id);
    $rs=$stmt->fetch();
    $stmt->close();
    
    $_SESSION['id']=$id;
    $_SESSION['login']=$email;
    $uip=$_SERVER['REMOTE_ADDR'];
    $ldate=date('d/m/Y h:i:s', time());
    
    if($rs)
    {
        // Successful Login Log Logic
        $uid=$_SESSION['id'];
        $uemail=$_SESSION['login'];
        $ip=$_SERVER['REMOTE_ADDR'];
        
        // This geo IP look-up is slow and should ideally be done in a queue/background process
        $geopluginURL='http://www.geoplugin.net/php.gp?ip='.$ip;
        // IMPORTANT: file_get_contents might fail if PHP's allow_url_fopen is disabled or geoplugin.net is slow/down
        $addrDetailsArr = @unserialize(file_get_contents($geopluginURL));
        $city = $addrDetailsArr['geoplugin_city'] ?? 'Unknown';
        $country = $addrDetailsArr['geoplugin_countryName'] ?? 'Unknown';
        
        $log="insert into userLog(userId,userEmail,userIp,city,country) values('$uid','$uemail','$ip','$city','$country')";
        $mysqli->query($log);
        
        // The header redirect is outside the if($log) block, which is safer
        header("location:dashboard.php");
        exit();
    }
    else
    {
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
    <title><?php echo _t('student_hostel_registration'); ?></title> 
    
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-social.css">
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <link rel="stylesheet" href="css/fileinput.min.css">
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
    <link rel="stylesheet" href="css/style.css">
    
    <script type="text/javascript" src="js/jquery-1.11.3-jquery.min.js"></script>
    <script type="text/javascript" src="js/validation.min.js"></script>
    <script type="text/javascript" src="http://code.jquery.com/jquery.min.js"></script>
    <script type="text/javascript">
    function valid()
    {
        // FIXED: Key changed to 'password_mismatch_alert' (re-using key from registration.php)
        if(document.registration.password.value!= document.registration.cpassword.value)
        {
            alert("<?php echo _t('password_mismatch_alert'); ?>");
            document.registration.cpassword.focus();
            return false;
        }
        return true;
    }
    </script>
</head>
<body>
    <?php include('includes/header.php');?>
    <div class="ts-main-content">
        <?php include('includes/sidebar.php');?>
        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title"><?php echo _t('user_login'); ?></h2>
                        <div class="row">
                            <div class="col-md-6 col-md-offset-3">
                                <div class="well row pt-2x pb-3x bk-light">
                                    <div class="col-md-8 col-md-offset-2">
                                        <form action="" class="mt" method="post">
                                            <label for="" class="text-uppercase text-sm"><?php echo _t('email'); ?></label>
                                            <input type="text" placeholder="<?php echo _t('email'); ?>" name="email" class="form-control mb">
                                            
                                            <label for="" class="text-uppercase text-sm"><?php echo _t('password'); ?></label>
                                            <input type="password" placeholder="<?php echo _t('password'); ?>" name="password" class="form-control mb">
                                            
                                            <input type="submit" name="login" class="btn btn-primary btn-block" value="<?php echo _t('login_button'); ?>" >
                                        </form>
                                    </div>
                                </div>
                                <div class="text-center text-light">
                                    <a href="forgot-password.php" class="text-light"><?php echo _t('forgot_password_question'); ?></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> 
        </div>
    </div>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap-select.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap.min.js"></script>
    <script src="js/Chart.min.js"></script>
    <script src="js/fileinput.js"></script>
    <script src="js/chartData.js"></script>
    <script src="js/main.js"></script>
</body>
</html>