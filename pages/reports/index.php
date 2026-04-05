<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_login();
$pageTitle = 'Reports';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row g-4">
    <div class="col-xl-6"><div class="card custom-card content-card"><div class="card-body"><h4 class="mb-2">Sales Report</h4><p class="text-muted mb-3">Dummy report page for the menu structure.</p><ul class="list-group"><li class="list-group-item d-flex justify-content-between"><span>Today Sales</span><strong>$1,240</strong></li><li class="list-group-item d-flex justify-content-between"><span>This Week</span><strong>$8,450</strong></li><li class="list-group-item d-flex justify-content-between"><span>This Month</span><strong>$21,300</strong></li></ul></div></div></div>
    <div class="col-xl-6"><div class="card custom-card content-card"><div class="card-body"><h4 class="mb-2">Inventory Summary</h4><p class="text-muted mb-3">Simple placeholder content for future charts and exports.</p><div class="alert alert-primary mb-0">You can replace this page later with real report widgets, charts, and filters.</div></div></div></div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
