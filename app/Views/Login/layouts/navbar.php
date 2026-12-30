<?php
$model = new \App\Models\Login\UserModel();
$hasKontrakData = !empty($model->where('DATEDIFF(status, CURDATE()) <=', 60)->findAll());

$ip_address = $_SERVER['REMOTE_ADDR'];
$allowed_ips = ['192.168.200.253', '192.168.200.27', '192.168.200.86', '192.168.200.159', '192.168.200.88', '192.168.200.240', '192.168.200.207'];

$inisial = session()->get('inisial');
$departemen = session()->get('departemen');
$jabatan = session()->get('jabatan');
$level = session()->get('level');
$userId = session()->get('id');

$isHrOrIt = ($departemen == 'IT' || in_array($inisial, ['IAI', 'AWK', 'DKA', 'ODP', 'OAL']));
$isSecurity = in_array($jabatan, ['Security', 'Security Plant-2']);
$canNonSecurityForm = ($jabatan !== 'Security' && $jabatan !== 'Security Plant-2') || $inisial == 'NIH';
$canSecurityForm = ($departemen == 'IT' || ($isSecurity && $inisial != 'NIH'));

$canOvertimeViewCreate = ($level >= 2 || in_array($inisial, ['DKA', 'ODP']));
$canOvertimeGroup = ($level > 1 || in_array($inisial, ['IAI', 'AWK', 'DKA', 'ODP', 'OAL']));
$canOvertimeRekapOnly = in_array($inisial, ['EMM', 'AFA', 'NAJ', 'DAW']);

$showInfoKehadiran = ($level >= 2 || in_array($inisial, ['DKA', 'ODP', 'MDR', 'EMM']));
$showInfoSisaCuti = ($level >= 2);
$showInfoPaket = in_array($ip_address, $allowed_ips);
$showInfoMenu = ($showInfoKehadiran || $showInfoSisaCuti || $showInfoPaket);

$showAdmin = in_array($inisial, ['ZAS', 'ABO', 'DKA']);
?>

<style>
    body.has-sidebar {
        background-color: #282c34;
        color: #e9ecef;
        overflow-x: hidden;
    }

    body.has-sidebar > .container {
        max-width: 100% !important;
        width: 100% !important;
        margin: 0 !important;
        padding: 74px 24px 28px 274px !important;
        transition: padding-left 0.2s ease;
    }

    body.has-sidebar.sidebar-collapsed > .container {
        padding-left: 88px !important;
    }

    .app-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
        width: 250px;
        background-color: #1c2026;
        border-right: 1px solid #2e343e;
        z-index: 1030;
        display: flex;
        flex-direction: column;
        transition: width 0.2s ease, transform 0.2s ease;
        font-size: 14px;
    }

    body.has-sidebar.sidebar-collapsed .app-sidebar {
        width: 64px;
    }

    .sidebar-header {
        height: 56px;
        padding: 0 12px 0 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        border-bottom: 1px solid #2e343e;
        flex-shrink: 0;
    }

    body.has-sidebar.sidebar-collapsed .sidebar-header {
        justify-content: center;
        padding: 0;
    }

    .sidebar-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #f8f9fa;
        font-weight: 600;
        font-size: 16px;
        min-width: 0;
    }

    .sidebar-brand:hover {
        color: #ffffff;
        text-decoration: none;
    }

    .sidebar-brand img {
        width: 24px;
        height: 24px;
        object-fit: contain;
        flex-shrink: 0;
    }

    body.has-sidebar.sidebar-collapsed .sidebar-brand {
        display: none;
    }

    .sidebar-toggle-btn {
        background: transparent;
        border: 1px solid #343a46;
        border-radius: 6px;
        color: #d1d5db;
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        flex-shrink: 0;
    }

    .sidebar-toggle-btn:hover {
        background-color: #2c313a;
        color: #ffffff;
    }

    .sidebar-scroll {
        flex: 1;
        overflow-y: auto;
        padding: 12px 10px 20px 10px;
    }

    body.has-sidebar.sidebar-collapsed .sidebar-scroll {
        padding: 12px 8px 20px 8px;
    }

    .sidebar-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .sidebar-scroll::-webkit-scrollbar-thumb {
        background: #343b46;
        border-radius: 3px;
    }

    .sidebar-heading {
        padding: 6px 10px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #6c757d;
    }

    body.has-sidebar.sidebar-collapsed .sidebar-heading,
    body.has-sidebar.sidebar-collapsed .sidebar-text,
    body.has-sidebar.sidebar-collapsed .sidebar-chevron {
        display: none;
    }

    .sidebar-nav,
    .sidebar-subnav {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .sidebar-link,
    .sidebar-toggle {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 10px;
        border-radius: 6px;
        color: #c2c7d0;
        text-decoration: none;
        background: transparent;
        border: none;
        text-align: left;
        cursor: pointer;
        font-size: 13.5px;
        line-height: 1.35;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    body.has-sidebar.sidebar-collapsed .sidebar-nav > li > .sidebar-link,
    body.has-sidebar.sidebar-collapsed .sidebar-nav > li > .sidebar-toggle {
        justify-content: center;
        padding: 10px 0;
    }

    .sidebar-link:hover,
    .sidebar-toggle:hover {
        background-color: #262b34;
        color: #ffffff;
        text-decoration: none;
    }

    .sidebar-link.active {
        background-color: #2b323d;
        color: #ffffff;
        font-weight: 600;
        box-shadow: inset 3px 0 0 #3b82f6;
    }

    .sidebar-label {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
    }

    .sidebar-icon {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        color: #8a94a6;
    }

    .sidebar-link.active .sidebar-icon,
    .sidebar-link:hover .sidebar-icon,
    .sidebar-toggle:hover .sidebar-icon {
        color: #d1d5db;
    }

    .sidebar-chevron {
        width: 14px;
        height: 14px;
        flex-shrink: 0;
        color: #6c757d;
        transition: transform 0.15s ease;
    }

    .sidebar-toggle[aria-expanded="true"] > .sidebar-chevron {
        transform: rotate(90deg);
    }

    .sidebar-subnav {
        display: none;
        padding-left: 14px;
        margin: 2px 0 4px 10px;
        border-left: 1px solid #2e343e;
    }

    .sidebar-subnav.open {
        display: block;
    }

    body.has-sidebar.sidebar-collapsed .sidebar-subnav {
        display: none !important;
    }

    .sidebar-subnav .sidebar-link,
    .sidebar-subnav .sidebar-toggle {
        padding: 6px 10px;
        font-size: 13px;
        color: #aeb5c0;
    }

    .sidebar-subnav .sidebar-link:hover,
    .sidebar-subnav .sidebar-toggle:hover {
        color: #ffffff;
    }

    .sidebar-subnav .sidebar-link.active {
        color: #ffffff;
        background-color: #2b323d;
    }

    .app-topbar {
        position: fixed;
        top: 0;
        left: 250px;
        right: 0;
        height: 56px;
        background-color: #21252c;
        border-bottom: 1px solid #2e343e;
        z-index: 1020;
        padding: 0 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        transition: left 0.2s ease;
    }

    body.has-sidebar.sidebar-collapsed .app-topbar {
        left: 64px;
    }

    .topbar-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .topbar-title {
        font-size: 14px;
        color: #9ca3af;
        font-weight: 500;
    }

    .topbar-right {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-menu-wrap {
        position: relative;
    }

    .theme-toggle-btn {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #282d36;
        border: 1px solid #343a46;
        border-radius: 6px;
        color: #e5e7eb;
        cursor: pointer;
        padding: 0;
    }

    .theme-toggle-btn:hover {
        background: #303641;
        color: #ffffff;
    }

    .theme-toggle-btn .icon-moon {
        display: none;
    }

    body.has-sidebar.theme-light .theme-toggle-btn .icon-sun {
        display: none;
    }

    body.has-sidebar.theme-light .theme-toggle-btn .icon-moon {
        display: block;
    }

    /* Light Mode */
    body.has-sidebar.theme-light {
        background-color: #f3f4f6 !important;
        color: #1f2937 !important;
    }

    body.has-sidebar.theme-light .app-sidebar {
        background-color: #ffffff;
        border-right-color: #e5e7eb;
    }

    body.has-sidebar.theme-light .sidebar-header {
        border-bottom-color: #e5e7eb;
    }

    body.has-sidebar.theme-light .sidebar-brand,
    body.has-sidebar.theme-light .sidebar-brand:hover {
        color: #111827;
    }

    body.has-sidebar.theme-light .sidebar-toggle-btn {
        border-color: #d1d5db;
        color: #4b5563;
    }

    body.has-sidebar.theme-light .sidebar-toggle-btn:hover {
        background-color: #f3f4f6;
        color: #111827;
    }

    body.has-sidebar.theme-light .sidebar-heading {
        color: #6b7280;
    }

    body.has-sidebar.theme-light .sidebar-link,
    body.has-sidebar.theme-light .sidebar-toggle {
        color: #374151;
    }

    body.has-sidebar.theme-light .sidebar-link:hover,
    body.has-sidebar.theme-light .sidebar-toggle:hover {
        background-color: #f3f4f6;
        color: #111827;
    }

    body.has-sidebar.theme-light .sidebar-link.active {
        background-color: #eff6ff;
        color: #1d4ed8;
        box-shadow: inset 3px 0 0 #2563eb;
    }

    body.has-sidebar.theme-light .sidebar-icon {
        color: #6b7280;
    }

    body.has-sidebar.theme-light .sidebar-link.active .sidebar-icon {
        color: #2563eb;
    }

    body.has-sidebar.theme-light .sidebar-link:hover .sidebar-icon,
    body.has-sidebar.theme-light .sidebar-toggle:hover .sidebar-icon {
        color: #111827;
    }

    body.has-sidebar.theme-light .sidebar-subnav {
        border-left-color: #e5e7eb;
    }

    body.has-sidebar.theme-light .sidebar-subnav .sidebar-link,
    body.has-sidebar.theme-light .sidebar-subnav .sidebar-toggle {
        color: #4b5563;
    }

    body.has-sidebar.theme-light .sidebar-subnav .sidebar-link:hover,
    body.has-sidebar.theme-light .sidebar-subnav .sidebar-toggle:hover {
        color: #111827;
    }

    body.has-sidebar.theme-light .sidebar-subnav .sidebar-link.active {
        background-color: #eff6ff;
        color: #1d4ed8;
    }

    body.has-sidebar.theme-light .app-topbar {
        background-color: #ffffff;
        border-bottom-color: #e5e7eb;
    }

    body.has-sidebar.theme-light .topbar-title {
        color: #4b5563;
    }

    body.has-sidebar.theme-light .theme-toggle-btn,
    body.has-sidebar.theme-light .user-menu-btn {
        background: #f9fafb;
        border-color: #d1d5db;
        color: #1f2937;
    }

    body.has-sidebar.theme-light .theme-toggle-btn:hover,
    body.has-sidebar.theme-light .user-menu-btn:hover {
        background: #f3f4f6;
        color: #111827;
    }

    body.has-sidebar.theme-light .user-badge-initials {
        background: #e5e7eb;
        color: #1f2937;
    }

    body.has-sidebar.theme-light .sidebar-scroll::-webkit-scrollbar-thumb {
        background: #d1d5db;
    }

    .user-menu-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #282d36;
        border: 1px solid #343a46;
        border-radius: 6px;
        padding: 5px 10px;
        color: #e5e7eb;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
    }

    .user-menu-btn:hover {
        background: #303641;
        color: #ffffff;
    }

    .user-badge-initials {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 4px;
        background: #374151;
        color: #f3f4f6;
        font-size: 11px;
        font-weight: 700;
    }

    .user-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 6px);
        right: 0;
        width: 240px;
        background: #ffffff;
        color: #212529;
        border-radius: 8px;
        border: 1px solid #dee2e6;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);
        z-index: 1040;
        overflow: hidden;
    }

    .user-dropdown.open {
        display: block;
    }

    .user-dropdown-header {
        padding: 12px 14px;
        border-bottom: 1px solid #e9ecef;
        background: #f8f9fa;
    }

    .user-dropdown-name {
        font-size: 14px;
        font-weight: 600;
        color: #212529;
        margin: 0;
    }

    .user-dropdown-dept {
        font-size: 12px;
        color: #6c757d;
        margin: 2px 0 0 0;
    }

    .user-dropdown-links {
        padding: 6px;
    }

    .user-dropdown-links a {
        display: block;
        padding: 7px 10px;
        border-radius: 5px;
        font-size: 13px;
        color: #212529;
        text-decoration: none;
    }

    .user-dropdown-links a:hover {
        background: #f1f3f5;
        text-decoration: none;
    }

    .user-dropdown-links a.logout-link {
        color: #dc3545;
    }

    .sidebar-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1025;
    }

    @media (max-width: 991.98px) {
        body.has-sidebar > .container,
        body.has-sidebar.sidebar-collapsed > .container {
            padding-left: 14px !important;
        }

        .app-topbar,
        body.has-sidebar.sidebar-collapsed .app-topbar {
            left: 0;
        }

        .app-sidebar,
        body.has-sidebar.sidebar-collapsed .app-sidebar {
            width: 250px;
            transform: translateX(-100%);
        }

        body.has-sidebar.sidebar-mobile-open .app-sidebar {
            transform: translateX(0);
        }

        body.has-sidebar.sidebar-mobile-open .sidebar-backdrop {
            display: block;
        }
    }
</style>

<aside class="app-sidebar" id="appSidebar">
    <div class="sidebar-header">
        <a href="/landing_page" class="sidebar-brand">
            <img src="/assets/logo-dfa.png" alt="DFA" onerror="this.style.display='none'">
            <span class="sidebar-text">DFAssist</span>
        </a>
        <button type="button" class="sidebar-toggle-btn" id="sidebarToggleBtn" aria-label="Buka atau tutup sidebar" title="Buka / Tutup Sidebar">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
    </div>

    <div class="sidebar-scroll">
        <div class="sidebar-heading">Menu Utama</div>
        <ul class="sidebar-nav">
            <li>
                <a href="/landing_page" class="sidebar-link" title="Beranda">
                    <span class="sidebar-label">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        <span class="sidebar-text">Beranda</span>
                    </span>
                </a>
            </li>

            <li>
                <a href="/reg-maklon" class="sidebar-link" title="Maklon">
                    <span class="sidebar-label">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path></svg>
                        <span class="sidebar-text">Maklon</span>
                    </span>
                </a>
            </li>

            <!-- HR -->
            <li>
                <button type="button" class="sidebar-toggle" aria-expanded="false" title="HR">
                    <span class="sidebar-label">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        <span class="sidebar-text">HR</span>
                    </span>
                    <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
                <ul class="sidebar-subnav">
                    <li>
                        <button type="button" class="sidebar-toggle" aria-expanded="false">
                            <span>Izin</span>
                            <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                        <ul class="sidebar-subnav">
                            <?php if ($canNonSecurityForm): ?>
                                <li><a class="sidebar-link" href="/izin/<?= $userId; ?>">Pengajuan Izin</a></li>
                            <?php endif; ?>
                            <?php if ($canSecurityForm): ?>
                                <li><a class="sidebar-link" href="/izin_security/<?= $inisial; ?>">Pengajuan Izin Security</a></li>
                            <?php endif; ?>
                            <li><a class="sidebar-link" href="/hr/izin/history/<?= $inisial; ?>">History Izin</a></li>
                        </ul>
                    </li>

                    <li>
                        <button type="button" class="sidebar-toggle" aria-expanded="false">
                            <span>Cuti</span>
                            <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                        <ul class="sidebar-subnav">
                            <?php if ($canNonSecurityForm): ?>
                                <li><a class="sidebar-link" href="/cuti">Pengajuan Cuti</a></li>
                            <?php endif; ?>
                            <?php if ($canSecurityForm): ?>
                                <li><a class="sidebar-link" href="/cuti-security/<?= $inisial; ?>">Pengajuan Cuti Security</a></li>
                            <?php endif; ?>
                            <li><a class="sidebar-link" href="/cuti/spesial">Pengajuan Cuti Spesial</a></li>
                            <li><a class="sidebar-link" href="/hr/cuti/history/<?= $inisial; ?>">History Cuti</a></li>
                        </ul>
                    </li>

                    <li>
                        <a class="sidebar-link" href="/biodata/personal-data">Biodata</a>
                    </li>

                    <?php if ($isHrOrIt) : ?>
                        <li>
                            <button type="button" class="sidebar-toggle" aria-expanded="false">
                                <span>Input</span>
                                <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </button>
                            <ul class="sidebar-subnav">
                                <li><a class="sidebar-link" href="/input_hak_cuti">Hak Cuti Tahunan</a></li>
                                <li><a class="sidebar-link" href="/hr/cuti/bersama">Cuti Bersama</a></li>
                                <li><a class="sidebar-link" href="/hr/input/ganti_hari">Ganti Hari</a></li>
                                <li><a class="sidebar-link" href="/hr/input/jadwal_security">Jadwal Security</a></li>
                                <li><a class="sidebar-link" href="/hr/input/jadwal-security-plant-2">Jadwal Security Plant-2</a></li>
                            </ul>
                        </li>

                        <li>
                            <button type="button" class="sidebar-toggle" aria-expanded="false">
                                <span>Rekap</span>
                                <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </button>
                            <ul class="sidebar-subnav">
                                <li><a class="sidebar-link" href="/hr/rekap/kehadiran">Kehadiran</a></li>
                                <li><a class="sidebar-link" href="/hr/rekap/cut-off">Cut Off</a></li>
                                <li><a class="sidebar-link" href="/hr/rekap/hari_ini">Hari Ini</a></li>
                                <li><a class="sidebar-link" href="/hr/rekap/departemen">Departemen</a></li>
                                <li><a class="sidebar-link" href="/hr/rekap/sisa-cuti">Sisa Cuti</a></li>
                                <li><a class="sidebar-link" href="/hr/rekap/lembur">Overtime</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>

                    <li>
                        <button type="button" class="sidebar-toggle" aria-expanded="false">
                            <span>Overtime</span>
                            <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                        <ul class="sidebar-subnav">
                            <?php if ($canOvertimeGroup) : ?>
                                <?php if ($canOvertimeViewCreate): ?>
                                    <li><a class="sidebar-link" href="/overtime/create">Buat Perintah Overtime</a></li>
                                    <li><a class="sidebar-link" href="/overtime/view">Overtime View</a></li>
                                <?php endif; ?>
                                <li><a class="sidebar-link" href="/overtime/report">Berita Acara</a></li>
                                <li><a class="sidebar-link" href="/hr/rekap/lembur-dept">Rekap</a></li>
                            <?php endif; ?>
                            <?php if ($canOvertimeRekapOnly) : ?>
                                <li><a class="sidebar-link" href="/hr/rekap/lembur-dept">Rekap</a></li>
                            <?php endif; ?>
                            <li><a class="sidebar-link" href="/overtime/history">History</a></li>
                        </ul>
                    </li>
                </ul>
            </li>

            <?php if ($level >= 2 || in_array($inisial, ['DKA', 'ODP'])): ?>
                <li>
                    <a href="/approval" class="sidebar-link" title="Approval">
                        <span class="sidebar-label">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                            <span class="sidebar-text">Approval</span>
                        </span>
                    </a>
                </li>
            <?php endif; ?>

            <?php if (in_array($inisial, ['IAI', 'AWK', 'DKA', 'ODP', 'OAL', 'ABO', 'ZAS'])): ?>
                <li>
                    <a href="/by-pass" class="sidebar-link" title="By Pass">
                        <span class="sidebar-label">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="13 17 18 12 13 7"></polyline><polyline points="6 17 11 12 6 7"></polyline></svg>
                            <span class="sidebar-text">By Pass</span>
                        </span>
                    </a>
                </li>
            <?php endif; ?>

            <?php if ($showInfoMenu): ?>
                <li>
                    <button type="button" class="sidebar-toggle" aria-expanded="false" title="Info">
                        <span class="sidebar-label">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                            <span class="sidebar-text">Info</span>
                        </span>
                        <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                    <ul class="sidebar-subnav">
                        <?php if ($showInfoKehadiran): ?>
                            <li><a class="sidebar-link" href="/info/kehadiran">Kehadiran</a></li>
                        <?php endif; ?>
                        <?php if ($showInfoSisaCuti): ?>
                            <li><a class="sidebar-link" href="/info/sisa-cuti">Sisa Cuti</a></li>
                        <?php endif; ?>
                        <?php if ($showInfoPaket): ?>
                            <li><a class="sidebar-link" href="/info/penerimaan-paket">Penerimaan Paket</a></li>
                            <li><a class="sidebar-link" href="/info/history-paket">History Paket</a></li>
                        <?php endif; ?>
                    </ul>
                </li>
            <?php endif; ?>

            <?php if ($isHrOrIt): ?>
                <li>
                    <button type="button" class="sidebar-toggle" aria-expanded="false" title="Berita Acara">
                        <span class="sidebar-label">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                            <span class="sidebar-text">Berita Acara</span>
                        </span>
                        <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </button>
                    <ul class="sidebar-subnav">
                        <li>
                            <button type="button" class="sidebar-toggle" aria-expanded="false">
                                <span>HR</span>
                                <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                            </button>
                            <ul class="sidebar-subnav">
                                <li><a class="sidebar-link" href="/berita_acara/batalkan_cuti_izin">Batal Cuti &amp; Izin</a></li>
                                <li><a class="sidebar-link" href="/berita_acara/overtime">Overtime</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
            <?php endif; ?>

            <li>
                <button type="button" class="sidebar-toggle" aria-expanded="false" title="Quality">
                    <span class="sidebar-label">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                        <span class="sidebar-text">Quality</span>
                    </span>
                    <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
                <ul class="sidebar-subnav">
                    <li>
                        <button type="button" class="sidebar-toggle" aria-expanded="false">
                            <span>QA</span>
                            <svg class="sidebar-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
                        </button>
                        <ul class="sidebar-subnav">
                            <li><a class="sidebar-link" href="/qa/upload-2d-barcode">Upload QRCode</a></li>
                            <li><a class="sidebar-link" href="/qa/barcode-scan">Scan QRCode</a></li>
                            <li><a class="sidebar-link" href="/qa/barcode-data">Data QRCode</a></li>
                        </ul>
                    </li>
                </ul>
            </li>

            <?php if ($showAdmin): ?>
                <li>
                    <a href="/admin" class="sidebar-link" title="Admin">
                        <span class="sidebar-label">
                            <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"></circle><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path></svg>
                            <span class="sidebar-text">Admin</span>
                        </span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<header class="app-topbar">
    <div class="topbar-left">
        <button type="button" class="sidebar-toggle-btn d-lg-none" id="mobileSidebarBtn" aria-label="Buka menu">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
        <span class="topbar-title"><?= esc($departemen ?: 'DFAssist'); ?></span>
    </div>

    <div class="topbar-right">
        <?php if ($inisial === 'DKA' && $hasKontrakData) : ?>
            <a href="/kontrak" class="btn btn-sm btn-danger blinking">Akhir Kontrak</a>
        <?php endif; ?>

        <button type="button" class="theme-toggle-btn" id="themeToggleBtn" aria-label="Ganti tema gelap atau terang" title="Ganti Tema (Gelap / Terang)">
            <svg class="icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="5"></circle>
                <line x1="12" y1="1" x2="12" y2="3"></line>
                <line x1="12" y1="21" x2="12" y2="23"></line>
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                <line x1="1" y1="12" x2="3" y2="12"></line>
                <line x1="21" y1="12" x2="23" y2="12"></line>
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
            </svg>
            <svg class="icon-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
            </svg>
        </button>

        <div class="user-menu-wrap" id="userMenuWrap">
            <button type="button" class="user-menu-btn" id="userMenuBtn" aria-expanded="false">
                <span class="user-badge-initials"><?= esc($inisial); ?></span>
                <span class="d-none d-sm-inline"><?= esc(session()->get('nama')); ?></span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>

            <div class="user-dropdown" id="userDropdown">
                <div class="user-dropdown-header">
                    <p class="user-dropdown-name"><?= esc(session()->get('nama')); ?></p>
                    <p class="user-dropdown-dept"><?= esc($departemen); ?></p>
                </div>
                <div class="user-dropdown-links">
                    <a href="/gantipass/<?= $userId; ?>">Ganti Password</a>
                    <a href="/logout" class="logout-link">Log Out</a>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
    document.body.classList.add('has-sidebar');
    if (localStorage.getItem('dfassist_theme') === 'light') {
        document.body.classList.add('theme-light');
    }

    (function() {
        const sidebar = document.getElementById('appSidebar');
        const toggleBtn = document.getElementById('sidebarToggleBtn');
        const mobileSidebarBtn = document.getElementById('mobileSidebarBtn');
        const backdrop = document.getElementById('sidebarBackdrop');
        const themeToggleBtn = document.getElementById('themeToggleBtn');
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');
        const userMenuWrap = document.getElementById('userMenuWrap');

        // Submenu accordion toggle
        if (sidebar) {
            sidebar.querySelectorAll('.sidebar-toggle').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    if (window.innerWidth > 991.98 && document.body.classList.contains('sidebar-collapsed')) {
                        document.body.classList.remove('sidebar-collapsed');
                        const subnav = this.nextElementSibling;
                        if (subnav && subnav.classList.contains('sidebar-subnav')) {
                            subnav.classList.add('open');
                            this.setAttribute('aria-expanded', 'true');
                        }
                        return;
                    }

                    const subnav = this.nextElementSibling;
                    if (!subnav || !subnav.classList.contains('sidebar-subnav')) return;

                    const isOpen = subnav.classList.contains('open');
                    subnav.classList.toggle('open', !isOpen);
                    this.setAttribute('aria-expanded', String(!isOpen));
                });
            });

            // Highlight active link and expand parent menus
            const currentPath = window.location.pathname.replace(/\/+$/, '') || '/';
            const links = sidebar.querySelectorAll('a.sidebar-link');
            links.forEach(function(link) {
                const href = (link.getAttribute('href') || '').replace(/\/+$/, '') || '/';
                if (href === currentPath) {
                    link.classList.add('active');
                    let parent = link.closest('.sidebar-subnav');
                    while (parent) {
                        parent.classList.add('open');
                        const parentToggle = parent.previousElementSibling;
                        if (parentToggle && parentToggle.classList.contains('sidebar-toggle')) {
                            parentToggle.setAttribute('aria-expanded', 'true');
                        }
                        parent = parent.parentElement ? parent.parentElement.closest('.sidebar-subnav') : null;
                    }
                }
            });
        }

        function handleSidebarToggle() {
            if (window.innerWidth <= 991.98) {
                document.body.classList.toggle('sidebar-mobile-open');
            } else {
                document.body.classList.toggle('sidebar-collapsed');
            }
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', handleSidebarToggle);
        }

        if (mobileSidebarBtn) {
            mobileSidebarBtn.addEventListener('click', handleSidebarToggle);
        }

        if (backdrop) {
            backdrop.addEventListener('click', function() {
                document.body.classList.remove('sidebar-mobile-open');
            });
        }

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', function() {
                const isLight = document.body.classList.toggle('theme-light');
                localStorage.setItem('dfassist_theme', isLight ? 'light' : 'dark');
            });
        }

        // User menu dropdown
        if (userMenuBtn && userDropdown) {
            userMenuBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                const isOpen = userDropdown.classList.toggle('open');
                userMenuBtn.setAttribute('aria-expanded', String(isOpen));
            });

            document.addEventListener('click', function(e) {
                if (userMenuWrap && !userMenuWrap.contains(e.target)) {
                    userDropdown.classList.remove('open');
                    userMenuBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }
    })();
</script>
