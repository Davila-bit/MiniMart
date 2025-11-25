<?php
require_once '../includes/config.php';
requireLogin();

$user = getCurrentUser();
$success = '';

if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'created':
            $success = "Listing created successfully!";
            break;
        case 'updated':
            $success = "Listing updated successfully!";
            break;
        case 'deleted':
            $success = "Listing deleted successfully!";
            break;
    }
}

// Get user's listings
$conn = getDB();
$stmt = $conn->prepare("SELECT * FROM listings WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$listings = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Listings - MiniMart</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">🛒 MiniMart</a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="dashboard.php" class="active">My Listings</a>
                <a href="create.php">Post Item</a>
                <span class="user-greeting">Hello, <?php echo htmlspecialchars($user['username']); ?>!</span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-header">
            <h1>My Listings</h1>
            <a href="create.php" class="btn btn-primary">Post New Item</a>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if (empty($listings)): ?>
            <div class="empty-state">
                <p>You haven't posted any items yet.</p>
                <a href="create.php" class="btn btn-primary">Post Your First Item</a>
            </div>
        <?php else: ?>
            <div class="listings-table">
                <table>
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Posted</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listings as $listing): ?>
                            <tr>
                                <td>
                                    <?php if ($listing['photo']): ?>
                                        <img src="<?php echo htmlspecialchars($listing['photo']); ?>" alt="<?php echo htmlspecialchars($listing['title']); ?>" class="table-image">
                                    <?php else: ?>
                                        <img src="https://picsum.photos/seed/<?php echo $listing['id']; ?>/150/150" alt="<?php echo htmlspecialchars($listing['title']); ?>" class="table-image">
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong><?php echo htmlspecialchars($listing['title']); ?></strong>
                                    <p class="table-description"><?php echo nl2br(htmlspecialchars(substr($listing['description'], 0, 80))); ?><?php echo strlen($listing['description']) > 80 ? '...' : ''; ?></p>
                                </td>
                                <td class="price-cell">$<?php echo number_format($listing['price'], 2); ?></td>
                                <td><?php echo date('M j, Y', strtotime($listing['created_at'])); ?></td>
                                <td class="actions-cell">
                                    <a href="edit.php?id=<?php echo $listing['id']; ?>" class="btn btn-small btn-edit">Edit</a>
                                    <a href="delete.php?id=<?php echo $listing['id']; ?>" class="btn btn-small btn-delete" onclick="return confirm('Are you sure you want to delete this listing?');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2024 MiniMart. Your trusted local marketplace.</p>
        </div>
    </footer>
</body>
</html>
