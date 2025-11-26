<?php
session_start();
include("includes/config.php");

// Get email ID from URL parameter
$email_id = $_GET['id'];

// Prepare the statement to fetch registration data
$query = "SELECT * FROM registration WHERE emailid = ?";
$stmt = $mysqli->prepare($query);
$stmt->bind_param('s', $email_id);
$stmt->execute();
$result = $stmt->get_result();

?>
<script language="javascript" type="text/javascript">
function f2()
{
// FIXED: Key changed to 'close_window_alert'
alert("<?php echo _t('close_window_alert'); ?>");
window.close();
}
function f3()
{
// FIXED: Key changed to 'printing_document_alert'
alert("<?php echo _t('printing_document_alert'); ?>");
window.print(); 
}
</script>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title><?php echo _t('student_information_title'); ?></title>
<link href="style.css" rel="stylesheet" type="text/css" />
<link href="hostel.css" rel="stylesheet" type="text/css">
</head>

<body>
<table width="100%" border="0">
<?php 
// Loop through the results (should usually be one row for a profile)
while($row = $result->fetch_assoc())
{
?>
    <tr>
        <td colspan="2" align="center" class="font1">&nbsp;</td>
    </tr>
    <tr>
        <td colspan="2" align="center" class="font1">&nbsp;</td>
    </tr>
    
    <tr>
        <td colspan="2" class="font"><?php echo ucfirst($row['firstName']);?> <?php echo ucfirst($row['lastName']);?>'s <?php echo _t('student_information_header'); ?> <span class="font1">&raquo;</span> </td>
    </tr>
    <tr>
        <td colspan="2" class="font">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        <div align="right"><?php echo _t('reg_date'); ?> : <span class="comb-value"><?php echo $row['postingDate'];?></span></div></td>
    </tr>
    <tr>
        <td colspan="2" class="heading" style="color: red;"><?php echo _t('room_related_info'); ?> &raquo; </td>
    </tr>
    <tr>
        <td colspan="2" class="font1"><table width="100%" border="0">
            <tr>
                <td width="32%" valign="top" class="heading"><?php echo _t('room_no'); ?> : </td>
                <td class="comb-value1"><span class="comb-value"><?php echo $row['roomno'];?></span></td>
            </tr>
            <tr>
                <td width="22%" valign="top" class="heading"><?php echo _t('seater_count'); ?> : </td>
                <td class="comb-value1"><span class="comb-value"><?php echo $row['seater'];?></span></td>
            </tr>
            
            <tr>
                <td width="12%" valign="top" class="heading"><?php echo _t('fees_per_month'); ?> : </td>
                <td class="comb-value1"><?php echo $fpm=$row['feespm'];?></td>
            </tr>
            <tr>
                <td width="12%" valign="top" class="heading"><?php echo _t('food_status'); ?>: </td>
                <td class="comb-value1"><?php 
                    if($row['foodstatus']==0)
                    {
                        // FIXED: Key changed to 'without_food'
                        echo _t("without_food");
                    }
                    else
                    {
                        // FIXED: Key changed to 'with_food'
                        echo _t("with_food");
                    }
                ?></td>
            </tr>
            <tr>
                <td width="12%" valign="top" class="heading"><?php echo _t('staying_from'); ?>: </td>
                <td class="comb-value1"><?php echo $row['stayfrom'];?></td>
            </tr>
            <tr>
                <td width="12%" valign="top" class="heading"><?php echo _t('duration_months'); ?>: </td>
                <td class="comb-value1"><?php echo $dr=$row['duration'];?></td>
            </tr>
            <tr>
                <td width="12%" valign="top" class="heading"><?php echo _t('total_fee'); ?>: </td>
                <td class="comb-value1">
                <?php 
                    if($row['foodstatus']==1)
                    { 
                        $fd=2000; 
                        echo (($dr*$fpm)+$fd);
                    }
                    else
                    {
                        echo $dr*$fpm;
                    }
                ?></td>
            </tr>
    <tr>
        <td colspan="2" align="left" class="heading" style="color: red;"><?php echo _t('personal_info'); ?> &raquo; </td>
    </tr>
<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('course'); ?>: </td>
<td class="comb-value1"><?php echo $row['course'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('registration_no'); ?>: </td>
<td class="comb-value1"><?php echo $row['regno'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('first_name'); ?>: </td>
<td class="comb-value1"><?php echo $row['firstName'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('middle_name'); ?>: </td>
<td class="comb-value1"><?php echo $row['middleName'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('last_name'); ?>: </td>
<td class="comb-value1"><?php echo $row['lastName'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('gender'); ?>: </td>
<td class="comb-value1"><?php echo $row['gender'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('contact_no'); ?>: </td>
<td class="comb-value1"><?php echo $row['contactno'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('email_id'); ?>: </td>
<td class="comb-value1"><?php echo $row['emailid'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('emergency_contact'); ?>: </td>
<td class="comb-value1"><?php echo $row['egycontactno'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('guardian_name'); ?>: </td>
<td class="comb-value1"><?php echo $row['guardianName'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('guardian_relation'); ?>: </td>
<td class="comb-value1"><?php echo $row['guardianRelation'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('guardian_contact'); ?>: </td>
<td class="comb-value1"><?php echo $row['guardianContactno'];?></td>
</tr>
<tr>
    <td colspan="2" class="heading" style="color: red;"><?php echo _t('correspondence_address_heading'); ?> &raquo; </td>
</tr>
<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('address'); ?>: </td>
<td class="comb-value1"><?php echo $row['corresAddress'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('city'); ?>: </td>
<td class="comb-value1"><?php echo $row['corresCIty'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('state'); ?>: </td>
<td class="comb-value1"><?php echo $row['corresState'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('pincode'); ?>: </td>
<td class="comb-value1"><?php echo $row['corresPincode'];?></td>
</tr>
<tr>
    <td colspan="2" class="heading" style="color: red;"><?php echo _t('permanent_address_heading'); ?> &raquo; </td>
</tr>
<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('address'); ?>: </td>
<td class="comb-value1"><?php echo $row['pmntAddress'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('city'); ?>: </td>
<td class="comb-value1"><?php echo $row['pmntCity'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('state'); ?>: </td>
<td class="comb-value1"><?php echo $row['pmnatetState'];?></td>
</tr>

<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('pincode'); ?>: </td>
<td class="comb-value1"><?php echo $row['pmntPincode'];?></td>
</tr>
<tr>
<td width="12%" valign="top" class="heading"><?php echo _t('state'); ?>: </td>
<td class="comb-value1"><?php echo $row['pmnatetState'];?></td>
</tr>
<?php } 
// Close the statement
$stmt->close();
?>


        
                
                    </table></td>
                </tr>
                
            
            
            
            </table></td>
        </tr>
        
        
        
            
    
    
    </table></td>
    </tr>

    
    <tr>
        <td colspan="2" align="right" ><form id="form1" name="form1" method="post" action="">
        <table width="100%" border="0" cellpadding="0" cellspacing="0">
            <tr>
            <td width="14%">&nbsp;</td>
            <td width="35%" class="comb-value"><label>
                <input name="Submit" type="submit" class="txtbox4" value="<?php echo _t('print_document_button'); ?> " onClick="return f3();" />
            </label></td>
            <td width="3%">&nbsp;</td>
            <td width="26%"><label>
                <input name="Submit2" type="submit" class="txtbox4" value="<?php echo _t('close_document_button'); ?> " onClick="return f2();" />
            </label></td>
            <td width="8%">&nbsp;</td>
            <td width="14%">&nbsp;</td>
            </tr>
        </table>
        </form>       </td>
    </tr>
    <tr>
        <td colspan="2">&nbsp;</td>
    </tr>
</table>

    
</body>
</html>