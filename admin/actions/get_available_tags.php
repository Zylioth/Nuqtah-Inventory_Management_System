<?php
session_start();
include '../../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Admin') {
    http_response_code(403);
    exit;
}

$asset_id = (int) ($_GET['asset_id'] ?? 0);

$stmt = $pdo->prepare("SELECT tag_id, unique_tag FROM asset_tags WHERE asset_id = ? AND status = 'Available'");
$stmt->execute([$asset_id]);
$tags = $stmt->fetchAll();

if ($tags) {
    echo '<option value="" disabled selected>Select a specific tag...</option>';
    foreach ($tags as $tag) {
        // IMPORTANT: value must be the numeric tag_id
        echo '<option value="' . (int) $tag['tag_id'] . '">'
            . htmlspecialchars($tag['unique_tag'], ENT_QUOTES, 'UTF-8')
            . '</option>';
    }
} else {
    echo '<option disabled>No items available in stock</option>';
}
