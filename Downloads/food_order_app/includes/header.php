<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Order App</title>
    <link rel="stylesheet" href="<?php echo isset($isAdmin) ? '../css/style.css' : 'css/style.css'; ?>">
</head>
<body>
    <nav class="navbar">
        <div class="nav-brand">
            <a href="<?php echo isset($isAdmin) ? '../index.php' : 'index.php'; ?>">🍔 FoodOrder</a>
        </div>
        <ul class="nav-links">
            <li><a href="<?php echo isset($isAdmin) ? '../index.php' : 'index.php'; ?>">Menu</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="<?php echo isset($isAdmin) ? '../cart.php' : 'cart.php'; ?>">Cart 🛒</a></li>
                <li><a href="<?php echo isset($isAdmin) ? '../my_orders.php' : 'my_orders.php'; ?>">My Orders</a></li>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <li><a href="<?php echo isset($isAdmin) ? 'index.php' : 'admin/index.php'; ?>">Admin Panel</a></li>
                <?php endif; ?>
                <li><a href="<?php echo isset($isAdmin) ? '../logout.php' : 'logout.php'; ?>">Logout (<?php echo $_SESSION['user_name']; ?>)</a></li>
            <?php else: ?>
                <li><a href="<?php echo isset($isAdmin) ? '../login.php' : 'login.php'; ?>">Login</a></li>
                <li><a href="<?php echo isset($isAdmin) ? '../register.php' : 'register.php'; ?>">Register</a></li>
            <?php endif; ?>
        </ul>
    </nav>
    <div class="container">
