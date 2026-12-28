<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDateSpecificSditWorkHours extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE sdit_work_calendar
            ADD COLUMN start_time TIME NULL AFTER allow_afternoon_entry,
            ADD COLUMN end_time TIME NULL AFTER start_time,
            ADD COLUMN late_after_minutes SMALLINT NULL AFTER end_time");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE sdit_work_calendar
            DROP COLUMN late_after_minutes,
            DROP COLUMN end_time,
            DROP COLUMN start_time");
    }
}
