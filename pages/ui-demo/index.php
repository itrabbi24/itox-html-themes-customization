<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_login();

$pageTitle = 'UI Demo Pack';
$pageStyles = [
    ASSET_PATH . '/libs/sweetalert2/sweetalert2.min.css',
    ASSET_PATH . '/libs/toastify-js/src/toastify.css',
];
$pageScripts = [
    ASSET_PATH . '/libs/sweetalert2/sweetalert2.min.js',
    ASSET_PATH . '/libs/toastify-js/src/toastify.js',
    'assets/ui-demo.js',
];
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row g-4">
    <div class="col-xl-4">
        <div class="card custom-card content-card h-100">
            <div class="card-body">
                <span class="badge bg-primary-transparent text-primary mb-3">Reusable Demos</span>
                <h4 class="mb-2">UI Demo Pack</h4>
                <p class="text-muted mb-0">This page includes commonly used components from the theme ecosystem: toast notifications, SweetAlert popups, Bootstrap modals and practical input examples.</p>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="card custom-card content-card h-100">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="demo-action-box">
                            <h6 class="mb-3">Toastify / Toastr Style Demo</h6>
                            <button type="button" class="btn btn-primary w-100" id="show-toast-demo">Show Toast Message</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="demo-action-box">
                            <h6 class="mb-3">SweetAlert Demo</h6>
                            <button type="button" class="btn btn-outline-primary w-100" id="show-swal-demo">Open SweetAlert</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="demo-action-box">
                            <h6 class="mb-3">Bootstrap Modal Demo</h6>
                            <button type="button" class="btn btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#demoModal">Open Modal</button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="demo-action-box">
                            <h6 class="mb-3">Confirmation Alert</h6>
                            <button type="button" class="btn btn-outline-danger w-100" id="show-confirm-demo">Delete Confirm Popup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12">
        <div class="card custom-card content-card">
            <div class="card-body">
                <div class="section-title">
                    <div>
                        <h4 class="mb-1">Input Field Demo Set</h4>
                        <p class="text-muted mb-0">These are the most common input styles used while building admin forms quickly.</p>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Text Input</label><input type="text" class="form-control" placeholder="Project title"></div>
                    <div class="col-md-6"><label class="form-label">Email Input</label><input type="email" class="form-control" placeholder="name@example.com"></div>
                    <div class="col-md-6"><label class="form-label">Password Input</label><input type="password" class="form-control" placeholder="Enter secure password"></div>
                    <div class="col-md-6"><label class="form-label">Number Input</label><input type="number" class="form-control" placeholder="100"></div>
                    <div class="col-md-6"><label class="form-label">Select Box</label><select class="form-select"><option>Active</option><option>Inactive</option><option>Pending</option></select></div>
                    <div class="col-md-6"><label class="form-label">Date Input</label><input type="date" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">File Upload</label><input type="file" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">Textarea</label><textarea class="form-control" rows="1" placeholder="Write a short note"></textarea></div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="demoSwitch" checked>
                            <label class="form-check-label" for="demoSwitch">Enable publish-ready project mode</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="demoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header">
                <h5 class="modal-title">Theme Modal Demo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">This modal demo is useful for quick forms, confirmations, or preview dialogs inside the ITox dashboard.</p>
                <div class="mb-3">
                    <label class="form-label">Demo Input</label>
                    <input type="text" class="form-control" placeholder="Type anything here">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="modal-save-demo">Save Changes</button>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
