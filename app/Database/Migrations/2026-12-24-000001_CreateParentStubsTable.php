<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabel induk (prasyarat Foreign Key dari Kelompok2.sql).
 * Jika sudah mengimpor tabel induk dari Kelompok 1, lewati file migrasi ini
 * atau pastikan nama kolom PK sesuai.
 */
class CreateParentStubsTable extends Migration
{
    public function up()
    {
        // 1. app_users (dipakai untuk Login & Register + FK created_by/entered_by/verified_by)
        $this->forge->addField([
            'user_id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'full_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'password_hash' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['ADMIN', 'TIM_AKREDITASI', 'VERIFIKATOR'],
                'default'    => 'TIM_AKREDITASI',
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('user_id', true);
        $this->forge->addUniqueKey('email', 'uq_app_users_email');
        $this->forge->createTable('app_users', true, ['ENGINE' => 'InnoDB']);

        // 2. org_units
        $this->forge->addField([
            'org_unit_id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'unit_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'unit_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 160,
            ],
        ]);
        $this->forge->addKey('org_unit_id', true);
        $this->forge->createTable('org_units', true, ['ENGINE' => 'InnoDB']);

        // 3. study_programs
        $this->forge->addField([
            'study_program_id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'org_unit_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'program_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'program_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 160,
            ],
        ]);
        $this->forge->addKey('study_program_id', true);
        $this->forge->addForeignKey('org_unit_id', 'org_units', 'org_unit_id', 'CASCADE', 'RESTRICT', 'fk_program_unit');
        $this->forge->createTable('study_programs', true, ['ENGINE' => 'InnoDB']);

        // 4. instrument_versions
        $this->forge->addField([
            'instrument_version_id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'version_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'version_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 160,
            ],
        ]);
        $this->forge->addKey('instrument_version_id', true);
        $this->forge->createTable('instrument_versions', true, ['ENGINE' => 'InnoDB']);

        // 5. instrument_sections
        $this->forge->addField([
            'section_id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'instrument_version_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'section_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'section_title' => [
                'type'       => 'VARCHAR',
                'constraint' => 240,
            ],
        ]);
        $this->forge->addKey('section_id', true);
        $this->forge->addForeignKey('instrument_version_id', 'instrument_versions', 'instrument_version_id', 'CASCADE', 'RESTRICT', 'fk_section_version');
        $this->forge->createTable('instrument_sections', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('instrument_sections', true);
        $this->forge->dropTable('instrument_versions', true);
        $this->forge->dropTable('study_programs', true);
        $this->forge->dropTable('org_units', true);
        $this->forge->dropTable('app_users', true);
    }
}
