<?php
include 'config.php';

$page_title = 'Build your next PC';
$active_page = 'home';
include 'header.php';
?>
<section class="hero">
    <div>
        <div class="eyebrow">PC parts · your build</div>
        <h1>Build your next PC.</h1>
        <p>Browse components, compare the specifications that matter, and put together a build that fits your plans. Each category has its own page and database-backed filters.</p>
        <a class="button" href="builder.php">Start building →</a>
    </div>
    <div class="hero-panel">
        <strong>Build checklist</strong>
        <?php foreach ($categories as $name => $url) { ?>
            <div class="checklist-row"><?php echo $name; ?> <a class="button small"
             href="<?php echo $url; ?>">Browse</a>
             </div>
        <?php } ?>
    </div>
</section>

<h2 class="section-title">Choose a category</h2>
<div class="tiles">
    <?php foreach ($categories as $name => $url) { ?>
        <a class="tile" href="<?php echo $url; ?>">
            <strong><?php echo $name; ?> <span class="arrow">→</span></strong>
            <p>Browse and filter <?php echo strtolower($name); ?> parts</p>
        </a>
    <?php } ?>
</div>
<?php include 'footer.php'; ?>
