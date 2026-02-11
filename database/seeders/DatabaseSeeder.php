<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\KategoriSarpras;
use App\Models\Sarpras;
use App\Models\Peminjaman;
use App\Models\Pengaduan;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Users
        $admin = User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@sekolah.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'nip_nis' => '198501012010011001',
        ]);

        $petugas = User::create([
            'name' => 'Budi Santoso',
            'username' => 'petugas',
            'email' => 'petugas@sekolah.id',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
            'phone' => '081234567891',
            'nip_nis' => '199001012015011001',
        ]);

        $guru = User::create([
            'name' => 'Siti Aminah',
            'username' => 'guru1',
            'email' => 'guru1@sekolah.id',
            'password' => Hash::make('password123'),
            'role' => 'pengguna',
            'phone' => '081234567892',
            'nip_nis' => '198801012012012001',
        ]);

        $siswa = User::create([
            'name' => 'Dion Pado',
            'username' => 'siswa1',
            'email' => 'siswa1@sekolah.id',
            'password' => Hash::make('password123'),
            'role' => 'pengguna',
            'phone' => '081234567893',
            'nip_nis' => '12345',
        ]);

        // Create Kategori
        $kategoriLab = KategoriSarpras::create([
            'nama' => 'Alat Laboratorium',
            'deskripsi' => 'Peralatan untuk kegiatan praktikum di laboratorium',
        ]);

        $kategoriTIK = KategoriSarpras::create([
            'nama' => 'Perangkat TIK',
            'deskripsi' => 'Komputer, laptop, proyektor dan perangkat teknologi lainnya',
        ]);

        $kategoriBuku = KategoriSarpras::create([
            'nama' => 'Buku & Referensi',
            'deskripsi' => 'Buku pelajaran, referensi, dan koleksi perpustakaan',
        ]);

        $kategoriFurniture = KategoriSarpras::create([
            'nama' => 'Furniture',
            'deskripsi' => 'Meja, kursi, lemari dan perabotan lainnya',
        ]);

        $kategoriOlahraga = KategoriSarpras::create([
            'nama' => 'Peralatan Olahraga',
            'deskripsi' => 'Bola, net, raket dan alat olahraga lainnya',
        ]);

        // Create Sarpras
        $proyektor = Sarpras::create([
            'kode' => 'TIK-0001',
            'nama' => 'Proyektor Epson EB-X51',
            'kategori_id' => $kategoriTIK->id,
            'lokasi' => 'Gudang TIK',
            'jumlah_stok' => 5,
            'kondisi' => 'baik',
            'deskripsi' => 'Proyektor dengan resolusi XGA, brightness 3800 lumens',
            'tanggal_perolehan' => '2023-01-15',
            'nilai_perolehan' => 8500000,
        ]);

        $laptop = Sarpras::create([
            'kode' => 'TIK-0002',
            'nama' => 'Laptop ASUS VivoBook',
            'kategori_id' => $kategoriTIK->id,
            'lokasi' => 'Lab Komputer 1',
            'jumlah_stok' => 20,
            'kondisi' => 'baik',
            'deskripsi' => 'Laptop Intel Core i5, RAM 8GB, SSD 512GB',
            'tanggal_perolehan' => '2023-06-20',
            'nilai_perolehan' => 12000000,
        ]);

        $multimeter = Sarpras::create([
            'kode' => 'LAB-0001',
            'nama' => 'Multimeter Digital',
            'kategori_id' => $kategoriLab->id,
            'lokasi' => 'Lab Elektronika',
            'jumlah_stok' => 15,
            'kondisi' => 'baik',
            'deskripsi' => 'Alat ukur listrik digital dengan fitur lengkap',
            'tanggal_perolehan' => '2022-08-10',
            'nilai_perolehan' => 350000,
        ]);

        $mikrokontroler = Sarpras::create([
            'kode' => 'LAB-0002',
            'nama' => 'Arduino Uno Kit',
            'kategori_id' => $kategoriLab->id,
            'lokasi' => 'Lab RPL',
            'jumlah_stok' => 25,
            'kondisi' => 'baik',
            'deskripsi' => 'Kit Arduino Uno dengan sensor dan komponen dasar',
            'tanggal_perolehan' => '2024-01-05',
            'nilai_perolehan' => 250000,
        ]);

        $bukuPemrograman = Sarpras::create([
            'kode' => 'BUK-0001',
            'nama' => 'Buku Pemrograman Web PHP',
            'kategori_id' => $kategoriBuku->id,
            'lokasi' => 'Perpustakaan',
            'jumlah_stok' => 10,
            'kondisi' => 'baik',
            'deskripsi' => 'Buku panduan pemrograman web dengan PHP dan MySQL',
            'tanggal_perolehan' => '2023-03-15',
            'nilai_perolehan' => 85000,
        ]);

        $bolaVoli = Sarpras::create([
            'kode' => 'OLR-0001',
            'nama' => 'Bola Voli Mikasa',
            'kategori_id' => $kategoriOlahraga->id,
            'lokasi' => 'Gudang Olahraga',
            'jumlah_stok' => 8,
            'kondisi' => 'baik',
            'deskripsi' => 'Bola voli standar kompetisi',
            'tanggal_perolehan' => '2024-02-01',
            'nilai_perolehan' => 450000,
        ]);

        // Sarpras dengan kondisi rusak
        Sarpras::create([
            'kode' => 'TIK-0003',
            'nama' => 'Proyektor BenQ',
            'kategori_id' => $kategoriTIK->id,
            'lokasi' => 'Gudang TIK',
            'jumlah_stok' => 2,
            'kondisi' => 'cacat',
            'deskripsi' => 'Lampu proyektor mulai redup, perlu pembersihan (Butuh Maintenance)',
            'tanggal_perolehan' => '2020-05-10',
            'nilai_perolehan' => 7500000,
        ]);

        Sarpras::create([
            'kode' => 'LAB-0003',
            'nama' => 'Osiloskop Analog',
            'kategori_id' => $kategoriLab->id,
            'lokasi' => 'Lab Elektronika',
            'jumlah_stok' => 3,
            'kondisi' => 'rusak',
            'deskripsi' => 'Layar tidak berfungsi, perlu dikirim ke service center',
            'tanggal_perolehan' => '2018-01-20',
            'nilai_perolehan' => 5000000,
        ]);

        // Create sample Peminjaman
        $peminjaman1 = Peminjaman::create([
            'kode_peminjaman' => 'PJM-20260127-0001',
            'user_id' => $guru->id,
            'sarpras_id' => $proyektor->id,
            'jumlah' => 1,
            'tgl_pinjam' => Carbon::today(),
            'tgl_kembali_rencana' => Carbon::today()->addDays(3),
            'tujuan' => 'Untuk presentasi materi di kelas XII RPL',
            'status' => 'menunggu',
        ]);

        $peminjaman2 = Peminjaman::create([
            'kode_peminjaman' => 'PJM-20260126-0001',
            'user_id' => $siswa->id,
            'sarpras_id' => $mikrokontroler->id,
            'jumlah' => 2,
            'tgl_pinjam' => Carbon::yesterday(),
            'tgl_kembali_rencana' => Carbon::today()->addDays(7),
            'tujuan' => 'Untuk project tugas akhir sistem IoT',
            'status' => 'disetujui',
            'approved_by' => $petugas->id,
            'approved_at' => Carbon::yesterday(),
        ]);

        // Create sample Pengaduan
        Pengaduan::create([
            'user_id' => $guru->id,
            'judul' => 'AC Ruang Kelas XI RPL Tidak Dingin',
            'deskripsi' => 'AC di ruang kelas XI RPL hanya mengeluarkan angin tapi tidak dingin. Sudah 3 hari kondisinya seperti ini. Mohon segera diperbaiki karena mengganggu proses belajar mengajar.',
            'lokasi' => 'Ruang Kelas XI RPL',
            'jenis_sarpras' => 'AC',
            'status' => 'menunggu',
            'prioritas' => 'tinggi',
        ]);

        Pengaduan::create([
            'user_id' => $siswa->id,
            'judul' => 'Kursi di Lab Komputer 2 Patah',
            'deskripsi' => 'Ada 3 kursi di Lab Komputer 2 yang kakinya patah. Berbahaya jika diduduki.',
            'lokasi' => 'Lab Komputer 2',
            'jenis_sarpras' => 'Kursi',
            'status' => 'diproses',
            'prioritas' => 'sedang',
        ]);

        echo "Database seeded successfully!\n";
        echo "Login credentials:\n";
        echo "Admin: admin / password123\n";
        echo "Petugas: petugas / password123\n";
        echo "Guru: guru1 / password123\n";
        echo "Siswa: siswa1 / password123\n";
    }
}
