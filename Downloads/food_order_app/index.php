<?php
include 'config/database.php';
include 'includes/header.php';

$category_filter = isset($_GET['category']) ? mysqli_real_escape_string($conn, $_GET['category']) : '';

$category_query = "SELECT DISTINCT category FROM food_items WHERE available = 1";
$category_result = mysqli_query($conn, $category_query);

if ($category_filter) {
    $query = "SELECT * FROM food_items WHERE available = 1 AND category = '$category_filter'";
} else {
    $query = "SELECT * FROM food_items WHERE available = 1";
}
$result = mysqli_query($conn, $query);

if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit();
    }
    
    $food_id = $_POST['food_id'];
    $food_name = $_POST['food_name'];
    $food_price = $_POST['food_price'];
    
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }
    
    if (isset($_SESSION['cart'][$food_id])) {
        $_SESSION['cart'][$food_id]['quantity']++;
    } else {
        $_SESSION['cart'][$food_id] = array(
            'name' => $food_name,
            'price' => $food_price,
            'quantity' => 1
        );
    }
    
    header('Location: index.php' . ($category_filter ? '?category=' . $category_filter : ''));
    exit();
}
?>

<h1 class="page-title">Our Menu</h1>

<div class="category-filter">
    <a href="index.php" class="btn <?php echo !$category_filter ? 'btn-primary' : 'btn-secondary'; ?>">All</a>
    <?php while ($cat = mysqli_fetch_assoc($category_result)): ?>
        <a href="index.php?category=<?php echo urlencode($cat['category']); ?>" 
           class="btn <?php echo $category_filter == $cat['category'] ? 'btn-primary' : 'btn-secondary'; ?>">
            <?php echo $cat['category']; ?>
        </a>
    <?php endwhile; ?>
</div>

<div class="food-grid">
    <?php while ($food = mysqli_fetch_assoc($result)): ?>
        <div class="food-card">
            <div class="food-image">
                <?php if ($food['image'] && file_exists('images/foods/' . $food['image'])): ?>
                    <img src="images/foods/<?php echo $food['image']; ?>" alt="<?php echo $food['name']; ?>">
                <?php else: ?>
                    <div class="no-image">🍽️</div>
                <?php endif; ?>
            </div>
            <div class="food-details">
                <h3><?php echo $food['name']; ?></h3>
                <p class="food-description"><?php echo $food['description']; ?></p>
                <p class="food-price">₹<?php echo number_format($food['price'], 2); ?></p>
                <form method="POST">
                    <input type="hidden" name="food_id" value="<?php echo $food['id']; ?>">
                    <input type="hidden" name="food_name" value="<?php echo $food['name']; ?>">
                    <input type="hidden" name="food_price" value="<?php echo $food['price']; ?>">
                    <?php if (isset($_SESSION['cart'][$food['id']])): ?>
                        <button type="submit" name="add_to_cart" class="btn btn-primary">+ <?php echo $_SESSION['cart'][$food['id']]['quantity']; ?> in Cart</button>
                    <?php else: ?>
                        <button type="submit" name="add_to_cart" class="btn btn-primary">Add to Cart</button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php include 'includes/footer.php'; ?>
