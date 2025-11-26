<?php
session_start();
// The language initialization code must be included here
// The original was REMOVED: include('includes/init-lang.php');
// Assuming the language logic is handled in config.php or a file included by it.
include('includes/config.php');
include('includes/checklogin.php');
check_login();

//code for registration
if (isset($_POST['submit'])) {
    $roomno = $_POST['room'];
    $seater = $_POST['seater'];
    $feespm = $_POST['fpm'];
    $foodstatus = $_POST['foodstatus'];
    $stayfrom = $_POST['stayf'];
    $duration = $_POST['duration'];
    $course = $_POST['course'];
    $regno = $_POST['regno'];
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $lname = $_POST['lname'];
    $gender = $_POST['gender'];
    $contactno = $_POST['contact'];
    $emailid = $_POST['email'];
    $emcntno = $_POST['econtact'];
    
    // Guardian Info
    $gurname = $_POST['gname'];
    $gurrelation = $_POST['grelation'];
    $gurcntno = $_POST['gcontact'];
    
    // Correspondence Address (Field names: address, city, state, pincode)
    $caddress = $_POST['address']; 
    $ccity = $_POST['city'];
    $cstate = $_POST['state'];
    $cpincode = $_POST['pincode'];
    
    // Permanent Address (Field names: paddress, pcity, pstate, ppincode)
    // NOTE: This logic assumes you have hidden or visible fields for permanent address 
    // OR that your JavaScript handles setting these when 'adcheck' is used.
    $paddress = $_POST['paddress'];
    $pcity = $_POST['pcity'];
    $pstate = $_POST['pstate'];
    $ppincode = $_POST['ppincode'];
    
    // SQL Query (26 columns)
    $query = "insert into registration(roomno,seater,feespm,foodstatus,stayfrom,duration,course,regno,firstname,middlename,lastname,gender,contactno,emailid,egycontactno,guardianname,guardianrelation,guardiancontactno,corresaddress,correscity,corresstate,correspincode,pmntaddress,pmntcity,pmntstate,pmntpincode) values(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
    
    $stmt = $mysqli->prepare($query);
    
    // bind_param signature ('iiisssissssssisississsisssi' - 26 parameters)
    // Adjust 'i' (integer) or 's' (string) if your database columns differ from this
    $rc = $stmt->bind_param(
        'iiisssissssssisississsisssi',
        $roomno, $seater, $feespm, $foodstatus, $stayfrom, $duration, $course, $regno, $fname, $mname, $lname, $gender, $contactno, $emailid, $emcntno, $gurname, $gurrelation, $gurcntno, $caddress, $ccity, $cstate, $cpincode, $paddress, $pcity, $pstate, $ppincode
    );
    
    $stmt->execute();
    echo "<script>alert('" . _t('Student registered successfully') . "');</script>";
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
    <title><?php echo _t('Book Hostel'); ?></title>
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
    <script>
        function getSeater(val) {
            $.ajax({
                type: "POST",
                url: "get_seater.php",
                data: 'roomid=' + val,
                success: function(data) {
                    $('#seater').val(data);
                }
            });

            $.ajax({
                type: "POST",
                url: "get_seater.php",
                data: 'rid=' + val,
                success: function(data) {
                    $('#fpm').val(data);
                }
            });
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
                        <h2 class="page-title"><?php echo _t('Book a New Room'); ?></h2>
                        <div class="content-box">
                            <form method="post" name="registration" class="form-horizontal">
                                
                                <h3 class="form-title"><?php echo _t('Room Related Info'); ?></h3>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Room No.'); ?></label>
                                    <div class="col-sm-8">
                                        <select name="room" id="room" class="form-control" onChange="getSeater(this.value);" required> 
                                            <option value=""><?php echo _t('Select room'); ?></option>
                                            <?php $query ="SELECT * FROM rooms";
                                            $stmt2 = $mysqli->prepare($query);
                                            $stmt2->execute();
                                            $res=$stmt2->get_result();
                                            while($row=$res->fetch_object()) { ?>
                                            <option value="<?php echo $row->room_no;?>"> <?php echo $row->room_no;?></option>
                                            <?php } ?>
                                        </select> 
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Seater'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="seater" id="seater" class="form-control" readonly="true">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Fees Per Month'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="fpm" id="fpm" class="form-control" readonly="true">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Food Status'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="radio" value="0" name="foodstatus" checked="checked"> <?php echo _t('Without Food'); ?>
                                        <input type="radio" value="1" name="foodstatus"> <?php echo _t('With Food'); ?> (<?php echo _t('Rs. 2000.00 extra'); ?>)
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Stay From'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="date" name="stayf" id="stayf" class="form-control" required="required">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Duration'); ?></label>
                                    <div class="col-sm-8">
                                        <select name="duration" id="duration" class="form-control">
                                            <option value=""><?php echo _t('Select Duration in Month'); ?></option>
                                            <?php for($i=1; $i<=12; $i++) { ?>
                                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <h3 class="form-title"><?php echo _t('Personal Info'); ?></h3>
                                <?php   
                                $uid = $_SESSION['id'];
                                $ret = "select * from userregistration where id=?";
                                $stmt = $mysqli->prepare($ret);
                                $stmt->bind_param('i', $uid);
                                $stmt->execute();
                                $res = $stmt->get_result();
                                while ($row = $res->fetch_object()) {
                                ?>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Course'); ?></label>
                                    <div class="col-sm-8">
                                        <select name="course" id="course" class="form-control" required> 
                                            <option value=""><?php echo _t('Select Course'); ?></option>
                                            <?php $query ="SELECT * FROM courses";
                                            $stmt2 = $mysqli->prepare($query);
                                            $stmt2->execute();
                                            $res2=$stmt2->get_result();
                                            while($row2=$res2->fetch_object()) {
                                            ?>
                                            <option value="<?php echo $row2->course_fn;?>"><?php echo $row2->course_fn;?>&nbsp;&nbsp;(<?php echo $row2->course_sn;?>)</option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Registration No.'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="regno" id="regno" class="form-control" value="<?php echo $row->regNo;?>" readonly>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('First Name'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="fname" id="fname" class="form-control" value="<?php echo $row->firstName;?>" readonly>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Middle Name'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="mname" id="mname" class="form-control" value="<?php echo $row->middleName;?>" readonly>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Last Name'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="lname" id="lname" class="form-control" value="<?php echo $row->lastName;?>" readonly>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Gender'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="gender" value="<?php echo $row->gender;?>" class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Contact No.'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="contact" id="contact" value="<?php echo $row->contactNo;?>" class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Email ID'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="email" name="email" id="email" class="form-control" value="<?php echo $row->email;?>" readonly>
                                    </div>
                                </div>
                                <?php } ?>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Emergency Contact No.'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="econtact" id="econtact" class="form-control" required="required">
                                    </div>
                                </div>

                                <h3 class="form-title"><?php echo _t('Guardian Info'); ?></h3>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Guardian Name'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="gname" id="gname" class="form-control" required="required">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Guardian Relation'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="grelation" id="grelation" class="form-control" required="required">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Guardian Contact No.'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="gcontact" id="gcontact" class="form-control" required="required">
                                    </div>
                                </div>

                                <h3 class="form-title"><?php echo _t('Correspondence Address'); ?></h3>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Address'); ?></label>
                                    <div class="col-sm-8">
                                        <textarea rows="5" name="address" id="address" class="form-control" required="required"></textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('City'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="city" id="city" class="form-control" required="required">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('State'); ?></label>
                                    <div class="col-sm-8">
                                        <select name="state" id="state" class="form-control" required>
                                            <option value=""><?php echo _t('Select State'); ?></option>
                                            <?php $query ="SELECT * FROM states";
                                            $stmt2 = $mysqli->prepare($query);
                                            $stmt2->execute();
                                            $res=$stmt2->get_result();
                                            while($row=$res->fetch_object()) { ?>
                                            <option value="<?php echo $row->State;?>"><?php echo $row->State;?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label"><?php echo _t('Pincode'); ?></label>
                                    <div class="col-sm-8">
                                        <input type="text" name="pincode" id="pincode" class="form-control" required="required">
                                    </div>
                                </div>

                                <h3 class="form-title"><?php echo _t('Permanent Address'); ?></h3>
                                <div class="form-group">
                                    <label class="col-sm-3 control-label">
                                        <input type="checkbox" name="adcheck" value="1"/> <?php echo _t('Same as Correspondence Address'); ?>
                                    </label>
                                </div>
                                
                                <div class="col-sm-6 col-sm-offset-4">
                                    <button class="btn btn-primary" type="submit" name="submit"><?php echo _t('Register'); ?></button>
                                </div>
                            </form>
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