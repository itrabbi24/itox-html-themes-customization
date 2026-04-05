<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';

require_login();

$totalProducts = (int) db()->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalCustomers = (int) db()->query('SELECT COUNT(*) FROM customers')->fetchColumn();
$totalCategories = (int) db()->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$activeProducts = (int) db()->query("SELECT COUNT(*) FROM products WHERE status = 'active'")->fetchColumn();
$inactiveProducts = (int) db()->query("SELECT COUNT(*) FROM products WHERE status = 'inactive'")->fetchColumn();
$stockValue = (float) db()->query('SELECT COALESCE(SUM(price * stock), 0) FROM products')->fetchColumn();

$recentProducts = db()->query('SELECT name, sku, price, stock, status, created_at FROM products ORDER BY id DESC LIMIT 5')->fetchAll();

$pageTitle = 'Dashboard';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row g-4">
    <div class="col-md-6 col-xl-3">
        <div class="card custom-card metric-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted mb-1">Total Products</p>
                        <h3 class="mb-0"><?= $totalProducts ?></h3>
                    </div>
                    <span class="metric-icon"><i class="ri-stack-line"></i></span>
                </div>
                <p class="mb-0 text-muted">All items inside the CRUD table.</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card custom-card metric-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted mb-1">Active Products</p>
                        <h3 class="mb-0"><?= $activeProducts ?></h3>
                    </div>
                    <span class="metric-icon"><i class="ri-checkbox-circle-line"></i></span>
                </div>
                <p class="mb-0 text-muted">Products currently visible in the system.</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card custom-card metric-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted mb-1">Inactive Products</p>
                        <h3 class="mb-0"><?= $inactiveProducts ?></h3>
                    </div>
                    <span class="metric-icon"><i class="ri-close-circle-line"></i></span>
                </div>
                <p class="mb-0 text-muted">Items kept in draft or hidden state.</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="card custom-card metric-card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted mb-1">Inventory Value</p>
                        <h3 class="mb-0"><?= e(format_money($stockValue)) ?></h3>
                    </div>
                    <span class="metric-icon"><i class="ri-money-dollar-circle-line"></i></span>
                </div>
                <p class="mb-0 text-muted">Price multiplied by available stock.</p>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-6">
        <div class="card custom-card content-card h-100">
            <div class="card-body">
                <div class="section-title mb-3">
                    <div>
                        <h4 class="mb-1">Structure Summary</h4>
                        <p class="text-muted mb-0">Quick snapshot of the organized raw PHP modules.</p>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="border rounded-3 p-3 h-100">
                            <span class="badge bg-primary-transparent text-primary mb-2">CRUD</span>
                            <h5 class="mb-1"><?= $totalCustomers ?></h5>
                            <p class="mb-0 text-muted">Customers module records.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="border rounded-3 p-3 h-100">
                            <span class="badge bg-primary-transparent text-primary mb-2">CRUD</span>
                            <h5 class="mb-1"><?= $totalCategories ?></h5>
                            <p class="mb-0 text-muted">Categories module records.</p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="alert alert-primary mb-0">
                            Management menu now includes three working CRUD pages, plus separate reports and settings placeholders.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-6">
        <div class="card custom-card content-card h-100">
            <div class="card-body">
                <div class="section-title mb-3">
                    <div>
                        <h4 class="mb-1">Quick Links</h4>
                        <p class="text-muted mb-0">Use these shortcuts to test the menu and module flow.</p>
                    </div>
                </div>
                <div class="d-grid gap-3">
                    <a href="products.php" class="btn btn-outline-primary text-start"><i class="ri-box-3-line me-2"></i>Open Products CRUD</a>
                    <a href="customers.php" class="btn btn-outline-primary text-start"><i class="ri-group-line me-2"></i>Open Customers CRUD</a>
                    <a href="categories.php" class="btn btn-outline-primary text-start"><i class="ri-price-tag-3-line me-2"></i>Open Categories CRUD</a>
                    <a href="reports.php" class="btn btn-outline-secondary text-start"><i class="ri-bar-chart-box-line me-2"></i>Open Reports Page</a>
                    <a href="settings.php" class="btn btn-outline-secondary text-start"><i class="ri-settings-3-line me-2"></i>Open Settings Page</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card custom-card content-card">
            <div class="card-body">
                <div class="section-title">
                    <div>
                        <h4 class="mb-1">Recent Products</h4>
                        <p class="text-muted mb-0">Latest entries coming from the sample CRUD module.</p>
                    </div>
                    <a href="products.php" class="btn btn-primary">
                        <i class="ri-arrow-right-up-line me-1"></i>
                        Open CRUD Menu
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table text-nowrap align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Created</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$recentProducts): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No products found. Add one from the CRUD menu.</td>
                                </tr>
                            <?php endif; ?>

                            <?php foreach ($recentProducts as $product): ?>
                                <tr>
                                    <td><?= e($product['name']) ?></td>
                                    <td><?= e($product['sku']) ?></td>
                                    <td><?= e(format_money((float) $product['price'])) ?></td>
                                    <td><?= e((string) $product['stock']) ?></td>
                                    <td>
                                        <span class="badge <?= $product['status'] === 'active' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                                            <?= e(ucfirst($product['status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= e(date('d M Y', strtotime($product['created_at']))) ?></td>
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
