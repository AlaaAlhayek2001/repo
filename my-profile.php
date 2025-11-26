<?php
session_start();
include('includes/config.php');
date_default_timezone_set('Asia/Kolkata');
include('includes/checklogin.php');
check_login();
$aid = $_SESSION['id'];

if (isset($_POST['update'])) {
    // ... (update logic - assuming it updates userregistration table)
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $contact = $_POST['contact'];
    $udate = date('Y-m-d h:i:s');
    
    $query = "UPDATE userregistration SET firstName=?, middleName=?, lastName=?, gender=?, contactNo=?, updationDate=? WHERE id=?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('ssssssi', $fname, $mname, $lname, $gender, $contact, $udate, $aid);
    $stmt->execute();

    // FIXED: Standardized key for success message
    echo "<script>alert('"._t('profile_updated_successfully')."');</script>";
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
    <title><?php echo _t('my_profile'); ?></title>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include('includes/header.php');?>
    <div class="ts-main-content">
        <?php include('includes/sidebar.php');?>
        <div class="content-wrapper">
            <div class="container-fluid">
                <?php
                $aid = $_SESSION['id'];
                $ret = "select * from userregistration where id=?";
                $stmt = $mysqli->prepare($ret);
                $stmt->bind_param('i', $aid);
                $stmt->execute();
                $res = $stmt->get_result();
                while ($row = $res->fetch_object()) {
                ?>
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title"><?php echo _t('my_profile'); ?></h2>
                        <div class="content-box">
                            <?php if ($row->updationDate) { ?>
                                <p class="meta-info"><?php echo _t('last_updation'); ?>: <?php echo $row->updationDate; ?></p>
                            <?php } ?>
                            <h3 class="form-title"><?php echo _t('registration_no'); ?>: <?php echo $row->regNo; ?></h3>
                            <form method="post" name="myform">
                                <div class="form-group">
                                    <label for="fname"><?php echo _t('first_name'); ?></label>
                                    <input type="text" class="form-control" name="fname" id="fname" value="<?php echo $row->firstName; ?>" required="required">
                                </div>
                                <div class="form-group">
                                    <label for="mname"><?php echo _t('middle_name'); ?></label>
                                    <input type="text" class="form-control" name="mname" id="mname" value="<?php echo $row->middleName; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="lname"><?php echo _t('last_name'); ?></label>
                                    <input type="text" class="form-control" name="lname" id="lname" value="<?php echo $row->lastName; ?>" required="required">
                                </div>
                                <div class="form-group">
                                    <label for="gender"><?php echo _t('gender'); ?></label>
                                    <select name="gender" class="form-control" required="required">
                                        <option value="<?php echo $row->gender; ?>"><?php echo _t($row->gender); ?></option>
                                        <option value="male"><?php echo _t('male'); ?></option>
                                        <option value="female"><?php echo _t('female'); ?></option>
                                        <option value="others"><?php echo _t('others'); ?></option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="contact"><?php echo _t('contact_no_label'); ?></label>
                                    <input type="text" class="form-control" name="contact" id="contact" value="<?php echo $row->contactNo; ?>" required="required">
                                </div>
                                <div class="form-group">
                                    <label for="email"><?php echo _t('email_label'); ?></label>
                                    <input type="email" class="form-control" name="email" id="email" value="<?php echo $row->email; ?>" readonly>
                                </div>
                                <button type="submit" name="update" class="btn btn-primary"><?php echo _t('update_profile_button'); ?></button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap-select.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>