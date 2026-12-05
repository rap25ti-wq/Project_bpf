<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(['email' => 'admin@kebun.test'], [
            'name' => 'Administrator', 'username' => 'admin', 'password' => 'password',
            'role' => 'admin', 'is_active' => true,
        ]);

        $p1 = User::updateOrCreate(['id_pelaksana' => 'PLK-001'], [
            'name' => 'Budi Santoso', 'phone' => '081234567890', 'password' => 'pelaksana123',
            'role' => 'pelaksana', 'is_active' => true,
        ]);
        $p2 = User::updateOrCreate(['id_pelaksana' => 'PLK-002'], [
            'name' => 'Siti Aminah', 'phone' => '081298765432', 'password' => 'pelaksana123',
            'role' => 'pelaksana', 'is_active' => true,
        ]);

        $a = Block::updateOrCreate(['kode' => 'BLK-A1'], [
            'nama' => 'Blok A1', 'lokasi' => 'Sisi utara dekat gudang', 'luas' => 2.5,
            'komoditas' => 'Kelapa Sawit', 'status' => 'aktif',
        ]);
        $b = Block::updateOrCreate(['kode' => 'BLK-B1'], [
            'nama' => 'Blok B1', 'lokasi' => 'Dekat sungai', 'luas' => 1.8,
            'komoditas' => 'Karet', 'status' => 'aktif',
        ]);

        if (Schedule::count() === 0) {
            $s1 = Schedule::create([
                'block_id' => $a->id, 'jenis' => 'Pemupukan', 'judul' => 'Pemupukan NPK Blok A1',
                'instruksi' => 'Gunakan 2 kg NPK per pohon, tebar melingkar 1 meter dari batang.',
                'tanggal' => today(), 'tenggat' => today()->addDays(3), 'created_by' => $admin->id,
            ]);
            $s1->assignments()->createMany([['user_id' => $p1->id], ['user_id' => $p2->id]]);

            $s2 = Schedule::create([
                'block_id' => $b->id, 'jenis' => 'Pemangkasan', 'judul' => 'Pemangkasan ranting Blok B1',
                'instruksi' => 'Pangkas ranting kering dan sakit. Foto bagian yang dipangkas.',
                'tanggal' => today(), 'tenggat' => today()->addDays(5), 'created_by' => $admin->id,
            ]);
            $s2->assignments()->create(['user_id' => $p1->id]);
        }
    }
}