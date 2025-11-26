<?php
session_start();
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
    <title><?php echo _t('room_details'); ?></title>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-social.css">
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <link rel="stylesheet" href="css/fileinput.min.css">
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
    <link rel="stylesheet" href="css/style.css">
    <script language="javascript" type="text/javascript">
        var popUpWin=0;
        function popUpWindow(URLStr, left, top, width, height) {
            if(popUpWin) {
                if(!popUpWin.closed) popUpWin.close();
            }
            popUpWin = open(URLStr,'popUpWin', 'toolbar=no,location=no,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=yes,width='+510+',height='+430+',left='+left+', top='+top+',screenX='+left+',screenY='+top+'');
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
                        <h2 class="page-title"><?php echo _t('room_details'); ?></h2>
                        <div class="content-box">
                            <table class="table table-bordered">
                                <tbody>
                                    <?php  
                                    $aid = $_SESSION['login'];
                                    $ret = "select * from registration where emailid=?";
                                    $stmt = $mysqli->prepare($ret);
                                    $stmt->bind_param('s', $aid);
                                    $stmt->execute();
                                    $res = $stmt->get_result();
                                    while($row = $res->fetch_object()) {
                                    ?>
                                    <tr>
                                        <td colspan="4"><h4><?php echo _t('room_related_info'); ?></h4></td>
                                        <td><a href="javascript:void(0);" onClick="popUpWindow('http://localhost/hostel/full-profile.php?id=<?php echo $row->emailid;?>');" title="<?php echo _t('view_full_details'); ?>"><?php echo _t('print_data'); ?></a></td>
                                    </tr>
                                    <tr>
                                        <td colspan="6"><b><?php echo _t('posting_date'); ?>: <?php echo $row->postingDate;?></b></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo _t('room_no_short'); ?> :</b></td>
                                        <td><?php echo $row->roomno;?></td>
                                        <td><b><?php echo _t('seater'); ?> :</b></td>
                                        <td><?php echo $row->seater;?></td>
                                        <td><b><?php echo _t('fees_pm'); ?> :</b></td>
                                        <td><?php echo $fpm=$row->feespm;?></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo _t('food_status'); ?>:</b></td>
                                        <td><?php echo ($row->foodstatus == 0) ? _t('without_food') : _t('with_food'); ?></td>
                                        <td><b><?php echo _t('stay_from'); ?> :</b></td>
                                        <td><?php echo $row->stayfrom;?></td>
                                        <td><b><?php echo _t('duration'); ?>:</b></td>
                                        <td><?php echo $dr=$row->duration;?> <?php echo _t('months'); ?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="6"><b><?php echo _t('total_fee'); ?> : 
                                        <?php 
                                        if($row->foodstatus == 1) { 
                                            $fd = 2000; 
                                            echo (($dr * $fpm) + $fd);
                                        } else {
                                            echo $dr * $fpm;
                                        }
                                        ?></b></td>
                                    </tr>
                                    <tr>
                                        <td colspan="6"><h4><?php echo _t('personal_info_heading'); ?></h4></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo _t('reg_no_short'); ?> :</b></td>
                                        <td><?php echo $row->regno;?></td>
                                        <td><b><?php echo _t('full_name'); ?> :</b></td>
                                        <td><?php echo $row->firstName;?> <?php echo $row->middleName;?> <?php echo $row->lastName;?></td>
                                        <td><b><?php echo _t('email'); ?> :</b></td>
                                        <td><?php echo $row->emailid;?></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo _t('contact_no'); ?> :</b></td>
                                        <td><?php echo $row->contactno;?></td>
                                        <td><b><?php echo _t('gender'); ?> :</b></td>
                                        <td><?php echo $row->gender;?></td>
                                        <td><b><?php echo _t('course'); ?> :</b></td>
                                        <td><?php echo $row->course;?></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo _t('emergency_contact_no'); ?> :</b></td>
                                        <td><?php echo $row->egycontactno;?></td>
                                        <td><b><?php echo _t('guardian_name'); ?> :</b></td>
                                        <td><?php echo $row->guardianName;?></td>
                                        <td><b><?php echo _t('guardian_relation'); ?> :</b></td>
                                        <td><?php echo $row->guardianRelation;?></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo _t('guardian_contact_no'); ?> :</b></td>
                                        <td colspan="5"><?php echo $row->guardianContactno;?></td>
                                    </tr>
                                    <tr>
                                        <td colspan="6"><h4><?php echo _t('addresses'); ?></h4></td>
                                    </tr>
                                    <tr>
                                        <td><b><?php echo _t('correspondence_address'); ?></b></td>
                                        <td colspan="2">
                                            <?php echo $row->corresAddress;?><br />
                                            <?php echo $row->corresCIty;?>, <?php echo $row->corresPincode;?><br />
                                            <?php echo $row->corresState;?>
                                        </td>
                                        <td><b><?php echo _t('permanent_address'); ?></b></td>
                                        <td colspan="2">
                                            <?php echo $row->pmntAddress;?><br />
                                            <?php echo $row->pmntCity;?>, <?php echo $row->pmntPincode;?><br />
                                            <?php echo $row->pmnatetState;?>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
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