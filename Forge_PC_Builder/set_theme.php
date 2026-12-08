<?php
// Child page: fetched by setTheme() in js/utils.js
// Saves the chosen colour theme in a cookie for 70 days.
$theme = $_POST['theme'] ?? 'light';

// Only allow the themes we have style sheets for
if ($theme != 'dark') {
    $theme = 'light';
}

// "/" means the cookie works on every page of the site
setcookie("theme", $theme, time() + (86400 * 70), "/");

echo $theme;
?>
