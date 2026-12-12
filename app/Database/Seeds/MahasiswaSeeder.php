<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run()
    {
        $now  = date('Y-m-d H:i:s');
        $data = [
            ['nim' => '5025221001', 'nama' => 'Andi Pratama',    'jurusan' => 'Teknik Informatika', 'email' => 'andi@student.ac.id',  'angkatan' => 2022],
            ['nim' => '5025221002', 'nama' => 'Budi Santoso',    'jurusan' => 'Teknik Informatika', 'email' => 'budi@student.ac.id',  'angkatan' => 2022],
            ['nim' => '5026221003', 'nama' => 'Citra Lestari',   'jurusan' => 'Sistem Informasi',   'email' => 'citra@student.ac.id', 'angkatan' => 2022],
            ['nim' => '5026231004', 'nama' => 'Dewi Anggraini',  'jurusan' => 'Sistem Informasi',   'email' => 'dewi@student.ac.id',  'angkatan' => 2023],
            ['nim' => '5027231005', 'nama' => 'Eko Saputra',     'jurusan' => 'Teknologi Informasi','email' => 'eko@student.ac.id',   'angkatan' => 2023],
        ];

        foreach ($data as &$row) {
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
        }

        $this->db->table('mahasiswa')->insertBatch($data);
    }
}
