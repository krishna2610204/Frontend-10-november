<?php
include 'config/database.php';
include 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (isset($_POST['update_cart'])) {
    $food_id = $_POST['food_id'];
    $quantity = $_POST['quantity'];
    
    if ($quantity > 0) {
        $_SESSION['cart'][$food_id]['quantity'] = $quantity;
    } else {
        unset($_SESSION['cart'][$food_id]);
    }
}

if (isset($_POST['remove_item'])) {
    $food_id = $_POST['food_id'];
    unset($_SESSION['cart'][$food_id]);
}

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : array();
$total = 0;
?>

<h1 class="page-title">Your Cart</h1>

<?php if (empty($cart)): ?>
    <div class="empty-cart">
        <p>Your cart is empty</p>
        <a href="index.php" class="btn btn-primary">Browse Menu</a>
    </div>
<?php else: ?>
    <div class="cart-container">
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $food_id => $item): 
                    $subtotal = $item['price'] * $item['quantity'];
                    $total += $subtotal;
                ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td>₹<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <form method="POST" class="quantity-form">
                                <input type="hidden" name="food_id" value="<?php echo $food_id; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="10">
                                <button type="submit" name="update_cart" class="btn btn-small">Update</button>
                            </form>
                        </td>
                        <td>₹<?php echo number_format($subtotal, 2); ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="food_id" value="<?php echo $food_id; ?>">
                                <button type="submit" name="remove_item" class="btn btn-danger btn-small">Remove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right"><strong>Total:</strong></td>
                    <td colspan="2"><strong>₹<?php echo number_format($total, 2); ?></strong></td>
                </tr>
            </tfoot>
        </table>
        
        <div class="cart-actions">
            <a href="index.php" class="btn btn-secondary">Continue Shopping</a>
            <a href="checkout.php" class="btn btn-primary">Proceed to Checkout</a>
        </div>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
