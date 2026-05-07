<?php
session_start();

require_once 'classes/RealEstateDatabase.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$db = new RealEstateDatabase();

$user = $_SESSION['user'];
$userId = (int)$user['userId'];

$favorites = $db->getFavoritesByUser($userId);
?>

<?php include 'includes/header.php'; ?>

<h2>My Saved Favorites</h2>

<?php if (empty($favorites)): ?>
    <p>You have not saved any favorite properties yet.</p>
<?php else: ?>
    <?php foreach ($favorites as $property): ?>
        <div class="card">
            <h3><?= htmlspecialchars($property['title']) ?></h3>
            <p><strong>Type:</strong> <?= htmlspecialchars($property['propertyType']) ?></p>
            <p><strong>Address:</strong> <?= htmlspecialchars($property['address']) ?></p>
            <p><strong>City:</strong> <?= htmlspecialchars($property['city']) ?></p>
            <p><strong>Price:</strong> $<?= htmlspecialchars($property['price']) ?></p>
            <p><strong>Status:</strong> <?= htmlspecialchars($property['status']) ?></p>
            <p><strong>Saved Date:</strong> <?= htmlspecialchars($property['savedDate']) ?></p>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>