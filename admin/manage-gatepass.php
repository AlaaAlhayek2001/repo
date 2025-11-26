<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();

// Handle approval or rejection
if(isset($_GET['action']) && isset($_GET['id']))
{
    $id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'confirm') {
        $query = "UPDATE gatepass SET status='Confirmed' WHERE id=?";
    } elseif ($action == 'reject') {
        $query = "UPDATE gatepass SET status='Rejected' WHERE id=?";
    }
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    echo "<script>alert('Gate pass status updated successfully.');</script>";
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Manage Gate Pass</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/manage-gate-pass.css">
</head>
<body>
    <?php include("includes/header.php");?>
    <div class="ts-main-content">
        <?php include("includes/sidebar.php");?>
        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title">Manage Gate Pass</h2>
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student ID</th>
                                    <th>Purpose</th>
                                    <th>Destination</th>
                                    <th>Departure</th>
                                    <th>Return</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT g.*, s.regNo as stud_id FROM gatepass g JOIN userregistration s ON g.student_id = s.id ORDER BY g.created_at DESC";                                
                                $stmt = $mysqli->prepare($query);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                $cnt = 1;
                                while($row = $result->fetch_object())
                                {
                                ?>
                                <tr>
                                    <td><?php echo $cnt;?></td>
                                    <td><?php echo $row->stud_id;?></td>
                                    <td><?php echo $row->purpose;?></td>
                                    <td><?php echo $row->destination;?></td>
                                    <td><?php echo $row->departure_time;?></td>
                                    <td><?php echo $row->return_time;?></td>
                                    <td><?php echo $row->status;?></td>
                                    <td>
                                        <?php if($row->status == 'Pending') { ?>
                                           <a href="manage-gatepass.php?id=<?php echo $row->id;?>&action=confirm" onclick="return confirm('Are you sure you want to confirm?');" class="confirm-btn">Confirm</a>
                                           <a href="manage-gatepass.php?id=<?php echo $row->id;?>&action=reject" onclick="return confirm('Are you sure you want to reject?');" class="reject-btn">Reject</a>
                                        <?php } else { echo "No Action"; } ?>
                                    </td>
                                </tr>
                                <?php
                                    $cnt++;
                                }
                                $stmt->close();
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </body>
</html>