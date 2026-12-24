<?= $this->extend('layout/sbadmin2') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Edit Entri LKPS</h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('lkps/update/' . $entry['lkps_entry_id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Siklus Akreditasi</label>
                    <select name="cycle_id" class="form-control" required>
                        <?php foreach ($cycles as $c) : ?>
                            <option value="<?= $c['cycle_id'] ?>" <?= $entry['cycle_id'] == $c['cycle_id'] ? 'selected' : '' ?>><?= esc($c['cycle_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>Tabel Katalog LKPS</label>
                    <select name="lkps_table_id" class="form-control" required>
                        <?php foreach ($tables as $t) : ?>
                            <option value="<?= $t['lkps_table_id'] ?>" <?= $entry['lkps_table_id'] == $t['lkps_table_id'] ? 'selected' : '' ?>><?= esc($t['table_code']) ?> - <?= esc($t['table_title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Label Periode</label>
                    <input type="text" name="period_label" class="form-control" value="<?= old('period_label', $entry['period_label']) ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Nomor Record</label>
                    <input type="number" name="record_no" class="form-control" value="<?= old('record_no', $entry['record_no']) ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Status</label>
                    <select name="entry_status" class="form-control" required>
                        <?php foreach (['DRAFT', 'SUBMITTED', 'VERIFIED', 'REJECTED'] as $st) : ?>
                            <option value="<?= $st ?>" <?= $entry['entry_status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Judul Baris</label>
                <input type="text" name="row_title" class="form-control" value="<?= old('row_title', $entry['row_title']) ?>">
            </div>
            <div class="form-group">
                <label>Data Payload (Format JSON)</label>
                <textarea name="data_payload" class="form-control" rows="4" required><?= old('data_payload', $entry['data_payload']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('lkps') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

