<?php
session_start();
// **REMOVE THIS LINE: include('includes/init-lang.php');**
include('includes/config.php'); // config.php now handles language setup and $mysqli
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
    <title><?php echo _t('Access Log'); ?></title>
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
    <?php include('includes/header.php');?>

    <div class="ts-main-content">
        <?php include('includes/sidebar.php');?>
        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title"><?php echo _t('Access Log'); ?></h2>
                        <div class="content-box">
                            <div class="table-responsive">
                                <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th><?php echo _t('S.No'); ?></th>
                                            <th><?php echo _t('User ID'); ?></th>
                                            <th><?php echo _t('User Email'); ?></th>
                                            <th><?php echo _t('IP Address'); ?></th>
                                            <th><?php echo _t('City'); ?></th>
                                            <th><?php echo _t('Country'); ?></th>
                                            <th><?php echo _t('Login Time'); ?></th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <th><?php echo _t('S.No'); ?></th>
                                            <th><?php echo _t('User ID'); ?></th>
                                            <th><?php echo _t('User Email'); ?></th>
                                            <th><?php echo _t('IP Address'); ?></th>
                                            <th><?php echo _t('City'); ?></th>
                                            <th><?php echo _t('Country'); ?></th>
                                            <th><?php echo _t('Login Time'); ?></th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                    <?php   
                                        // Fetch log data for the current user
                                        $aid = $_SESSION['id'];
                                        $ret = "SELECT * FROM userlog WHERE userId=?";
                                        $stmt = $mysqli->prepare($ret);
                                        $stmt->bind_param('i', $aid);
                                        $stmt->execute();
                                        $res = $stmt->get_result();
                                        $cnt = 1;
                                        while ($row = $res->fetch_object()) {
                                    ?>
                                        <tr>
                                            <td><?php echo $cnt;;?></td>
                                            <td><?php echo $row->userId;?></td>
                                            <td><?php echo $row->userEmail;?></td>
                                            <td><?php echo $row->userIp;?></td>
                                            <td><?php echo $row->city;?></td>
                                            <td><?php echo $row->country;?></td>
                                            <td><?php echo $row->loginTime;?></td>
                                        </tr>
                                    <?php
                                            $cnt++;
                                        } ?>
                                    </tbody>
                                </table>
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