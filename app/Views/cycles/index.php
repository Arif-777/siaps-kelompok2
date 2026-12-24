<?= $this->extend('layout/sbadmin2') ?>

<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Siklus Akreditasi</h1>
    <a href="<?= base_url('cycles/create') ?>" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Siklus
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Siklus Akreditasi (accreditation_cycles)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Siklus</th>
                        <th>Program Studi</th>
                        <th>UPPS</th>
                        <th>Instrumen</th>
                        <th>Tahun / TS</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($cycles)) : ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada data siklus akreditasi.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($cycles as $i => $row) : ?>
                            <?php
                            $badge = match ($row['cycle_status']) {
                                'ACTIVE'   => 'success',
                                'DRAFT'    => 'secondary',
                                'ARCHIVED' => 'info',
                                'CLOSED'   => 'dark',
                                default    => 'secondary',
                            };
                            ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($row['cycle_name']) ?></td>
                                <td><?= esc($row['program_name']) ?></td>
                                <td><?= esc($row['unit_name']) ?></td>
                                <td><?= esc($row['version_name']) ?></td>
                                <td><?= esc($row['accreditation_year']) ?> / <?= esc($row['ts_year']) ?></td>
                                <td><span class="badge badge-<?= $badge ?>"><?= esc($row['cycle_status']) ?></span></td>
                                <td>
                                    <a href="<?= base_url('cycles/edit/' . $row['cycle_id']) ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= base_url('cycles/delete/' . $row['cycle_id']) ?>" method="post" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus siklus ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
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
