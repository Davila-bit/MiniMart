<?php
require_once '../includes/config.php';

// Get all listings
$conn = getDB();
$sql = "SELECT l.*, u.username FROM listings l
        JOIN users u ON l.user_id = u.id
        ORDER BY l.created_at DESC";
$result = $conn->query($sql);
$listings = $result->fetch_all(MYSQLI_ASSOC);

$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniMart - Your Local Marketplace</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">🛒 MiniMart</a>
            <div class="nav-links">
                <a href="index.php" class="active">Home</a>
                <?php if ($user): ?>
                    <a href="dashboard.php">My Listings</a>
                    <a href="create.php">Post Item</a>
                    <span class="user-greeting">Hello, <?php echo htmlspecialchars($user['username']); ?>!</span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="hero">
        <div class="container">
            <h1>Welcome to MiniMart</h1>
            <p>Your local marketplace for buying and selling</p>
            <?php if (!$user): ?>
                <a href="register.php" class="btn btn-hero">Get Started</a>
            <?php else: ?>
                <a href="create.php" class="btn btn-hero">Post an Item</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <h2 class="section-title">Latest Listings</h2>

        <?php if (empty($listings)): ?>
            <div class="empty-state">
                <p>No listings yet. Be the first to post an item!</p>
                <?php if ($user): ?>
                    <a href="create.php" class="btn btn-primary">Create Listing</a>
                <?php else: ?>
                    <a href="register.php" class="btn btn-primary">Register to Post</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="listings-grid">
                <?php foreach ($listings as $listing): ?>
                    <div class="listing-card">
                        <?php if ($listing['photo']): ?>
                            <img src="<?php echo htmlspecialchars($listing['photo']); ?>" alt="<?php echo htmlspecialchars($listing['title']); ?>" class="listing-image">
                        <?php else: ?>
                            <img src="https://picsum.photos/seed/<?php echo $listing['id']; ?>/400/300" alt="<?php echo htmlspecialchars($listing['title']); ?>" class="listing-image">
                        <?php endif; ?>
                        <div class="listing-content">
                            <h3><?php echo htmlspecialchars($listing['title']); ?></h3>
                            <p class="listing-price">$<?php echo number_format($listing['price'], 2); ?></p>
                            <p class="listing-description"><?php echo nl2br(htmlspecialchars(substr($listing['description'], 0, 100))); ?><?php echo strlen($listing['description']) > 100 ? '...' : ''; ?></p>
                            <p class="listing-seller">Posted by: <?php echo htmlspecialchars($listing['username']); ?></p>
                            <p class="listing-date"><?php echo date('M j, Y', strtotime($listing['created_at'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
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
