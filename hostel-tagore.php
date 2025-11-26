<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();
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
    <title><?php echo _t('tagore_hostel_details'); ?></title>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-social.css">
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <link rel="stylesheet" href="css/fileinput.min.css">
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/hostel-tagore.css"> 
</head>
<body>
    <?php include('includes/header.php');?>
    <div class="ts-main-content">
        <?php include('includes/sidebar.php');?>
        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title"><?php echo _t('tagore_hostel'); ?></h2>
                        <div class="content-box">
                            <div class="row">
                                <div class="col-md-5">
                                    <img src="img/tagore.jpeg" alt="<?php echo _t('tagore_hostel'); ?>" class="img-responsive img-rounded">
                                </div>
                                <div class="col-md-7">
                                    <h3><?php echo _t('about_tagore_hostel'); ?></h3>
                                    <p>
                                        <?php echo _t('tagore_hostel_description'); ?>
                                    </p>
                                    <h4><?php echo _t('facilities'); ?>:</h4>
                                    <ul>
                                        <li><?php echo _t('ac_rooms_option'); ?></li>
                                        <li><?php echo _t('power_backup_24_7'); ?></li>
                                        <li><?php echo _t('gym_sports_facilities'); ?></li>
                                        <li><?php echo _t('modern_mess_diverse_cuisine'); ?></li>
                                        <li><?php echo _t('dedicated_study_halls'); ?></li>
                                    </ul>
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