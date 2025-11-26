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
    <title><?php echo _t('dashboard'); ?></title> 
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-social.css">
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <link rel="stylesheet" href="css/fileinput.min.css">
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include("includes/header.php");?>
    <div class="ts-main-content">
        <?php include("includes/sidebar.php");?>
        <div class="content-wrapper">
            <?php
            $userid = $_SESSION['id'];
            // NOTE: $mysqli is defined in config.php
            $stmt = $mysqli->prepare("SELECT firstName FROM userregistration WHERE id=?");
            $stmt->bind_param('i', $userid);
            $stmt->execute();
            $stmt->bind_result($firstName);
            $stmt->fetch();
            $stmt->close();
            ?>
            <h2 class="page-title"><?php echo _t('welcome_greeting'); ?>, <?php echo htmlspecialchars($firstName); ?>!
                <small><?php echo _t('personal_dashboard_title'); ?></small>
            </h2>
            <div class="dashboard-cards-container">
                <div class="row">
                    <div class="col-md-4">
                        <div class="dashboard-card card-profile">
                            <h3 class="card-title"><i class="fa fa-user"></i> <?php echo _t('my_profile'); ?></h3>
                            <div class="card-content"><p><?php echo _t('profile_card_content'); ?></p></div>
                            <a href="my-profile.php" class="card-footer-link"><?php echo _t('go_to_profile'); ?> <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="dashboard-card card-room">
                            <h3 class="card-title"><i class="fa fa-bed"></i> <?php echo _t('my_room'); ?></h3>
                            <div class="card-content"><p><?php echo _t('room_card_content'); ?></p></div>
                            <a href="room-details.php" class="card-footer-link"><?php echo _t('view_room_details'); ?> <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="dashboard-card card-book">
                            <h3 class="card-title"><i class="fa fa-plus-circle"></i> <?php echo _t('book_new_room'); ?></h3>
                            <div class="card-content"><p><?php echo _t('book_card_content'); ?></p></div>
                            <a href="book-hostel.php" class="card-footer-link"><?php echo _t('book_now'); ?> <i class="fa fa-arrow-right"></i></a>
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