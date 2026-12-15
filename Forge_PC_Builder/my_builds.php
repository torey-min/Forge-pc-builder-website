<?php
include 'config.php';

$page_title = 'My Builds';
$active_page = 'builds';
include 'header.php';

// Not logged in: show a log in button and stop
if (!isset($_SESSION['user_id'])) {
?>
    <section class="panel">
        <h1>My Builds</h1>
        <p>Log in to see the builds saved to your account.</p>
        <button class="button" type="button" onclick="showLogin()">Log in</button>
    </section>
<?php
    include 'footer.php';
    exit;
}

$user_id = $_SESSION['user_id'];

// All the builds for this user, newest first
$sql = "SELECT build_id, name, created_at FROM builds WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$builds = $stmt->get_result();

// Used inside the loop to get the components of each build
$item_sql = "SELECT c.type, c.brand, c.name, c.price, bc.quantity
             FROM build_components bc
             JOIN components c ON c.component_id = bc.component_id
             WHERE bc.build_id = ?
             ORDER BY c.type";
$item_stmt = $conn->prepare($item_sql);
?>
<div class="eyebrow">Saved parts</div>
<h1>My Builds</h1>

<?php if (isset($_GET['saved'])) { ?>
    <div class="alert success">Your build has been saved.</div>
<?php } ?>

<!-- Messages from deleteBuild() (js/builder.js) go here -->
<div id="delete_response"></div>

<?php if ($builds->num_rows == 0) { ?>
    <div class="empty">You have not saved a build yet. <a href="builder.php" class="link">Start building →</a></div>
<?php } ?>

<?php
while ($build = $builds->fetch_assoc()) {
    $build_id = $build['build_id'];

    $item_stmt->bind_param("i", $build_id);
    $item_stmt->execute();
    $items = $item_stmt->get_result();
?>
    <section class="panel saved-build" id="build_<?php echo $build_id; ?>">
        <div class="saved-build-heading">
            <div>
                <h2><?php echo htmlspecialchars($build['name']); ?></h2>
                <p>Saved <?php echo $build['created_at']; ?></p>
            </div>
            <button class="danger-button" type="button" onclick="deleteBuild(<?php echo $build_id; ?>)">Delete build</button>
        </div>

        <?php if ($items->num_rows == 0) { ?>
            <p class="note">This saved build has no components.</p>
        <?php } else { ?>
            <table class="table">
                <thead><tr><th>Category</th><th>Component</th><th>Price</th></tr></thead>
                <tbody>
                <?php
                $total = 0;
                while ($item = $items->fetch_assoc()) {
                    // Total price calculation -- Min
                    $line_price = $item['price'] * $item['quantity'];
                    $total = $total + $line_price;
                ?>
                    <tr>
                        <td><?php echo $item['type']; ?></td>
                        <td><?php echo htmlspecialchars($item['brand'] . ' ' . $item['name']); ?></td>
                        <td>€<?php echo number_format($line_price, 2); ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
            <p><strong>Total: €<?php echo number_format($total, 2); ?></strong></p>
        <?php } ?>
    </section>
<?php } ?>
<?php include 'footer.php'; ?>
