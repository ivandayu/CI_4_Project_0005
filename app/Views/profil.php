<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title">Data Mahasiswa</h3>
  </div>
  <div class="card-body">
    <table class="table table-bordered">
      <tr><th style="width:200px">Nama</th><td><?= esc($nama) ?></td></tr>
      <tr><th>NIM</th><td><?= esc($nim) ?></td></tr>
      <tr><th>Kelas</th><td><?= esc($kelas) ?></td></tr>
      <tr><th>Program Studi</th><td><?= esc($prodi) ?></td></tr>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
