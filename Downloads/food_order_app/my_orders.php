<?php
include 'config/database.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$query = "SELECT * FROM orders WHERE user_id = " . $_SESSION['user_id'] . " ORDER BY order_date DESC";
$result = mysqli_query($conn, $query);
?>

<h1 class="page-title">My Orders</h1>

<?php if (mysqli_num_rows($result) == 0): ?>
    <div class="empty-cart">
        <p>You haven't placed any orders yet</p>
        <a href="index.php" class="btn btn-primary">Browse Menu</a>
    </div>
<?php else: ?>
    <div class="orders-container">
        <?php while ($order = mysqli_fetch_assoc($result)): ?>
            <div class="order-card">
                <div class="order-header">
                    <span class="order-id">Order #<?php echo $order['id']; ?></span>
                    <span class="order-date"><?php echo date('d M Y, h:i A', strtotime($order['order_date'])); ?></span>
                    <span class="order-status status-<?php echo strtolower($order['status']); ?>"><?php echo $order['status']; ?></span>
                </div>
                
                <div class="order-items">
                    <?php
                    $items_query = "SELECT oi.*, f.name FROM order_items oi 
                                   JOIN food_items f ON oi.food_id = f.id 
                                   WHERE oi.order_id = " . $order['id'];
                    $items_result = mysqli_query($conn, $items_query);
                    ?>
                    <table class="order-items-table">
                        <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                            <tr>
                                <td><?php echo $item['name']; ?></td>
                                <td>x<?php echo $item['quantity']; ?></td>
                                <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </table>
                </div>
                
                <div class="order-total">
                    Total: ₹<?php echo number_format($order['total_amount'], 2); ?>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
