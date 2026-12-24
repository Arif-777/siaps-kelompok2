# SIAPS IAPS 4.0 — Kelompok 2 (CodeIgniter 4 + SB Admin 2)

Aplikasi web **Sistem Informasi Akreditasi Program Studi (SIAPS IAPS 4.0)** berbasis **CodeIgniter 4**, **MySQL (`siaps_iaps4`)**, dan tampilan **SB Admin 2**.

## Fitur Utama

* **Autentikasi (Publik):** Login, Register, Logout (`app_users`) + proteksi halaman dengan `AuthFilter`.

* **Dashboard Admin:** Ringkasan jumlah Siklus, Siklus Aktif, Entri LKPS, dan Konten LED.

* **CRUD Siklus Akreditasi (`/cycles`):** Tambah, Lihat, Edit, Hapus siklus dengan guard 1 status `ACTIVE` per program studi.

* **CRUD Elemen Instrumen (`/elements`):** Tugas Anggota 2.

* **CRUD Data LKPS (`/lkps`):** Tugas Anggota 3.

* **CRUD Konten LED (`/led`):** Tugas Anggota 4.

## Pembagian Tugas & Branch GitHub

| Anggota | Branch | Modul & Route | Tabel Database | 
| ----- | ----- | ----- | ----- | 
| **Anggota 1 (Ketua)** | `main` | Setup CI4, SB Admin 2, DB, Auth, Dashboard, CRUD `/cycles`, Merge PR | 5 tabel induk + `accreditation_cycles` | 
| **Anggota 2** | `feat/elemen-instrumen` | CRUD **Elemen Instrumen** (`/elements`) | `instrument_elements`, `instrument_score_guides` | 
| **Anggota 3** | `feat/data-lkps` | CRUD **Data LKPS** (`/lkps`) | `lkps_table_catalog`, `lkps_entries` | 
| **Anggota 4** | `feat/konten-led` | CRUD **Konten LED** (`/led`) | `led_contents` | 

> **Aturan Kolaborasi:** Jangan push langsung ke `main`. Kerjakan di branch masing-masing, uji jalan di browser, push, lalu buat **Pull Request (PR)** untuk di-merge ke `main`.

## Cara Install di Laptop Anggota (Clone Pertama Kali)

```
cd C:\xampp\htdocs
git clone https://github.com/Arif-777/siaps-kelompok2.git
cd siaps-kelompok2
composer install
copy env .env


```

Edit `.env` (`CI_ENVIRONMENT = development`, `app.baseURL = 'http://localhost:8080/'`, `database.default.database = siaps_iaps4`), jalankan **MySQL** di XAMPP, lalu:

```
php spark db:create siaps_iaps4
php spark migrate
php spark db:seed InitialDataSeeder
php spark serve


```

# Tugas Anggota 2 — CRUD Elemen Instrumen (`feat/elemen-instrumen`)

Jalankan dulu di terminal:

```
git checkout main
git pull origin main
git checkout -b feat/elemen-instrumen


```

## 1. Buat `app/Models/InstrumentElementModel.php`

```
<?php

namespace App\Models;

use CodeIgniter\Model;

class InstrumentElementModel extends Model
{
    protected $table            = 'instrument_elements';
    protected $primaryKey       = 'element_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'instrument_version_id',
        'section_id',
        'element_no',
        'element_code',
        'element_title',
        'indicator_text',
        'lkps_reference',
        'source_page',
        'scoring_note',
        'is_active',
    ];
    protected $useTimestamps = false;

    public function getWithRelations()
    {
        return $this->select('instrument_elements.*, instrument_versions.version_name')
            ->join('instrument_versions', 'instrument_versions.instrument_version_id = instrument_elements.instrument_version_id')
            ->orderBy('instrument_elements.element_no', 'ASC')
            ->findAll();
    }
}


```

## 2. Buat `app/Controllers/ElementController.php`

```
<?php

namespace App\Controllers;

use App\Models\InstrumentElementModel;

class ElementController extends BaseController
{
    protected $elementModel;
    protected $db;

    public function __construct()
    {
        $this->elementModel = new InstrumentElementModel();
        $this->db           = \Config\Database::connect();
    }

    public function index()
    {
        return view('elements/index', [
            'title'    => 'Elemen Instrumen',
            'elements' => $this->elementModel->getWithRelations(),
        ]);
    }

    public function create()
    {
        return view('elements/create', [
            'title'       => 'Tambah Elemen Instrumen',
            'instruments' => $this->db->table('instrument_versions')->get()->getResultArray(),
            'sections'    => $this->db->table('instrument_sections')->get()->getResultArray(),
        ]);
    }

    public function store()
    {
        $rules = [
            'instrument_version_id' => 'required|is_natural_no_zero',
            'section_id'            => 'required|is_natural_no_zero',
            'element_no'            => 'required|is_natural_no_zero',
            'element_code'          => 'required|max_length[20]',
            'element_title'         => 'required|max_length[300]',
            'indicator_text'        => 'required',
            'source_page'           => 'required|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->elementModel->insert([
            'instrument_version_id' => $this->request->getPost('instrument_version_id'),
            'section_id'            => $this->request->getPost('section_id'),
            'element_no'            => $this->request->getPost('element_no'),
            'element_code'          => $this->request->getPost('element_code'),
            'element_title'         => $this->request->getPost('element_title'),
            'indicator_text'        => $this->request->getPost('indicator_text'),
            'lkps_reference'        => $this->request->getPost('lkps_reference') ?: null,
            'source_page'           => $this->request->getPost('source_page'),
            'scoring_note'          => $this->request->getPost('scoring_note') ?: null,
            'is_active'             => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/elements')->with('success', 'Elemen instrumen berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $element = $this->elementModel->find($id);
        if (! $element) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Elemen ID $id tidak ditemukan.");
        }

        return view('elements/edit', [
            'title'       => 'Edit Elemen Instrumen',
            'element'     => $element,
            'instruments' => $this->db->table('instrument_versions')->get()->getResultArray(),
            'sections'    => $this->db->table('instrument_sections')->get()->getResultArray(),
        ]);
    }

    public function update($id)
    {
        $rules = [
            'instrument_version_id' => 'required|is_natural_no_zero',
            'section_id'            => 'required|is_natural_no_zero',
            'element_no'            => 'required|is_natural_no_zero',
            'element_code'          => 'required|max_length[20]',
            'element_title'         => 'required|max_length[300]',
            'indicator_text'        => 'required',
            'source_page'           => 'required|is_natural_no_zero',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->elementModel->update($id, [
            'instrument_version_id' => $this->request->getPost('instrument_version_id'),
            'section_id'            => $this->request->getPost('section_id'),
            'element_no'            => $this->request->getPost('element_no'),
            'element_code'          => $this->request->getPost('element_code'),
            'element_title'         => $this->request->getPost('element_title'),
            'indicator_text'        => $this->request->getPost('indicator_text'),
            'lkps_reference'        => $this->request->getPost('lkps_reference') ?: null,
            'source_page'           => $this->request->getPost('source_page'),
            'scoring_note'          => $this->request->getPost('scoring_note') ?: null,
            'is_active'             => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/elements')->with('success', 'Elemen instrumen berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->elementModel->delete($id);
        return redirect()->to('/elements')->with('success', 'Elemen instrumen berhasil dihapus.');
    }
}


```

## 3. Buat `app/Views/elements/index.php`

```
<?= $this->extend('layout/sbadmin2') ?>
<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Elemen Instrumen</h1>
    <a href="<?= base_url('elements/create') ?>" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Elemen
    </a>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Elemen Instrumen (instrument_elements)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Judul Elemen</th>
                        <th>Instrumen</th>
                        <th>Hal.</th>
                        <th>Aktif</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($elements)) : ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data elemen instrumen.</td></tr>
                    <?php else : ?>
                        <?php foreach ($elements as $row) : ?>
                            <tr>
                                <td><?= esc($row['element_no']) ?></td>
                                <td><span class="badge badge-info"><?= esc($row['element_code']) ?></span></td>
                                <td><?= esc($row['element_title']) ?></td>
                                <td><?= esc($row['version_name']) ?></td>
                                <td><?= esc($row['source_page']) ?></td>
                                <td><?= $row['is_active'] ? '<span class="badge badge-success">Ya</span>' : '<span class="badge badge-secondary">Tidak</span>' ?></td>
                                <td>
                                    <a href="<?= base_url('elements/edit/' . $row['element_id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    <form action="<?= base_url('elements/delete/' . $row['element_id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus elemen ini?')">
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


```

## 4. Buat `app/Views/elements/create.php`

```
<?= $this->extend('layout/sbadmin2') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Tambah Elemen Instrumen</h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('elements/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Versi Instrumen</label>
                    <select name="instrument_version_id" class="form-control" required>
                        <option value="">-- Pilih Instrumen --</option>
                        <?php foreach ($instruments as $iv) : ?>
                            <option value="<?= $iv['instrument_version_id'] ?>"><?= esc($iv['version_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>Section / Kriteria</label>
                    <select name="section_id" class="form-control" required>
                        <option value="">-- Pilih Section --</option>
                        <?php foreach ($sections as $s) : ?>
                            <option value="<?= $s['section_id'] ?>">
                                <?= esc($s['section_title'] ?? $s['section_name'] ?? $s['section_code'] ?? ('Section #' . $s['section_id'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label>Nomor Elemen</label>
                    <input type="number" name="element_no" class="form-control" value="<?= old('element_no', 1) ?>" required>
                </div>
                <div class="form-group col-md-3">
                    <label>Kode Elemen</label>
                    <input type="text" name="element_code" class="form-control" placeholder="EL-01" value="<?= old('element_code') ?>" required>
                </div>
                <div class="form-group col-md-3">
                    <label>Referensi LKPS</label>
                    <input type="text" name="lkps_reference" class="form-control" value="<?= old('lkps_reference') ?>">
                </div>
                <div class="form-group col-md-3">
                    <label>Halaman Sumber</label>
                    <input type="number" name="source_page" class="form-control" value="<?= old('source_page', 1) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Judul Elemen</label>
                <input type="text" name="element_title" class="form-control" value="<?= old('element_title') ?>" required>
            </div>
            <div class="form-group">
                <label>Teks Indikator</label>
                <textarea name="indicator_text" class="form-control" rows="3" required><?= old('indicator_text') ?></textarea>
            </div>
            <div class="form-group">
                <label>Catatan Penilaian</label>
                <textarea name="scoring_note" class="form-control" rows="2"><?= old('scoring_note') ?></textarea>
            </div>
            <div class="form-group form-check">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" checked>
                <label class="form-check-label" for="isActive">Elemen Aktif</label>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('elements') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>


```

## 5. Buat `app/Views/elements/edit.php`

```
<?= $this->extend('layout/sbadmin2') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Edit Elemen Instrumen</h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('elements/update/' . $element['element_id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Versi Instrumen</label>
                    <select name="instrument_version_id" class="form-control" required>
                        <?php foreach ($instruments as $iv) : ?>
                            <option value="<?= $iv['instrument_version_id'] ?>" <?= $element['instrument_version_id'] == $iv['instrument_version_id'] ? 'selected' : '' ?>>
                                <?= esc($iv['version_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label>Section / Kriteria</label>
                    <select name="section_id" class="form-control" required>
                        <?php foreach ($sections as $s) : ?>
                            <option value="<?= $s['section_id'] ?>" <?= $element['section_id'] == $s['section_id'] ? 'selected' : '' ?>>
                                <?= esc($s['section_title'] ?? $s['section_name'] ?? $s['section_code'] ?? ('Section #' . $s['section_id'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-3">
                    <label>Nomor Elemen</label>
                    <input type="number" name="element_no" class="form-control" value="<?= old('element_no', $element['element_no']) ?>" required>
                </div>
                <div class="form-group col-md-3">
                    <label>Kode Elemen</label>
                    <input type="text" name="element_code" class="form-control" value="<?= old('element_code', $element['element_code']) ?>" required>
                </div>
                <div class="form-group col-md-3">
                    <label>Referensi LKPS</label>
                    <input type="text" name="lkps_reference" class="form-control" value="<?= old('lkps_reference', $element['lkps_reference']) ?>">
                </div>
                <div class="form-group col-md-3">
                    <label>Halaman Sumber</label>
                    <input type="number" name="source_page" class="form-control" value="<?= old('source_page', $element['source_page']) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label>Judul Elemen</label>
                <input type="text" name="element_title" class="form-control" value="<?= old('element_title', $element['element_title']) ?>" required>
            </div>
            <div class="form-group">
                <label>Teks Indikator</label>
                <textarea name="indicator_text" class="form-control" rows="3" required><?= old('indicator_text', $element['indicator_text']) ?></textarea>
            </div>
            <div class="form-group">
                <label>Catatan Penilaian</label>
                <textarea name="scoring_note" class="form-control" rows="2"><?= old('scoring_note', $element['scoring_note']) ?></textarea>
            </div>
            <div class="form-group form-check">
                <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" <?= $element['is_active'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="isActive">Elemen Aktif</label>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('elements') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>


```

## 6. Tambah Route & Link Sidebar (Anggota 2)

Di dalam group `['filter' => 'auth']` pada **`app/Config/Routes.php`**:

```
$routes->group('elements', static function ($routes) {
    $routes->get('/', 'ElementController::index');
    $routes->get('create', 'ElementController::create');
    $routes->post('store', 'ElementController::store');
    $routes->get('edit/(:num)', 'ElementController::edit/$1');
    $routes->post('update/(:num)', 'ElementController::update/$1');
    $routes->post('delete/(:num)', 'ElementController::delete/$1');
});


```

Di **`app/Views/layout/sbadmin2.php`**, ubah link menu **Elemen Instrumen** menjadi `href="<?= base_url('elements') ?>"` dan hapus `onclick="return false;"`.

Lalu push ke GitHub:

```
git add .
git commit -m "feat: tambah CRUD elemen instrumen"
git push -u origin feat/elemen-instrumen


```

# Tugas Anggota 3 — CRUD Data LKPS (`feat/data-lkps`)

Jalankan dulu di terminal:

```
git checkout main
git pull origin main
git checkout -b feat/data-lkps


```

## 1. Buat `app/Models/LkpsEntryModel.php`

```
<?php

namespace App\Models;

use CodeIgniter\Model;

class LkpsEntryModel extends Model
{
    protected $table            = 'lkps_entries';
    protected $primaryKey       = 'lkps_entry_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'cycle_id',
        'lkps_table_id',
        'reporting_period_id',
        'period_label',
        'record_no',
        'row_title',
        'data_payload',
        'entry_status',
        'entered_by',
        'verified_by',
        'verified_at',
    ];
    protected $useTimestamps = false;

    public function getWithRelations()
    {
        return $this->select('lkps_entries.*, accreditation_cycles.cycle_name, lkps_table_catalog.table_code, lkps_table_catalog.table_title')
            ->join('accreditation_cycles', 'accreditation_cycles.cycle_id = lkps_entries.cycle_id')
            ->join('lkps_table_catalog', 'lkps_table_catalog.lkps_table_id = lkps_entries.lkps_table_id')
            ->orderBy('lkps_entries.lkps_entry_id', 'DESC')
            ->findAll();
    }
}


```

## 2. Buat `app/Controllers/LkpsController.php`

```
<?php

namespace App\Controllers;

use App\Models\LkpsEntryModel;

class LkpsController extends BaseController
{
    protected $lkpsModel;
    protected $db;

    public function __construct()
    {
        $this->lkpsModel = new LkpsEntryModel();
        $this->db        = \Config\Database::connect();
    }

    public function index()
    {
        return view('lkps/index', [
            'title'   => 'Data LKPS',
            'entries' => $this->lkpsModel->getWithRelations(),
        ]);
    }

    public function create()
    {
        return view('lkps/create', [
            'title'  => 'Tambah Entri LKPS',
            'cycles' => $this->db->table('accreditation_cycles')->get()->getResultArray(),
            'tables' => $this->db->table('lkps_table_catalog')->orderBy('sort_order', 'ASC')->get()->getResultArray(),
        ]);
    }

    public function store()
    {
        $rules = [
            'cycle_id'      => 'required|is_natural_no_zero',
            'lkps_table_id' => 'required|is_natural_no_zero',
            'period_label'  => 'required|max_length[100]',
            'record_no'     => 'required|is_natural_no_zero',
            'data_payload'  => 'required',
            'entry_status'  => 'required|in_list[DRAFT,SUBMITTED,VERIFIED,REJECTED]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->request->getPost('data_payload');
        if (json_decode($payload) === null && json_last_error() !== JSON_ERROR_NONE) {
            return redirect()->back()->withInput()->with('error', 'Data Payload harus berformat JSON yang valid, contoh: {"jumlah": 10}');
        }

        $this->lkpsModel->insert([
            'cycle_id'      => $this->request->getPost('cycle_id'),
            'lkps_table_id' => $this->request->getPost('lkps_table_id'),
            'period_label'  => $this->request->getPost('period_label'),
            'record_no'     => $this->request->getPost('record_no'),
            'row_title'     => $this->request->getPost('row_title') ?: null,
            'data_payload'  => $payload,
            'entry_status'  => $this->request->getPost('entry_status'),
            'entered_by'    => session()->get('user_id'),
        ]);

        return redirect()->to('/lkps')->with('success', 'Entri LKPS berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $entry = $this->lkpsModel->find($id);
        if (! $entry) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Entri LKPS ID $id tidak ditemukan.");
        }

        return view('lkps/edit', [
            'title'  => 'Edit Entri LKPS',
            'entry'  => $entry,
            'cycles' => $this->db->table('accreditation_cycles')->get()->getResultArray(),
            'tables' => $this->db->table('lkps_table_catalog')->orderBy('sort_order', 'ASC')->get()->getResultArray(),
        ]);
    }

    public function update($id)
    {
        $rules = [
            'cycle_id'      => 'required|is_natural_no_zero',
            'lkps_table_id' => 'required|is_natural_no_zero',
            'period_label'  => 'required|max_length[100]',
            'record_no'     => 'required|is_natural_no_zero',
            'data_payload'  => 'required',
            'entry_status'  => 'required|in_list[DRAFT,SUBMITTED,VERIFIED,REJECTED]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = $this->request->getPost('data_payload');
        if (json_decode($payload) === null && json_last_error() !== JSON_ERROR_NONE) {
            return redirect()->back()->withInput()->with('error', 'Data Payload harus berformat JSON yang valid.');
        }

        $this->lkpsModel->update($id, [
            'cycle_id'      => $this->request->getPost('cycle_id'),
            'lkps_table_id' => $this->request->getPost('lkps_table_id'),
            'period_label'  => $this->request->getPost('period_label'),
            'record_no'     => $this->request->getPost('record_no'),
            'row_title'     => $this->request->getPost('row_title') ?: null,
            'data_payload'  => $payload,
            'entry_status'  => $this->request->getPost('entry_status'),
        ]);

        return redirect()->to('/lkps')->with('success', 'Entri LKPS berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->lkpsModel->delete($id);
        return redirect()->to('/lkps')->with('success', 'Entri LKPS berhasil dihapus.');
    }
}


```

## 3. Buat `app/Views/lkps/index.php`

```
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


```

## 4. Buat `app/Views/lkps/create.php`

```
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


```

## 5. Buat `app/Views/lkps/edit.php`

```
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


```

## 6. Tambah Route & Link Sidebar (Anggota 3)

Di dalam group `['filter' => 'auth']` pada **`app/Config/Routes.php`**:

```
$routes->group('lkps', static function ($routes) {
    $routes->get('/', 'LkpsController::index');
    $routes->get('create', 'LkpsController::create');
    $routes->post('store', 'LkpsController::store');
    $routes->get('edit/(:num)', 'LkpsController::edit/$1');
    $routes->post('update/(:num)', 'LkpsController::update/$1');
    $routes->post('delete/(:num)', 'LkpsController::delete/$1');
});


```

Di **`app/Views/layout/sbadmin2.php`**, ubah link menu **Data LKPS** menjadi `href="<?= base_url('lkps') ?>"` dan hapus `onclick="return false;"`.

Lalu push ke GitHub:

```
git add .
git commit -m "feat: tambah CRUD data LKPS"
git push -u origin feat/data-lkps


```

# Tugas Anggota 4 — CRUD Konten LED (`feat/konten-led`)

Jalankan dulu di terminal:

```
git checkout main
git pull origin main
git checkout -b feat/konten-led


```

## 1. Buat `app/Models/LedContentModel.php`

```
<?php

namespace App\Models;

use CodeIgniter\Model;

class LedContentModel extends Model
{
    protected $table            = 'led_contents';
    protected $primaryKey       = 'led_content_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'cycle_id',
        'section_id',
        'content_title',
        'content_html',
        'content_status',
        'version_no',
        'created_by',
        'updated_by',
        'approved_by',
        'approved_at',
    ];
    protected $useTimestamps = false;

    public function getWithRelations()
    {
        return $this->select('led_contents.*, accreditation_cycles.cycle_name')
            ->join('accreditation_cycles', 'accreditation_cycles.cycle_id = led_contents.cycle_id')
            ->orderBy('led_contents.led_content_id', 'DESC')
            ->findAll();
    }
}


```

## 2. Buat `app/Controllers/LedController.php`

```
<?php

namespace App\Controllers;

use App\Models\LedContentModel;

class LedController extends BaseController
{
    protected $ledModel;
    protected $db;

    public function __construct()
    {
        $this->ledModel = new LedContentModel();
        $this->db       = \Config\Database::connect();
    }

    public function index()
    {
        return view('led/index', [
            'title'    => 'Konten LED',
            'contents' => $this->ledModel->getWithRelations(),
        ]);
    }

    public function create()
    {
        return view('led/create', [
            'title'    => 'Tambah Konten LED',
            'cycles'   => $this->db->table('accreditation_cycles')->get()->getResultArray(),
            'sections' => $this->db->table('instrument_sections')->get()->getResultArray(),
        ]);
    }

    public function store()
    {
        $rules = [
            'cycle_id'       => 'required|is_natural_no_zero',
            'section_id'     => 'required|is_natural_no_zero',
            'content_html'   => 'required',
            'content_status' => 'required|in_list[DRAFT,IN_REVIEW,APPROVED,LOCKED]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId = session()->get('user_id');
        $this->ledModel->insert([
            'cycle_id'       => $this->request->getPost('cycle_id'),
            'section_id'     => $this->request->getPost('section_id'),
            'content_title'  => $this->request->getPost('content_title') ?: null,
            'content_html'   => $this->request->getPost('content_html'),
            'content_status' => $this->request->getPost('content_status'),
            'version_no'     => 1,
            'created_by'     => $userId,
            'updated_by'     => $userId,
        ]);

        return redirect()->to('/led')->with('success', 'Konten LED berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $content = $this->ledModel->find($id);
        if (! $content) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Konten LED ID $id tidak ditemukan.");
        }

        return view('led/edit', [
            'title'    => 'Edit Konten LED',
            'content'  => $content,
            'cycles'   => $this->db->table('accreditation_cycles')->get()->getResultArray(),
            'sections' => $this->db->table('instrument_sections')->get()->getResultArray(),
        ]);
    }

    public function update($id)
    {
        $rules = [
            'cycle_id'       => 'required|is_natural_no_zero',
            'section_id'     => 'required|is_natural_no_zero',
            'content_html'   => 'required',
            'content_status' => 'required|in_list[DRAFT,IN_REVIEW,APPROVED,LOCKED]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $existing = $this->ledModel->find($id);
        $this->ledModel->update($id, [
            'cycle_id'       => $this->request->getPost('cycle_id'),
            'section_id'     => $this->request->getPost('section_id'),
            'content_title'  => $this->request->getPost('content_title') ?: null,
            'content_html'   => $this->request->getPost('content_html'),
            'content_status' => $this->request->getPost('content_status'),
            'version_no'     => ((int) ($existing['version_no'] ?? 1)) + 1,
            'updated_by'     => session()->get('user_id'),
        ]);

        return redirect()->to('/led')->with('success', 'Konten LED berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->ledModel->delete($id);
        return redirect()->to('/led')->with('success', 'Konten LED berhasil dihapus.');
    }
}


```

## 3. Buat `app/Views/led/index.php`

```
<?= $this->extend('layout/sbadmin2') ?>
<?= $this->section('content') ?>
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Konten LED</h1>
    <a href="<?= base_url('led/create') ?>" class="btn btn-sm btn-primary shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Konten LED
    </a>
</div>
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Konten LED (led_contents)</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Siklus</th>
                        <th>Section ID</th>
                        <th>Judul Konten</th>
                        <th>Versi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($contents)) : ?>
                        <tr><td colspan="7" class="text-center text-muted">Belum ada konten LED.</td></tr>
                    <?php else : ?>
                        <?php foreach ($contents as $i => $row) : ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($row['cycle_name']) ?></td>
                                <td>#<?= esc($row['section_id']) ?></td>
                                <td><?= esc($row['content_title'] ?? '-') ?></td>
                                <td>v<?= esc($row['version_no']) ?></td>
                                <td><span class="badge badge-info"><?= esc($row['content_status']) ?></span></td>
                                <td>
                                    <a href="<?= base_url('led/edit/' . $row['led_content_id']) ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                    <form action="<?= base_url('led/delete/' . $row['led_content_id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus konten LED ini?')">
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


```

## 4. Buat `app/Views/led/create.php`

```
<?= $this->extend('layout/sbadmin2') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Tambah Konten LED</h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('led/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Siklus Akreditasi</label>
                    <select name="cycle_id" class="form-control" required>
                        <option value="">-- Pilih Siklus --</option>
                        <?php foreach ($cycles as $c) : ?>
                            <option value="<?= $c['cycle_id'] ?>"><?= esc($c['cycle_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Section / Kriteria</label>
                    <select name="section_id" class="form-control" required>
                        <option value="">-- Pilih Section --</option>
                        <?php foreach ($sections as $s) : ?>
                            <option value="<?= $s['section_id'] ?>">
                                <?= esc($s['section_title'] ?? $s['section_name'] ?? $s['section_code'] ?? ('Section #' . $s['section_id'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Status</label>
                    <select name="content_status" class="form-control" required>
                        <?php foreach (['DRAFT', 'IN_REVIEW', 'APPROVED', 'LOCKED'] as $st) : ?>
                            <option value="<?= $st ?>"><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Judul Konten</label>
                <input type="text" name="content_title" class="form-control" value="<?= old('content_title') ?>">
            </div>
            <div class="form-group">
                <label>Isi Narasi LED</label>
                <textarea name="content_html" class="form-control" rows="6" required><?= old('content_html') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('led') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>


```

## 5. Buat `app/Views/led/edit.php`

```
<?= $this->extend('layout/sbadmin2') ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4 text-gray-800">Edit Konten LED</h1>
<div class="card shadow mb-4">
    <div class="card-body">
        <form action="<?= base_url('led/update/' . $content['led_content_id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label>Siklus Akreditasi</label>
                    <select name="cycle_id" class="form-control" required>
                        <?php foreach ($cycles as $c) : ?>
                            <option value="<?= $c['cycle_id'] ?>" <?= $content['cycle_id'] == $c['cycle_id'] ? 'selected' : '' ?>><?= esc($c['cycle_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Section / Kriteria</label>
                    <select name="section_id" class="form-control" required>
                        <?php foreach ($sections as $s) : ?>
                            <option value="<?= $s['section_id'] ?>" <?= $content['section_id'] == $s['section_id'] ? 'selected' : '' ?>>
                                <?= esc($s['section_title'] ?? $s['section_name'] ?? $s['section_code'] ?? ('Section #' . $s['section_id'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group col-md-4">
                    <label>Status</label>
                    <select name="content_status" class="form-control" required>
                        <?php foreach (['DRAFT', 'IN_REVIEW', 'APPROVED', 'LOCKED'] as $st) : ?>
                            <option value="<?= $st ?>" <?= $content['content_status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>Judul Konten</label>
                <input type="text" name="content_title" class="form-control" value="<?= old('content_title', $content['content_title']) ?>">
            </div>
            <div class="form-group">
                <label>Isi Narasi LED</label>
                <textarea name="content_html" class="form-control" rows="6" required><?= old('content_html', $content['content_html']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="<?= base_url('led') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>


```

## 6. Tambah Route & Link Sidebar (Anggota 4)

Di dalam group `['filter' => 'auth']` pada **`app/Config/Routes.php`**:

```
$routes->group('led', static function ($routes) {
    $routes->get('/', 'LedController::index');
    $routes->get('create', 'LedController::create');
    $routes->post('store', 'LedController::store');
    $routes->get('edit/(:num)', 'LedController::edit/$1');
    $routes->post('update/(:num)', 'LedController::update/$1');
    $routes->post('delete/(:num)', 'LedController::delete/$1');
});


```

Di **`app/Views/layout/sbadmin2.php`**, ubah link menu **Konten LED** menjadi `href="<?= base_url('led') ?>"` dan hapus `onclick="return false;"`.

Lalu push ke GitHub:

```
git add .
git commit -m "feat: tambah CRUD konten LED"
git push -u origin feat/konten-led


```
