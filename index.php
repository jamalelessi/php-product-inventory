<?php
session_start();

// ======== Part 1: Initialize Products =========
$products = [
    ['id' => 1, 'name' => 'Laptop', 'description' => 'High-end gaming laptop', 'price' => 1500, 'category' => 'Electronics'],
    ['id' => 2, 'name' => 'Book', 'description' => 'Learn PHP Programming', 'price' => 30, 'category' => 'Books']
];



// ======== Part 2: Form Handling & Validation ========
$errors = [];
$submittedData = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $submittedData['name'] = trim($_POST['name']);
    $submittedData['description'] = trim($_POST['description']);
    $submittedData['price'] = trim($_POST['price']);
    $submittedData['category'] = trim($_POST['category']);

    // Validation
    if (empty($submittedData['name'])) {
        $errors['name'] = "Product name is required.";
    }
    if (empty($submittedData['description'])) {
        $errors['description'] = "Description is required.";
    }
    if (empty($submittedData['price'])) {
        $errors['price'] = "Price is required.";
    } elseif (!is_numeric($submittedData['price']) || $submittedData['price'] <= 0) {
        $errors['price'] = "Price must be a positive number.";
    }
    if (empty($submittedData['category'])) {
        $errors['category'] = "Please select a category.";
    }

    // Process valid data
    if (empty($errors)) {
        $newId = end($products)['id'] + 1;
        $products[] = [
            'id' => $newId,
            'name' => htmlspecialchars($submittedData['name']),
            'description' => htmlspecialchars($submittedData['description']),
            'price' => number_format($submittedData['price'], 2),
            'category' => htmlspecialchars($submittedData['category'])
        ];
        $_SESSION['success'] = "Product added successfully!";
        $submittedData = []; // reset form
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    }
}

// Categories for dropdown
$categories = ['Electronics', 'Books', 'Clothing', 'Home & Kitchen'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product Inventory</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div class="container my-5">

    <h1 class="mb-4">Product Inventory</h1>

    <!-- Success Message -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- General Error Message -->
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">Please fix the errors below.</div>
    <?php endif; ?>

    <!-- ====== Product Form ====== -->
    <div class="card mb-4">
        <div class="card-header">Add New Product</div>
        <div class="card-body">
            <form method="POST" novalidate>
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                           value="<?= htmlspecialchars($submittedData['name'] ?? '') ?>">
                    <div class="invalid-feedback"><?= $errors['name'] ?? '' ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description"
                              class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= htmlspecialchars($submittedData['description'] ?? '') ?></textarea>
                    <div class="invalid-feedback"><?= $errors['description'] ?? '' ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Price</label>
                    <input type="text" name="price" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                           value="<?= htmlspecialchars($submittedData['price'] ?? '') ?>">
                    <div class="invalid-feedback"><?= $errors['price'] ?? '' ?></div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select <?= isset($errors['category']) ? 'is-invalid' : '' ?>">
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat ?>" <?= (isset($submittedData['category']) && $submittedData['category'] === $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback"><?= $errors['category'] ?? '' ?></div>
                </div>
                <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
        </div>
    </div>

    <!-- ====== Product Table ====== -->
    <table class="table table-striped">
        <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price ($)</th>
            <th>Category</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($products as $prod): ?>
            <tr>
                <td><?= $prod['id'] ?></td>
                <td><?= $prod['name'] ?></td>
                <td><?= $prod['description'] ?></td>
                <td><?= $prod['price'] ?></td>
                <td><?= $prod['category'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</div>
</body>
</html>
