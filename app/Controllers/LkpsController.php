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

