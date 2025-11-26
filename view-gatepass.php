<?php
session_start();
include('includes/config.php'); // config.php now handles language setup and $mysqli
include('includes/checklogin.php');
check_login();

if(isset($_GET['del'])) {
    $id=intval($_GET['del']);
    $adn="delete from gatepass where id=?";
    $stmt= $mysqli->prepare($adn);
    $stmt->bind_param('i',$id);
    $stmt->execute();
    $stmt->close(); 
    // FIXED: Changed key to 'data_deleted'
    echo "<script>alert('"._t('data_deleted')."');</script>" ;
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
    <title><?php echo _t('view_gatepass_status'); ?></title>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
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
                        <h2 class="page-title"><?php echo _t('view_gate_pass_status_title'); ?></h2>
                        <div class="content-box">
                            <div class="table-responsive">
                                <table id="zctb" class="display table table-striped table-bordered table-hover" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th><?php echo _t('s_no'); ?></th>
                                            <th><?php echo _t('reason_header'); ?></th> 
                                            <th><?php echo _t('status_header'); ?></th>
                                            <th><?php echo _t('requested_on'); ?></th> 
                                            <th><?php echo _t('action'); ?></th> 
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php  
                                        $aid = $_SESSION['id'];
                                        $ret = "SELECT * FROM gatepass WHERE student_id=?"; // LINE 58 (Corrected column name)
                                        $stmt = $mysqli->prepare($ret);
                                        $stmt->bind_param('i', $aid);
                                        $stmt->execute();
                                        $res = $stmt->get_result();
                                        $cnt = 1;
                                        while ($row = $res->fetch_object()) {
                                        ?>
                                            <tr>
                                                <td><?php echo $cnt;?></td>
                                                
                                                <td><?php echo $row->purpose;?></td>
                                                
                                                <td>
                                                    <?php 
                                                    // Statuses are dynamically translated here
                                                    if($row->status == 'Pending') {
                                                        // FIXED: Key changed to 'pending'
                                                        echo "<span class='label label-warning'>" . _t('pending') . "</span>";
                                                    // *** FIX APPLIED HERE: Changed 'Approved' to 'Confirmed' to match DB value *** (Line 79)
                                                    } elseif ($row->status == 'Confirmed') {
                                                        // This now correctly displays the 'approved' translation for the 'Confirmed' DB status
                                                        echo "<span class='label label-success'>" . _t('approved') . "</span>";
                                                    } else {
                                                        // If not Pending or Confirmed, it is displayed as Rejected
                                                        // FIXED: Key changed to 'rejected'
                                                        echo "<span class='label label-danger'>" . _t('rejected') . "</span>";
                                                    }
                                                    ?>
                                                </td>
                                                
                                                <td><?php echo $row->created_at;?></td>
                                                
                                                <td>
                                                    <?php if($row->status == 'Pending') { ?>
                                                    <a href="view-gatepass.php?del=<?php echo $row->id;?>" title="<?php echo _t('cancel_request'); ?>" onclick="return confirm('<?php echo _t('confirm_cancel_request'); ?>');">
                                                        <i class="fa fa-times-circle" style="color:red; font-size:18px;"></i>
                                                    </a>
                                                    <?php } else { 
                                                        // FIXED: Key changed to 'not_applicable'
                                                        echo _t('not_applicable'); 
                                                    } ?>
                                                </td>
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
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>