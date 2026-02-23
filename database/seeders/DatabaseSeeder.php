<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Pegawai
        $users = [
            [
                'nama' => 'Petugas Ariq',
                'sip' => '123456781',
                'str' => '123456781',
                'no_telepon' => '08123456789',
                'alamat' => 'Jl. Contoh No. 123',
                'password' => Hash::make('password'),
                'email' => 'ariq@gmail.com',
                'role' => 'Petugas Administrasi',
            ],
            [
                'nama' => 'Petugas Farid Fachrezi',
                'sip' => '123456789',
                'str' => '123456789',
                'no_telepon' => '08521345678',
                'alamat' => 'Jl. Sudirman No. 101',
                'password' => Hash::make('password'),
                'email' => 'farid@gmail.com',
                'role' => 'Petugas Administrasi',
            ],
            [
                'nama' => 'Dr. Budi',
                'sip' => '123456782',
                'str' => '123456782',
                'no_telepon' => '08123456789',
                'alamat' => 'Jl. Contoh No. 123',
                'password' => Hash::make('password'),
                'email' => 'budi@gmail.com',
                'role' => 'Dokter',
            ],
            [
                'nama' => 'Manajer Erwin',
                'sip' => '876543210',
                'str' => '876543210',
                'no_telepon' => '08987654321',
                'alamat' => 'Jl. Merdeka No. 56',
                'password' => Hash::make('password'),
                'email' => 'erwin@gmail.com',
                'role' => 'Manajer',
            ],
        ];

        foreach ($users as $user) {
            \App\Models\Auth\User::create([
                'nama' => $user['nama'],
                'sip' => $user['sip'],
                'str' => $user['str'],
                'no_telepon' => $user['no_telepon'],
                'alamat' => $user['alamat'],
                'password' => $user['password'],
                'email' => $user['email'],
                'role' => $user['role'],
            ]);
        }

        // Jadwal Dokter
        $schedules = [
            [
                'id_pegawai' => "PG-3",
                'ruangan' => 'A',
                'hari' => 'Senin',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '16:00:00',
            ],
            [
                'id_pegawai' => "PG-3",
                'ruangan' => 'A',
                'hari' => 'Selasa',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '16:00:00',
            ],
            [
                'id_pegawai' => "PG-3",
                'ruangan' => 'A',
                'hari' => 'Rabu',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '16:00:00',
            ],
            [
                'id_pegawai' => "PG-3",
                'ruangan' => 'A',
                'hari' => 'Kamis',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '16:00:00',
            ],
            [
                'id_pegawai' => "PG-3",
                'ruangan' => 'A',
                'hari' => 'Jumat',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '16:00:00',
            ],
            [
                'id_pegawai' => "PG-3",
                'ruangan' => 'A',
                'hari' => 'Sabtu',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '16:00:00',
            ],
            [
                'id_pegawai' => "PG-3",
                'ruangan' => 'A',
                'hari' => 'Minggu',
                'waktu_mulai' => '08:00:00',
                'waktu_selesai' => '16:00:00',
            ],
        ];

        foreach ($schedules as $schedule) {
            \App\Models\Master\ScheduleDoctor::create([
                'id_pegawai' => $schedule['id_pegawai'],
                'ruangan' => $schedule['ruangan'],
                'hari' => $schedule['hari'],
                'waktu_mulai' => $schedule['waktu_mulai'],
                'waktu_selesai' => $schedule['waktu_selesai'],
            ]);
        }

        // Pasien
        $patients = [
            [
                'nik' => '123456789',
                'nama' => 'Indra Wijaya',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2000-01-01',
                'no_telepon' => '08123456789',
                'alamat' => 'Jl. Contoh No. 123',
            ],
            [
                'nik' => '123456781',
                'nama' => 'Afrizal Putra Pratama',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2000-01-01',
                'no_telepon' => '08123456789',
                'alamat' => 'Jl. Contoh No. 123, Palembang',
            ],
            [
                'nik' => '876543210',
                'nama' => 'Rifky Hulala',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '1980-03-03',
                'no_telepon' => '08521345678',
                'alamat' => 'Jl. Sudirman No. 101, Pekanbaru',
            ],
            [
                'nik' => '987654321',
                'nama' => 'Intan Sari Dewi',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '1990-02-02',
                'no_telepon' => '08987654321',
                'alamat' => 'Jl. Merdeka No. 56, Medan',
            ],
        ];

        foreach ($patients as $patient) {
            \App\Models\Master\Patient::create([
                'nik' => $patient['nik'],
                'nama' => $patient['nama'],
                'jenis_kelamin' => $patient['jenis_kelamin'],
                'tanggal_lahir' => $patient['tanggal_lahir'],
                'no_telepon' => $patient['no_telepon'],
                'alamat' => $patient['alamat'],
            ]);
        }

        // Tindakan
        $treatments = [
            [
                'nama' => 'Konsultasi dan Terapi Fisik',
                'biaya' => 50000,
            ],
            [
                'nama' => 'Pemeriksaan Rutin dan Obat',
                'biaya' => 40000,
            ],
            [
                'nama' => 'Terapi Inhalasi dan Konsultasi',
                'biaya' => 60000,
            ],
            [
                'nama' => 'Konsultasi dan Diet Khusus',
                'biaya' => 45000,
            ],
            [
                'nama' => 'Pemeriksaan Kolestrol',
                'biaya' => 70000,
            ],
            [
                'nama' => 'Swab Test',
                'biaya' => 125000,
            ],
        ];

        foreach ($treatments as $treatment) {
            \App\Models\Master\Treatment::create([
                'nama' => $treatment['nama'],
                'biaya' => $treatment['biaya'],
            ]);
        }

        // Obat
        $medicines = [
            [
                'nama' => 'Paracetamol',
                'harga' => 5000,
            ],
            [
                'nama' => 'Asam Mefenamat',
                'harga' => 10000,
            ],
            [
                'nama' => 'Cetrizine',
                'harga' => 12000,
            ],
            [
                'nama' => 'Ambroxol',
                'harga' => 25000,
            ],
            [
                'nama' => 'Ibuprofen',
                'harga' => 12000,
            ],
            [
                'nama' => 'Antasida',
                'harga' => 10000,
            ],
            [
                'nama' => 'Domperidone',
                'harga' => 10000,
            ],
            [
                'nama' => 'Vitamin C',
                'harga' => 10000,
            ],
            [
                'nama' => 'Vitamin D',
                'harga' => 25000,
            ],
        ];

        foreach ($medicines as $medicine) {
            \App\Models\Master\Medicine::create([
                'nama' => $medicine['nama'],
                'harga' => $medicine['harga'],
            ]);
        }

        // Rekam Medis
        $medicalCheckups = [
            [
                'id_pegawai' => 'PG-3',
                'id_pasien' => 'PS-1',
                'keluhan' => 'Sakit kepala',
                'konsumsi_obat_saat_ini' => 'Paracetamol',
                'alergi_obat' => 'Tidak ada',
                'riwayat_penyakit_dahulu' => 'Tidak ada',
                'kesadaran' => 'Compos Mentis',
                'tekanan_darah' => '120/80',
                'nadi' => 80,
                'pernafasan' => 20,
                'suhu' => 36.5,
                'saturasi' => 98,
                'fisik' => 'Tidak ada',
                'assesment' => 'Tidak ada',
                'plan' => 'Istirahat'
            ],
            [
                'id_pegawai' => 'PG-3',
                'id_pasien' => 'PS-2',
                'keluhan' => 'Demam',
                'konsumsi_obat_saat_ini' => 'Ibuprofen',
                'alergi_obat' => 'Tidak ada',
                'riwayat_penyakit_dahulu' => 'Flu',
                'kesadaran' => 'Compos Mentis',
                'tekanan_darah' => '110/70',
                'nadi' => 85,
                'pernafasan' => 22,
                'suhu' => 38.0,
                'saturasi' => 97,
                'fisik' => 'Tidak ada',
                'assesment' => 'Infeksi virus',
                'plan' => 'Minum banyak air, istirahat'
            ],
            [
                'id_pegawai' => 'PG-3',
                'id_pasien' => 'PS-3',
                'keluhan' => 'Batuk berdahak',
                'konsumsi_obat_saat_ini' => 'Ambroxol',
                'alergi_obat' => 'Tidak ada',
                'riwayat_penyakit_dahulu' => 'Asma',
                'kesadaran' => 'Compos Mentis',
                'tekanan_darah' => '115/75',
                'nadi' => 78,
                'pernafasan' => 24,
                'suhu' => 37.2,
                'saturasi' => 95,
                'fisik' => 'Wheezing',
                'assesment' => 'Bronkitis',
                'plan' => 'Pengobatan rutin, nebulizer jika perlu'
            ],
            [
                'id_pegawai' => 'PG-3',
                'id_pasien' => 'PS-4',
                'keluhan' => 'Nyeri perut',
                'konsumsi_obat_saat_ini' => 'Antasida',
                'alergi_obat' => 'Tidak ada',
                'riwayat_penyakit_dahulu' => 'Gastritis',
                'kesadaran' => 'Compos Mentis',
                'tekanan_darah' => '130/85',
                'nadi' => 88,
                'pernafasan' => 18,
                'suhu' => 36.8,
                'saturasi' => 99,
                'fisik' => 'Nyeri tekan di epigastrium',
                'assesment' => 'Gastritis',
                'plan' => 'Diet lunak, antasida, kontrol ulang'
            ]
        ];

        foreach ($medicalCheckups as $medicalCheckup) {
            \App\Models\Transaction\MedicalCheckup::create([
                'id_pegawai' => $medicalCheckup['id_pegawai'],
                'id_pasien' => $medicalCheckup['id_pasien'],
                'keluhan' => $medicalCheckup['keluhan'],
                'konsumsi_obat_saat_ini' => $medicalCheckup['konsumsi_obat_saat_ini'],
                'alergi_obat' => $medicalCheckup['alergi_obat'],
                'riwayat_penyakit_dahulu' => $medicalCheckup['riwayat_penyakit_dahulu'],
                'kesadaran' => $medicalCheckup['kesadaran'],
                'tekanan_darah' => $medicalCheckup['tekanan_darah'],
                'nadi' => $medicalCheckup['nadi'],
                'pernafasan' => $medicalCheckup['pernafasan'],
                'suhu' => $medicalCheckup['suhu'],
                'saturasi' => $medicalCheckup['saturasi'],
                'fisik' => $medicalCheckup['fisik'],
                'assesment' => $medicalCheckup['assesment'],
                'plan' => $medicalCheckup['plan'],
            ]);
        }

        // Rekam Medis Tindakan
        $MedicalCheckupTreatments = [
            [
                'id_rekam_medis' => 'RK-1',
                'id_tindakan' => 'TD-1',
            ],
            [
                'id_rekam_medis' => 'RK-2',
                'id_tindakan' => 'TD-2',
            ],
            [
                'id_rekam_medis' => 'RK-3',
                'id_tindakan' => 'TD-3',
            ],
            [
                'id_rekam_medis' => 'RK-4',
                'id_tindakan' => 'TD-4',
            ],
        ];

        foreach ($MedicalCheckupTreatments as $treatment) {
            \App\Models\Transaction\TreatmentMedicalCheckup::create([
                'id_rekam_medis' => $treatment['id_rekam_medis'],
                'id_tindakan' => $treatment['id_tindakan'],
            ]);
        }

        // Rekam Medis Obat
        $medicalCheckupMedicines = [
            [
                'id_rekam_medis' => 'RK-1',
                'id_obat' => 'OB-1',
                'jumlah' => 1,
            ],
            [
                'id_rekam_medis' => 'RK-2',
                'id_obat' => 'OB-5',
                'jumlah' => 1,
            ],
            [
                'id_rekam_medis' => 'RK-3',
                'id_obat' => 'OB-4',
                'jumlah' => 1,
            ],
            [
                'id_rekam_medis' => 'RK-4',
                'id_obat' => 'OB-6',
                'jumlah' => 1,
            ],
        ];

        foreach ($medicalCheckupMedicines as $medicine) {
            \App\Models\Transaction\MedicineMedicalCheckup::create([
                'id_rekam_medis' => $medicine['id_rekam_medis'],
                'id_obat' => $medicine['id_obat'],
                'jumlah' => $medicine['jumlah'],
            ]);
        }

        // Pembayaran
        $payments = [
            [
                'id_pegawai' => 'PG-1',
                'id_rekam_medis' => 'RK-1',
                'bpjs' => 0,
                'teraphy' => 'Konsultasi dan Terapi Fisik',
                'total_tindakan' => 50000,
                'total_obat' => 5000,
                'total_biaya' => 55000,
                'uang_dibayar' => 60000,
                'kembalian' => 5000
            ],
            [
                'id_pegawai' => 'PG-1',
                'id_rekam_medis' => 'RK-2',
                'bpjs' => 0,
                'teraphy' => 'Pemeriksaan Rutin dan Obat',
                'total_tindakan' => 40000,
                'total_obat' => 12000,
                'total_biaya' => 52000,
                'uang_dibayar' => 60000,
                'kembalian' => 8000
            ],
            [
                'id_pegawai' => 'PG-1',
                'id_rekam_medis' => 'RK-3',
                'bpjs' => 0,
                'teraphy' => 'Terapi Inhalasi dan Konsultasi',
                'total_tindakan' => 60000,
                'total_obat' => 25000,
                'total_biaya' => 85000,
                'uang_dibayar' => 90000,
                'kembalian' => 5000
            ],
            [
                'id_pegawai' => 'PG-1',
                'id_rekam_medis' => 'RK-4',
                'bpjs' => 0,
                'teraphy' => 'Konsultasi dan Diet Khusus',
                'total_tindakan' => 45000,
                'total_obat' => 10000,
                'total_biaya' => 55000,
                'uang_dibayar' => 60000,
                'kembalian' => 5000
            ]

        ];

        foreach ($payments as $payment) {
            \App\Models\Transaction\Payment::create([
                'id_pegawai' => $payment['id_pegawai'],
                'id_rekam_medis' => $payment['id_rekam_medis'],
                'bpjs' => $payment['bpjs'],
                'teraphy' => $payment['teraphy'],
                'total_tindakan' => $payment['total_tindakan'],
                'total_obat' => $payment['total_obat'],
                'total_biaya' => $payment['total_biaya'],
            ]);
        }
    }
}
