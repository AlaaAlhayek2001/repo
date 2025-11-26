<?php
session_start();
include('includes/config.php');
include('includes/checklogin.php');
check_login();

// Use the correct translation key for the alert message
$success_message = _t('gatepass_submitted_success');

if(isset($_POST['submit']))
{
    $student_id = $_SESSION['id'];
    $purpose = $_POST['purpose'];
    $destination = $_POST['destination'];
    $departure_time = $_POST['departure_time'];
    $return_time = $_POST['return_time'];

    // SQL query is correct, using student_id based on your database structure
    $query = "INSERT INTO gatepass (student_id, purpose, destination, departure_time, return_time) VALUES (?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    
    // Check if the prepare statement failed
    if (!$stmt) {
        // Fallback for debugging if the query fails to prepare (e.g., if a column name is wrong)
        // echo "<script>alert('SQL Prepare Error: " . $mysqli->error . "');</script>";
    } else {
        $stmt->bind_param('issss', $student_id, $purpose, $destination, $departure_time, $return_time);
        $stmt->execute();
        $stmt->close();
        
        // Use the translated alert message
        echo "<script>alert('{$success_message}');</script>";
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
    <title><?php echo _t('request_gate_pass_title'); ?></title>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/gate-pass.css"> 
</head>
<body>
    <?php include("includes/header.php");?>
    <div class="ts-main-content">
        <?php include("includes/sidebar.php");?>
        <div class="content-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <h2 class="page-title"><?php echo _t('request_gate_pass_heading'); ?></h2>
                        
                        <div class="content-box">
                            <h3 class="form-title"><?php echo _t('gate_pass_form_title'); ?></h3>
                            <form method="post"> 
                                
                                <div class="form-group">
                                    <label for="purpose"><?php echo _t('purpose_label'); ?></label>
                                    <input type="text" name="purpose" id="purpose" class="form-control" required="required">
                                </div>
                                
                                <div class="form-group">
                                    <label for="destination"><?php echo _t('destination_label'); ?></label>
                                    <input type="text" name="destination" id="destination" class="form-control" required="required">
                                </div>
                                
                                <div class="form-group">
                                    <label for="departure_time"><?php echo _t('departure_time_label'); ?></label>
                                    <input type="datetime-local" name="departure_time" id="departure_time" class="form-control" required="required">
                                </div>
                                
                                <div class="form-group">
                                    <label for="return_time"><?php echo _t('return_time_label'); ?></label>
                                    <input type="datetime-local" name="return_time" id="return_time" class="form-control" required="required">
                                </div>
                                
                                <div class="clearfix"></div> <div class="text-right"> <input class="btn btn-primary" type="submit" name="submit" value="<?php echo _t('submit_request_button'); ?>">
                                </div>
                            </form>
                        </div>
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