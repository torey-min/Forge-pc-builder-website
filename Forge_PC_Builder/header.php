<?php
// Each page sets $page_title and $active_page before including this file
$page_title = $page_title ?? 'FORGE PC Builder';
$active_page = $active_page ?? '';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($page_title); ?> · FORGE</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Dark theme sheet goes after style.css and overwrites its colours. Light = style.css alone, so no href. -->
    <link rel="stylesheet" id="theme_css"<?php if ($theme == 'dark') { echo ' href="css/theme_dark.css"'; } ?>>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="index.php">F<span>O</span>RGE<small>PC BUILD STUDIO</small></a>
        <nav>
            <a class="<?php echo $active_page == 'home' ? 'active' : ''; ?>" href="index.php">Home</a>
            <a class="<?php echo $active_page == 'builder' ? 'active' : ''; ?>" href="builder.php">Builder</a>
            <a class="<?php echo $active_page == 'builds' ? 'active' : ''; ?>" href="my_builds.php">My Builds</a>
        </nav>
        <div class="account">
            <button class="button small" type="button" onclick="showThemeModal()">Theme</button>
            <?php if (isset($_SESSION['username'])) { ?>
                <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a class="button small" href="logout.php">Log out</a>
            <?php } else { ?>
                <button class="button small" type="button" onclick="showLogin()">Log in</button>
            <?php } ?>
        </div>
    </header>
    <main class="wrap">
