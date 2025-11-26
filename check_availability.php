<?php
// Since this file is a direct AJAX endpoint, we need to ensure config.php 
// is included to gain access to the internationalization logic (_t())
require_once("includes/config.php"); 
// The _t() function is now available after including config.php

if(!empty($_POST["emailid"])) {
    $email= $_POST["emailid"];
    if (filter_var($email, FILTER_VALIDATE_EMAIL)===false) {

        // Wrapped in _t()
        echo "error : " . _t('You did not enter a valid email.');
    }
    else {
        $result ="SELECT count(*) FROM userRegistration WHERE email=?";
        $stmt = $mysqli->prepare($result);
        $stmt->bind_param('s',$email);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        if($count>0)
        {
            // Wrapped in _t()
            echo "<span style='color:red'>" . _t('Email already exist .') . "</span>";
        }
        else{
            // Wrapped in _t()
            echo "<span style='color:green'>" . _t('Email available for registration .') . "</span>";
        }
    }
}

if(!empty($_POST["oldpassword"])) 
{
    $pass=$_POST["oldpassword"];
    $result ="SELECT password FROM userregistration WHERE password=?";
    $stmt = $mysqli->prepare($result);
    $stmt->bind_param('s',$pass);
    $stmt->execute();
    $stmt -> bind_result($result);
    $stmt -> fetch();
    $opass=$result;
    
    // Wrapped in _t()
    if($opass==$pass) 
        echo "<span style='color:green'>" . _t('Password matched .') . "</span>";
    else 
        echo "<span style='color:red'>" . _t('Password Not matched') . "</span>";
}


if(!empty($_POST["roomno"])) 
{
    $roomno=$_POST["roomno"];
    $result ="SELECT count(*) FROM registration WHERE roomno=?";
    $stmt = $mysqli->prepare($result);
    $stmt->bind_param('i',$roomno);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();
    
    // Wrapped in _t()
    if($count>0)
        echo "<span style='color:red'>$count. " . _t('Seats already full.') . "</span>";
    else
        // Wrapped in _t()
        // Note: The original code echoes red for an available room, this is retained.
        echo "<span style='color:red'>" . _t('All Seats are Available') . "</span>";
}
?>