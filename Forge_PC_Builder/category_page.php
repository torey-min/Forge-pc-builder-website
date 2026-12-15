<?php
// Shared page for every category (cpu.php, gpu.php ... set $category then include this file)
include 'config.php';
include 'category_settings.php';

$page_title = $category . ' components';
include 'header.php';

// Get the list of brands for this category, to make the checkboxes
$sql = "SELECT DISTINCT brand FROM components WHERE type = ? AND is_active = 1 ORDER BY brand";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $category);
$stmt->execute();
$brand_result = $stmt->get_result();
?>
<div class="layout">
    <aside class="sidebar">
        <div class="eyebrow">Categories</div>
        <nav>
            <?php foreach ($categories as $name => $url) { ?>
                <a class="<?php echo $name == $category ? 'active' : ''; ?>" href="<?php echo $url; ?>"><?php echo $name; ?></a>
            <?php } ?>
        </nav>
    </aside>

    <section>
        <div class="catalog-head">
            <div>
                <div class="eyebrow">Components / <?php echo $category; ?></div>
                <h1><?php echo $category; ?></h1>
                <p>Change any filter and the results update straight away.</p>
            </div>
            <a class="button small" href="builder.php">
                Current build (<span id="build_count"><?php echo count($_SESSION['build']); ?></span>)
            </a>
        </div>

        <!-- Changing any value in the form calls showComponents() (js/builder.js) -->
        <form id="filter_form" class="filter-box" onchange="showComponents()" onsubmit="showComponents(); return false;">
            <input type="hidden" name="category" value="<?php echo $category; ?>">

            <div class="filters">
                <div class="filter">
                    <label>Brand</label>
                    <div class="brand-checks">
                        <?php while ($row = $brand_result->fetch_assoc()) { ?>
                            <label>
                                <!-- brand[] means all the ticked boxes are sent as an array -->
                                <input type="checkbox" name="brand[]" value="<?php echo htmlspecialchars($row['brand']); ?>" checked>
                                <?php echo htmlspecialchars($row['brand']); ?>
                            </label>
                        <?php } ?>
                    </div>
                </div>

                <?php
                // One dropdown for each dropdown column, filled from the database
                foreach ($dropdowns as $field => $label) {
                    $sql = "SELECT DISTINCT $field FROM $spec_table ORDER BY $field";
                    $result = $conn->query($sql);
                ?>
                    <div class="filter">
                        <label for="f_<?php echo $field; ?>"><?php echo $label; ?></label>
                        <select id="f_<?php echo $field; ?>" name="<?php echo $field; ?>">
                            <option value="">Any</option>
                            <?php while ($row = $result->fetch_assoc()) { ?>
                                <option value="<?php echo htmlspecialchars($row[$field]); ?>"><?php echo htmlspecialchars($row[$field]); ?></option>
                            <?php } ?>
                        </select>
                    </div>
                <?php } ?>

                <?php
                // One slider for each slider column. The slider goes from 0 up to the biggest value in the table.
                foreach ($sliders as $field => $label) {
                    $sql = "SELECT MAX($field) AS biggest FROM $spec_table";
                    $result = $conn->query($sql);
                    $row = $result->fetch_assoc();
                    $biggest = $row['biggest'];

                    if (strpos($field, 'clock') !== false) {
                        $step = 0.1;
                    } elseif ($biggest > 100) {
                        $step = 5;
                    } else {
                        $step = 1;
                    }
                ?>
                    <div class="filter">
                        <label for="f_<?php echo $field; ?>">
                            <?php echo $label; ?> (minimum)
                            <span class="range-value" id="v_min_<?php echo $field; ?>">0</span>
                        </label>
                        <input type="range" id="f_<?php echo $field; ?>" name="min_<?php echo $field; ?>"
                               min="0" max="<?php echo $biggest; ?>" step="<?php echo $step; ?>" value="0"
                               oninput="showSliderValue(this)">
                    </div>
                <?php } ?>

                <div class="filter">
                    <label for="max_price">Maximum price (€)</label>
                    <!-- onkeyup updates the results while typing -->
                    <input type="number" id="max_price" name="max_price" min="0" step="10" placeholder="Any" onkeyup="showComponents()">
                </div>

                <div class="filter">
                    <label for="sort">Sort results</label>
                    <select id="sort" name="sort">
                        <option value="">Recommended</option>
                        <option value="low">Price: low to high</option>
                        <option value="high">Price: high to low</option>
                    </select>
                </div>
            </div>

            <div class="filter-actions">
                <button class="button small" type="button" onclick="resetFilters()">Reset filters</button>
            </div>
        </form>

        <div id="build_message"></div>

        <!-- The results from show_components.php are placed in here -->
        <div id="component_response"></div>

        <?php if ($category == 'Case') { ?>
            <p class="note spaced">
                Case listings use the shared components table. The database has no case specifications, so the filters are Brand and Price.
            </p>
        <?php } ?>
    </section>
</div>
<?php include 'footer.php'; ?>
