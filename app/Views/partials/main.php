    <?= $this->include('partials/header') ?>

     <!-- Include Sidebar -->
    <?= $this->include('partials/left-navigation') ?>

    <!-- Dynamic Content -->
    <main class="toggle_effect_with_sidebar_class" id="toggle_effect_with_sidebar">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- Include Footer -->
    <?= $this->include('partials/footer') ?>
