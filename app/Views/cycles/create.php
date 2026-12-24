<?= $this->extend('layout/sbadmin2') ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Tambah Siklus Akreditasi</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('cycles/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Nama Siklus</label>
                <input type="text" name="cycle_name" class="form-control" value="<?= old('cycle_name') ?>" required placeholder="Contoh: Reakreditasi Informatika 2026">
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Program Studi</label>
                    <select name="study_program_id" class="form-control" required>
                        <option value="">-- Pilih Prodi --</option>
                        <?php foreach ($programs as $p) : ?>
                            <option value="<?= $p['study_program_id'] ?>" <?= old('study_program_id') == $p['study_program_id'] ? 'selected' : '' ?>>
                                <?= esc($p['program_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Unit UPPS</label>
                    <select name="upps_unit_id" class="form-control" required>
                        <option value="">-- Pilih UPPS --</option>
                        <?php foreach ($units as $u) : ?>
                            <option value="<?= $u['org_unit_id'] ?>" <?= old('upps_unit_id') == $u['org_unit_id'] ? 'selected' : '' ?>>
                                <?= esc($u['unit_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Versi Instrumen</label>
                    <select name="instrument_version_id" class="form-control" required>
                        <option value="">-- Pilih Instrumen --</option>
                        <?php foreach ($instruments as $iv) : ?>
                            <option value="<?= $iv['instrument_version_id'] ?>" <?= old('instrument_version_id') == $iv['instrument_version_id'] ? 'selected' : '' ?>>
                                <?= esc($iv['version_name']) ?> - <?= esc($iv['version_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Tahun Akreditasi</label>
                    <input type="number" name="accreditation_year" class="form-control" value="<?= old('accreditation_year', date('Y')) ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Tahun TS</label>
                    <input type="number" name="ts_year" class="form-control" value="<?= old('ts_year', date('Y') - 1) ?>" required>
                </div>
                <div class="form-group col-md-4">
                    <label>Status Siklus</label>
                    <select name="cycle_status" class="form-control" required>
                        <?php foreach (['DRAFT', 'ACTIVE', 'ARCHIVED', 'CLOSED'] as $st) : ?>
                            <option value="<?= $st ?>" <?= old('cycle_status', 'DRAFT') === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Tanggal Pengajuan</label>
                    <input type="date" name="application_date" class="form-control" value="<?= old('application_date') ?>">
                </div>
                <div class="form-group col-md-6">
                    <label>Batas Akhir Pengumpulan</label>
                    <input type="date" name="submission_deadline" class="form-control" value="<?= old('submission_deadline') ?>">
                </div>
            </div>
            <div class="form-group">
                <label>Catatan Arsip</label>
                <textarea name="archive_note" class="form-control" rows="2"><?= old('archive_note') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('cycles') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
