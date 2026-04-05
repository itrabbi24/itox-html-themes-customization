<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

require_login();

$pdo = db();

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $delete = $pdo->prepare('DELETE FROM categories WHERE id = :id');
    $delete->execute(['id' => $id]);
    set_flash('success', 'Category deleted successfully.');
    redirect('categories.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'create';
    $id = (int) ($_POST['id'] ?? 0);
    $data = [
        'name' => trim($_POST['name'] ?? ''),
        'slug' => trim($_POST['slug'] ?? ''),
        'status' => $_POST['status'] ?? 'active',
    ];

    if ($data['name'] === '' || $data['slug'] === '') {
        set_flash('danger', 'Category name and slug are required.');
        redirect($action === 'update' ? 'categories.php?edit=' . $id : 'categories.php');
    }

    if ($action === 'update' && $id > 0) {
        $statement = $pdo->prepare('UPDATE categories SET name = :name, slug = :slug, status = :status, updated_at = NOW() WHERE id = :id');
        $statement->execute($data + ['id' => $id]);
        set_flash('success', 'Category updated successfully.');
        redirect('categories.php');
    }

    $statement = $pdo->prepare('INSERT INTO categories (name, slug, status, created_at, updated_at) VALUES (:name, :slug, :status, NOW(), NOW())');
    $statement->execute($data);
    set_flash('success', 'Category created successfully.');
    redirect('categories.php');
}

$editCategory = null;
if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $query = $pdo->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
    $query->execute(['id' => $editId]);
    $editCategory = $query->fetch();
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY id DESC')->fetchAll();

$pageTitle = 'Categories CRUD';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row g-4">
    <div class="col-xl-4">
        <div class="card custom-card content-card"><div class="card-body"><div class="section-title"><div><h4 class="mb-1"><?= $editCategory ? 'Edit Category' : 'Add Category' ?></h4><p class="text-muted mb-0">Third CRUD module for the admin theme.</p></div></div><form method="post"><input type="hidden" name="action" value="<?= $editCategory ? 'update' : 'create' ?>"><input type="hidden" name="id" value="<?= e((string) ($editCategory['id'] ?? 0)) ?>"><div class="mb-3"><label class="form-label" for="name">Category Name</label><input type="text" class="form-control" id="name" name="name" value="<?= e($editCategory['name'] ?? '') ?>" required></div><div class="mb-3"><label class="form-label" for="slug">Slug</label><input type="text" class="form-control" id="slug" name="slug" value="<?= e($editCategory['slug'] ?? '') ?>" required></div><div class="mb-4"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="active" <?= ($editCategory['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= ($editCategory['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div><div class="d-flex gap-2"><button type="submit" class="btn btn-primary flex-fill"><?= $editCategory ? 'Update Category' : 'Save Category' ?></button><?php if ($editCategory): ?><a href="categories.php" class="btn btn-light">Cancel</a><?php endif; ?></div></form></div></div>
    </div>
    <div class="col-xl-8">
        <div class="card custom-card content-card"><div class="card-body"><div class="section-title"><div><h4 class="mb-1">Categories List</h4><p class="text-muted mb-0">Use this for product organization and menu demo.</p></div></div><div class="table-responsive"><table class="table text-nowrap align-middle"><thead><tr><th>#</th><th>Name</th><th>Slug</th><th>Status</th><th>Action</th></tr></thead><tbody><?php if (!$categories): ?><tr><td colspan="5" class="text-center text-muted py-4">No categories found.</td></tr><?php endif; ?><?php foreach ($categories as $category): ?><tr><td><?= e((string) $category['id']) ?></td><td><?= e($category['name']) ?></td><td><?= e($category['slug']) ?></td><td><span class="badge <?= $category['status'] === 'active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>"><?= e(ucfirst($category['status'])) ?></span></td><td><div class="d-flex gap-2"><a href="categories.php?edit=<?= e((string) $category['id']) ?>" class="btn btn-sm btn-info-light">Edit</a><a href="categories.php?delete=<?= e((string) $category['id']) ?>" class="btn btn-sm btn-danger-light" onclick="return confirm('Delete this category?');">Delete</a></div></td></tr><?php endforeach; ?></tbody></table></div></div></div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
