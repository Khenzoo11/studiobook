<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('studios', 'studio_type_id')) {
            Schema::table('studios', function (Blueprint $table) {
                $table->foreignId('studio_type_id')
                    ->constrained('studio_types')
                    ->restrictOnDelete();
            });
        }

        if (!Schema::hasColumn('studios', 'name')) {
            Schema::table('studios', function (Blueprint $table) {
                $table->string('name', 150);
            });
        }

        if (!Schema::hasColumn('studios', 'description')) {
            Schema::table('studios', function (Blueprint $table) {
                $table->text('description')->nullable();
            });
        }

        if (!Schema::hasColumn('studios', 'hourly_rate')) {
            Schema::table('studios', function (Blueprint $table) {
                $table->decimal('hourly_rate', 12, 2)->default(0);
            });
        }

        if (!Schema::hasColumn('studios', 'capacity')) {
            Schema::table('studios', function (Blueprint $table) {
                $table->unsignedSmallInteger('capacity')->default(1);
            });
        }

        if (!Schema::hasColumn('studios', 'image')) {
            Schema::table('studios', function (Blueprint $table) {
                $table->string('image')->nullable();
            });
        }

        if (!Schema::hasColumn('studios', 'status')) {
            Schema::table('studios', function (Blueprint $table) {
                $table->string('status')->default('active');
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data tetap aman.
    }
};
