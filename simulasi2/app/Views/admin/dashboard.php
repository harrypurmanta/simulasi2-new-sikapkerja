<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Dashboard</title>
  <link rel="stylesheet" href="<?= base_url() ?>/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url() ?>/dist/dist/css/adminlte.min.css">
  <style>
    body {
      background-color: #f4f6f9;
    }
    .dash-card {
      border: 0;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
      margin-bottom: 1.25rem;
      overflow: hidden;
    }
    .dash-card .card-header {
      background-color: #ffffff;
      border-bottom: 1px solid #eef2f7;
      padding: 0.9rem 1.25rem;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 0.5rem;
    }
    .dash-card .card-title {
      font-size: 1rem;
      font-weight: 700;
      color: #1e293b;
      margin: 0;
    }
    .stat-hero {
      background: linear-gradient(135deg, #2d5a43 0%, #1e3f2f 100%);
      color: #ffffff;
      border-radius: 12px;
      padding: 1.35rem 1.5rem;
      box-shadow: 0 4px 14px rgba(30, 63, 47, 0.18);
    }
    .stat-hero .stat-label {
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      opacity: 0.85;
    }
    .stat-hero .stat-value {
      font-size: 2.25rem;
      font-weight: 700;
      line-height: 1.15;
      margin: 0.25rem 0;
    }
    .timeline-list {
      position: relative;
      padding-left: 1.5rem;
      margin: 0;
      list-style: none;
    }
    .timeline-list::before {
      content: "";
      position: absolute;
      left: 7px;
      top: 6px;
      bottom: 6px;
      width: 2px;
      background: #e2e8f0;
    }
    .timeline-item {
      position: relative;
      padding-bottom: 1rem;
    }
    .timeline-item:last-child {
      padding-bottom: 0;
    }
    .timeline-dot {
      position: absolute;
      left: -1.5rem;
      top: 4px;
      width: 16px;
      height: 16px;
      border-radius: 50%;
      background: #ffffff;
      border: 3px solid #2d5a43;
    }
    .timeline-dot.empty {
      border-color: #cbd5e1;
    }
    .activity-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0.65rem 0;
      border-bottom: 1px solid #f1f5f9;
      gap: 0.75rem;
    }
    .activity-item:last-child {
      border-bottom: 0;
      padding-bottom: 0;
    }
    .activity-avatar {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      background: #e2ece7;
      color: #1e3f2f;
      font-weight: 700;
      font-size: 0.85rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .quick-pill {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.45rem 0.9rem;
      border-radius: 8px;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      color: #334155;
      font-size: 0.85rem;
      font-weight: 600;
      transition: all 0.15s ease;
    }
    .quick-pill:hover {
      background: #f8fafc;
      border-color: #2d5a43;
      color: #1e3f2f;
      text-decoration: none;
    }
  </style>
</head>
<body class="hold-transition layout-top-nav">
<div class="wrapper">
  <?= $this->include('admin/navbar') ?>

  <div class="content-wrapper">
    <div class="content-header pb-2">
      <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2">
          <div>
            <h1 class="m-0 text-dark" style="font-size: 1.45rem; font-weight: 700;">Dashboard Admin</h1>
            <small class="text-muted">Ringkasan aktivitas siswa, progres materi, dan perolehan skor tertinggi</small>
          </div>
          <div class="d-flex flex-wrap mt-2 mt-md-0" style="gap: 0.5rem;">
            <a href="<?= base_url() ?>/admin/users" class="quick-pill"><i class="fas fa-users text-success"></i> Users</a>
            <a href="<?= base_url() ?>/admin/token" class="quick-pill"><i class="fas fa-key text-primary"></i> Token</a>
            <a href="<?= base_url() ?>/admin/soal" class="quick-pill"><i class="fas fa-book text-warning"></i> Bank Soal</a>
          </div>
        </div>
      </div>
    </div>

    <div class="content">
      <div class="container">
        <!-- Card 1: Total Siswa Aktif -->
        <div class="row">
          <div class="col-12 mb-3">
            <div class="stat-hero d-flex flex-column flex-sm-row align-items-sm-center justify-content-between">
              <div>
                <div class="stat-label"><i class="fas fa-user-graduate mr-1"></i> Total Siswa Aktif</div>
                <div class="stat-value"><?= (int)($total_siswa ?? 0) ?> <span style="font-size: 1rem; font-weight: 400; opacity: 0.85;">Siswa</span></div>
                <div class="small" style="opacity: 0.9;">
                  <span class="badge badge-light text-dark mr-1"><?= (int)($siswa_hari_ini ?? 0) ?> aktif hari ini</span>
                  <span>Terdaftar &amp; berstatus aktif di sistem</span>
                </div>
              </div>
              <div class="mt-3 mt-sm-0">
                <a href="<?= base_url() ?>/admin/users" class="btn btn-light btn-sm font-weight-bold">
                  Kelola Siswa <i class="fas fa-arrow-right ml-1"></i>
                </a>
              </div>
            </div>
          </div>
        </div>

        <div class="row">
          <!-- Card 2: Progress Siswa (Timeline Materi) -->
          <div class="col-12 col-lg-6">
            <div class="card dash-card">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-stream text-success mr-2"></i>Progress Siswa (Timeline Materi)</h3>
                <span class="badge badge-light border">Materi 1 - 10</span>
              </div>
              <div class="card-body" style="max-height: 440px; overflow-y: auto;">
                <?php if (!empty($progress_materi)): ?>
                  <ul class="timeline-list">
                    <?php
                      $totalAktif = max(1, (int)($total_siswa ?? 1));
                      foreach ($progress_materi as $pm):
                        $peserta = (int)$pm['jml_peserta'];
                        $pct = min(100, round(($peserta / $totalAktif) * 100));
                        $lastAct = !empty($pm['last_activity']) ? date('d M Y H:i', strtotime($pm['last_activity'])) : 'Belum ada aktivitas';
                    ?>
                    <li class="timeline-item">
                      <span class="timeline-dot <?= $peserta === 0 ? 'empty' : '' ?>"></span>
                      <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="text-dark" style="font-size: 0.92rem;"><?= esc($pm['materi_nm']) ?></strong>
                        <span class="badge <?= $peserta > 0 ? 'badge-success' : 'badge-secondary' ?>"><?= $peserta ?> / <?= (int)($total_siswa ?? 0) ?> siswa (<?= $pct ?>%)</span>
                      </div>
                      <div class="progress progress-xs mb-1" style="height: 6px; border-radius: 4px;">
                        <div class="progress-bar bg-success" style="width: <?= $pct ?>%;"></div>
                      </div>
                      <small class="text-muted"><i class="far fa-clock mr-1"></i>Terakhir dikerjakan: <?= esc($lastAct) ?></small>
                    </li>
                    <?php endforeach; ?>
                  </ul>
                <?php else: ?>
                  <p class="text-muted mb-0 text-center">Belum ada data materi.</p>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Card 3: Top Score per Materi -->
          <div class="col-12 col-lg-6">
            <div class="card dash-card">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-trophy text-warning mr-2"></i>Top Score per Materi</h3>
                <span class="badge badge-light border">Skor Tertinggi</span>
              </div>
              <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 440px; overflow-y: auto;">
                  <table class="table table-hover table-sm mb-0">
                    <thead class="thead-light">
                      <tr>
                        <th class="pl-3">Materi</th>
                        <th>Siswa</th>
                        <th class="text-center">Sesi</th>
                        <th class="text-right pr-3">Skor</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (!empty($top_scores)): ?>
                        <?php foreach ($top_scores as $ts): ?>
                          <tr>
                            <td class="pl-3 font-weight-bold"><?= esc($ts['materi_nm']) ?></td>
                            <?php if (!empty($ts['top'])): ?>
                              <td>
                                <div class="font-weight-semibold text-dark"><?= esc($ts['top']['person_nm']) ?></div>
                                <small class="text-muted"><?= esc($ts['top']['user_nm']) ?></small>
                              </td>
                              <td class="text-center align-middle">
                                <span class="badge badge-light border">Sesi <?= (int)$ts['top']['session'] ?></span>
                              </td>
                              <td class="text-right pr-3 align-middle">
                                <span class="badge badge-primary px-2 py-1" style="font-size: 0.85rem;"><?= number_format((float)$ts['top']['total_skor'], 2) ?></span>
                              </td>
                            <?php else: ?>
                              <td colspan="3" class="text-muted font-italic">Belum ada skor</td>
                            <?php endif; ?>
                          </tr>
                        <?php endforeach; ?>
                      <?php else: ?>
                        <tr>
                          <td colspan="4" class="text-center text-muted py-3">Belum ada data skor.</td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Card 4: Log Aktivitas -->
        <div class="row">
          <div class="col-12">
            <div class="card dash-card">
              <div class="card-header">
                <h3 class="card-title"><i class="fas fa-history text-info mr-2"></i>Log Aktivitas Terbaru</h3>
                <span class="badge badge-light border">10 Sesi Login Terakhir</span>
              </div>
              <div class="card-body">
                <?php if (!empty($log_aktivitas)): ?>
                  <?php foreach ($log_aktivitas as $log):
                    $nm = trim((string)($log['person_nm'] ?? 'U'));
                    $inisial = strtoupper(mb_substr($nm, 0, 1, 'UTF-8'));
                    $waktu = !empty($log['created_dttm']) ? date('d M Y, H:i', strtotime($log['created_dttm'])) : '-';
                  ?>
                  <div class="activity-item">
                    <div class="d-flex align-items-center" style="gap: 0.75rem; min-width: 0;">
                      <span class="activity-avatar"><?= esc($inisial) ?></span>
                      <div style="min-width: 0;">
                        <div class="font-weight-bold text-dark text-truncate"><?= esc($nm) ?> <small class="text-muted font-weight-normal">(<?= esc($log['user_nm']) ?>)</small></div>
                        <small class="text-muted">Login sesi ke-<?= (int)$log['session_soal_nm'] ?><?= !empty($log['satuan']) ? ' &bull; ' . esc($log['satuan']) : '' ?></small>
                      </div>
                    </div>
                    <div class="text-right flex-shrink-0">
                      <span class="badge badge-light border text-muted"><i class="far fa-clock mr-1"></i><?= esc($waktu) ?></span>
                    </div>
                  </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <p class="text-muted mb-0 text-center">Belum ada log aktivitas.</p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <footer class="main-footer text-sm">
    <div class="container">
      <strong>Copyright &copy; <?= date('Y') ?> <a href="https://bintangtimurprestasi.com/">Bintang Timur Prestasi</a>.</strong> All rights reserved.
    </div>
  </footer>
</div>

<script src="<?= base_url() ?>/plugins/jquery/jquery.min.js"></script>
<script src="<?= base_url() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url() ?>/dist/dist/js/adminlte.min.js"></script>
</body>
</html>
