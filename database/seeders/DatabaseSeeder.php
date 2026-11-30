<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudioType;
use App\Models\Studio;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Membuat Akun Admin
        |--------------------------------------------------------------------------
        */

        User::updateOrCreate(
            ['email' => 'admin@studiobook.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 2. Membuat Akun User
        |--------------------------------------------------------------------------
        */

        User::updateOrCreate(
            ['email' => 'user1@studiobook.test'],
            [
                'name' => 'User Pertama',
                'password' => Hash::make('User12345'),
                'role' => 'user',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user2@studiobook.test'],
            [
                'name' => 'User Kedua',
                'password' => Hash::make('User12345'),
                'role' => 'user',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 3. Membuat Kategori Studio
        |--------------------------------------------------------------------------
        */

        $band = StudioType::updateOrCreate(
            ['name' => 'Studio Band'],
            [
                'description' => 'Studio untuk latihan dan bermain musik bersama band.',
            ]
        );

        $recording = StudioType::updateOrCreate(
            ['name' => 'Studio Recording'],
            [
                'description' => 'Studio untuk rekaman vokal dan instrumen musik.',
            ]
        );

        $podcast = StudioType::updateOrCreate(
            ['name' => 'Studio Podcast'],
            [
                'description' => 'Studio untuk rekaman podcast dan konten audio.',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | 4. Membuat Data Studio Awal
        |--------------------------------------------------------------------------
        */

        Studio::updateOrCreate(
            ['name' => 'Studio Band A'],
            [
                'studio_type_id' => $band->id,
                'description' => 'Studio latihan band dengan fasilitas alat musik lengkap.',
                'hourly_rate' => 100000,
                'capacity' => 6,
                'status' => 'active',
            ]
        );

        Studio::updateOrCreate(
            ['name' => 'Studio Recording A'],
            [
                'studio_type_id' => $recording->id,
                'description' => 'Studio rekaman dengan fasilitas audio recording.',
                'hourly_rate' => 150000,
                'capacity' => 4,
                'status' => 'active',
            ]
        );

        Studio::updateOrCreate(
            ['name' => 'Studio Podcast A'],
            [
                'studio_type_id' => $podcast->id,
                'description' => 'Studio podcast dengan fasilitas mikrofon dan mixer.',
                'hourly_rate' => 125000,
                'capacity' => 4,
                'status' => 'active',
            ]
        );
    }
}
