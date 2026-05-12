<?php
$isAdmin = true;
include '../config/database.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id == 0) {
    header('Location: manage_food.php');
    exit();
}

$query = "SELECT * FROM food_items WHERE id = $id";
$result = mysqli_query($conn, $query);
$food = mysqli_fetch_assoc($result);

if (!$food) {
    header('Location: manage_food.php');
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    $image = $food['image'];
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = array('jpg', 'jpeg', 'png', 'gif');
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = time() . '_' . $filename;
            $upload_path = '../images/foods/' . $new_filename;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $new_filename;
            }
        }
    }
    
    $query = "UPDATE food_items SET name = '$name', description = '$description', price = $price, image = '$image', category = '$category' WHERE id = $id";
    
    if (mysqli_query($conn, $query)) {
        $success = 'Food item updated successfully!';
        $food['name'] = $name;
        $food['description'] = $description;
        $food['price'] = $price;
        $food['category'] = $category;
        $food['image'] = $image;
    } else {
        $error = 'Failed to update food item.';
    }
}
?>

<h1 class="page-title">Edit Food Item</h1>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="admin-form-container">
    <form method="POST" enctype="multipart/form-data" class="admin-form">
        <div class="form-group">
            <label>Food Name</label>
            <input type="text" name="name" value="<?php echo $food['name']; ?>" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3"><?php echo $food['description']; ?></textarea>
        </div>
        <div class="form-group">
            <label>Price (₹)</label>
            <input type="number" name="price" step="0.01" value="<?php echo $food['price']; ?>" required>
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category" required>
                <option value="Starters" <?php echo $food['category'] == 'Starters' ? 'selected' : ''; ?>>Starters</option>
                <option value="Main Course" <?php echo $food['category'] == 'Main Course' ? 'selected' : ''; ?>>Main Course</option>
                <option value="South Indian" <?php echo $food['category'] == 'South Indian' ? 'selected' : ''; ?>>South Indian</option>
                <option value="Desserts" <?php echo $food['category'] == 'Desserts' ? 'selected' : ''; ?>>Desserts</option>
                <option value="Beverages" <?php echo $food['category'] == 'Beverages' ? 'selected' : ''; ?>>Beverages</option>
            </select>
        </div>
        <div class="form-group">
            <label>Current Image</label>
            <?php if ($food['image'] && file_exists('../images/foods/' . $food['image'])): ?>
                <img src="../images/foods/<?php echo $food['image']; ?>" class="preview-img">
            <?php else: ?>
                <p>No image</p>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label>Change Image</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Update Food Item</button>
    </form>
</div>

<p><a href="manage_food.php" class="btn btn-secondary">Back to Food List</a></p>

<?php include '../includes/footer.php'; ?>
