
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if ($this->hasUniqueNameIndex()) {
            return;
        }

        Schema::table('departments', function (Blueprint $table) {
            $table->unique('name');
        });
    }

    public function down(): void
    {
        if (! $this->hasUniqueNameIndex()) {
            return;
        }

        Schema::table('departments', function (Blueprint $table) {
            $table->dropUnique(['name']);
        });
    }

    private function hasUniqueNameIndex(): bool
    {
        foreach (Schema::getIndexes('departments') as $index) {
            if ($index['name'] === 'departments_name_unique') {
                return true;
            }
        }

        return false;
    }
};
