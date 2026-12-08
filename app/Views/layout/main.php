<?= $this->include('layout/header') ?>
<?= $this->include('layout/topbar') ?>
<?= $this->include('layout/sidebar') ?>

<div class="content-wrapper">
  <section class="content-header">
    <div class="container-fluid">
      <h1><?= esc($title ?? '') ?></h1>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <?= $this->renderSection('content') ?>
    </div>
  </section>
</div>

<?= $this->include('layout/footer') ?>
