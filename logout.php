<?php
session_start();
// **REMOVE THIS LINE: include('includes/init-lang.php');**

// We don't need to include config.php or any other file here, 
// as the only job is to destroy the session and redirect.

unset($_SESSION['id']);
// It is good practice to unset the language session variable too, 
// so the next user starting on index.php gets the default 'en' or 
// the language saved in the DB after they log in.
unset($_SESSION['lang']); 

session_destroy();
header('Location:index.php');
exit(); // Always exit after a header redirect
?>