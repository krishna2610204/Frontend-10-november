<?php
$isAdmin = true;
include '../config/database.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

if (isset($_POST['update_status'])) {
    $order_id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE orders SET status = '$status' WHERE id = $order_id");
}

$query = "SELECT o.*, u.name as user_name, u.phone, u.address 
          FROM orders o 
          JOIN users u ON o.user_id = u.id 
          ORDER BY o.order_date DESC";
$result = mysqli_query($conn, $query);
?>

<h1 class="page-title">Manage Orders</h1>

<div class="orders-admin-container">
    <?php if (mysqli_num_rows($result) == 0): ?>
        <p>No orders found.</p>
    <?php else: ?>
        <?php while ($order = mysqli_fetch_assoc($result)): ?>
            <div class="order-admin-card">
                <div class="order-admin-header">
                    <div>
                        <strong>Order #<?php echo $order['id']; ?></strong>
                        <span class="order-date"><?php echo date('d M Y, h:i A', strtotime($order['order_date'])); ?></span>
                    </div>
                    <span class="order-status status-<?php echo strtolower($order['status']); ?>"><?php echo $order['status']; ?></span>
                </div>
                
                <div class="order-admin-details">
                    <div class="customer-info">
                        <h4>Customer Details</h4>
                        <p><strong><?php echo $order['user_name']; ?></strong></p>
                        <p>Phone: <?php echo $order['phone']; ?></p>
                        <p>Address: <?php echo $order['address']; ?></p>
                    </div>
                    
                    <div class="order-items-info">
                        <h4>Order Items</h4>
                        <?php
                        $items_query = "SELECT oi.*, f.name FROM order_items oi 
                                       JOIN food_items f ON oi.food_id = f.id 
                                       WHERE oi.order_id = " . $order['id'];
                        $items_result = mysqli_query($conn, $items_query);
                        ?>
                        <ul>
                            <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                                <li><?php echo $item['name']; ?> x<?php echo $item['quantity']; ?> - ₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></li>
                            <?php endwhile; ?>
                        </ul>
                        <p class="order-total"><strong>Total: ₹<?php echo number_format($order['total_amount'], 2); ?></strong></p>
                    </div>
                </div>
                
                <div class="order-admin-actions">
                    <form method="POST" class="status-form">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <select name="status">
                            <option value="Pending" <?php echo $order['status'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="Confirmed" <?php echo $order['status'] == 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="Delivered" <?php echo $order['status'] == 'Delivered' ? 'selected' : ''; ?>>Delivered</option>
                            <option value="Cancelled" <?php echo $order['status'] == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_status" class="btn btn-primary btn-small">Update Status</button>
                    </form>
                </div>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
