<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="alert alert-info">
  Selamat datang, <b><?= esc($nama) ?></b> (<?= esc($nim) ?>)
</div>

<div class="row">
  <div class="col-lg-4 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3><?= $jmlMatkul ?></h3>
        <p>Mata Kuliah</p>
      </div>
      <div class="icon"><i class="fas fa-book"></i></div>
    </div>
  </div>

  <div class="col-lg-4 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3><?= $jmlTugas ?></h3>
        <p>Tugas Aktif</p>
      </div>
      <div class="icon"><i class="fas fa-tasks"></i></div>
    </div>
  </div>

  <div class="col-lg-4 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3><?= $semester ?></h3>
        <p>Semester</p>
      </div>
      <div class="icon"><i class="fas fa-graduation-cap"></i></div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
