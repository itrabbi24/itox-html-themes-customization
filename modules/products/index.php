<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

require_login();

$pdo = db();

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    $delete = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $delete->execute(['id' => $id]);

    set_flash('success', 'Product deleted successfully.');
    redirect('products.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'create';
    $id = (int) ($_POST['id'] ?? 0);

    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'sku' => trim($_POST['sku'] ?? ''),
        'price' => (float) ($_POST['price'] ?? 0),
        'stock' => (int) ($_POST['stock'] ?? 0),
        'status' => $_POST['status'] ?? 'active',
    ];

    if ($data['name'] === '' || $data['sku'] === '') {
        set_flash('danger', 'Product name and SKU are required.');
        redirect($action === 'update' ? 'products.php?edit=' . $id : 'products.php');
    }

    if ($action === 'update' && $id > 0) {
        $sql = 'UPDATE products SET name = :name, sku = :sku, price = :price, stock = :stock, status = :status, updated_at = NOW() WHERE id = :id';
        $statement = $pdo->prepare($sql);
        $statement->execute($data + ['id' => $id]);

        set_flash('success', 'Product updated successfully.');
        redirect('products.php');
    }

    $sql = 'INSERT INTO products (name, sku, price, stock, status, created_at, updated_at) VALUES (:name, :sku, :price, :stock, :status, NOW(), NOW())';
    $statement = $pdo->prepare($sql);
    $statement->execute($data);

    set_flash('success', 'Product created successfully.');
    redirect('products.php');
}

$editProduct = null;

if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $editQuery = $pdo->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
    $editQuery->execute(['id' => $editId]);
    $editProduct = $editQuery->fetch();
}

$products = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();

$pageTitle = 'Products CRUD';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row g-4">
    <div class="col-xl-4">
        <div class="card custom-card content-card">
            <div class="card-body">
                <div class="section-title">
                    <div>
                        <h4 class="mb-1"><?= $editProduct ? 'Edit Product' : 'Add Product' ?></h4>
                        <p class="text-muted mb-0">Single form for easy create and update.</p>
                    </div>
                </div>

                <form method="post">
                    <input type="hidden" name="action" value="<?= $editProduct ? 'update' : 'create' ?>">
                    <input type="hidden" name="id" value="<?= e((string) ($editProduct['id'] ?? 0)) ?>">

                    <div class="mb-3">
                        <label class="form-label" for="name">Product Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= e($editProduct['name'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="sku">SKU</label>
                        <input type="text" class="form-control" id="sku" name="sku" value="<?= e($editProduct['sku'] ?? '') ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="price">Price</label>
                            <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?= e((string) ($editProduct['price'] ?? 0)) ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" for="stock">Stock</label>
                            <input type="number" class="form-control" id="stock" name="stock" value="<?= e((string) ($editProduct['stock'] ?? 0)) ?>" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="status">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?= ($editProduct['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= ($editProduct['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-fill">
                            <i class="ri-save-line me-1"></i>
                            <?= $editProduct ? 'Update Product' : 'Save Product' ?>
                        </button>
                        <?php if ($editProduct): ?>
                            <a href="products.php" class="btn btn-light">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="card custom-card content-card">
            <div class="card-body">
                <div class="section-title">
                    <div>
                        <h4 class="mb-1">Products List</h4>
                        <p class="text-muted mb-0">This is the sample CRUD menu requested in the sidebar.</p>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table text-nowrap align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$products): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">No data found yet.</td>
                                </tr>
                            <?php endif; ?>

                            <?php foreach ($products as $product): ?>
                                <tr>
                                    <td><?= e((string) $product['id']) ?></td>
                                    <td><?= e($product['name']) ?></td>
                                    <td><?= e($product['sku']) ?></td>
                                    <td><?= e(format_money((float) $product['price'])) ?></td>
                                    <td><?= e((string) $product['stock']) ?></td>
                                    <td>
                                        <span class="badge <?= $product['status'] === 'active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                                            <?= e(ucfirst($product['status'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="products.php?edit=<?= e((string) $product['id']) ?>" class="btn btn-sm btn-info-light">Edit</a>
                                            <a href="products.php?delete=<?= e((string) $product['id']) ?>" class="btn btn-sm btn-danger-light" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
