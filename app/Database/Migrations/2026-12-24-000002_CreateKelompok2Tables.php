<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Seluruh 9 tabel dari Kelompok2.sql (database siaps_iaps4).
 */
class CreateKelompok2Tables extends Migration
{
    public function up()
    {
        // 1. instrument_elements
        $this->forge->addField([
            'element_id'            => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'instrument_version_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'section_id'            => ['type' => 'BIGINT', 'unsigned' => true],
            'element_no'            => ['type' => 'SMALLINT', 'unsigned' => true],
            'element_code'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'element_title'         => ['type' => 'VARCHAR', 'constraint' => 300],
            'indicator_text'        => ['type' => 'TEXT'],
            'lkps_reference'        => ['type' => 'VARCHAR', 'constraint' => 180, 'null' => true],
            'source_page'           => ['type' => 'SMALLINT', 'unsigned' => true],
            'scoring_note'          => ['type' => 'TEXT', 'null' => true],
            'is_active'             => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addKey('element_id', true);
        $this->forge->addUniqueKey(['instrument_version_id', 'element_no'], 'uq_element_no');
        $this->forge->addUniqueKey(['instrument_version_id', 'element_code'], 'uq_element_code');
        $this->forge->addForeignKey('instrument_version_id', 'instrument_versions', 'instrument_version_id', 'RESTRICT', 'RESTRICT', 'fk_element_version');
        $this->forge->addForeignKey('section_id', 'instrument_sections', 'section_id', 'RESTRICT', 'RESTRICT', 'fk_element_section');
        $this->forge->createTable('instrument_elements', true, ['ENGINE' => 'InnoDB']);

        // 2. instrument_score_guides
        $this->forge->addField([
            'score_guide_id'  => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'element_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'score_value'     => ['type' => 'TINYINT', 'unsigned' => true],
            'descriptor_text' => ['type' => 'TEXT', 'null' => true],
            'reference_note'  => ['type' => 'VARCHAR', 'constraint' => 500],
        ]);
        $this->forge->addKey('score_guide_id', true);
        $this->forge->addUniqueKey(['element_id', 'score_value'], 'uq_element_score');
        $this->forge->addForeignKey('element_id', 'instrument_elements', 'element_id', 'RESTRICT', 'RESTRICT', 'fk_score_guide_element');
        $this->forge->createTable('instrument_score_guides', true, ['ENGINE' => 'InnoDB']);

        // Tambah CHECK constraint score_value BETWEEN 0 AND 4 (MySQL 8+)
        // $this->db->query("ALTER TABLE instrument_score_guides ADD CONSTRAINT chk_score_guide_value CHECK (score_value BETWEEN 0 AND 4)");
        // 3. accreditation_cycles (menggunakan SQL langsung karena ada GENERATED COLUMN)
        $this->db->query("
            CREATE TABLE IF NOT EXISTS accreditation_cycles (
                cycle_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                study_program_id BIGINT UNSIGNED NOT NULL,
                upps_unit_id BIGINT UNSIGNED NOT NULL,
                instrument_version_id BIGINT UNSIGNED NOT NULL,
                cycle_name VARCHAR(160) NOT NULL,
                accreditation_year SMALLINT UNSIGNED NOT NULL,
                ts_year SMALLINT UNSIGNED NOT NULL,
                cycle_status ENUM('DRAFT','ACTIVE','ARCHIVED','CLOSED') NOT NULL DEFAULT 'DRAFT',
                application_date DATE NULL,
                submission_deadline DATE NULL,
                archived_at DATETIME NULL,
                archive_note TEXT NULL,
                created_by BIGINT UNSIGNED NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                active_program_guard BIGINT UNSIGNED
                  GENERATED ALWAYS AS (CASE WHEN cycle_status = 'ACTIVE' THEN study_program_id ELSE NULL END) STORED,
                UNIQUE KEY uq_one_active_cycle_per_program (active_program_guard),
                CONSTRAINT fk_cycle_program FOREIGN KEY (study_program_id) REFERENCES study_programs(study_program_id),
                CONSTRAINT fk_cycle_upps FOREIGN KEY (upps_unit_id) REFERENCES org_units(org_unit_id),
                CONSTRAINT fk_cycle_instrument FOREIGN KEY (instrument_version_id) REFERENCES instrument_versions(instrument_version_id),
                CONSTRAINT fk_cycle_creator FOREIGN KEY (created_by) REFERENCES app_users(user_id)
            ) ENGINE=InnoDB
        ");

        // 4. cycle_reporting_periods
        $this->forge->addField([
            'reporting_period_id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'cycle_id'            => ['type' => 'BIGINT', 'unsigned' => true],
            'period_code'         => ['type' => 'VARCHAR', 'constraint' => 12],
            'calendar_year'       => ['type' => 'SMALLINT', 'unsigned' => true],
            'period_label'        => ['type' => 'VARCHAR', 'constraint' => 40],
        ]);
        $this->forge->addKey('reporting_period_id', true);
        $this->forge->addUniqueKey(['cycle_id', 'period_code'], 'uq_cycle_period_code');
        $this->forge->addUniqueKey(['cycle_id', 'calendar_year'], 'uq_cycle_calendar_year');
        $this->forge->addForeignKey('cycle_id', 'accreditation_cycles', 'cycle_id', 'RESTRICT', 'RESTRICT', 'fk_period_cycle');
        $this->forge->createTable('cycle_reporting_periods', true, ['ENGINE' => 'InnoDB']);

        // 5. lkps_table_catalog
        $this->forge->addField([
            'lkps_table_id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'instrument_version_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'table_code'            => ['type' => 'VARCHAR', 'constraint' => 30],
            'table_title'           => ['type' => 'VARCHAR', 'constraint' => 240],
            'data_area'             => ['type' => 'VARCHAR', 'constraint' => 100],
            'reporting_window'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'form_schema'           => ['type' => 'JSON', 'null' => true],
            'source_page'           => ['type' => 'SMALLINT', 'unsigned' => true, 'null' => true],
            'sort_order'            => ['type' => 'SMALLINT', 'unsigned' => true],
        ]);
        $this->forge->addKey('lkps_table_id', true);
        $this->forge->addUniqueKey(['instrument_version_id', 'table_code'], 'uq_lkps_table_code');
        $this->forge->addForeignKey('instrument_version_id', 'instrument_versions', 'instrument_version_id', 'RESTRICT', 'RESTRICT', 'fk_lkps_catalog_version');
        $this->forge->createTable('lkps_table_catalog', true, ['ENGINE' => 'InnoDB']);

        // 6. lkps_entries
        $this->forge->addField([
            'lkps_entry_id'       => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'cycle_id'            => ['type' => 'BIGINT', 'unsigned' => true],
            'lkps_table_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'reporting_period_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'period_label'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'record_no'           => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'row_title'           => ['type' => 'VARCHAR', 'constraint' => 240, 'null' => true],
            'data_payload'        => ['type' => 'JSON'],
            'entry_status'        => ['type' => 'ENUM', 'constraint' => ['DRAFT', 'SUBMITTED', 'VERIFIED', 'REJECTED'], 'default' => 'DRAFT'],
            'entered_by'          => ['type' => 'BIGINT', 'unsigned' => true],
            'verified_by'         => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'verified_at'         => ['type' => 'DATETIME', 'null' => true],
            'created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('lkps_entry_id', true);
        $this->forge->addUniqueKey(['cycle_id', 'lkps_table_id', 'period_label', 'record_no'], 'uq_lkps_record');
        $this->forge->addForeignKey('cycle_id', 'accreditation_cycles', 'cycle_id', 'RESTRICT', 'RESTRICT', 'fk_lkps_entry_cycle');
        $this->forge->addForeignKey('lkps_table_id', 'lkps_table_catalog', 'lkps_table_id', 'RESTRICT', 'RESTRICT', 'fk_lkps_entry_table');
        $this->forge->addForeignKey('reporting_period_id', 'cycle_reporting_periods', 'reporting_period_id', 'RESTRICT', 'RESTRICT', 'fk_lkps_entry_period');
        $this->forge->addForeignKey('entered_by', 'app_users', 'user_id', 'RESTRICT', 'RESTRICT', 'fk_lkps_entry_user');
        $this->forge->addForeignKey('verified_by', 'app_users', 'user_id', 'RESTRICT', 'RESTRICT', 'fk_lkps_entry_verifier');
        $this->forge->createTable('lkps_entries', true, ['ENGINE' => 'InnoDB']);

        // 7. lkps_entry_revisions
        $this->forge->addField([
            'lkps_revision_id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'lkps_entry_id'    => ['type' => 'BIGINT', 'unsigned' => true],
            'revision_no'      => ['type' => 'INT', 'unsigned' => true],
            'data_snapshot'    => ['type' => 'JSON'],
            'change_note'      => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'changed_by'       => ['type' => 'BIGINT', 'unsigned' => true],
            'changed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('lkps_revision_id', true);
        $this->forge->addUniqueKey(['lkps_entry_id', 'revision_no'], 'uq_lkps_revision');
        $this->forge->addForeignKey('lkps_entry_id', 'lkps_entries', 'lkps_entry_id', 'RESTRICT', 'RESTRICT', 'fk_lkps_revision_entry');
        $this->forge->addForeignKey('changed_by', 'app_users', 'user_id', 'RESTRICT', 'RESTRICT', 'fk_lkps_revision_user');
        $this->forge->createTable('lkps_entry_revisions', true, ['ENGINE' => 'InnoDB']);

        // 8. led_contents
        $this->forge->addField([
            'led_content_id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'cycle_id'       => ['type' => 'BIGINT', 'unsigned' => true],
            'section_id'     => ['type' => 'BIGINT', 'unsigned' => true],
            'content_title'  => ['type' => 'VARCHAR', 'constraint' => 240, 'null' => true],
            'content_html'   => ['type' => 'LONGTEXT'],
            'content_status' => ['type' => 'ENUM', 'constraint' => ['DRAFT', 'IN_REVIEW', 'APPROVED', 'LOCKED'], 'default' => 'DRAFT'],
            'version_no'     => ['type' => 'INT', 'unsigned' => true, 'default' => 1],
            'created_by'     => ['type' => 'BIGINT', 'unsigned' => true],
            'updated_by'     => ['type' => 'BIGINT', 'unsigned' => true],
            'approved_by'    => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'approved_at'    => ['type' => 'DATETIME', 'null' => true],
            'created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP',
            'updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('led_content_id', true);
        $this->forge->addUniqueKey(['cycle_id', 'section_id'], 'uq_led_cycle_section');
        $this->forge->addForeignKey('cycle_id', 'accreditation_cycles', 'cycle_id', 'RESTRICT', 'RESTRICT', 'fk_led_cycle');
        $this->forge->addForeignKey('section_id', 'instrument_sections', 'section_id', 'RESTRICT', 'RESTRICT', 'fk_led_section');
        $this->forge->addForeignKey('created_by', 'app_users', 'user_id', 'RESTRICT', 'RESTRICT', 'fk_led_creator');
        $this->forge->addForeignKey('updated_by', 'app_users', 'user_id', 'RESTRICT', 'RESTRICT', 'fk_led_updater');
        $this->forge->addForeignKey('approved_by', 'app_users', 'user_id', 'RESTRICT', 'RESTRICT', 'fk_led_approver');
        $this->forge->createTable('led_contents', true, ['ENGINE' => 'InnoDB']);

        // 9. led_content_revisions
        $this->forge->addField([
            'led_revision_id'  => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'led_content_id'   => ['type' => 'BIGINT', 'unsigned' => true],
            'revision_no'      => ['type' => 'INT', 'unsigned' => true],
            'content_snapshot' => ['type' => 'LONGTEXT'],
            'change_note'      => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'changed_by'       => ['type' => 'BIGINT', 'unsigned' => true],
            'changed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP',
        ]);
        $this->forge->addKey('led_revision_id', true);
        $this->forge->addUniqueKey(['led_content_id', 'revision_no'], 'uq_led_revision');
        $this->forge->addForeignKey('led_content_id', 'led_contents', 'led_content_id', 'RESTRICT', 'RESTRICT', 'fk_led_revision_content');
        $this->forge->addForeignKey('changed_by', 'app_users', 'user_id', 'RESTRICT', 'RESTRICT', 'fk_led_revision_user');
        $this->forge->createTable('led_content_revisions', true, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        $this->forge->dropTable('led_content_revisions', true);
        $this->forge->dropTable('led_contents', true);
        $this->forge->dropTable('lkps_entry_revisions', true);
        $this->forge->dropTable('lkps_entries', true);
        $this->forge->dropTable('lkps_table_catalog', true);
        $this->forge->dropTable('cycle_reporting_periods', true);
        $this->forge->dropTable('accreditation_cycles', true);
        $this->forge->dropTable('instrument_score_guides', true);
        $this->forge->dropTable('instrument_elements', true);
    }
}
