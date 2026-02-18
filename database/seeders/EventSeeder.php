<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get an admin for seeding
        $admin = Admin::first();

        if (!$admin) {
            $this->command->warn('⚠️ Belum ada admin. Buat admin terlebih dahulu!');
            return;
        }

        // Create test events
        Event::create([
            'admin_id' => $admin->id,
            'judul' => 'Turnamen Futsal Bypass 2026',
            'tanggal_mulai' => '2026-02-18',
            'tanggal_selesai' => '2026-02-25',
            'status' => 'berlangsung',
            'region' => 'bypass',
            'deskripsi' => 'Turnamen futsal tahunan dengan peserta terbaik dari berbagai lapangan.',
            'gambar' => 'event/test1.jpg',
            'link' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ]);

        Event::create([
            'admin_id' => $admin->id,
            'judul' => 'Kelas Master Futsal',
            'tanggal_mulai' => '2026-03-01',
            'tanggal_selesai' => '2026-03-10',
            'status' => 'akan_datang',
            'region' => 'bypass',
            'deskripsi' => 'Kelas pelatihan futsal dari pelatih profesional.',
            'gambar' => 'event/test2.jpg',
            'link' => null,
        ]);

        Event::create([
            'admin_id' => $admin->id,
            'judul' => 'Liga Futsal Ulak Karang',
            'tanggal_mulai' => '2026-02-10',
            'tanggal_selesai' => '2026-02-17',
            'status' => 'berlangsung',
            'region' => 'ulakkarang',
            'deskripsi' => 'Liga futsal di kawasan Ulak Karang dengan system kompetisi round-robin.',
            'gambar' => 'event/test3.jpg',
            'link' => 'https://wa.me/6289508839313',
        ]);

        $this->command->info('✅ Test events berhasil dibuat!');
    }
}
