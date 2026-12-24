<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        // Admin default: admin@siaps.test / admin123
        $this->db->table('app_users')->insert([
            'full_name'     => 'Admin SIAPS',
            'email'         => 'admin@siaps.test',
            'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
            'role'          => 'ADMIN',
            'is_active'     => 1,
        ]);

        // UPPS Unit
        $this->db->table('org_units')->insert([
            'unit_code' => 'FTI',
            'unit_name' => 'Fakultas Teknik dan Informatika',
        ]);
        $unitId = $this->db->insertID();

        // Program Studi
        $this->db->table('study_programs')->insert([
            'org_unit_id'  => $unitId,
            'program_code' => 'TIF-S1',
            'program_name' => 'Teknik Informatika S1',
        ]);

        // Versi Instrumen IAPS 4.0
        $this->db->table('instrument_versions')->insert([
            'version_code' => 'IAPS-4.0',
            'version_name' => 'Instrumen Akreditasi Program Studi 4.0',
        ]);
        $versionId = $this->db->insertID();

        // Kriteria / Section contoh
        $this->db->table('instrument_sections')->insertBatch([
            [
                'instrument_version_id' => $versionId,
                'section_code'          => 'C1',
                'section_title'         => 'Visi, Misi, Tujuan, dan Strategi',
            ],
            [
                'instrument_version_id' => $versionId,
                'section_code'          => 'C2',
                'section_title'         => 'Tata Pamong, Tata Kelola, dan Kerjasama',
            ],
        ]);
    }
}
