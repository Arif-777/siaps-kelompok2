<?= $this->extend('layout/sbadmin2') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Tambah Entri LKPS</h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('lkps/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Siklus Akreditasi</label>
                    <select name="cycle_id" class="form-control" required>
                        <option value="">-- Pilih Siklus --</option>
                        <?php foreach ($cycles as $c) : ?>
                            <option value="<?= $c['cycle_id'] ?>"><?= esc($c['cycle_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>Tabel Katalog LKPS</label>
                    <select name="lkps_table_id" class="form-control" required>
                        <option value="">-- Pilih Tabel LKPS --</option>
                        <?php foreach ($tables as $t) : ?>
                            <option value="<?= $t['lkps_table_id'] ?>"><?= esc($t['table_code']) ?> - <?= esc($t['table_title']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Label Periode</label>
                    <input type="text" name="period_label" class="form-control" placeholder="TS-1" value="<?= old('period_label', 'TS') ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Nomor Record</label>
                    <input type="number" name="record_no" class="form-control" value="<?= old('record_no', 1) ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Status</label>
                    <select name="entry_status" class="form-control" required>
                        <?php foreach (['DRAFT', 'SUBMITTED', 'VERIFIED', 'REJECTED'] as $st) : ?>
                            <option value="<?= $st ?>"><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Judul Baris</label>
                <input type="text" name="row_title" class="form-control" value="<?= old('row_title') ?>">
            </div>
            <div class="form-group">
                <label>Data Payload (Format JSON)</label>
                <textarea name="data_payload" class="form-control" rows="4" required><?= old('data_payload', '{"keterangan": "contoh data"}') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('lkps') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

