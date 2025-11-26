<?php
// We assume includes/config.php handles the language setup AND the PDO database connection ($DB_con).
include('includes/config.php'); 

// NOTE: We assume $DB_con is available from includes/config.php

if(!empty($_POST["roomid"])) 
{   
    $id=$_POST['roomid'];
    $stmt = $DB_con->prepare("SELECT seater FROM rooms WHERE room_no = :id");
    $stmt->execute(array(':id' => $id));

    // No translation needed for numeric data
    while($row=$stmt->fetch(PDO::FETCH_ASSOC))
    {
        echo htmlentities($row['seater']);
    }
}


if(!empty($_POST["rid"])) 
{   
    $id=$_POST['rid'];
    $stmt = $DB_con->prepare("SELECT fees FROM rooms WHERE room_no = :id");
    $stmt->execute(array(':id' => $id));

    // No translation needed for numeric data
    while($row=$stmt->fetch(PDO::FETCH_ASSOC))
    {
        echo htmlentities($row['fees']);
    }
}

// No translation keys are necessary for this file.
?>