<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="page-heading"><h1>Data Scan <?= esc($config['title']) ?></h1><p class="text-secondary">Riwayat scan dibatasi pada perangkat unit ini, tidak mencampur data unit lain.</p></div>
<div class="card mb-3"><div class="card-body"><form method="get" class="row g-2 align-items-end">
<div class="col-md-3"><label class="form-label">Dari tanggal</label><input type="date" name="start_date" class="form-control" value="<?= esc($startDate) ?>"></div>
<div class="col-md-3"><label class="form-label">Sampai tanggal</label><input type="date" name="end_date" class="form-control" value="<?= esc($endDate) ?>"></div>
<div class="col-md-3"><label class="form-label">PIN</label><input name="pin" class="form-control" value="<?= esc($pin) ?>" placeholder="Semua PIN"></div>
<div class="col-md-3 d-flex gap-2"><button class="btn btn-primary">Filter</button><a class="btn btn-outline-secondary" href="/mesin/<?= esc($slug) ?>/scan">Reset</a></div>
</form></div></div>
<div class="row g-3 mb-3"><div class="col-md-4"><div class="card"><div class="card-body"><small class="text-secondary">Total scan</small><div class="fs-3 fw-bold"><?= number_format($total) ?></div></div></div></div><div class="col-md-4"><div class="card"><div class="card-body"><small class="text-secondary">Hasil filter ditampilkan</small><div class="fs-3 fw-bold"><?= number_format(count($rows)) ?></div></div></div></div></div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>Waktu Scan</th><th>Perangkat</th><th>PIN</th><th>Nama Pegawai</th><th>Kode</th><th>Mode</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr><td><?= esc(date('d-m-Y H:i:s', strtotime($row['scanned_at']))) ?></td><td><?= esc($row['device_name'] ?? '-') ?></td><td class="fw-bold"><?= esc($row['pin']) ?></td><td><?= esc($row['full_name'] ?? $row['employee_name_source'] ?? 'PIN belum dipetakan') ?></td><td><?= esc($row['employee_code'] ?? '-') ?></td><td><?= esc($row['verify_mode'] ?? '-') ?></td></tr><?php endforeach ?>
<?php if (!$rows): ?><tr><td colspan="6" class="text-center text-secondary py-4">Belum ada scan atau tidak ada data yang cocok dengan filter.</td></tr><?php endif ?>
</tbody></table></div><div class="card-footer small text-secondary">Maksimal 2.000 scan terbaru ditampilkan. Total scan menunjukkan seluruh rekaman untuk perangkat pada ruang kerja ini.</div></div>
<?= $this->endSection() ?>
