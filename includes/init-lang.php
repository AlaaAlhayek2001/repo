<?php
// Start the session if it's not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 1. --- Include Database Connection and Translation Helper ---
// Assuming config.php includes the database connection $mysqli
// We need to include config.php to connect to the DB
require_once __DIR__ . '/config.php'; 
require_once __DIR__ . '/translation_helper.php';

// 2. --- Determine Language from Session or Database ---

// Check if the user is logged in
if (isset($_SESSION['id'])) {
    $user_id = $_SESSION['id'];

    // Check if the language is set in the session (this is faster)
    if (!isset($_SESSION['lang'])) {
        // If not in session, load it from the database (on initial login)
        $query = "SELECT lang FROM userregistration WHERE id = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            // Save the DB preference to the session for future, faster access
            $_SESSION['lang'] = $row['lang'] ?? 'en'; 
        } else {
            // User ID exists but no record found (shouldn't happen)
            $_SESSION['lang'] = 'en';
        }
    }
} else {
    // If user is NOT logged in (e.g., on index.php), use session or default to 'en'
    if (!isset($_SESSION['lang'])) {
        $_SESSION['lang'] = 'en';
    }
}

// 3. --- Load the Language File ---

$lang_file = __DIR__ . '/languages/' . $_SESSION['lang'] . '.php';

// Include the language file and define a fallback
if (file_exists($lang_file)) {
    // This loads the $lang array (e.g., $lang = array(...))
    include($lang_file);
} else {
    // Fallback to English if the selected language file doesn't exist
    // It's safer to load the English file rather than an empty array.
    include(__DIR__ . '/languages/en.php'); 
}
// Ensure $lang is always an array, even if the file failed to define it
if (!isset($lang) || !is_array($lang)) {
    $lang = array();
}
?>