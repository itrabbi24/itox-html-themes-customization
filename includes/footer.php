            </div>
        </div>

        <footer class="footer mt-auto py-3 bg-white text-center">
            <div class="container">
                <span class="text-muted">
                    Copyright &copy; <span id="year"><?= date('Y') ?></span>
                    <a href="dashboard.php" class="text-dark fw-semibold"><?= e(APP_NAME) ?></a>.
                    Customized by
                    <a href="https://github.com/itrabbi24" target="_blank" rel="noopener noreferrer"><span class="fw-semibold text-primary text-decoration-underline">ARG RABBI</span></a>.
                </span>
            </div>
        </footer>
    </div>

    <div class="scrollToTop">
        <span class="arrow"><i class="ri-arrow-up-s-fill fs-20"></i></span>
    </div>
    <div id="responsive-overlay"></div>

    <script src="<?= e(ASSET_PATH) ?>/libs/@popperjs/core/umd/popper.min.js"></script>
    <script src="<?= e(ASSET_PATH) ?>/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(ASSET_PATH) ?>/libs/simplebar/simplebar.min.js"></script>
    <script src="<?= e(ASSET_PATH) ?>/libs/node-waves/waves.min.js"></script>
    <script src="<?= e(ASSET_PATH) ?>/js/defaultmenu.js"></script>
    <script src="<?= e(ASSET_PATH) ?>/js/custom.js"></script>
    <script src="assets/switcher.js"></script>
    <?php foreach ($pageScripts as $script): ?>
        <script src="<?= e($script) ?>"></script>
    <?php endforeach; ?>
</body>
</html>
