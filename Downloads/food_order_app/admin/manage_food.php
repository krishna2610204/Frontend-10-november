<?php
$isAdmin = true;
include '../config/database.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM food_items WHERE id = $id");
    header('Location: manage_food.php');
    exit();
}

if (isset($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    mysqli_query($conn, "UPDATE food_items SET available = NOT available WHERE id = $id");
    header('Location: manage_food.php');
    exit();
}

$query = "SELECT * FROM food_items ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<h1 class="page-title">Manage Food Items</h1>

<p><a href="add_food.php" class="btn btn-primary">Add New Food</a></p>

<div class="table-container">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($food = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $food['id']; ?></td>
                    <td>
                        <?php if ($food['image'] && file_exists('../images/foods/' . $food['image'])): ?>
                            <img src="../images/foods/<?php echo $food['image']; ?>" class="table-img">
                        <?php else: ?>
                            <div class="no-image-small">🍽️</div>
                        <?php endif; ?>
                    </td>
                    <td><?php echo $food['name']; ?></td>
                    <td><?php echo $food['category']; ?></td>
                    <td>₹<?php echo number_format($food['price'], 2); ?></td>
                    <td>
                        <span class="status-badge <?php echo $food['available'] ? 'status-active' : 'status-inactive'; ?>">
                            <?php echo $food['available'] ? 'Available' : 'Unavailable'; ?>
                        </span>
                    </td>
                    <td class="action-buttons">
                        <a href="edit_food.php?id=<?php echo $food['id']; ?>" class="btn btn-small btn-secondary">Edit</a>
                        <a href="?toggle=<?php echo $food['id']; ?>" class="btn btn-small btn-warning">Toggle</a>
                        <a href="?delete=<?php echo $food['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>
