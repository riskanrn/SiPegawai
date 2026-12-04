<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#101f46">
<title><?= e($pageTitle) ?> | SiPegawai</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="<?= e(BASE_URL) ?>/public/assets/css/style-midnight.css?v=20261128-mainbg-match" rel="stylesheet">
</head>
<body class="app-body">
<div class="app-shell" id="appShell">
    <button class="sidebar-backdrop" id="sidebarBackdrop" type="button" aria-label="Tutup navigasi"></button>
    <aside class="sidebar" id="appSidebar">
        <a class="sidebar-brand" href="<?= e(page_url('dashboard')) ?>">
            <span class="brand-symbol"><i class="bi bi-people-fill"></i></span>
            <span class="brand-copy">
                <strong>SiPegawai</strong>
                <small>Sistem Informasi Kepegawaian</small>
            </span>
        </a>

        <div class="sidebar-section">
            <div class="sidebar-label">MENU UTAMA</div>
            <nav class="sidebar-nav" aria-label="Menu utama">
                <a class="side-link <?= $activePage==='dashboard'?'active':'' ?>" href="<?= e(page_url('dashboard')) ?>" <?= $activePage==='dashboard'?'aria-current="page"':'' ?>>
                    <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
                </a>
                <a class="side-link <?= $activePage==='struktur'?'active':'' ?>" href="<?= e(page_url('struktur')) ?>" <?= $activePage==='struktur'?'aria-current="page"':'' ?>>
                    <i class="bi bi-diagram-3-fill"></i><span>Struktur Organisasi</span>
                </a>
                <a class="side-link <?= in_array($activePage,['pegawai','pegawai-form'],true)?'active':'' ?>" href="<?= e(page_url('pegawai')) ?>" <?= in_array($activePage,['pegawai','pegawai-form'],true)?'aria-current="page"':'' ?>>
                    <i class="bi bi-people-fill"></i><span>Pegawai</span>
                </a>
                <a class="side-link <?= in_array($activePage,['departemen','departemen-form'],true)?'active':'' ?>" href="<?= e(page_url('departemen')) ?>" <?= in_array($activePage,['departemen','departemen-form'],true)?'aria-current="page"':'' ?>>
                    <i class="bi bi-buildings-fill"></i><span>Departemen</span>
                </a>
                <a class="side-link <?= in_array($activePage,['proyek','proyek-form'],true)?'active':'' ?>" href="<?= e(page_url('proyek')) ?>" <?= in_array($activePage,['proyek','proyek-form'],true)?'aria-current="page"':'' ?>>
                    <i class="bi bi-briefcase-fill"></i><span>Proyek</span>
                </a>
                <a class="side-link <?= in_array($activePage,['penugasan','penugasan-form'],true)?'active':'' ?>" href="<?= e(page_url('penugasan')) ?>" <?= in_array($activePage,['penugasan','penugasan-form'],true)?'aria-current="page"':'' ?>>
                    <i class="bi bi-arrow-left-right"></i><span>Penugasan</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-section management-section">
            <div class="sidebar-label">PENGELOLAAN</div>
            <nav class="sidebar-nav" aria-label="Menu pengelolaan">
                <a class="side-link <?= $activePage==='penggajian'?'active':'' ?>" href="<?= e(page_url('penggajian')) ?>" <?= $activePage==='penggajian'?'aria-current="page"':'' ?>>
                    <i class="bi bi-wallet2"></i><span>Penggajian</span>
                </a>
                <a class="side-link <?= $activePage==='laporan'?'active':'' ?>" href="<?= e(page_url('laporan')) ?>" <?= $activePage==='laporan'?'aria-current="page"':'' ?>>
                    <i class="bi bi-bar-chart-line-fill"></i><span>Laporan SQL</span>
                </a>
            </nav>
        </div>

    </aside>

    <div class="main-area">
        <header class="topbar">
            <div class="topbar-left">
                <button class="icon-button menu-toggle" id="sidebarToggle" type="button" aria-label="Tutup navigasi" aria-controls="appSidebar" aria-expanded="true" title="Tutup navigasi">
                    <i class="bi bi-list"></i>
                </button>
                <div class="topbar-context">
                    <span class="context-dot"></span>
                    <span>HR MANAGEMENT SYSTEM</span>
                </div>
            </div>
            <div class="topbar-right">
                <form class="top-search" method="get" action="<?= e(BASE_URL) ?>/index.php" role="search">
                    <input type="hidden" name="page" value="pegawai">
                    <i class="bi bi-search"></i>
                    <input type="search" name="q" placeholder="Cari nama pegawai atau jabatan..." aria-label="Cari pegawai">
                    <kbd>↵</kbd>
                </form>
                <span class="topbar-divider"></span>
                <div class="profile-chip">
                    <span class="profile-avatar">SD</span>
                    <span class="profile-copy"><strong>Staf SDM</strong><small>Administrator</small></span>
                </div>
            </div>
        </header>

        <main class="main-content">
            <div class="page-heading">
                <div>
                    <div class="eyebrow">SISTEM INFORMASI KEPEGAWAIAN</div>
                    <h1><?= e($pageTitle) ?></h1>
                    <p class="page-subtitle">
                        <?php
                        $pageDescriptions = [
                            'dashboard' => 'Pantau ringkasan data pegawai dan aktivitas perusahaan.',
                            'struktur' => 'Lihat hubungan atasan dan bawahan dalam organisasi.',
                            'pegawai' => 'Kelola informasi dan data seluruh pegawai perusahaan.',
                            'pegawai-form' => 'Lengkapi informasi pegawai dengan data yang akurat.',
                            'departemen' => 'Kelola unit kerja dan informasi departemen perusahaan.',
                            'departemen-form' => 'Atur identitas dan lokasi departemen.',
                            'proyek' => 'Pantau proyek, anggaran, dan keterlibatan pegawai.',
                            'proyek-form' => 'Tambahkan informasi proyek ke dalam sistem.',
                            'penugasan' => 'Atur hubungan pegawai dengan proyek yang dikerjakan.',
                            'penugasan-form' => 'Tentukan pegawai, proyek, dan alokasi jam kerja.',
                            'penggajian' => 'Kelola penyesuaian gaji dengan proses yang terkontrol.',
                            'laporan' => 'Tinjau hasil pengolahan data menggunakan query SQL.',
                        ];
                        echo e($pageDescriptions[$page] ?? 'Kelola informasi kepegawaian perusahaan.');
                        ?>
                    </p>
                </div>
                <div class="date-chip">
                    <span class="date-chip-icon"><i class="bi bi-calendar3"></i></span>
                    <span><?= e(date('d M Y')) ?></span>
                </div>
            </div>

            <?php if($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show app-alert" role="alert">
                    <i class="bi <?= $flash['type']==='success'?'bi-check-circle-fill':'bi-exclamation-triangle-fill' ?>"></i>
                    <span><?= e($flash['message']) ?></span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?= $content ?>

            <footer class="footer-note">
                <span>© <?= date('Y') ?> <strong>SiPegawai</strong></span>
                <span>Mini Project Basis Data Lanjut <i class="bi bi-dot"></i> Kasus 5</span>
            </footer>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script src="<?= e(BASE_URL) ?>/public/assets/js/app.js?v=20261126"></script>
</body>
</html>
