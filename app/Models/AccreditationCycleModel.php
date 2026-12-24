<?php

namespace App\Models;

use CodeIgniter\Model;

class AccreditationCycleModel extends Model
{
    protected $table            = 'accreditation_cycles';
    protected $primaryKey       = 'cycle_id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'study_program_id',
        'upps_unit_id',
        'instrument_version_id',
        'cycle_name',
        'accreditation_year',
        'ts_year',
        'cycle_status',
        'application_date',
        'submission_deadline',
        'archive_note',
        'created_by',
    ];
    protected $useTimestamps = false;

    public function getWithRelations()
    {
        return $this->select('accreditation_cycles.*, study_programs.program_name, org_units.unit_name, instrument_versions.version_name, app_users.full_name as creator_name')
            ->join('study_programs', 'study_programs.study_program_id = accreditation_cycles.study_program_id')
            ->join('org_units', 'org_units.org_unit_id = accreditation_cycles.upps_unit_id')
            ->join('instrument_versions', 'instrument_versions.instrument_version_id = accreditation_cycles.instrument_version_id')
            ->join('app_users', 'app_users.user_id = accreditation_cycles.created_by', 'left')
            ->orderBy('accreditation_cycles.cycle_id', 'DESC')
            ->findAll();
    }
}
