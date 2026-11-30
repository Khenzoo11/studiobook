<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('studio_types', 'name')) {
            Schema::table('studio_types', function (Blueprint $table) {
                $table->string('name', 100);
            });
        }

        if (!Schema::hasColumn('studio_types', 'description')) {
            Schema::table('studio_types', function (Blueprint $table) {
                $table->text('description')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data tetap aman.
    }
};
