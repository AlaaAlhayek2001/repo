<?php
session_start();
// The redundant line below is removed as it's now handled by config.php
// include('includes/init-lang.php'); 
include('includes/config.php');
include('includes/checklogin.php');
check_login();
//code for change password
if (isset($_POST['changepwd'])) {
    $id = $_SESSION['id'];
    $op = $_POST['oldpassword'];
    $np = $_POST['newpassword'];
    $ai = "SELECT password FROM userregistration WHERE id=?";
    $stmt = $mysqli->prepare($ai);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($passwd);
    $rs = $stmt->fetch();
    $stmt->close();
    
    // Note: This logic is insecure as it stores passwords in plain text. 
    // It should be updated to use password_verify() and password_hash().
    if ($rs) {
        if ($op == $passwd) {
            $ud = "UPDATE userregistration SET password=? WHERE id=?";
            $stmt = $mysqli->prepare($ud);
            $stmt->bind_param('si', $np, $id);
            $stmt->execute();
            echo "<script>alert('" . _t('Password changed successfully') . "');</script>";
        } else {
            echo "<script>alert('" . _t('Old Password does not match') . "');</script>";
        }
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
    <title><?php echo _t('Change Password'); ?></title>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-social.css">
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <link rel="stylesheet" href="css/fileinput.min.css">
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
    <link rel="stylesheet" href="css/style.css">
    <script type="text/javascript">
        function valid() {
            if (document.changepwd.newpassword.value != document.changepwd.cpassword.value) {
                // The alert message is already wrapped with _t() - Good!
                alert("<?php echo _t('New Password and Confirm Password do not match'); ?>");
                document.changepwd.cpassword.focus();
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
                        <h2 class="page-title"><?php echo _t('Change Password'); ?></h2>
                        <div class="row">
                            <div class="col-md-6 col-md-offset-3">
                                <div class="content-box">
                                    <form method="post" name="changepwd" onSubmit="return valid();">
                                        <div class="form-group">
                                            <label for="oldpassword"><?php echo _t('Old Password'); ?></label>
                                            <input type="password" class="form-control" name="oldpassword" id="oldpassword" required="required">
                                        </div>
                                        <div class="form-group">
                                            <label for="newpassword"><?php echo _t('New Password'); ?></label>
                                            <input type="password" class="form-control" name="newpassword" id="newpassword" required="required">
                                        </div>
                                        <div class="form-group">
                                            <label for="cpassword"><?php echo _t('Confirm New Password'); ?></label>
                                            <input type="password" class="form-control" name="cpassword" id="cpassword" required="required">
                                        </div>
                                        <button type="submit" name="changepwd" class="btn btn-primary"><?php echo _t('Change'); ?></button>
                                    </form>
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