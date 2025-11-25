<?php
require_once '../includes/config.php';
requireLogin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$listing_id = intval($_GET['id']);
$conn = getDB();

// Get listing to delete photo
$stmt = $conn->prepare("SELECT photo FROM listings WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $listing_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$listing = $result->fetch_assoc();
$stmt->close();

if ($listing) {
    // Delete photo file
    if ($listing['photo'] && file_exists($listing['photo'])) {
        unlink($listing['photo']);
    }

    // Delete listing from database
    $stmt = $conn->prepare("DELETE FROM listings WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $listing_id, $_SESSION['user_id']);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php?success=deleted");
} else {
    header("Location: dashboard.php");
}

exit();
?>
