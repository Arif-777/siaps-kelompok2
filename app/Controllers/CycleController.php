<?php

namespace App\Controllers;

use App\Models\AccreditationCycleModel;

class CycleController extends BaseController
{
    protected $cycleModel;
    protected $db;

    public function __construct()
    {
        $this->cycleModel = new AccreditationCycleModel();
        $this->db         = \Config\Database::connect();
    }

    public function index()
    {
        $data = [
            'title'  => 'Siklus Akreditasi',
            'cycles' => $this->cycleModel->getWithRelations(),
        ];
        return view('cycles/index', $data);
    }

    public function create()
    {
        $data = [
            'title'       => 'Tambah Siklus Akreditasi',
            'programs'    => $this->db->table('study_programs')->get()->getResultArray(),
            'units'       => $this->db->table('org_units')->get()->getResultArray(),
            'instruments' => $this->db->table('instrument_versions')->get()->getResultArray(),
        ];
        return view('cycles/create', $data);
    }

    public function store()
    {
        $rules = [
            'cycle_name'            => 'required|max_length[160]',
            'study_program_id'      => 'required|is_natural_no_zero',
            'upps_unit_id'          => 'required|is_natural_no_zero',
            'instrument_version_id' => 'required|is_natural_no_zero',
            'accreditation_year'    => 'required|integer|exact_length[4]',
            'ts_year'               => 'required|integer|exact_length[4]',
            'cycle_status'          => 'required|in_list[DRAFT,ACTIVE,ARCHIVED,CLOSED]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Cek guard: 1 program studi hanya boleh punya 1 siklus ACTIVE
        if ($this->request->getPost('cycle_status') === 'ACTIVE') {
            $exists = $this->cycleModel
                ->where('study_program_id', $this->request->getPost('study_program_id'))
                ->where('cycle_status', 'ACTIVE')
                ->first();
            if ($exists) {
                return redirect()->back()->withInput()->with('error', 'Program studi ini sudah memiliki siklus berstatus ACTIVE.');
            }
        }

        $this->cycleModel->insert([
            'study_program_id'      => $this->request->getPost('study_program_id'),
            'upps_unit_id'          => $this->request->getPost('upps_unit_id'),
            'instrument_version_id' => $this->request->getPost('instrument_version_id'),
            'cycle_name'            => $this->request->getPost('cycle_name'),
            'accreditation_year'    => $this->request->getPost('accreditation_year'),
            'ts_year'               => $this->request->getPost('ts_year'),
            'cycle_status'          => $this->request->getPost('cycle_status'),
            'application_date'      => $this->request->getPost('application_date') ?: null,
            'submission_deadline'   => $this->request->getPost('submission_deadline') ?: null,
            'archive_note'          => $this->request->getPost('archive_note') ?: null,
            'created_by'            => session()->get('user_id'),
        ]);

        return redirect()->to('/cycles')->with('success', 'Siklus akreditasi berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $cycle = $this->cycleModel->find($id);
        if (! $cycle) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Siklus ID $id tidak ditemukan.");
        }

        $data = [
            'title'       => 'Edit Siklus Akreditasi',
            'cycle'       => $cycle,
            'programs'    => $this->db->table('study_programs')->get()->getResultArray(),
            'units'       => $this->db->table('org_units')->get()->getResultArray(),
            'instruments' => $this->db->table('instrument_versions')->get()->getResultArray(),
        ];
        return view('cycles/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'cycle_name'            => 'required|max_length[160]',
            'study_program_id'      => 'required|is_natural_no_zero',
            'upps_unit_id'          => 'required|is_natural_no_zero',
            'instrument_version_id' => 'required|is_natural_no_zero',
            'accreditation_year'    => 'required|integer|exact_length[4]',
            'ts_year'               => 'required|integer|exact_length[4]',
            'cycle_status'          => 'required|in_list[DRAFT,ACTIVE,ARCHIVED,CLOSED]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ($this->request->getPost('cycle_status') === 'ACTIVE') {
            $exists = $this->cycleModel
                ->where('study_program_id', $this->request->getPost('study_program_id'))
                ->where('cycle_status', 'ACTIVE')
                ->where('cycle_id !=', $id)
                ->first();
            if ($exists) {
                return redirect()->back()->withInput()->with('error', 'Program studi ini sudah memiliki siklus lain berstatus ACTIVE.');
            }
        }

        $this->cycleModel->update($id, [
            'study_program_id'      => $this->request->getPost('study_program_id'),
            'upps_unit_id'          => $this->request->getPost('upps_unit_id'),
            'instrument_version_id' => $this->request->getPost('instrument_version_id'),
            'cycle_name'            => $this->request->getPost('cycle_name'),
            'accreditation_year'    => $this->request->getPost('accreditation_year'),
            'ts_year'               => $this->request->getPost('ts_year'),
            'cycle_status'          => $this->request->getPost('cycle_status'),
            'application_date'      => $this->request->getPost('application_date') ?: null,
            'submission_deadline'   => $this->request->getPost('submission_deadline') ?: null,
            'archive_note'          => $this->request->getPost('archive_note') ?: null,
        ]);

        return redirect()->to('/cycles')->with('success', 'Siklus akreditasi berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->cycleModel->delete($id);
        return redirect()->to('/cycles')->with('success', 'Siklus akreditasi berhasil dihapus.');
    }
}
