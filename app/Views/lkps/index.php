<?= $this->extend('layout/sbadmin2') ?>
<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data LKPS</h1>
    <a href="<?= base_url('lkps/create') ?>" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Entri LKPS
    </a>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Entri LKPS (lkps_entries)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Siklus</th>
                        <th>Tabel LKPS</th>
                        <th>Periode</th>
                        <th>Judul Baris</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($entries)) : ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada entri LKPS.</td></tr>
                    <?php else : ?>
                        <?php foreach ($entries as $i => $row) : ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($row['cycle_name']) ?></td>
                                <td><span class="badge badge-primary"><?= esc($row['table_code']) ?></span> <?= esc($row['table_title']) ?></td>
                                <td><?= esc($row['period_label']) ?> (#<?= esc($row['record_no']) ?>)</td>
                                <td><?= esc($row['row_title'] ?? '-') ?></td>
                                <td><span class="badge badge-secondary"><?= esc($row['entry_status']) ?></span></td>
                                <td>
                                    <a href="<?= base_url('lkps/edit/' . $row['lkps_entry_id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    <form action="<?= base_url('lkps/delete/' . $row['lkps_entry_id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus entri LKPS ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

