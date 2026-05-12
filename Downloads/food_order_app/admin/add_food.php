<?php
$isAdmin = true;
include '../config/database.php';
include '../includes/header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = floatval($_POST['price']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = array('jpg', 'jpeg', 'png', 'gif');
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = time() . '_' . $filename;
            $upload_path = '../images/foods/' . $new_filename;
            
            if (!file_exists('../images/foods')) {
                mkdir('../images/foods', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                $image = $new_filename;
            }
        }
    }
    
    $query = "INSERT INTO food_items (name, description, price, image, category) VALUES ('$name', '$description', $price, '$image', '$category')";
    
    if (mysqli_query($conn, $query)) {
        $success = 'Food item added successfully!';
    } else {
        $error = 'Failed to add food item.';
    }
}
?>

<h1 class="page-title">Add New Food Item</h1>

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
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label>Price (₹)</label>
            <input type="number" name="price" step="0.01" required>
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category" required>
                <option value="">Select Category</option>
                <option value="Starters">Starters</option>
                <option value="Main Course">Main Course</option>
                <option value="South Indian">South Indian</option>
                <option value="Desserts">Desserts</option>
                <option value="Beverages">Beverages</option>
            </select>
        </div>
        <div class="form-group">
            <label>Food Image</label>
            <input type="file" name="image" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Add Food Item</button>
    </form>
</div>

<p><a href="manage_food.php" class="btn btn-secondary">Back to Food List</a></p>

<?php include '../includes/footer.php'; ?>
