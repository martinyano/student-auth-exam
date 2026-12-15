
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if ($this->hasUniqueEnrollmentIndex()) {
            return;
        }

        Schema::table('course_student', function (Blueprint $table) {
            $table->unique(['student_id', 'course_id']);
        });
    }

    public function down(): void
    {
        if (! $this->hasUniqueEnrollmentIndex()) {
            return;
        }

        Schema::table('course_student', function (Blueprint $table) {
            $table->dropUnique(['student_id', 'course_id']);
        });
    }

    private function hasUniqueEnrollmentIndex(): bool
    {
        foreach (Schema::getIndexes('course_student') as $index) {
            if ($index['name'] === 'course_student_student_id_course_id_unique') {
                return true;
            }
        }

        return false;
    }
};
