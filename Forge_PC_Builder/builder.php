<?php
include 'config.php';

$page_title = 'Current build';
$active_page = 'builder';
include 'header.php';
?>
<div class="eyebrow">Build workspace</div>
<h1>Your current build</h1>
<p>Choose one component from each category. Your choices stay in this browser session.</p>

<section class="panel">
    <!-- The build table comes from get_build.php (see updateBuild() in js/builder.js) -->
    <div id="build_response"></div>

    <div class="tiles">
        <?php foreach ($categories as $name => $url) { ?>
            <a class="tile" href="<?php echo $url; ?>"><strong><?php echo $name; ?> →</strong></a>
        <?php } ?>
    </div>
</section>
<?php include 'footer.php'; ?>
