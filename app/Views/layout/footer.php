    <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">CodeIgniter <?= esc(\CodeIgniter\CodeIgniter::CI_VERSION) ?></div>
        <strong>Copyright &copy; <?= date('Y') ?> <?= esc($appName ?? 'Admin') ?>.</strong> All rights reserved.
    </footer>
</div><!-- /.app-wrapper (dibuka di main.php) -->

<!-- JS lokal: urutan penting (OverlayScrollbars, Bootstrap+Popper, AdminLTE) -->
<script src="<?= base_url('assets/vendor/overlayscrollbars/js/overlayscrollbars.browser.es6.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>
<script>
    // Scrollbar kustom pada sidebar (dinonaktifkan di layar kecil agar sentuhan tidak terganggu)
    (() => {
        document.addEventListener('DOMContentLoaded', () => {
            const wrapper = document.querySelector('.sidebar-wrapper');
            const isMobile = window.innerWidth <= 992;
            if (wrapper && globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && !isMobile) {
                OverlayScrollbarsGlobal.OverlayScrollbars(wrapper, {
                    scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true },
                });
            }
        });
    })();
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
