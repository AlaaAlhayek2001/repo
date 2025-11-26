<?php
// START A SESSION
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// --- 1. Database Connection Initialization (MUST be first) ---
$dbuser="root";
$dbpass="";
$host="localhost";
$db="hostel";

// Create the global mysqli object for all files to use
$mysqli = new mysqli($host,$dbuser, $dbpass, $db);

// Check connection
if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}


// --- 2. Language Initialization and Loading ---

// If language is not set in session, try to load it from the database
if (!isset($_SESSION['lang'])) {
    
    if (isset($_SESSION['id'])) {
        $user_id = $_SESSION['id'];

        $query = $mysqli->prepare("SELECT lang FROM userregistration WHERE id = ?");
        
        if ($query) {
            $query->bind_param('i', $user_id);
            $query->execute();
            $result = $query->get_result();
            
            if ($row = $result->fetch_assoc()) {
                $_SESSION['lang'] = $row['lang'] ?? 'en'; 
            } else {
                $_SESSION['lang'] = 'en';
            }
            $query->close();
        } else {
            $_SESSION['lang'] = 'en'; 
        }
    } else {
        // Default language if not logged in
        $_SESSION['lang'] = 'en';
    }
}

// Ensure the language code is valid and available
$lang_code = $_SESSION['lang'] ?? 'en';
$allowed_langs = ['en', 'ar', 'gu', 'hi']; 
if (!in_array($lang_code, $allowed_langs)) {
    $lang_code = 'en';
    $_SESSION['lang'] = 'en'; 
}

// ----------------------------------------------------------------------
// *** CRITICAL FIX: Using dirname(__FILE__) for robust path construction ***
// This resolves the file not found error by correctly locating the 'languages' folder.
$lang_file_path = dirname(__FILE__) . DIRECTORY_SEPARATOR . "languages" . DIRECTORY_SEPARATOR . $lang_code . ".php";

if (file_exists($lang_file_path)) {
    // Correct file found - include it.
    include($lang_file_path);
} else {
    // Load the English file instead as a final fallback
    include(dirname(__FILE__) . DIRECTORY_SEPARATOR . "languages" . DIRECTORY_SEPARATOR . "en.php");
}
// ----------------------------------------------------------------------


// --- 3. Define the Global Translation Function ---

if (!function_exists('_t')) {
    function _t($key) {
        // Use the global $lang array
        global $lang;

        // Return the translation or the key itself as a fallback
        return $lang[$key] ?? $key; 
    }
}
?>