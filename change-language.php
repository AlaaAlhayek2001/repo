<?php
session_start();
// NOTE: config.php now includes all necessary files (like init-lang.php)
// The database connection ($mysqli) and the _t() function are available here.
include('includes/config.php'); 
date_default_timezone_set('Asia/Kolkata');
include('includes/checklogin.php');
check_login();

// The database connection ($mysqli) is assumed to be available from config.php
$aid = $_SESSION['id'];
$current_lang = $_SESSION['lang'] ?? 'en'; // Get current language or default to 'en'

if (isset($_POST['change'])) {
    $lang_code = $_POST['lang'];
    
    // Validate the language code against available languages (optional but good practice)
    $available_langs = [
        'en' => 'English', 
        'ar' => 'Arabic', 
        'gu' => 'Gujarati', 
        'hi' => 'Hindi'
        // Add all languages from includes/languages/ directory
    ];
    
    if (array_key_exists($lang_code, $available_langs)) {
        $_SESSION['lang'] = $lang_code; // Saves to SESSION for the immediate refresh

        // The database update logic
        // We are now using the $mysqli object initialized in includes/config.php
        $query = "UPDATE userregistration SET lang=? WHERE id=?";
        $stmt = $mysqli->prepare($query);
        $rc = $stmt->bind_param('si', $lang_code, $aid);
        $stmt->execute();
        
        if ($stmt->affected_rows > 0) {
            $_SESSION['msg'] = _t('Language changed successfully!');
        } else {
            $_SESSION['msg'] = _t('Language selection not changed or an error occurred.');
        }

        // Redirect to prevent form resubmission
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Function to read available language files from the directory (based on your image)
function get_available_languages() {
    $langs = [];
    $lang_dir = 'includes/languages/';
    if (is_dir($lang_dir)) {
        foreach (glob($lang_dir . '*.php') as $filename) {
            $code = basename($filename, '.php');
            // Simple mapping for display name
            $langs[$code] = [
                'en' => 'English',
                'ar' => 'Arabic',
                'gu' => 'Gujarati',
                'hi' => 'Hindi',
            ][$code] ?? ucfirst($code);
        }
    }
    return $langs;
}

$available_languages = get_available_languages();

?>
<!doctype html>
<html lang="<?php echo $current_lang; ?>" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <title><?php echo _t('Change Language'); ?></title>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-social.css">
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <link rel="stylesheet" href="css/fileinput.min.css">
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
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
                        <h2 class="page-title"><?php echo _t('Change Language'); ?></h2>
                        <div class="row">
                            <div class="col-md-6 col-md-offset-3">
                                <?php if(isset($_SESSION['msg'])) { ?>
                                    <div class="alert alert-success"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
                                <?php } ?>

                                <div class="panel panel-default">
                                    <div class="panel-heading"><?php echo _t('Select Your Language'); ?></div>
                                    <div class="panel-body">
                                        <form method="post" class="form-horizontal">
                                            <div class="form-group">
                                                <label class="col-sm-4 control-label"><?php echo _t('Language'); ?>:</label>
                                                <div class="col-sm-8">
                                                    <select name="lang" class="form-control" required>
                                                        <option value=""><?php echo _t('Select Language'); ?></option>
                                                        <?php foreach ($available_languages as $code => $name) { ?>
                                                            <option value="<?php echo $code; ?>" <?php if ($code == $current_lang) echo 'selected'; ?>>
                                                                <?php echo $name; ?>
                                                            </option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-sm-8 col-sm-offset-4">
                                                <button class="btn btn-primary" name="change" type="submit"><?php echo _t('Change Language'); ?></button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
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