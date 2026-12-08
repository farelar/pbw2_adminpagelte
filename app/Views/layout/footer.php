<?php

?>
<footer class="app-footer">
    <div class="float-end d-none d-sm-inline">Pemrograman Web &mdash; CodeIgniter 4</div>
    <strong>Copyright &copy; <?= date('Y') ?> <?= esc($mahasiswa['nama']) ?> (<?= esc($mahasiswa['nim']) ?>).</strong>
</footer>

<script src="<?= base_url('assets/adminlte/plugins/overlayscrollbars/overlayscrollbars.browser.es6.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/js/adminlte.min.js') ?>"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var sidebarWrapper = document.querySelector('.sidebar-wrapper');
        if (sidebarWrapper && window.OverlayScrollbarsGlobal && OverlayScrollbarsGlobal.OverlayScrollbars) {
            OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
                scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true }
            });
        }
    });
</script>
