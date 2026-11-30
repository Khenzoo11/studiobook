<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('bookings', 'user_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->restrictOnDelete();
            });
        }

        if (!Schema::hasColumn('bookings', 'studio_id')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->foreignId('studio_id')
                    ->constrained('studios')
                    ->restrictOnDelete();
            });
        }

        if (!Schema::hasColumn('bookings', 'booking_date')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->date('booking_date');
            });
        }

        if (!Schema::hasColumn('bookings', 'start_time')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->time('start_time');
            });
        }

        if (!Schema::hasColumn('bookings', 'end_time')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->time('end_time');
            });
        }

        if (!Schema::hasColumn('bookings', 'duration_hours')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->decimal('duration_hours', 5, 2)->default(0);
            });
        }

        if (!Schema::hasColumn('bookings', 'total_cost')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->decimal('total_cost', 12, 2)->default(0);
            });
        }

        if (!Schema::hasColumn('bookings', 'dp_proof')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('dp_proof')->nullable();
            });
        }

        if (!Schema::hasColumn('bookings', 'status')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('status')->default('pending');
            });
        }

        if (!Schema::hasColumn('bookings', 'notes')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->text('notes')->nullable();
            });
        }

        if (!Schema::hasColumn('bookings', 'rejection_reason')) {
            Schema::table('bookings', function (Blueprint $table) {
                $table->text('rejection_reason')->nullable();
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom agar data tetap aman.
    }
};
