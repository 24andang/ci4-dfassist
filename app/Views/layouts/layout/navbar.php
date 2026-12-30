<?php
$model = new \App\Models\Login\UserModel();
$hasKontrakData = !empty($model->where('DATEDIFF(status, CURDATE()) <=', 60)->findAll());
?>

<?php
$ip_address = $_SERVER['REMOTE_ADDR'];

$allowed_ips = ['192.168.200.253', '192.168.200.27', '192.168.200.86', '192.168.200.159', '192.168.200.88', '192.168.200.240', '192.168.200.207']; ?>

<nav class="navbar navbar-expand-lg navbar-light bg-light rounded opacity-100">
    <div class="container-fluid">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarText">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="/landing_page">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/reg-maklon">Maklon</a>
                </li>
                <li class="nav-item d-none d-lg-block">
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" role="button" id="mainDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            HR
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="mainDropdown">
                            <li class="dropdown-submenu">
                                <a class="dropdown-item" href="#">Izin</a>
                                <ul class="dropdown-menu">
                                    <?php if (session()->get('jabatan') !== 'Security' && session()->get('jabatan') !== 'Security Plant-2' || session()->get('inisial') == 'NIH'): ?>
                                        <li><a class="dropdown-item" href="/izin/<?= session()->get('id'); ?>">Pengajuan Izin</a></li>
                                    <?php endif; ?>
                                    <?php if (session()->get('departemen') == 'IT' || in_array(session()->get('jabatan'), ['Security', 'Security Plant-2']) && session()->get('inisial') != 'NIH') : ?>
                                        <li><a class="dropdown-item" href="/izin_security/<?= session()->get('inisial'); ?>">Pengajuan Izin Security</a></li>
                                    <?php endif; ?>
                                    <li><a class="dropdown-item" href="/hr/izin/history/<?= session()->get('inisial'); ?>">History Izin</a></li>
                                </ul>
                            </li>
                            <li class="dropdown-submenu">
                                <a class="dropdown-item" href="#">Cuti</a>
                                <ul class="dropdown-menu">
                                    <?php if (session()->get('jabatan') !== 'Security' && session()->get('jabatan') !== 'Security Plant-2' || session()->get('inisial') == 'NIH'): ?>
                                        <li><a class="dropdown-item" href="/cuti">Pengajuan Cuti</a></li>
                                    <?php endif; ?>
                                    <?php if (session()->get('departemen') == 'IT' || in_array(session()->get('jabatan'), ['Security', 'Security Plant-2']) && session()->get('inisial') != 'NIH') : ?>
                                        <li><a class="dropdown-item" href="/cuti-security/<?= session()->get('inisial'); ?>">Pengajuan Cuti Security</a></li>
                                    <?php endif; ?>
                                    <li><a class="dropdown-item" href="/cuti/spesial">Pengajuan Cuti Spesial</a></li>
                                    <li><a class="dropdown-item" href="/hr/cuti/history/<?= session()->get('inisial'); ?>">History Cuti</a></li>
                                </ul>
                            </li>
                            <li class="dropdown-submenu">
                                <a class="dropdown-item" href="/biodata/personal-data">Biodata</a>
                            </li>
                            <?php if (session()->get('departemen') == 'IT' || in_array(session()->get('inisial'), ['IAI', 'AWK', 'DKA', 'ODP', 'OAL'])) : ?>
                                <li class="dropdown-submenu">
                                    <a class="dropdown-item" href="#">Input</a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="/input_hak_cuti">Hak Cuti Tahunan</a></li>
                                        <li><a class="dropdown-item" href="/hr/cuti/bersama">Cuti Bersama</a></li>
                                        <li><a class="dropdown-item" href="/hr/input/ganti_hari">Ganti Hari</a></li>
                                        <li><a class="dropdown-item" href="/hr/input/jadwal_security">Jadwal Security</a></li>
                                        <li><a class="dropdown-item" href="/hr/input/jadwal-security-plant-2">Jadwal Security Plant-2</a></li>
                                    </ul>
                                </li>
                            <?php endif; ?>
                            <?php if (session()->get('departemen') == 'IT' || in_array(session()->get('inisial'), ['IAI', 'AWK', 'DKA', 'ODP', 'OAL'])) : ?>
                                <li class="dropdown-submenu">
                                    <a class="dropdown-item" href="#">Rekap</a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="/hr/rekap/kehadiran">Kehadiran</a></li>
                                        <li><a class="dropdown-item" href="/hr/rekap/cut-off">Cut Off</a></li>
                                        <li><a class="dropdown-item" href="/hr/rekap/hari_ini">Hari Ini</a></li>
                                        <li><a class="dropdown-item" href="/hr/rekap/departemen">Departemen</a></li>
                                        <li><a class="dropdown-item" href="/hr/rekap/sisa-cuti">Sisa Cuti</a></li>
                                        <li><a class="dropdown-item" href="/hr/rekap/lembur">Overtime</a></li>
                                    </ul>
                                </li>
                            <?php endif; ?>
                            <li class="dropdown-submenu">
                                <a class="dropdown-item" href="#">Overtime</a>
                                <ul class="dropdown-menu">
                                    <?php if (session()->get('level') > 1 || in_array(session()->get('inisial'), ['IAI', 'AWK', 'DKA', 'ODP', 'OAL'])) : ?>
                                        <li><a class="dropdown-item" href="/overtime/create" <?= (session()->get('level') >= 2 || in_array(session()->get('inisial'), ['DKA', 'ODP'])) ? '' : 'hidden'; ?>>Buat Perintah Overtime</a></li>
                                        <!-- <li><a class="dropdown-item" href="/overtime/info">Info Overtime</a></li> -->
                                        <li><a class="dropdown-item" href="/overtime/view" <?= (session()->get('level') >= 2 || in_array(session()->get('inisial'), ['DKA', 'ODP'])) ? '' : 'hidden'; ?>>Overtime View</a></li>
                                        <li><a class="dropdown-item" href="/overtime/report">Berita Acara</a></li>
                                        <li><a class="dropdown-item" href="/hr/rekap/lembur-dept">Rekap</a></li>
                                    <?php endif; ?>
                                    <?php if (
                                        in_array(session()->get('inisial'), ['EMM', 'AFA', 'NAJ', 'DAW'])
                                    ) : ?>

                                        <li>
                                            <a class="dropdown-item"
                                                href="/hr/rekap/lembur-dept">
                                                Rekap
                                            </a>
                                        </li>

                                    <?php endif; ?>
                                    <li><a class="dropdown-item" href="/overtime/history">History</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </li>

                <!-- HR Mobile + Modal -->
                <li class="nav-item d-lg-none">
                    <a class="nav-link" data-bs-toggle="modal" data-bs-target="#hrModal">
                        HR
                    </a>
                </li>
                <div class="modal fade" id="hrModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4">

                            <div class="modal-header border-0">
                                <h5 class="modal-title fw-semibold text-dark">HR Menu</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <div class="hr-section">
                                    <div class="hr-title">Izin</div>
                                    <div class="hr-card">
                                        <?php if (session()->get('jabatan') !== 'Security' && session()->get('jabatan') !== 'Security Plant-2' || session()->get('inisial') == 'NIH'): ?>
                                            <li><a class="dropdown-item" href="/izin/<?= session()->get('id'); ?>">Pengajuan Izin</a></li>
                                        <?php endif; ?>
                                        <?php if (session()->get('departemen') == 'IT' || in_array(session()->get('jabatan'), ['Security', 'Security Plant-2']) && session()->get('inisial') != 'NIH') : ?>
                                            <li><a class="dropdown-item" href="/izin_security/<?= session()->get('inisial'); ?>">Pengajuan Izin Security</a></li>
                                        <?php endif; ?>
                                        <li><a class="dropdown-item" href="/hr/izin/history/<?= session()->get('inisial'); ?>">History Izin</a></li>
                                        <a class="dropdown-item" href="/biodata/personal-data">Biodata</a>
                                    </div>
                                </div>

                                <div class="hr-section">
                                    <div class="hr-title">Cuti</div>
                                    <div class="hr-card">
                                        <?php if (session()->get('jabatan') !== 'Security' && session()->get('jabatan') !== 'Security Plant-2' || session()->get('inisial') == 'NIH'): ?>
                                            <li><a class="dropdown-item" href="/cuti">Pengajuan Cuti</a></li>
                                        <?php endif; ?>
                                        <?php if (session()->get('departemen') == 'IT' || in_array(session()->get('jabatan'), ['Security', 'Security Plant-2']) && session()->get('inisial') != 'NIH') : ?>
                                            <li><a class="dropdown-item" href="/cuti-security/<?= session()->get('inisial'); ?>">Pengajuan Cuti Security</a></li>
                                        <?php endif; ?>
                                        <li><a class="dropdown-item" href="/cuti/spesial">Pengajuan Cuti Spesial</a></li>
                                        <li><a class="dropdown-item" href="/hr/cuti/history/<?= session()->get('inisial'); ?>">History Cuti</a></li>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>
                </div>

                <li class="nav-item" <?= (session()->get('level') >= 2 || in_array(session()->get('inisial'), ['DKA', 'ODP'])) ? '' : 'hidden'; ?>>
                    <a class="nav-link" href="/approval">Approval</a>
                </li>
                <li class="nav-item" <?= (in_array(session()->get('inisial'), ['IAI', 'AWK', 'DKA', 'ODP', 'OAL', 'ABO', 'ZAS'])) ? '' : 'hidden'; ?>>
                    <a class="nav-link" href="/by-pass">By Pass</a>
                </li>
                <li class="nav-item d-none d-lg-block">
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" role="button" id="mainDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Info
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="mainDropdown">
                            <li class="dropdown-submenu" <?= (session()->get('level') >= 2 || in_array(session()->get('inisial'), ['DKA', 'ODP', 'MDR', 'EMM'])) ? '' : 'hidden'; ?>>
                                <a class="dropdown-item" href="/info/kehadiran">Kehadiran</a>
                            </li>
                            <li class="dropdown-submenu" <?= (session()->get('level') >= 2) ? '' : 'hidden'; ?>>
                                <a class="dropdown-item" href="/info/sisa-cuti">Sisa Cuti</a>
                            </li>
                            <?php if (in_array($ip_address, $allowed_ips)): ?>
                                <li class="dropdown-submenu">
                                    <a class="dropdown-item" href="/info/penerimaan-paket">Penerimaan Paket</a>
                                </li>
                                <li class="dropdown-submenu">
                                    <a class="dropdown-item" href="/info/history-paket">History Paket</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </li>
                <li class="nav-item d-lg-none">
                    <a class="nav-link" data-bs-toggle="modal" data-bs-target="#InfoModal">
                        Info
                    </a>
                </li>
                <div class="modal fade" id="InfoModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4">

                            <div class="modal-header border-0">
                                <h5 class="modal-title fw-semibold text-dark">Info Menu</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <div class="hr-section">
                                    <div class="hr-title">Info</div>
                                    <div class="hr-card">
                                        <li class="dropdown-submenu" <?= (session()->get('level') >= 2 || in_array(session()->get('inisial'), ['DKA', 'ODP', 'MDR', 'EMM'])) ? '' : 'hidden'; ?>>
                                            <a class="dropdown-item" href="/info/kehadiran">Kehadiran</a>
                                        </li>
                                        <li class="dropdown-submenu" <?= (session()->get('level') >= 2) ? '' : 'hidden'; ?>>
                                            <a class="dropdown-item" href="/info/sisa-cuti">Sisa Cuti</a>
                                        </li>
                                        <?php if (in_array($ip_address, $allowed_ips)): ?>
                                            <li class="dropdown-submenu">
                                                <a class="dropdown-item" href="/info/penerimaan-paket">Penerimaan Paket</a>
                                            </li>
                                            <li class="dropdown-submenu">
                                                <a class="dropdown-item" href="/info/history-paket">History Paket</a>
                                            </li>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <li class="nav-item" <?= (session()->get('departemen') == 'IT' || in_array(session()->get('inisial'), ['IAI', 'AWK', 'DKA', 'ODP', 'OAL'])) ? '' : 'hidden'; ?>>
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" role="button" id="mainDropdown" data-bs-toggle="dropdown" aria-expanded="false" <?= session()->get('departemen') == 'IT' ? '' : ''; ?>>
                            Berita Acara
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="mainDropdown">
                            <li class="dropdown-submenu">
                                <a class="dropdown-item" href="#">HR</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/berita_acara/batalkan_cuti_izin">Batal Cuti & Izin</a></li>
                                    <li><a class="dropdown-item" href="/berita_acara/overtime">Overtime</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <div class="dropdown">
                        <a class="nav-link dropdown-toggle" role="button" id="mainDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            Quality
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="mainDropdown">
                            <li class="dropdown-submenu">
                                <a class="dropdown-item" href="#">QA</a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="/qa/upload-2d-barcode">Upload QRCode</a></li>
                                    <li><a class="dropdown-item" href="/qa/barcode-scan">Scan QRCode</a></li>
                                    <li><a class="dropdown-item" href="/qa/barcode-data">Data QRCode</a></li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/admin"><?= in_array(session()->get('inisial'), ['ZAS', 'ABO', 'DKA']) ? 'Admin' : ''; ?></a>
                </li>
            </ul>

            <!-- Kanan -->
            <ul class="nav">
                <?php if (session()->get('inisial') === 'DKA') : ?>
                    <li>
                        <?php if ($hasKontrakData): ?>
                            <a href="/kontrak" class="btn <?= $hasKontrakData ? 'btn-danger blinking' : 'btn-primary'; ?>">Akhir Kontrak</a>
                        <?php endif; ?>
                    </li>
                <?php endif; ?>
                <li class="nav-item dropdown dropstart d-none d-lg-block">
                    <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" role="button"><?= session()->get('inisial'); ?></a>
                    <ul class="dropdown-menu dropdown-menu-left mt-5">
                        <li>
                            <div class="card" style="width: 18rem;">
                                <div class="card-body">
                                    <h5 class="card-title"><?= session()->get('nama'); ?></h5>
                                    <p class="card-text"><?= session()->get('departemen'); ?></p>
                                    <a href="/gantipass/<?= session()->get('id'); ?>" class="card-link">Ganti Password</a>
                                    <a href="/logout" class="card-link">Log Out</a>
                                </div>
                            </div>
                        </li>
                    </ul>
                </li>
                <li class="nav-item d-lg-none">
                    <a class="nav-link" data-bs-toggle="modal" data-bs-target="#userModal">
                        <a class="nav-link" data-bs-toggle="modal" data-bs-target="#userModal">
                            <?= session()->get('inisial'); ?>
                        </a>
                    </a>
                </li>
                <div class="modal fade" id="userModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 rounded-4">
                            <div class="modal-body">
                                <div class="hr-section">
                                    <div class="hr-title"><?= session()->get('inisial'); ?></div>
                                    <div class="hr-card">
                                        <h5 class="card-title"><?= session()->get('nama'); ?></h5>
                                        <p class="card-text"><?= session()->get('departemen'); ?></p>
                                        <a href="/gantipass/<?= session()->get('id'); ?>" class="card-link">Ganti Password</a>
                                        <a href="/logout" class="card-link">Log Out</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </ul>
        </div>
    </div>
</nav>