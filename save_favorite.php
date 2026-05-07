<?php
session_start();

require_once 'classes/RealEstateDatabase.php';

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['propertyId'])) {
    header('Location: properties.php');
    exit;
}

$user = $_SESSION['user'];
$userId = (int)$user['userId'];
$userType = $user['userType'];
$propertyId = (int)$_GET['propertyId'];

if ($userType !== 'buyer' && $userType !== 'renter') {
    header('Location: dashboard.php');
    exit;
}

$db = new RealEstateDatabase();

try {
    $db->addFavorite($userId, $propertyId);
    header('Location: favorites.php');
    exit;
} catch (Throwable $e) {
    echo "Error saving favorite: " . $e->getMessage();
}
?>