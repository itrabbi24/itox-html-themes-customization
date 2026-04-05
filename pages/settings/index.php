<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_login();
$pageTitle = 'Settings';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row g-4">
    <div class="col-xl-8"><div class="card custom-card content-card"><div class="card-body"><h4 class="mb-3">Application Settings</h4><div class="row g-3"><div class="col-md-6"><label class="form-label">Site Title</label><input class="form-control" value="ITox"></div><div class="col-md-6"><label class="form-label">Admin Email</label><input class="form-control" value="admin@example.com"></div><div class="col-md-6"><label class="form-label">Timezone</label><input class="form-control" value="Asia/Dhaka"></div><div class="col-md-6"><label class="form-label">Theme Mode</label><select class="form-select"><option selected>Light</option><option>Dark</option></select></div><div class="col-12"><button class="btn btn-primary">Save Settings</button></div></div></div></div></div>
    <div class="col-xl-4"><div class="card custom-card content-card"><div class="card-body"><h4 class="mb-2">Dummy Notes</h4><p class="text-muted mb-0">This page is a placeholder for full profile settings, notification settings, and system preferences.</p></div></div></div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>

