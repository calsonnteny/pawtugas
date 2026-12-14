<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\LetterRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $p = Hash::make('password');

        $admin = User::firstOrCreate(
            ['email' => 'admin@campus.test'],
            ['name' => 'Admin Akademik', 'password' => $p, 'role' => 'admin', 'nim_nip' => 'ADM001']
        );
        $dosen1 = User::firstOrCreate(
            ['email' => 'dosen@campus.test'],
            ['name' => 'Dr. Budi Santoso', 'password' => $p, 'role' => 'dosen', 'nim_nip' => '198001012005']
        );
        $dosen2 = User::firstOrCreate(
            ['email' => 'dosen2@campus.test'],
            ['name' => 'Dr. Aminah Wijaya', 'password' => $p, 'role' => 'dosen', 'nim_nip' => '198502022010']
        );
        $mahasiswa = User::firstOrCreate(
            ['email' => 'mhs@campus.test'],
            ['name' => 'Siti Mahasiswa', 'password' => $p, 'role' => 'mahasiswa', 'nim_nip' => '2210001']
        );
        $mahasiswa2 = User::firstOrCreate(
            ['email' => 'mhs2@campus.test'],
            ['name' => 'Andi Pratama', 'password' => $p, 'role' => 'mahasiswa', 'nim_nip' => '2210002']
        );

        if (LetterRequest::exists()) {
            return;
        }

        $tiga = now()->subDays(3);
        $dua = now()->subDays(2);

        $rekomendasi = LetterRequest::create([
            'user_id' => $mahasiswa->id,
            'dosen_id' => $dosen1->id,
            'type' => 'surat_rekomendasi',
            'purpose' => 'Surat rekomendasi untuk magang di PT Nusantara Teknologi.',
            'status' => 'diproses',
            'fee' => 10000,
            'created_at' => $tiga,
            'updated_at' => $dua,
        ]);

        $keterangan = LetterRequest::create([
            'user_id' => $mahasiswa->id,
            'type' => 'surat_keterangan',
            'purpose' => 'Surat keterangan tidak menderita penyakit untuk pengajuan beasiswa.',
            'status' => 'diproses',
            'fee' => 5000,
            'created_at' => now()->subDay(),
            'updated_at' => now(),
        ]);

        LetterRequest::create([
            'user_id' => $mahasiswa->id,
            'type' => 'surat_aktif_kuliah',
            'purpose' => 'Permohonan surat aktif kuliah untuk registrasi semester genap.',
            'status' => 'diajukan',
            'fee' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $legalisir = LetterRequest::create([
            'user_id' => $mahasiswa->id,
            'type' => 'legalisir',
            'purpose' => 'Legalisir ijazah dan transkrip untuk pendaftaran kerja.',
            'status' => 'ditolak',
            'admin_note' => 'Dokumen belum lengkap; mohon melengkapi scan ijazah asli.',
            'fee' => 15000,
            'created_at' => now()->subDays(4),
            'updated_at' => now()->subDays(2),
        ]);

        $andre = LetterRequest::create([
            'user_id' => $mahasiswa2->id,
            'dosen_id' => $dosen2->id,
            'type' => 'surat_rekomendasi',
            'purpose' => 'Surat rekomendasi untuk pendaftaran program pertukaran mahasiswa.',
            'status' => 'disetujui',
            'reference_no' => '002/KMP/12/2026',
            'fee' => 10000,
            'paid_at' => now()->subDays(1),
            'payment_ref' => 'SBX-000124',
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDay(),
        ]);

        LetterRequest::create([
            'user_id' => $mahasiswa2->id,
            'type' => 'surat_keterangan',
            'purpose' => 'Surat keterangan beserta untuk pendaftaran program pertukaran mahasiswa.',
            'status' => 'diajukan',
            'fee' => 5000,
            'created_at' => now()->subHours(6),
            'updated_at' => now()->subHours(6),
        ]);

        AppNotification::create([
            'user_id' => $mahasiswa->id,
            'title' => 'Status pengajuan: Surat Rekomendasi (Dosen)',
            'message' => 'Surat Rekomendasi (Dosen) kini berstatus Diproses.',
            'url' => route('letters.show', $rekomendasi),
            'read_at' => $dua,
            'created_at' => $tiga,
            'updated_at' => $dua,
        ]);

        AppNotification::create([
            'user_id' => $mahasiswa->id,
            'title' => 'Status pengajuan: Legalisir Dokumen',
            'message' => 'Legalisir Dokumen kini berstatus Ditolak. Catatan: Dokumen belum lengkap.',
            'url' => route('letters.show', $legalisir),
            'read_at' => now()->subDays(2),
            'created_at' => now()->subDays(3),
            'updated_at' => now()->subDays(2),
        ]);

        AppNotification::create([
            'user_id' => $mahasiswa->id,
            'title' => 'Status pengajuan: Surat Keterangan',
            'message' => 'Surat Keterangan kini berstatus Diproses.',
            'url' => route('letters.show', $keterangan),
            'created_at' => now()->subDay(),
            'updated_at' => now(),
        ]);

        AppNotification::create([
            'user_id' => $dosen1->id,
            'title' => 'Pengajuan baru',
            'message' => 'Siti Mahasiswa mengajukan Surat Rekomendasi (Dosen).',
            'url' => route('letters.show', $rekomendasi),
            'read_at' => $dua,
            'created_at' => $tiga,
            'updated_at' => $dua,
        ]);

        AppNotification::create([
            'user_id' => $admin->id,
            'title' => 'Pengajuan baru',
            'message' => 'Andi Pratama mengajukan Surat Keterangan.',
            'url' => route('letters.show', LetterRequest::latest('id')->firstOrFail()),
            'created_at' => now()->subHours(6),
            'updated_at' => now()->subHours(6),
        ]);
    }
}