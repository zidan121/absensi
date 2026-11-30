<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="page-heading d-flex flex-wrap justify-content-between align-items-start gap-3">
    <div>
        <div class="text-uppercase fw-bold text-primary mb-2" style="font-size:10px;letter-spacing:.12em">Ruang kerja fingerprint</div>
        <h1 class="mb-2"><?= esc($config['title']) ?></h1>
        <p class="text-secondary mb-0">Data yang ditampilkan dibatasi pada perangkat yang terdaftar untuk unit ini.</p>
    </div>
    <span class="badge text-bg-primary"><?= esc($config['title']) ?></span>
</div>
<?php if (!$devices): ?>
<div class="alert alert-warning"><strong>Belum ada perangkat terdaftar.</strong> Daftarkan perangkat terlebih dahulu pada menu Impor Log Fingerprint dengan memastikan sumber mesin sesuai unit ini. Setelah perangkat terdaftar, data scan akan tampil di ruang kerja ini.</div>
<?php endif ?>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-secondary">Perangkat terdaftar</div><div class="fs-3 fw-bold"><?= number_format(count($devices)) ?></div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-secondary">Total scan tersimpan</div><div class="fs-3 fw-bold"><?= number_format($totalScans) ?></div></div></div></div>
    <div class="col-md-4"><div class="card"><div class="card-body"><div class="small text-secondary">Scan terakhir</div><div class="fw-bold mt-2"><?= $latestScan ? esc(date('d-m-Y H:i', strtotime($latestScan))) : 'Belum ada data' ?></div></div></div></div>
</div>
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-4"><a class="card h-100 text-decoration-none text-reset" href="/mesin/<?= esc($slug) ?>/scan"><div class="card-body p-4"><i class="bi bi-fingerprint fs-3 text-primary"></i><h5 class="mt-3">Data Scan</h5><p class="text-secondary mb-0">Lihat dan filter riwayat scan khusus perangkat unit ini.</p></div></a></div>
    <div class="col-md-6 col-xl-4"><a class="card h-100 text-decoration-none text-reset" href="/impor"><div class="card-body p-4"><i class="bi bi-cloud-arrow-up fs-3 text-primary"></i><h5 class="mt-3">Impor Data TXT</h5><p class="text-secondary mb-0">Baca file log TXT dan pilih perangkat yang sesuai sebelum menyimpan.</p></div></a></div>
    <div class="col-md-6 col-xl-4"><a class="card h-100 text-decoration-none text-reset" href="/pegawai"><div class="card-body p-4"><i class="bi bi-person-vcard fs-3 text-primary"></i><h5 class="mt-3">Data Pegawai & PIN</h5><p class="text-secondary mb-0">Kelola data pegawai dan pemetaan PIN fingerprint.</p></div></a></div>
    <div class="col-md-6 col-xl-4"><a class="card h-100 text-decoration-none text-reset" href="/rekap"><div class="card-body p-4"><i class="bi bi-calendar2-check fs-3 text-success"></i><h5 class="mt-3">Rekap Kehadiran</h5><p class="text-secondary mb-0">Buka rekap kehadiran dan pilih unit terkait.</p></div></a></div>
    <div class="col-md-6 col-xl-4"><a class="card h-100 text-decoration-none text-reset" href="/backup"><div class="card-body p-4"><i class="bi bi-database fs-3 text-warning"></i><h5 class="mt-3">Backup & Pemulihan</h5><p class="text-secondary mb-0">Kelola cadangan database aplikasi.</p></div></a></div>
</div>
<div class="card"><div class="card-body p-4"><h5 class="mb-3">Perangkat pada ruang kerja ini</h5>
<?php if ($devices): ?><div class="table-responsive"><table class="table table-hover"><thead><tr><th>Nama perangkat</th><th>Kode / Serial</th><th>Model</th><th>Unit</th><th>Status</th></tr></thead><tbody>
<?php foreach ($devices as $device): ?><tr><td class="fw-semibold"><?= esc($device['device_name']) ?></td><td><?= esc($device['device_code']) ?></td><td><?= esc($device['model_name']) ?></td><td><?= esc($device['unit_scope']) ?></td><td><span class="badge <?= (int)$device['is_active'] === 1 ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= (int)$device['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?></span></td></tr><?php endforeach ?>
</tbody></table></div><?php else: ?><p class="text-secondary mb-0">Belum ada perangkat yang cocok dengan unit ini.</p><?php endif ?>
</div></div>
<?= $this->endSection() ?>
