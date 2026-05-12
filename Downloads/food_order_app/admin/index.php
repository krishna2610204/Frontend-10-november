<?php
$isAdmin = true;
include '../config/database.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$food_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM food_items"))['count'];
$order_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders"))['count'];
$user_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'user'"))['count'];
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE status = 'Pending'"))['count'];
?>

<h1 class="page-title">Admin Dashboard</h1>

<div class="dashboard-stats">
    <div class="stat-card">
        <h3><?php echo $food_count; ?></h3>
        <p>Food Items</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $order_count; ?></h3>
        <p>Total Orders</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $pending_orders; ?></h3>
        <p>Pending Orders</p>
    </div>
    <div class="stat-card">
        <h3><?php echo $user_count; ?></h3>
        <p>Registered Users</p>
    </div>
</div>

<div class="admin-links">
    <a href="manage_food.php" class="admin-link-card">
        <span class="icon">🍕</span>
        <h3>Manage Food Items</h3>
        <p>Add, edit or delete food items</p>
    </a>
    <a href="add_food.php" class="admin-link-card">
        <span class="icon">➕</span>
        <h3>Add New Food</h3>
        <p>Add a new food item to menu</p>
    </a>
    <a href="orders.php" class="admin-link-card">
        <span class="icon">📋</span>
        <h3>View Orders</h3>
        <p>Manage customer orders</p>
    </a>
</div>

<?php include '../includes/footer.php'; ?>
