<section class="welcome-banner">
    <div class="welcome-content">
        <span class="welcome-kicker"><i class="bi bi-stars"></i> WORKSPACE OVERVIEW</span>
        <h2>Halo, Admin HR! <span class="wave-emoji">✦</span></h2>
        <p>Kelola data pegawai, proyek, dan penggajian dengan lebih mudah dan terintegrasi.</p>
        <a href="<?= e(page_url('pegawai')) ?>" class="welcome-link">Jelajahi data pegawai <i class="bi bi-arrow-up-right"></i></a>
    </div>
    <div class="welcome-art" aria-hidden="true">
        <span class="art-glow art-glow-one"></span>
        <span class="art-glow art-glow-two"></span>
        <div class="art-orbit orbit-a"></div><div class="art-orbit orbit-b"></div>
        <div class="art-main-icon"><i class="bi bi-people-fill"></i></div>
        <div class="art-mini-card mini-card-top"><i class="bi bi-person-check-fill"></i><span>People</span></div>
        <div class="art-mini-card mini-card-bottom"><i class="bi bi-graph-up-arrow"></i><span>Growth</span></div>
        <span class="art-spark spark-one">✦</span><span class="art-spark spark-two">✧</span>
    </div>
</section>

<div class="row g-3 dashboard-stats mb-4">
    <?php
    $statCards = [
        ['Total Pegawai',$stats['pegawai'],'bi-people-fill','blue','Jumlah data pegawai'],
        ['Departemen',$stats['departemen'],'bi-buildings-fill','violet','Unit organisasi'],
        ['Total Proyek',$stats['proyek'],'bi-briefcase-fill','amber','Proyek terdaftar'],
        ['Penugasan',$stats['penugasan'],'bi-clipboard2-check-fill','cyan','Relasi penugasan'],
    ];
    foreach($statCards as $index=>$s):
    ?>
    <div class="col-6 col-xl-3">
        <div class="stat-card stat-<?= e($s[3]) ?>">
            <div class="stat-topline">
                <span class="stat-icon"><i class="bi <?= e($s[2]) ?>"></i></span>
                <span class="stat-index">0<?= $index+1 ?></span>
            </div>
            <div class="stat-label"><?= e($s[0]) ?></div>
            <div class="stat-value"><?= number_format((int)$s[1],0,',','.') ?></div>
            <div class="stat-foot"><?= e($s[4]) ?></div>
            <span class="stat-decoration"></span>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-3 dashboard-analytics mb-4">
    <div class="col-lg-7">
        <section class="panel-card chart-panel h-100">
            <div class="panel-heading">
                <div class="panel-title-wrap">
                    <span class="panel-icon blue-icon"><i class="bi bi-bar-chart-line-fill"></i></span>
                    <div><h5>Total Gaji per Departemen</h5><p>Ringkasan agregasi gaji pegawai</p></div>
                </div>
                <span class="sql-tag"><i class="bi bi-database"></i> SUM · GROUP BY</span>
            </div>
            <div class="chart-wrap"><canvas id="salaryChart"></canvas></div>
            <script>
                window.siPegawaiChart = {
                    labels: <?= json_encode(array_column($stats['chart_departemen'],'nama_dept'),JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>,
                    values: <?= json_encode(array_map('floatval',array_column($stats['chart_departemen'],'total_gaji'))) ?>
                };
            </script>
            <div class="chart-caption"><span class="chart-caption-dot"></span> Total nominal gaji berdasarkan departemen</div>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="panel-card finance-panel h-100">
            <div class="panel-heading">
                <div class="panel-title-wrap">
                    <span class="panel-icon violet-icon"><i class="bi bi-wallet2"></i></span>
                    <div><h5>Ringkasan Keuangan</h5><p>Ikhtisar data perusahaan</p></div>
                </div>
                <span class="finance-more"><i class="bi bi-three-dots"></i></span>
            </div>
            <div class="finance-highlight">
                <span>Total gaji pegawai</span>
                <strong><?= rupiah($stats['total_gaji']) ?></strong>
                <small><i class="bi bi-people"></i> Akumulasi seluruh pegawai</small>
                <span class="finance-watermark"><i class="bi bi-currency-dollar"></i></span>
            </div>
            <div class="finance-row">
                <span class="finance-row-icon budget"><i class="bi bi-briefcase"></i></span>
                <span class="finance-row-copy"><small>Total anggaran proyek</small><strong><?= rupiah($stats['total_anggaran']) ?></strong></span>
                <i class="bi bi-arrow-up-right finance-arrow"></i>
            </div>
            <div class="finance-row">
                <span class="finance-row-icon assignments"><i class="bi bi-diagram-2"></i></span>
                <span class="finance-row-copy"><small>Jumlah penugasan</small><strong><?= number_format((int)$stats['penugasan'],0,',','.') ?> relasi</strong></span>
                <i class="bi bi-arrow-up-right finance-arrow"></i>
            </div>
            <a class="btn btn-primary-gradient w-100 mt-3" href="<?= e(page_url('laporan')) ?>">Lihat Laporan SQL <i class="bi bi-arrow-right"></i></a>
        </section>
    </div>
</div>

<section class="panel-card recent-projects">
    <div class="panel-heading">
        <div class="panel-title-wrap">
            <span class="panel-icon blue-icon"><i class="bi bi-kanban-fill"></i></span>
            <div><h5>Proyek Terbaru</h5><p>Daftar proyek yang tercatat pada basis data</p></div>
        </div>
        <a class="btn btn-soft-blue btn-sm" href="<?= e(page_url('proyek')) ?>">Lihat semua <i class="bi bi-arrow-up-right"></i></a>
    </div>
    <div class="table-responsive">
        <table class="table app-table align-middle">
            <thead><tr><th>Nama Proyek</th><th>Departemen</th><th class="text-end">Anggaran</th><th class="text-center">Detail</th></tr></thead>
            <tbody>
            <?php foreach($stats['proyek_terbaru'] as $p): ?>
                <tr>
                    <td><div class="project-name-cell"><span class="project-row-icon"><i class="bi bi-folder2-open"></i></span><strong><?= e($p['nama_proyek']) ?></strong></div></td>
                    <td><span class="department-pill"><?= e($p['nama_dept']) ?></span></td>
                    <td class="text-end fw-semibold"><?= rupiah($p['anggaran']) ?></td>
                    <td class="text-center"><a class="table-action-link" href="<?= e(page_url('proyek')) ?>" aria-label="Lihat proyek"><i class="bi bi-arrow-up-right"></i></a></td>
                </tr>
            <?php endforeach; ?>
            <?php if(!$stats['proyek_terbaru']): ?>
                <tr><td colspan="4" class="empty-state">Belum ada data proyek.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
