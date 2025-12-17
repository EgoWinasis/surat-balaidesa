<nav class="sidenav shadow-right sidenav-light">
    <div class="sidenav-menu">
        <div class="nav accordion" id="accordionSidenav">

            <!-- Sidenav Menu Heading (Core)-->
            <div class="sidenav-menu-heading">Main Menu</div>


            <a class="nav-link <?= ($this->uri->segment(1) == 'admin' && $this->uri->segment(2) == '' ? 'active' : ''); ?>" href="<?= base_url('admin'); ?>">
                <div class="nav-link-icon"><i data-feather="home"></i></div>
                Dashboard
            </a>

            <!-- Sidenav Heading (Custom)-->
            <div class="sidenav-menu-heading">Menu</div>

            <!-- Sidenav Accordion (Flows)-->
            <a class="nav-link <?= ($this->uri->segment(2) == 'penduduk' ? 'active' : ''); ?>" href="<?= base_url('admin/penduduk'); ?>">
                <div class="nav-link-icon"><i data-feather="users"></i></div>
                Data Penduduk
            </a>

            <!-- Sidenav Accordion (Flows)-->
            <a class="nav-link <?= ($this->uri->segment(3) == 'permohonanSurat' ? 'active' : ''); ?>" href="<?= base_url('admin/surat/permohonanSurat'); ?>">
                <div class="nav-link-icon"><i data-feather="book"></i></div>
                Permohonan Surat
            </a>

            <!-- Sidenav Accordion (Flows)-->
            <a class="nav-link <?= ($this->uri->segment(2) == 'admin' && $this->uri->segment(3) == '' ? 'active' : ''); ?>" href="<?= base_url('admin/surat'); ?>">
                <div class="nav-link-icon"><i data-feather="book-open"></i></div>
                Tamplate Surat
            </a>

            <!-- Sidenav Accordion (Flows)-->
            <a class="nav-link <?= ($this->uri->segment(2) == 'setting' ? 'active' : ''); ?>" href="<?= base_url('admin/setting'); ?>">
                <div class="nav-link-icon"><i data-feather="settings"></i></div>
                Setting
            </a>

        </div>
    </div>
    <!-- Sidenav Footer-->
    <div class="sidenav-footer">
        <div class="sidenav-footer-content">
            <div class="sidenav-footer-subtitle">Logged in as:</div>
            <div class="row justify-content-between">
                <div class="col-md-8">
                    <div class="sidenav-footer-title"><?= $this->dt_user->name; ?></div>
                </div>
                <div class="col-md-4">
                    <div class="sidenav-footer-title"><i class="fas fa-power-off" data-bs-toggle="modal" data-bs-target="#logoutModal"></i></div>
                </div>
            </div>
        </div>
    </div>
</nav>