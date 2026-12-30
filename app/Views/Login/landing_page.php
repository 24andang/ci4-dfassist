<?= $this->extend('\Login\layouts\layout') ?>

<?= $this->section('content') ?>

<?= $this->include('\Login\layouts\navbar') ?>

<?php
$inisial = session()->get('inisial');
$nama = session()->get('nama');
$nik = session()->get('nik');
$departemen = session()->get('departemen');
$jabatan = session()->get('jabatan');
$level = session()->get('level');
$userId = session()->get('id');
$tglJoin = session()->get('tgl_join');

$canNonSecurityForm = ($jabatan !== 'Security' && $jabatan !== 'Security Plant-2') || $inisial == 'NIH';
$canApprovalOrOtView = ($level >= 2 || in_array($inisial, ['DKA', 'ODP']));

// Hitung masa kerja dari session tgl_join
$masaKerjaText = '-';
$tglJoinFormatted = '-';
if (!empty($tglJoin) && $tglJoin !== '0000-00-00' && strtotime($tglJoin)) {
    $joinDate = new \DateTime($tglJoin);
    $today = new \DateTime();
    $diff = $joinDate->diff($today);
    $tglJoinFormatted = $joinDate->format('d-m-Y');

    $parts = [];
    if ($diff->y > 0) {
        $parts[] = $diff->y . ' Thn';
    }
    if ($diff->m > 0) {
        $parts[] = $diff->m . ' Bln';
    }
    if (empty($parts)) {
        $parts[] = $diff->d . ' Hari';
    }
    $masaKerjaText = implode(' ', $parts);
}

// Ambil ringkasan data real pengguna dengan fallback aman
$sisaCutiData = [];
$totalSisaCuti = 0;
$totalIzinBulanIni = 0;
$totalOvertimeBulanIni = 0;

try {
    if (!empty($nik)) {
        $sisaCutiModel = new \App\Models\HR\SisaCutiModel();
        $sisaCutiData = $sisaCutiModel->getSisaCutiData();
        foreach ($sisaCutiData as $jumlah) {
            $totalSisaCuti += (float) $jumlah;
        }

        $izinModel = new \App\Models\HR\IzinModel();
        $totalIzinBulanIni = $izinModel
            ->where('inisial', $inisial)
            ->where('MONTH(tanggal_dibuat)', date('m'))
            ->where('YEAR(tanggal_dibuat)', date('Y'))
            ->countAllResults();

        $overtimeModel = new \App\Models\HR\OvertimeModel();
        $totalOvertimeBulanIni = $overtimeModel
            ->join('overtime_employee', 'overtime_employee.token = overtime.token')
            ->where('overtime_employee.nik', $nik)
            ->where('overtime.canceled_by', null)
            ->where('MONTH(overtime.date)', date('m'))
            ->where('YEAR(overtime.date)', date('Y'))
            ->countAllResults();
    }
} catch (\Throwable $e) {
    // Tetap tampilkan dashboard meski query ringkasan tidak tersedia
}

$hariIndo = [
    'Sunday' => 'Minggu',
    'Monday' => 'Senin',
    'Tuesday' => 'Selasa',
    'Wednesday' => 'Rabu',
    'Thursday' => 'Kamis',
    'Friday' => 'Jumat',
    'Saturday' => 'Sabtu',
];
$bulanIndo = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
];
$tanggalHariIni = ($hariIndo[date('l')] ?? date('l')) . ', ' . date('d') . ' ' . ($bulanIndo[(int) date('n')] ?? date('F')) . ' ' . date('Y');
?>

<style>
    .dash-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 14px;
        padding: 18px 22px;
        margin-bottom: 18px;
        background-color: #21252c;
        border: 1px solid #313742;
        border-radius: 8px;
    }

    .dash-banner-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .dash-avatar {
        width: 46px;
        height: 46px;
        border-radius: 8px;
        background-color: #2b3340;
        border: 1px solid #3c4556;
        color: #f8f9fa;
        font-size: 15px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .dash-title {
        font-size: 19px;
        font-weight: 600;
        color: #f8f9fa;
        margin: 0;
    }

    .dash-sub {
        font-size: 13px;
        color: #9ca3af;
        margin: 3px 0 0 0;
    }

    .dash-date-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 6px;
        background-color: #272c35;
        border: 1px solid #343b46;
        font-size: 12.5px;
        color: #d1d5db;
    }

    .stat-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 18px;
    }

    .stat-card {
        background-color: #21252c;
        border: 1px solid #313742;
        border-radius: 8px;
        padding: 14px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .stat-label {
        font-size: 12px;
        color: #9ca3af;
        margin-bottom: 4px;
    }

    .stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #f8f9fa;
        line-height: 1.2;
    }

    .stat-note {
        font-size: 11.5px;
        color: #8b949e;
        margin-top: 3px;
    }

    .stat-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 7px;
        background-color: #282e38;
        border: 1px solid #363e4b;
        color: #93c5fd;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-icon-box.amber {
        color: #fcd34d;
    }

    .stat-icon-box.emerald {
        color: #6ee7b7;
    }

    .stat-icon-box.slate {
        color: #cbd5e1;
    }

    .dash-card {
        background-color: #21252c;
        border: 1px solid #313742;
        border-radius: 8px;
        margin-bottom: 16px;
    }

    .dash-card-header {
        padding: 12px 16px;
        border-bottom: 1px solid #2e343e;
        font-size: 14px;
        font-weight: 600;
        color: #f1f3f5;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .dash-card-body {
        padding: 16px;
        font-size: 13.5px;
        color: #d1d5db;
    }

    .quick-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(215px, 1fr));
        gap: 10px;
    }

    .quick-tile {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 14px;
        background-color: #272c35;
        border: 1px solid #343b46;
        border-radius: 7px;
        color: #e5e7eb;
        text-decoration: none;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .quick-tile:hover {
        background-color: #2d333e;
        border-color: #4b5563;
        color: #ffffff;
        text-decoration: none;
    }

    .quick-tile-icon {
        width: 34px;
        height: 34px;
        border-radius: 6px;
        background-color: #1f242c;
        border: 1px solid #353c48;
        color: #9ca3af;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .quick-tile:hover .quick-tile-icon {
        color: #60a5fa;
        border-color: #475569;
    }

    .quick-tile-title {
        font-size: 13.5px;
        font-weight: 600;
        line-height: 1.25;
    }

    .quick-tile-desc {
        font-size: 11.5px;
        color: #9ca3af;
        margin-top: 2px;
    }

    .update-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 6px;
        background-color: #272c35;
        border-left: 3px solid #3b82f6;
        font-size: 13px;
        color: #e5e7eb;
    }

    .info-list {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .info-list li {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #2c323b;
        font-size: 13px;
    }

    .info-list li:last-child {
        border-bottom: none;
    }

    .info-list .info-key {
        color: #9ca3af;
    }

    .info-list .info-val {
        color: #f3f4f6;
        font-weight: 500;
        text-align: right;
    }

    .account-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-top: 14px;
    }

    /* Light Mode */
    body.has-sidebar.theme-light .dash-banner,
    body.has-sidebar.theme-light .stat-card,
    body.has-sidebar.theme-light .dash-card {
        background-color: #ffffff;
        border-color: #e5e7eb;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }

    body.has-sidebar.theme-light .dash-avatar {
        background-color: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    body.has-sidebar.theme-light .dash-title,
    body.has-sidebar.theme-light .stat-value {
        color: #111827;
    }

    body.has-sidebar.theme-light .dash-sub,
    body.has-sidebar.theme-light .stat-label,
    body.has-sidebar.theme-light .stat-note,
    body.has-sidebar.theme-light .quick-tile-desc,
    body.has-sidebar.theme-light .info-list .info-key {
        color: #6b7280;
    }

    body.has-sidebar.theme-light .dash-date-badge {
        background-color: #f9fafb;
        border-color: #e5e7eb;
        color: #374151;
    }

    body.has-sidebar.theme-light .stat-icon-box {
        background-color: #eff6ff;
        border-color: #dbeafe;
        color: #2563eb;
    }

    body.has-sidebar.theme-light .stat-icon-box.amber {
        background-color: #fffbeb;
        border-color: #fde68a;
        color: #d97706;
    }

    body.has-sidebar.theme-light .stat-icon-box.emerald {
        background-color: #ecfdf5;
        border-color: #a7f3d0;
        color: #059669;
    }

    body.has-sidebar.theme-light .stat-icon-box.slate {
        background-color: #f3f4f6;
        border-color: #e5e7eb;
        color: #4b5563;
    }

    body.has-sidebar.theme-light .dash-card-header {
        border-bottom-color: #e5e7eb;
        background-color: #f9fafb;
        color: #111827;
    }

    body.has-sidebar.theme-light .dash-card-body {
        color: #374151;
    }

    body.has-sidebar.theme-light .quick-tile {
        background-color: #f9fafb;
        border-color: #e5e7eb;
        color: #1f2937;
    }

    body.has-sidebar.theme-light .quick-tile:hover {
        background-color: #eff6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    body.has-sidebar.theme-light .quick-tile-icon {
        background-color: #ffffff;
        border-color: #e5e7eb;
        color: #6b7280;
    }

    body.has-sidebar.theme-light .quick-tile:hover .quick-tile-icon {
        color: #2563eb;
        border-color: #bfdbfe;
    }

    body.has-sidebar.theme-light .update-item {
        background-color: #eff6ff;
        border-left-color: #2563eb;
        color: #1e3a8a;
    }

    body.has-sidebar.theme-light .info-list li {
        border-bottom-color: #f3f4f6;
    }

    body.has-sidebar.theme-light .info-list .info-val {
        color: #111827;
    }

    body.has-sidebar.theme-light .btn-outline-light {
        color: #374151;
        border-color: #d1d5db;
    }

    body.has-sidebar.theme-light .btn-outline-light:hover {
        background-color: #f3f4f6;
        color: #111827;
    }

    @media (max-width: 991.98px) {
        .stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .stat-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dash-banner">
    <div class="dash-banner-left">
        <div class="dash-avatar"><?= esc($inisial); ?></div>
        <div>
            <h1 class="dash-title">Selamat Datang, <?= esc($nama); ?></h1>
            <p class="dash-sub"><?= esc($jabatan ?: 'Karyawan'); ?> &middot; <?= esc($departemen); ?></p>
        </div>
    </div>

    <div class="dash-date-badge">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
            <line x1="16" y1="2" x2="16" y2="6"></line>
            <line x1="8" y1="2" x2="8" y2="6"></line>
            <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        <span><?= esc($tanggalHariIni); ?></span>
    </div>
</div>

<div class="stat-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Sisa Cuti Tersedia</div>
            <div class="stat-value"><?= rtrim(rtrim(number_format($totalSisaCuti, 1, '.', ''), '0'), '.'); ?> Hari</div>
            <div class="stat-note"><?= count($sisaCutiData) > 0 ? count($sisaCutiData) . ' periode aktif' : 'Belum ada data cuti'; ?></div>
        </div>
        <div class="stat-icon-box emerald">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                <line x1="16" y1="2" x2="16" y2="6"></line>
                <line x1="8" y1="2" x2="8" y2="6"></line>
                <line x1="3" y1="10" x2="21" y2="10"></line>
                <path d="M9 16l2 2 4-4"></path>
            </svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Izin &amp; Cuti Bulan Ini</div>
            <div class="stat-value"><?= (int) $totalIzinBulanIni; ?></div>
            <div class="stat-note">Pengajuan bulan <?= esc($bulanIndo[(int) date('n')] ?? date('F')); ?></div>
        </div>
        <div class="stat-icon-box">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
                <line x1="16" y1="13" x2="8" y2="13"></line>
                <line x1="16" y1="17" x2="8" y2="17"></line>
            </svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Overtime Bulan Ini</div>
            <div class="stat-value"><?= (int) $totalOvertimeBulanIni; ?></div>
            <div class="stat-note">Jadwal lembur tercatat</div>
        </div>
        <div class="stat-icon-box amber">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
            </svg>
        </div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Masa Kerja</div>
            <div class="stat-value"><?= esc($masaKerjaText); ?></div>
            <div class="stat-note">Join: <?= esc($tglJoinFormatted); ?></div>
        </div>
        <div class="stat-icon-box slate">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="7" width="20" height="14" rx="2" ry="2"></rect>
                <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"></path>
            </svg>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="dash-card">
            <div class="dash-card-header">
                <span>Akses Cepat</span>
            </div>
            <div class="dash-card-body">
                <div class="quick-grid">
                    <?php if ($canNonSecurityForm): ?>
                        <a href="/izin/<?= $userId; ?>" class="quick-tile">
                            <span class="quick-tile-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            </span>
                            <div>
                                <div class="quick-tile-title">Pengajuan Izin</div>
                                <div class="quick-tile-desc">Buat form izin baru</div>
                            </div>
                        </a>
                        <a href="/cuti" class="quick-tile">
                            <span class="quick-tile-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            </span>
                            <div>
                                <div class="quick-tile-title">Pengajuan Cuti</div>
                                <div class="quick-tile-desc">Ajukan cuti tahunan</div>
                            </div>
                        </a>
                    <?php else: ?>
                        <a href="/izin_security/<?= $inisial; ?>" class="quick-tile">
                            <span class="quick-tile-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            </span>
                            <div>
                                <div class="quick-tile-title">Izin Security</div>
                                <div class="quick-tile-desc">Form izin security</div>
                            </div>
                        </a>
                        <a href="/cuti-security/<?= $inisial; ?>" class="quick-tile">
                            <span class="quick-tile-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            </span>
                            <div>
                                <div class="quick-tile-title">Cuti Security</div>
                                <div class="quick-tile-desc">Form cuti security</div>
                            </div>
                        </a>
                    <?php endif; ?>

                    <a href="/hr/izin/history/<?= $inisial; ?>" class="quick-tile">
                        <span class="quick-tile-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"></polyline><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"></path></svg>
                        </span>
                        <div>
                            <div class="quick-tile-title">History Izin</div>
                            <div class="quick-tile-desc">Riwayat &amp; status izin</div>
                        </div>
                    </a>

                    <a href="/hr/cuti/history/<?= $inisial; ?>" class="quick-tile">
                        <span class="quick-tile-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
                        </span>
                        <div>
                            <div class="quick-tile-title">History Cuti</div>
                            <div class="quick-tile-desc">Riwayat cuti Anda</div>
                        </div>
                    </a>

                    <a href="/overtime/history" class="quick-tile">
                        <span class="quick-tile-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        </span>
                        <div>
                            <div class="quick-tile-title">History Overtime</div>
                            <div class="quick-tile-desc">Catatan jam lembur</div>
                        </div>
                    </a>

                    <a href="/biodata/personal-data" class="quick-tile">
                        <span class="quick-tile-icon">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </span>
                        <div>
                            <div class="quick-tile-title">Biodata</div>
                            <div class="quick-tile-desc">Data personal karyawan</div>
                        </div>
                    </a>

                    <?php if ($canApprovalOrOtView): ?>
                        <a href="/overtime/view" class="quick-tile">
                            <span class="quick-tile-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
                            </span>
                            <div>
                                <div class="quick-tile-title">Overtime List</div>
                                <div class="quick-tile-desc">Daftar perintah lembur</div>
                            </div>
                        </a>

                        <a href="/approval" class="quick-tile">
                            <span class="quick-tile-icon">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                            </span>
                            <div>
                                <div class="quick-tile-title">Approval</div>
                                <div class="quick-tile-desc">Persetujuan izin &amp; cuti</div>
                            </div>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="dash-card">
            <div class="dash-card-header">
                <span>Info Update</span>
            </div>
            <div class="dash-card-body">
                <div class="update-item">
                    <span>Untuk pembuatan Overtime, jika jam 12 Malam (<strong>00:00</strong>) dapat dibuat menjadi (<strong>23:59</strong>).</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="dash-card">
            <div class="dash-card-header">
                <span>Informasi Akun</span>
            </div>
            <div class="dash-card-body">
                <ul class="info-list">
                    <li>
                        <span class="info-key">Inisial</span>
                        <span class="info-val"><?= esc($inisial); ?></span>
                    </li>
                    <li>
                        <span class="info-key">Nama</span>
                        <span class="info-val"><?= esc($nama); ?></span>
                    </li>
                    <li>
                        <span class="info-key">NIK</span>
                        <span class="info-val"><?= esc($nik ?: '-'); ?></span>
                    </li>
                    <li>
                        <span class="info-key">Departemen</span>
                        <span class="info-val"><?= esc($departemen); ?></span>
                    </li>
                    <li>
                        <span class="info-key">Jabatan</span>
                        <span class="info-val"><?= esc($jabatan ?: '-'); ?></span>
                    </li>
                    <li>
                        <span class="info-key">Tanggal Join</span>
                        <span class="info-val"><?= esc($tglJoinFormatted); ?></span>
                    </li>
                </ul>

                <div class="account-actions">
                    <a href="/biodata/personal-data" class="btn btn-sm btn-outline-light">Biodata</a>
                    <a href="/gantipass/<?= $userId; ?>" class="btn btn-sm btn-primary">Ganti Password</a>
                </div>
            </div>
        </div>

        <?php if (!empty($sisaCutiData)): ?>
            <div class="dash-card">
                <div class="dash-card-header">
                    <span>Rincian Sisa Cuti</span>
                </div>
                <div class="dash-card-body">
                    <ul class="info-list">
                        <?php foreach ($sisaCutiData as $periode => $sisa): ?>
                            <li>
                                <span class="info-key">Periode <?= esc($periode); ?></span>
                                <span class="info-val"><?= esc($sisa); ?> Hari</span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>
