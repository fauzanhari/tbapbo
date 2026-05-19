<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        $now = Time::now()->toDateTimeString();

        $this->db->transStart();

        $groups = [
            ['name' => 'Admin', 'description' => 'Administrator aplikasi'],
            ['name' => 'Petugas', 'description' => 'Petugas pengelola pengaduan'],
            ['name' => 'Masyarakat', 'description' => 'Pengguna masyarakat'],
        ];

        foreach ($groups as $group) {
            $exists = $this->db->table('auth_groups')->where('name', $group['name'])->countAllResults();
            if ($exists == 0) {
                $this->db->table('auth_groups')->insert($group);
            }
        }

        $groupMasyarakat = $this->db->table('auth_groups')->where('name', 'Masyarakat')->get()->getRowArray();

        $categories = [
            'Infrastruktur',
            'Kebersihan',
            'Keamanan',
            'Administrasi',
            'Kesehatan',
        ];

        foreach ($categories as $category) {
            $exists = $this->db->table('pengaduan_kategori')->where('nama_kategori', $category)->countAllResults();
            if ($exists == 0) {
                $this->db->table('pengaduan_kategori')->insert(['nama_kategori' => $category]);
            }
        }

        $rw = $this->firstOrCreate('rukun_warga', 'no_rw', '001', [
            'no_rw' => '001',
            'nama_rw' => 'Sulaiman',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $rt = $this->firstOrCreate('rukun_tetangga', 'no_rt', '001', [
            'rw_id' => $rw['id_rw'],
            'no_rt' => '001',
            'nama_rt' => 'Rahmat',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $dummyUsers = [
            ['username' => 'dummy01', 'fullname' => 'Andi Saputra', 'nik' => '6471010101010001', 'email' => 'dummy01@example.test', 'no_hp' => '081234560001', 'alamat' => 'Jalan Merdeka Nomor 1 Kelurahan Damai'],
            ['username' => 'dummy02', 'fullname' => 'Budi Santoso', 'nik' => '6471010101010002', 'email' => 'dummy02@example.test', 'no_hp' => '081234560002', 'alamat' => 'Jalan Merdeka Nomor 2 Kelurahan Damai'],
            ['username' => 'dummy03', 'fullname' => 'Citra Lestari', 'nik' => '6471010101010003', 'email' => 'dummy03@example.test', 'no_hp' => '081234560003', 'alamat' => 'Jalan Melati Nomor 3 Kelurahan Damai'],
            ['username' => 'dummy04', 'fullname' => 'Dewi Anggraini', 'nik' => '6471010101010004', 'email' => 'dummy04@example.test', 'no_hp' => '081234560004', 'alamat' => 'Jalan Melati Nomor 4 Kelurahan Damai'],
            ['username' => 'dummy05', 'fullname' => 'Eko Prasetyo', 'nik' => '6471010101010005', 'email' => 'dummy05@example.test', 'no_hp' => '081234560005', 'alamat' => 'Jalan Kenanga Nomor 5 Kelurahan Damai'],
            ['username' => 'dummy06', 'fullname' => 'Fitri Handayani', 'nik' => '6471010101010006', 'email' => 'dummy06@example.test', 'no_hp' => '081234560006', 'alamat' => 'Jalan Kenanga Nomor 6 Kelurahan Damai'],
            ['username' => 'dummy07', 'fullname' => 'Gilang Ramadhan', 'nik' => '6471010101010007', 'email' => 'dummy07@example.test', 'no_hp' => '081234560007', 'alamat' => 'Jalan Anggrek Nomor 7 Kelurahan Damai'],
            ['username' => 'dummy08', 'fullname' => 'Hana Putri', 'nik' => '6471010101010008', 'email' => 'dummy08@example.test', 'no_hp' => '081234560008', 'alamat' => 'Jalan Anggrek Nomor 8 Kelurahan Damai'],
            ['username' => 'dummy09', 'fullname' => 'Ilham Maulana', 'nik' => '6471010101010009', 'email' => 'dummy09@example.test', 'no_hp' => '081234560009', 'alamat' => 'Jalan Cempaka Nomor 9 Kelurahan Damai'],
            ['username' => 'dummy10', 'fullname' => 'Joko Nugroho', 'nik' => '6471010101010010', 'email' => 'dummy10@example.test', 'no_hp' => '081234560010', 'alamat' => 'Jalan Cempaka Nomor 10 Kelurahan Damai'],
        ];

        $categoryRows = $this->db->table('pengaduan_kategori')->orderBy('id_pengaduan_kategori', 'ASC')->get()->getResultArray();
        $statuses = ['pending', 'proses', 'selesai', 'arsip'];

        foreach ($dummyUsers as $index => $dummyUser) {
            $user = $this->firstOrCreate('users', 'username', $dummyUser['username'], array_merge($dummyUser, [
                'password_hash' => password_hash('Dummy12345!', PASSWORD_DEFAULT),
                'active' => 1,
                'status' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]));

            $hasGroup = $this->db->table('auth_groups_users')
                ->where('group_id', $groupMasyarakat['id'])
                ->where('user_id', $user['id'])
                ->countAllResults();
            if ($hasGroup == 0) {
                $this->db->table('auth_groups_users')->insert([
                    'group_id' => $groupMasyarakat['id'],
                    'user_id' => $user['id'],
                ]);
            }

            $kkNumber = '647101010100' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);
            $hasKk = $this->db->table('kartu_keluarga')->where('user_id', $user['id'])->countAllResults();
            if ($hasKk == 0) {
                $this->db->table('kartu_keluarga')->insert([
                    'rw_id' => $rw['id_rw'],
                    'rt_id' => $rt['id_rt'],
                    'no_kk' => $kkNumber,
                    'user_id' => $user['id'],
                    'jenis_kelamin' => $index % 2 === 0 ? 'l' : 'p',
                    'agama' => 'islam',
                    'pekerjaan' => $index % 2 === 0 ? 'wiraswasta' : 'pegawai swasta',
                    'status_hubungan' => 'Kepala Keluarga',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $code = 'DUMMY-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
            $hasPengaduan = $this->db->table('pengaduan')->where('kode_pengaduan', $code)->countAllResults();
            if ($hasPengaduan == 0) {
                $category = $categoryRows[$index % count($categoryRows)];
                $this->db->table('pengaduan')->insert([
                    'kode_pengaduan' => $code,
                    'user_id' => $user['id'],
                    'kategori_id' => $category['id_pengaduan_kategori'],
                    'isi_laporan' => 'Data dummy untuk analisis pengaduan nomor ' . ($index + 1) . '.',
                    'status' => $statuses[$index % count($statuses)],
                    'anonim' => $index % 3 === 0 ? 1 : 0,
                    'lampiran' => '',
                    'hasil_akhir' => $index % 4 === 2 ? 'Pengaduan dummy sudah ditindaklanjuti.' : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $this->db->transComplete();
    }

    private function firstOrCreate(string $table, string $field, string $value, array $data): array
    {
        $row = $this->db->table($table)->where($field, $value)->get()->getRowArray();
        if ($row) {
            return $row;
        }

        $this->db->table($table)->insert($data);
        return $this->db->table($table)->where($field, $value)->get()->getRowArray();
    }
}
