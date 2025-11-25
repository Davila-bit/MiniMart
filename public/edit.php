<?php
require_once '../includes/config.php';
requireLogin();

$error = '';
$success = '';
$listing = null;

// Get listing ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$listing_id = intval($_GET['id']);

// Fetch listing
$conn = getDB();
$stmt = $conn->prepare("SELECT * FROM listings WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $listing_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$listing = $result->fetch_assoc();
$stmt->close();

if (!$listing) {
    header("Location: dashboard.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $photo = $listing['photo'];

    if (empty($title) || empty($description) || empty($price)) {
        $error = "All fields are required";
    } elseif (!is_numeric($price) || $price < 0) {
        $error = "Price must be a valid positive number";
    } else {
        // Handle file upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $file_type = $_FILES['photo']['type'];

            if (in_array($file_type, $allowed_types)) {
                // Delete old photo
                if ($photo && file_exists($photo)) {
                    unlink($photo);
                }

                $file_extension = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
                $file_name = uniqid() . '.' . $file_extension;
                $upload_path = 'uploads/' . $file_name;

                if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                    $photo = $upload_path;
                }
            } else {
                $error = "Only image files (JPEG, PNG, GIF, WebP) are allowed";
            }
        }

        if (empty($error)) {
            $stmt = $conn->prepare("UPDATE listings SET title = ?, description = ?, price = ?, photo = ? WHERE id = ? AND user_id = ?");
            $stmt->bind_param("ssdsii", $title, $description, $price, $photo, $listing_id, $_SESSION['user_id']);

            if ($stmt->execute()) {
                header("Location: dashboard.php?success=updated");
                exit();
            } else {
                $error = "Failed to update listing. Please try again.";
            }
            $stmt->close();
        }
    }
}

$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Listing - MiniMart</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">🛒 MiniMart</a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="dashboard.php">My Listings</a>
                <a href="create.php">Post Item</a>
                <span class="user-greeting">Hello, <?php echo htmlspecialchars($user['username']); ?>!</span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <h1>Edit Listing</h1>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="edit.php?id=<?php echo $listing_id; ?>" enctype="multipart/form-data" id="editForm">
                <div class="form-group">
                    <label for="title">Item Title</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($listing['title']); ?>" required maxlength="200">
                    <span class="error-message" id="titleError"></span>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5" required><?php echo htmlspecialchars($listing['description']); ?></textarea>
                    <span class="error-message" id="descriptionError"></span>
                </div>

                <div class="form-group">
                    <label for="price">Price ($)</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($listing['price']); ?>" required>
                    <span class="error-message" id="priceError"></span>
                </div>

                <div class="form-group">
                    <label for="photo">Photo (leave empty to keep current photo)</label>
                    <?php if ($listing['photo']): ?>
                        <div class="current-photo">
                            <img src="<?php echo htmlspecialchars($listing['photo']); ?>" alt="Current photo" style="max-width: 200px; margin-bottom: 10px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" id="photo" name="photo" accept="image/*">
                    <span class="error-message" id="photoError"></span>
                    <div id="imagePreview"></div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update Listing</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/validation.js"></script>
</body>
</html>
