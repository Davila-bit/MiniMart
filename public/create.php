<?php
require_once '../includes/config.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = trim($_POST['price']);
    $photo = '';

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
            $conn = getDB();
            $stmt = $conn->prepare("INSERT INTO listings (user_id, title, description, price, photo) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issds", $_SESSION['user_id'], $title, $description, $price, $photo);

            if ($stmt->execute()) {
                header("Location: dashboard.php?success=created");
                exit();
            } else {
                $error = "Failed to create listing. Please try again.";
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
    <title>Post Item - MiniMart</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">🛒 MiniMart</a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="dashboard.php">My Listings</a>
                <a href="create.php" class="active">Post Item</a>
                <span class="user-greeting">Hello, <?php echo htmlspecialchars($user['username']); ?>!</span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="form-container">
            <h1>Post New Item</h1>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="create.php" enctype="multipart/form-data" id="createForm">
                <div class="form-group">
                    <label for="title">Item Title</label>
                    <input type="text" id="title" name="title" required maxlength="200">
                    <span class="error-message" id="titleError"></span>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="5" required></textarea>
                    <span class="error-message" id="descriptionError"></span>
                </div>

                <div class="form-group">
                    <label for="price">Price ($)</label>
                    <input type="number" id="price" name="price" step="0.01" min="0" required>
                    <span class="error-message" id="priceError"></span>
                </div>

                <div class="form-group">
                    <label for="photo">Photo (optional)</label>
                    <input type="file" id="photo" name="photo" accept="image/*">
                    <span class="error-message" id="photoError"></span>
                    <div id="imagePreview"></div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Post Item</button>
                    <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="../assets/js/validation.js"></script>
</body>
</html>
