<nav class="sidenav shadow-right sidenav-light">
    <div class="sidenav-menu">
        <div class="nav accordion" id="accordionSidenav">

            <!-- Sidenav Menu Heading (Core)-->
            <div class="sidenav-menu-heading">Main Menu</div>


            <a class="nav-link <?= ($this->uri->segment(1) == 'user' && $this->uri->segment(2) == '' ? 'active' : ''); ?>" href="<?= base_url('user'); ?>">
                <div class="nav-link-icon"><i data-feather="home"></i></div>
                Dashboard
            </a>

            <!-- Sidenav Heading (Custom)-->
            <div class="sidenav-menu-heading">Menu</div>

            <!-- Sidenav Accordion (Flows)-->
            <a class="nav-link <?= ($this->uri->segment(1) == 'user' && $this->uri->segment(2) == 'identitas' ? 'active' : ''); ?>" href="<?= base_url('user/identitas'); ?>">
                <div class="nav-link-icon"><i data-feather="user-check"></i></div>
                Identitas
            </a>

            <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapseFlows" aria-expanded="false" aria-controls="collapseFlows">
                <div class="nav-link-icon"><i data-feather="book"></i></div>
                Pengajuan Surat
                <div class="sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse" id="collapseFlows" data-bs-parent="#accordionSidenav">
                <nav class="sidenav-menu-nested nav">
                    <a class="nav-link" href="<?= base_url('user/permohonan'); ?>">Permohonan Surat</a>
                    <a class="nav-link" href="<?= base_url('user/permohonan/riwayat'); ?>">Riwayat Permohonan</a>
                </nav>
            </div>

            <!-- Sidenav Accordion (Flows)-->
            <a class="nav-link <?= ($this->uri->segment(1) == 'user' && $this->uri->segment(2) == 'akun' ? 'active' : ''); ?>" href="<?= base_url('user/akun'); ?>">
                <div class="nav-link-icon"><i data-feather="user"></i></div>
                Akun
            </a>
            <!-- Sidenav Accordion (Flows)-->
            <a class="nav-link" href="<?= base_url('auth/logout'); ?>" data-bs-toggle="modal" data-bs-target="#logoutModal">
                <div class="nav-link-icon"><i data-feather="log-out"></i></div>
                Logout
            </a>

        </div>
    </div>
    <!-- Sidenav Footer-->
    <div class="sidenav-footer">
        <div class="sidenav-footer-content">
            <div class="sidenav-footer-subtitle">Logged in as:</div>
            <div class="sidenav-footer-title"><?= $this->dt_user->name; ?></div>
        </div>
    </div>
</nav>