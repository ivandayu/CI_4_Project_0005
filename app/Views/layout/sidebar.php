<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <a href="<?= base_url('/') ?>" class="brand-link">
    <span class="brand-text font-weight-light">CI4 AdminLTE</span>
  </a>

  <div class="sidebar">
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
        <li class="nav-item">
          <a href="<?= base_url('/') ?>" class="nav-link <?= (uri_string() == '') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>Dashboard</p>
          </a>
        </li>
        <li class="nav-item">
          <a href="<?= base_url('profil') ?>" class="nav-link <?= (uri_string() == 'profil') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-user"></i>
            <p>Profil Mahasiswa</p>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</aside>
