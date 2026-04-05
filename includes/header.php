<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$user = current_user();
$flash = get_flash();
$pageStyles = $pageStyles ?? [];
$pageScripts = $pageScripts ?? [];
$managementPages = ['products.php', 'customers.php', 'categories.php'];
$reportsPages = ['reports.php', 'invoice.php'];
$settingsPages = ['settings.php', 'setup.php'];
$componentPages = ['ui-demo.php'];
$managementOpen = page_in($managementPages);
$reportsOpen = page_in($reportsPages);
$settingsOpen = page_in($settingsPages);
$componentsOpen = page_in($componentPages);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-theme-mode="light" data-header-styles="light" data-menu-styles="dark" data-vertical-style="overlay" data-width="fullwidth" loader="disable">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(APP_NAME) ?></title>
    <link rel="icon" href="<?= e(ASSET_PATH) ?>/images/brand-logos/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/libs/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/css/styles.css">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/css/icons.css">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/libs/node-waves/waves.min.css">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/libs/simplebar/simplebar.min.css">
    <link rel="stylesheet" href="<?= e(ASSET_PATH) ?>/libs/@tarekraafat/autocomplete.js/css/autoComplete.css">
    <link rel="stylesheet" href="assets/custom.css">
    <?php foreach ($pageStyles as $style): ?>
        <link rel="stylesheet" href="<?= e($style) ?>">
    <?php endforeach; ?>
    <script src="<?= e(ASSET_PATH) ?>/js/main.js"></script>
</head>
<body>
    <div id="loader" class="d-none"><img src="<?= e(ASSET_PATH) ?>/images/media/loader.svg" alt="Loading"></div>
    <div class="page">
        <header class="app-header">
            <div class="main-header-container container-fluid">
                <div class="header-content-left">
                    <div class="header-element"><div class="horizontal-logo"><a href="dashboard.php" class="header-logo"><img src="<?= e(app_logo_url()) ?>" alt="logo" class="desktop-logo custom-brand-logo"><img src="<?= e(app_logo_toggle_url()) ?>" alt="logo" class="toggle-logo custom-brand-logo"><img src="<?= e(app_logo_white_url()) ?>" alt="logo" class="desktop-white custom-brand-logo"><img src="<?= e(app_logo_toggle_url()) ?>" alt="logo" class="toggle-white custom-brand-logo"></a></div></div>
                    <div class="header-element mx-lg-0 mx-2"><a aria-label="Toggle Sidebar" class="sidemenu-toggle header-link animated-arrow hor-toggle horizontal-navtoggle" href="javascript:void(0);"><span></span></a></div>
                    <div class="header-element header-search d-lg-block d-none my-auto auto-complete-search"><div class="autoComplete_wrapper"><input type="text" class="header-search-bar form-control rounded-pill" placeholder="Search for Results..." autocomplete="off"></div><a href="javascript:void(0);" class="header-search-icon border-0"><i class="ri-search-line"></i></a></div>
                </div>
                <div class="header-content-right">
                    <div class="header-element d-lg-none d-flex"><a href="javascript:void(0);" class="header-link"><i class="ri-search-line header-link-icon"></i></a></div>
                    <div class="header-element country-selector dropdown"><a href="javascript:void(0);" class="header-link dropdown-toggle" data-bs-toggle="dropdown"><span class="avatar avatar-xs avatar-rounded"><img src="<?= e(ASSET_PATH) ?>/images/flags/us_flag.jpg" alt="flag"></span></a><ul class="main-header-dropdown dropdown-menu dropdown-menu-end"><li><a class="dropdown-item d-flex align-items-center" href="javascript:void(0);"><span class="avatar avatar-xs avatar-rounded lh-1 me-2"><img src="<?= e(ASSET_PATH) ?>/images/flags/us_flag.jpg" alt=""></span>English</a></li><li><a class="dropdown-item d-flex align-items-center" href="javascript:void(0);"><span class="avatar avatar-xs avatar-rounded lh-1 me-2"><img src="<?= e(ASSET_PATH) ?>/images/flags/spain_flag.jpg" alt=""></span>Spanish</a></li></ul></div>
                    <div class="header-element"><a href="javascript:void(0);" class="header-link" data-bs-toggle="offcanvas" data-bs-target="#theme-switcher-panel"><i class="ri-settings-4-line header-link-icon"></i></a></div>
                    <div class="header-element"><a href="products.php" class="header-link"><i class="ri-shopping-bag-3-line header-link-icon"></i><span class="badge bg-primary rounded-pill header-icon-badge">CRUD</span></a></div>
                    <div class="header-element header-profile"><a href="javascript:void(0);" class="header-link dropdown-toggle" data-bs-toggle="dropdown"><div class="d-flex align-items-center profile-trigger"><div class="me-sm-2 me-0"><img src="<?= e(ASSET_PATH) ?>/images/faces/9.jpg" alt="img" width="32" height="32" class="rounded-circle"></div><div class="d-sm-block d-none profile-meta"><p class="fw-semibold mb-0 lh-1"><?= e($user['full_name'] ?? APP_ADMIN_NAME) ?></p><span class="op-7 fw-normal d-block fs-11"><?= e($user['role'] ?? 'admin') ?></span></div></div></a><ul class="main-header-dropdown dropdown-menu pt-0 overflow-hidden dropdown-menu-end"><li><div class="p-3 text-center bg-primary-transparent"><p class="mb-1 fw-semibold"><?= e($user['full_name'] ?? APP_ADMIN_NAME) ?></p><p class="mb-0 fs-12 text-muted"><?= e($user['email'] ?? APP_ADMIN_EMAIL) ?></p></div></li><li><a class="dropdown-item d-flex" href="dashboard.php"><i class="ti ti-layout-dashboard me-2 fs-18"></i>Dashboard</a></li><li><a class="dropdown-item d-flex" href="setup.php"><i class="ti ti-settings me-2 fs-18"></i>Setup Wizard</a></li><li><a class="dropdown-item d-flex" href="logout.php"><i class="ti ti-logout me-2 fs-18"></i>Log Out</a></li></ul></div>
                </div>
            </div>
        </header>

        <aside class="app-sidebar sticky" id="sidebar">
            <div class="main-sidebar-header"><a href="dashboard.php" class="header-logo"><img src="<?= e(app_logo_url()) ?>" alt="logo" class="desktop-logo custom-brand-logo"><img src="<?= e(app_logo_toggle_url()) ?>" alt="logo" class="toggle-logo custom-brand-logo"><img src="<?= e(app_logo_white_url()) ?>" alt="logo" class="desktop-white custom-brand-logo"><img src="<?= e(app_logo_toggle_url()) ?>" alt="logo" class="toggle-white custom-brand-logo"></a></div>
            <div class="main-sidebar" id="sidebar-scroll">
                <nav class="main-menu-container nav nav-pills flex-column sub-open">
                    <ul class="main-menu">
                        <li class="slide__category"><span class="category-name">Main</span></li>
                        <li class="slide"><a href="dashboard.php" class="side-menu__item <?= page_is('dashboard.php') ? 'active' : '' ?>"><i class="ti ti-home side-menu__icon"></i><span class="side-menu__label">Dashboard</span></a></li>
                        <li class="slide has-sub <?= $managementOpen ? 'open' : '' ?>"><a href="javascript:void(0);" class="side-menu__item <?= $managementOpen ? 'active' : '' ?>"><i class="ti ti-layout-grid side-menu__icon"></i><span class="side-menu__label">Management</span><i class="ri-arrow-right-s-line side-menu__angle"></i></a><ul class="slide-menu child1 <?= $managementOpen ? 'mm-show' : '' ?>"><li class="slide side-menu__label1"><a href="javascript:void(0)">Management</a></li><li class="slide"><a href="products.php" class="side-menu__item <?= page_is('products.php') ? 'active' : '' ?>">Products CRUD</a></li><li class="slide"><a href="customers.php" class="side-menu__item <?= page_is('customers.php') ? 'active' : '' ?>">Customers CRUD</a></li><li class="slide"><a href="categories.php" class="side-menu__item <?= page_is('categories.php') ? 'active' : '' ?>">Categories CRUD</a></li></ul></li>
                        <li class="slide has-sub <?= $reportsOpen ? 'open' : '' ?>"><a href="javascript:void(0);" class="side-menu__item <?= $reportsOpen ? 'active' : '' ?>"><i class="ti ti-chart-bar side-menu__icon"></i><span class="side-menu__label">Reports</span><i class="ri-arrow-right-s-line side-menu__angle"></i></a><ul class="slide-menu child1 <?= $reportsOpen ? 'mm-show' : '' ?>"><li class="slide side-menu__label1"><a href="javascript:void(0)">Reports</a></li><li class="slide"><a href="reports.php" class="side-menu__item <?= page_is('reports.php') ? 'active' : '' ?>">Sales & Inventory</a></li><li class="slide"><a href="invoice.php" class="side-menu__item <?= page_is('invoice.php') ? 'active' : '' ?>">Invoice & PDF Demo</a></li></ul></li>
                        <li class="slide has-sub <?= $componentsOpen ? 'open' : '' ?>"><a href="javascript:void(0);" class="side-menu__item <?= $componentsOpen ? 'active' : '' ?>"><i class="ti ti-components side-menu__icon"></i><span class="side-menu__label">Components</span><i class="ri-arrow-right-s-line side-menu__angle"></i></a><ul class="slide-menu child1 <?= $componentsOpen ? 'mm-show' : '' ?>"><li class="slide side-menu__label1"><a href="javascript:void(0)">Components</a></li><li class="slide"><a href="ui-demo.php" class="side-menu__item <?= page_is('ui-demo.php') ? 'active' : '' ?>">UI Demo Pack</a></li></ul></li>
                        <li class="slide has-sub <?= $settingsOpen ? 'open' : '' ?>"><a href="javascript:void(0);" class="side-menu__item <?= $settingsOpen ? 'active' : '' ?>"><i class="ti ti-settings side-menu__icon"></i><span class="side-menu__label">Settings</span><i class="ri-arrow-right-s-line side-menu__angle"></i></a><ul class="slide-menu child1 <?= $settingsOpen ? 'mm-show' : '' ?>"><li class="slide side-menu__label1"><a href="javascript:void(0)">Settings</a></li><li class="slide"><a href="settings.php" class="side-menu__item <?= page_is('settings.php') ? 'active' : '' ?>">App Settings</a></li><li class="slide"><a href="setup.php" class="side-menu__item <?= page_is('setup.php') ? 'active' : '' ?>">Setup Wizard</a></li></ul></li>
                        <li class="slide__category"><span class="category-name">System</span></li>
                        <li class="slide"><a href="logout.php" class="side-menu__item <?= page_is('logout.php') ? 'active' : '' ?>"><i class="ti ti-logout side-menu__icon"></i><span class="side-menu__label">Logout</span></a></li>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="offcanvas offcanvas-end border-0" tabindex="-1" id="theme-switcher-panel">
            <div class="offcanvas-header border-bottom"><div><h5 class="offcanvas-title mb-0">Theme Switcher</h5><small class="text-muted">Quickly change the layout style.</small></div><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button></div>
            <div class="offcanvas-body switcher-panel-body">
                <div class="switcher-block"><h6 class="switcher-title">Theme Mode</h6><div class="d-grid gap-2"><button type="button" class="btn btn-light switcher-action" data-switch-target="theme" data-switch-value="light">Light</button><button type="button" class="btn btn-dark switcher-action" data-switch-target="theme" data-switch-value="dark">Dark</button></div></div>
                <div class="switcher-block"><h6 class="switcher-title">Header Style</h6><div class="d-grid gap-2"><button type="button" class="btn btn-outline-secondary switcher-action" data-switch-target="header" data-switch-value="light">Light Header</button><button type="button" class="btn btn-outline-secondary switcher-action" data-switch-target="header" data-switch-value="dark">Dark Header</button><button type="button" class="btn btn-outline-secondary switcher-action" data-switch-target="header" data-switch-value="color">Primary Header</button></div></div>
                <div class="switcher-block"><h6 class="switcher-title">Menu Style</h6><div class="d-grid gap-2"><button type="button" class="btn btn-outline-secondary switcher-action" data-switch-target="menu" data-switch-value="dark">Dark Menu</button><button type="button" class="btn btn-outline-secondary switcher-action" data-switch-target="menu" data-switch-value="light">Light Menu</button><button type="button" class="btn btn-outline-secondary switcher-action" data-switch-target="menu" data-switch-value="gradient">Gradient Menu</button></div></div>
                <div class="switcher-block"><h6 class="switcher-title">Layout Width</h6><div class="d-grid gap-2"><button type="button" class="btn btn-outline-secondary switcher-action" data-switch-target="width" data-switch-value="fullwidth">Full Width</button><button type="button" class="btn btn-outline-secondary switcher-action" data-switch-target="width" data-switch-value="boxed">Boxed</button></div></div>
                <div class="switcher-block"><h6 class="switcher-title">Reset</h6><button type="button" class="btn btn-primary w-100" id="switcher-reset">Reset Theme</button></div>
            </div>
        </div>

        <div class="main-content app-content">
            <div class="container-fluid">
                <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
                    <div><p class="fw-semibold fs-18 mb-0"><?= e($pageTitle) ?></p><span class="text-muted"><?= e(APP_TAGLINE) ?></span></div>
                    <div class="d-flex align-items-center gap-2 flex-wrap"><a href="products.php" class="btn btn-primary btn-wave"><i class="ri-add-line me-1 align-middle"></i>Open CRUD</a></div>
                </div>
                <?php if ($flash): ?>
                    <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                        <?= e($flash['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
