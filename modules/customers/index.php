<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

require_login();

$pdo = db();

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $delete = $pdo->prepare('DELETE FROM customers WHERE id = :id');
    $delete->execute(['id' => $id]);
    set_flash('success', 'Customer deleted successfully.');
    redirect('customers.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'create';
    $id = (int) ($_POST['id'] ?? 0);

    $data = [
        'full_name' => trim($_POST['full_name'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'phone' => trim($_POST['phone'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'status' => $_POST['status'] ?? 'active',
    ];

    if ($data['full_name'] === '' || $data['email'] === '') {
        set_flash('danger', 'Customer name and email are required.');
        redirect($action === 'update' ? 'customers.php?edit=' . $id : 'customers.php');
    }

    if ($action === 'update' && $id > 0) {
        $sql = 'UPDATE customers SET full_name = :full_name, email = :email, phone = :phone, city = :city, status = :status, updated_at = NOW() WHERE id = :id';
        $statement = $pdo->prepare($sql);
        $statement->execute($data + ['id' => $id]);
        set_flash('success', 'Customer updated successfully.');
        redirect('customers.php');
    }

    $sql = 'INSERT INTO customers (full_name, email, phone, city, status, created_at, updated_at) VALUES (:full_name, :email, :phone, :city, :status, NOW(), NOW())';
    $statement = $pdo->prepare($sql);
    $statement->execute($data);
    set_flash('success', 'Customer created successfully.');
    redirect('customers.php');
}

$editCustomer = null;
if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    $query = $pdo->prepare('SELECT * FROM customers WHERE id = :id LIMIT 1');
    $query->execute(['id' => $editId]);
    $editCustomer = $query->fetch();
}

$customers = $pdo->query('SELECT * FROM customers ORDER BY id DESC')->fetchAll();

$pageTitle = 'Customers CRUD';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row g-4">
    <div class="col-xl-4">
        <div class="card custom-card content-card">
            <div class="card-body">
                <div class="section-title"><div><h4 class="mb-1"><?= $editCustomer ? 'Edit Customer' : 'Add Customer' ?></h4><p class="text-muted mb-0">Manage customer information from one form.</p></div></div>
                <form method="post">
                    <input type="hidden" name="action" value="<?= $editCustomer ? 'update' : 'create' ?>">
                    <input type="hidden" name="id" value="<?= e((string) ($editCustomer['id'] ?? 0)) ?>">
                    <div class="mb-3"><label class="form-label" for="full_name">Full Name</label><input type="text" class="form-control" id="full_name" name="full_name" value="<?= e($editCustomer['full_name'] ?? '') ?>" required></div>
                    <div class="mb-3"><label class="form-label" for="email">Email</label><input type="email" class="form-control" id="email" name="email" value="<?= e($editCustomer['email'] ?? '') ?>" required></div>
                    <div class="mb-3"><label class="form-label" for="phone">Phone</label><input type="text" class="form-control" id="phone" name="phone" value="<?= e($editCustomer['phone'] ?? '') ?>"></div>
                    <div class="mb-3"><label class="form-label" for="city">City</label><input type="text" class="form-control" id="city" name="city" value="<?= e($editCustomer['city'] ?? '') ?>"></div>
                    <div class="mb-4"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="active" <?= ($editCustomer['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option><option value="inactive" <?= ($editCustomer['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
                    <div class="d-flex gap-2"><button type="submit" class="btn btn-primary flex-fill"><?= $editCustomer ? 'Update Customer' : 'Save Customer' ?></button><?php if ($editCustomer): ?><a href="customers.php" class="btn btn-light">Cancel</a><?php endif; ?></div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="card custom-card content-card">
            <div class="card-body">
                <div class="section-title"><div><h4 class="mb-1">Customers List</h4><p class="text-muted mb-0">Second CRUD module for demo structure.</p></div></div>
                <div class="table-responsive"><table class="table text-nowrap align-middle"><thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>City</th><th>Status</th><th>Action</th></tr></thead><tbody><?php if (!$customers): ?><tr><td colspan="7" class="text-center text-muted py-4">No customers found.</td></tr><?php endif; ?><?php foreach ($customers as $customer): ?><tr><td><?= e((string) $customer['id']) ?></td><td><?= e($customer['full_name']) ?></td><td><?= e($customer['email']) ?></td><td><?= e($customer['phone']) ?></td><td><?= e($customer['city']) ?></td><td><span class="badge <?= $customer['status'] === 'active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>"><?= e(ucfirst($customer['status'])) ?></span></td><td><div class="d-flex gap-2"><a href="customers.php?edit=<?= e((string) $customer['id']) ?>" class="btn btn-sm btn-info-light">Edit</a><a href="customers.php?delete=<?= e((string) $customer['id']) ?>" class="btn btn-sm btn-danger-light" onclick="return confirm('Delete this customer?');">Delete</a></div></td></tr><?php endforeach; ?></tbody></table></div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
