<?php

?>
<?= $this->include('layout/header') ?>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">

        <?= $this->include('layout/topbar') ?>
        <?= $this->include('layout/sidebar') ?>

        <main class="app-main">
            <?= $this->renderSection('content') ?>
        </main>

        <?= $this->include('layout/footer') ?>

    </div>
</body>

</html>
