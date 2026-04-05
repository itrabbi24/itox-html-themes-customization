<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../config/database.php';
require_login();

$isPrintMode = isset($_GET['print']);
$invoiceNumber = 'INV-' . date('Ymd') . '-001';
$invoiceDate = date('d M Y');
$client = [
    'name' => 'Rahim Uddin',
    'company' => 'Rahim Digital Studio',
    'email' => 'rahim@example.com',
    'address' => 'House 12, Road 7, Dhanmondi, Dhaka',
];
$items = [
    ['title' => 'ITox Theme Customization', 'qty' => 1, 'price' => 180.00],
    ['title' => 'Raw PHP CRUD Integration', 'qty' => 1, 'price' => 120.00],
    ['title' => 'Setup Wizard Configuration', 'qty' => 1, 'price' => 60.00],
];
$subtotal = 0.0;
foreach ($items as $item) {
    $subtotal += $item['qty'] * $item['price'];
}
$vat = $subtotal * 0.05;
$total = $subtotal + $vat;

ob_start();
?>
<div class="invoice-sheet <?= $isPrintMode ? 'invoice-sheet-standalone' : '' ?>">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <img src="<?= e(app_logo_url()) ?>" alt="ITox" class="invoice-brand-logo mb-3">
            <h2 class="mb-1">ITox Invoice</h2>
            <p class="text-muted mb-0">Raw PHP admin dashboard customized for client delivery.</p>
        </div>
        <div class="text-md-end">
            <span class="badge bg-success-transparent text-success mb-2">Paid</span>
            <h5 class="mb-1"><?= e($invoiceNumber) ?></h5>
            <p class="text-muted mb-0">Date: <?= e($invoiceDate) ?></p>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="invoice-meta-box">
                <p class="invoice-meta-label">Billed To</p>
                <h6 class="mb-1"><?= e($client['name']) ?></h6>
                <p class="mb-1 text-muted"><?= e($client['company']) ?></p>
                <p class="mb-1 text-muted"><?= e($client['email']) ?></p>
                <p class="mb-0 text-muted"><?= e($client['address']) ?></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="invoice-meta-box">
                <p class="invoice-meta-label">From</p>
                <h6 class="mb-1"><?= e(APP_NAME) ?></h6>
                <p class="mb-1 text-muted">Customized by ARG RABBI</p>
                <p class="mb-1 text-muted">GitHub: itrabbi24</p>
                <p class="mb-0 text-muted">Support for theme customization, setup wizard and raw PHP integration</p>
            </div>
        </div>
    </div>
    <div class="table-responsive mb-4">
        <table class="table table-bordered invoice-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Service</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Unit Price</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['title']) ?></td>
                        <td class="text-center"><?= e((string) $item['qty']) ?></td>
                        <td class="text-end"><?= e(format_money((float) $item['price'])) ?></td>
                        <td class="text-end"><?= e(format_money((float) ($item['qty'] * $item['price']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="row justify-content-end">
        <div class="col-md-6 col-lg-5">
            <table class="table invoice-total-table mb-4">
                <tr><td>Subtotal</td><td class="text-end"><?= e(format_money($subtotal)) ?></td></tr>
                <tr><td>VAT (5%)</td><td class="text-end"><?= e(format_money($vat)) ?></td></tr>
                <tr class="invoice-grand-total"><td>Total</td><td class="text-end"><?= e(format_money($total)) ?></td></tr>
            </table>
        </div>
    </div>
    <div class="invoice-note-box">
        <h6 class="mb-2">Notes</h6>
        <p class="mb-0 text-muted">This demo invoice is designed for browser printing and Save as PDF export. You can turn this into a dynamic billing page later by pulling real order or client data from the database.</p>
    </div>
</div>
<?php
$invoiceMarkup = ob_get_clean();

if ($isPrintMode):
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($invoiceNumber) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/libs/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/custom.css">
</head>
<body class="invoice-print-body">
    <div class="invoice-print-wrapper">
        <div class="invoice-print-toolbar no-print">
            <button type="button" class="btn btn-primary" onclick="window.print()"><i class="ri-printer-line me-1"></i>Print / Save as PDF</button>
            <a href="invoice.php" class="btn btn-light">Back to Invoice Page</a>
        </div>
        <?= $invoiceMarkup ?>
    </div>
    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 300);
        });
    </script>
</body>
</html>
<?php
return;
endif;

$pageTitle = 'Invoice & PDF Demo';
require_once __DIR__ . '/../../includes/header.php';
?>
<div class="row g-4">
    <div class="col-xl-4">
        <div class="card custom-card content-card sticky-xl-top" style="top: 92px;">
            <div class="card-body">
                <span class="badge bg-primary-transparent text-primary mb-3">Professional Invoice</span>
                <h4 class="mb-2">Print and PDF Demo</h4>
                <p class="text-muted mb-4">Use this page to preview a clean invoice layout. The PDF button opens a standalone export mode and launches the print dialog automatically.</p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-primary" onclick="window.print()"><i class="ri-printer-line me-1"></i>Print Current Page</button>
                    <button type="button" class="btn btn-outline-primary" onclick="window.open('invoice.php?print=1','_blank')"><i class="ri-file-pdf-line me-1"></i>Download PDF Mode</button>
                </div>
                <div class="alert alert-light mt-4 mb-0 border">
                    <strong>How it works:</strong> Click <em>Download PDF Mode</em>, then choose <em>Save as PDF</em> in the browser print dialog.
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-8">
        <div class="card custom-card invoice-demo-card">
            <div class="card-body p-4 p-md-5">
                <?= $invoiceMarkup ?>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
