<?php

namespace Database\Seeders;

use App\Models\Rombel;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\Peran;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    private const NAMA_LAKI = [
        'Ahmad Fauzan', 'Bagas Pratama', 'Bima Aditya', 'Cahyo Nugroho', 'Dani Saputra',
        'Dimas Anggara', 'Fajar Ramadhan', 'Farhan Maulana', 'Galih Prasetyo', 'Gilang Ramadhan',
        'Hafiz Firmansyah', 'Hendra Wijaya', 'Ilham Hidayat', 'Ikhsan Kurniawan', 'Joko Susilo',
        'Kevin Pratama', 'Luthfi Hakim', 'Miko Saputra', 'Muhammad Rizky', 'Naufal Hidayat',
        'Panji Setiawan', 'Putra Mahendra', 'Rafi Kurniawan', 'Raka Prasetya', 'Rendi Setiawan',
        'Reza Pahlevi', 'Rizki Maulana', 'Satria Nugraha', 'Tegar Firmansyah', 'Wahyu Santoso',
        'Yoga Pratama', 'Yusuf Ramadhan', 'Aditya Nugraha', 'Arif Setiawan', 'Bayu Saputra',
        'Daffa Firmansyah', 'Eko Prasetyo', 'Fikri Haikal', 'Ghani Ramadhan', 'Irfan Maulana',
        'Kaisar Alif', 'Nanda Pratama', 'Rizal Fauzi', 'Surya Atmaja', 'Taufik Hidayat',
    ];

    private const NAMA_PEREMPUAN = [
        'Aisyah Putri', 'Amelia Safitri', 'Anindya Lestari', 'Aulia Rahmawati', 'Bunga Purnamasari',
        'Cahaya Kirana', 'Citra Ayuningtyas', 'Delia Permata', 'Dinda Lestari', 'Farah Nabila',
        'Fitri Handayani', 'Intan Purnama', 'Khusnul Khotimah', 'Kirana Maharani', 'Laras Wulandari',
        'Livia Anggraini', 'Mutiara Sari', 'Nabila Putri', 'Nadia Safitri', 'Naysila Ramadhani',
        'Nisa Aulia', 'Nugraheni Putri', 'Rania Azzahra', 'Ratna Dewi', 'Rina Oktaviani',
        'Rizka Amelia', 'Salma Nabila', 'Salsabila Putri', 'Sarah Rahmawati', 'Siti Nurhaliza',
        'Syifa Azzahra', 'Tiara Handayani', 'Vania Lestari', 'Widya Anggraini', 'Yasmin Zahra',
        'Zahra Nabila', 'Zaskia Putri', 'Adinda Permata', 'Bella Safitri', 'Cindy Maharani',
        'Dewi Anggraini', 'Elsa Rahmawati', 'Frida Lestari', 'Gita Purnama', 'Hana Salsabila',
    ];

    private const JALAN = ['Melati', 'Kenanga', 'Mawar', 'Anggrek', 'Cempaka', 'Flamboyan'];

    private const ORTU_DEPAN = [
        'Budi', 'Siti', 'Agus', 'Dewi', 'Slamet', 'Rina', 'Hendra', 'Yuni', 'Dedi', 'Fitri',
        'Rudi', 'Nur', 'Joko', 'Lestari', 'Eko', 'Aminah', 'Ahmad', 'Ratna', 'Bambang', 'Sri',
        'Iwan', 'Endang', 'Taufik', 'Kartini', 'Yusuf', 'Maya', 'Fajar', 'Indah',
    ];

    private const ORTU_BELAKANG = [
        'Santoso', 'Wijaya', 'Hidayat', 'Nugroho', 'Prasetyo', 'Setiawan', 'Kurniawan', 'Saputra',
        'Maulana', 'Firmansyah', 'Rahmawati', 'Handayani', 'Purnamasari', 'Safitri', 'Lestari',
    ];

    public function run(): void
    {
        $tahun = TahunAjaran::where('nama', '2026/2027')
            ->where('semester', TahunAjaran::SEMESTER_GANJIL)
            ->firstOrFail();

        $rombels = Rombel::where('tahun_ajaran_id', $tahun->id)
            ->orderBy('tingkat')
            ->get()
            ->keyBy('tingkat');

        // Beberapa orang tua memiliki dua anak di tingkat berbeda untuk demo portal multi-anak.
        $pasangan = [
            '1-0' => 'P-A', '4-0' => 'P-A',
            '1-1' => 'P-B', '4-1' => 'P-B',
            '2-0' => 'P-C', '5-0' => 'P-C',
            '2-1' => 'P-D', '5-1' => 'P-D',
            '3-0' => 'P-E', '6-0' => 'P-E',
            '3-1' => 'P-F', '6-1' => 'P-F',
        ];

        $laki = 0;
        $perempuan = 0;
        $records = [];

        for ($tingkat = 1; $tingkat <= 6; $tingkat++) {
            $rombel = $rombels->get($tingkat);
            $tahunMasuk = 2026 - ($tingkat - 1);
            $tahunLahir = 2021 - $tingkat;

            for ($i = 0; $i < 15; $i++) {
                $siswaLaki = $tingkat % 2 === 1 ? $i % 2 === 0 : $i % 2 === 1;

                if ($siswaLaki) {
                    $nama = self::NAMA_LAKI[$laki++];
                    $jk = 'L';
                } else {
                    $nama = self::NAMA_PEREMPUAN[$perempuan++];
                    $jk = 'P';
                }

                $nis = $tahunMasuk.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT);
                $bulan = (($i * 5 + $tingkat * 3) % 12) + 1;
                $hari = (($i * 7 + $tingkat) % 27) + 1;

                $records[] = [
                    'nis' => $nis,
                    'nisn' => '31'.$nis,
                    'nama' => $nama,
                    'jk' => $jk,
                    'tanggal_lahir' => sprintf('%04d-%02d-%02d', $tahunLahir, $bulan, $hari),
                    'alamat' => 'Jl. '.self::JALAN[($tingkat - 1) % count(self::JALAN)].' No. '.($i + 1)
                        .', RT 00'.(($i % 3) + 1).'/RW 00'.(($tingkat % 2) + 1)
                        .', Sukamaju, Kec. Cibadak, Kabupaten Sukabumi',
                    'rombel_id' => $rombel->id,
                    'kunci_ortu' => $pasangan["{$tingkat}-{$i}"] ?? "T{$tingkat}-{$i}",
                ];
            }
        }

        $kunciOrtu = array_values(array_unique(array_column($records, 'kunci_ortu')));
        $ortuIds = [];

        foreach ($kunciOrtu as $indeks => $kunci) {
            $username = 'ortu'.str_pad((string) ($indeks + 1), 3, '0', STR_PAD_LEFT);
            $nama = self::ORTU_DEPAN[$indeks % count(self::ORTU_DEPAN)]
                .' '.self::ORTU_BELAKANG[intdiv($indeks, count(self::ORTU_DEPAN))];

            $ortu = User::updateOrCreate(
                ['username' => $username],
                [
                    'name' => $nama,
                    'email' => $username.'@siakad.test',
                    'password' => 'password',
                    'role' => Peran::ORANG_TUA,
                    'is_active' => true,
                ]
            );

            if ($ortu->email_verified_at === null) {
                $ortu->forceFill(['email_verified_at' => now()])->save();
            }

            $ortuIds[$kunci] = $ortu->id;
        }

        foreach ($records as $row) {
            Siswa::updateOrCreate(
                ['nis' => $row['nis']],
                [
                    'nisn' => $row['nisn'],
                    'nama' => $row['nama'],
                    'jk' => $row['jk'],
                    'tanggal_lahir' => $row['tanggal_lahir'],
                    'alamat' => $row['alamat'],
                    'rombel_id' => $row['rombel_id'],
                    'ortu_user_id' => $ortuIds[$row['kunci_ortu']],
                    'status' => Siswa::AKTIF,
                ]
            );
        }
    }
}
