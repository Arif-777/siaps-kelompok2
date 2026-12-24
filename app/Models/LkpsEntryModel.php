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

