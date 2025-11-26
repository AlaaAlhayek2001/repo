<?php
/**
 * Global function to retrieve translated strings.
 * Assumes $lang array is loaded globally by init-lang.php.
 * * @param string $key The key (e.g., 'Change Language') to look up.
 * @return string The translated string or the original key if not found.
 */
function _t($key) {
    global $lang;

    if (isset($lang) && is_array($lang) && isset($lang[$key])) {
        return $lang[$key];
    }
    
    // Return the original key if translation is missing
    return $key;
}
?>