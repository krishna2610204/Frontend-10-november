<?php
include 'config/database.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

$cart = $_SESSION['cart'];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}

$user_query = "SELECT * FROM users WHERE id = " . $_SESSION['user_id'];
$user_result = mysqli_query($conn, $user_query);
$user = mysqli_fetch_assoc($user_result);

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_query = "INSERT INTO orders (user_id, total_amount) VALUES (" . $_SESSION['user_id'] . ", $total)";
    
    if (mysqli_query($conn, $order_query)) {
        $order_id = mysqli_insert_id($conn);
        
        foreach ($cart as $food_id => $item) {
            $item_query = "INSERT INTO order_items (order_id, food_id, quantity, price) VALUES ($order_id, $food_id, " . $item['quantity'] . ", " . $item['price'] . ")";
            mysqli_query($conn, $item_query);
        }
        
        unset($_SESSION['cart']);
        $success = 'Order placed successfully! Your order ID is #' . $order_id;
    } else {
        $error = 'Failed to place order. Please try again.';
    }
}
?>

<h1 class="page-title">Checkout</h1>

<?php if ($success): ?>
    <div class="alert alert-success">
        <?php echo $success; ?>
        <br><br>
        <a href="my_orders.php" class="btn btn-primary">View My Orders</a>
        <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
    </div>
<?php else: ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <div class="checkout-container">
        <div class="checkout-section">
            <h3>Delivery Address</h3>
            <p><strong><?php echo $user['name']; ?></strong></p>
            <p><?php echo $user['address']; ?></p>
            <p>Phone: <?php echo $user['phone']; ?></p>
        </div>
        
        <div class="checkout-section">
            <h3>Order Summary</h3>
            <table class="order-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Qty</th>
                        <th>Price</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $food_id => $item): ?>
                        <tr>
                            <td><?php echo $item['name']; ?></td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2"><strong>Total</strong></td>
                        <td><strong>₹<?php echo number_format($total, 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <form method="POST">
            <button type="submit" class="btn btn-primary btn-large">Place Order</button>
        </form>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
