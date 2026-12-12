<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nim', 'nama', 'jurusan', 'email', 'angkatan'];
    protected $useTimestamps = true;

    // Aturan validasi. {id} diganti otomatis dengan id data saat update,
    // sehingga NIM milik data itu sendiri tidak dianggap duplikat.
    protected $validationRules = [
        'id'       => 'permit_empty|is_natural_no_zero',
        'nim'      => 'required|numeric|min_length[8]|max_length[15]|is_unique[mahasiswa.nim,id,{id}]',
        'nama'     => 'required|min_length[3]|max_length[100]',
        'jurusan'  => 'required|max_length[100]',
        'email'    => 'required|valid_email|max_length[100]',
        'angkatan' => 'required|integer|greater_than_equal_to[2000]|less_than_equal_to[2100]',
    ];

    protected $validationMessages = [
        'nim' => [
            'required'   => 'NIM wajib diisi.',
            'numeric'    => 'NIM hanya boleh berisi angka.',
            'min_length' => 'NIM minimal 8 digit.',
            'max_length' => 'NIM maksimal 15 digit.',
            'is_unique'  => 'NIM sudah terdaftar.',
        ],
        'nama' => [
            'required'   => 'Nama wajib diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
        ],
        'jurusan' => [
            'required' => 'Jurusan wajib dipilih.',
        ],
        'email' => [
            'required'    => 'Email wajib diisi.',
            'valid_email' => 'Format email tidak valid.',
        ],
        'angkatan' => [
            'required'                 => 'Angkatan wajib diisi.',
            'integer'                  => 'Angkatan harus berupa tahun.',
            'greater_than_equal_to'    => 'Angkatan minimal 2000.',
            'less_than_equal_to'       => 'Angkatan maksimal 2100.',
        ],
    ];

    /**
     * Cari mahasiswa berdasarkan NIM, nama, atau jurusan.
     */
    public function search(?string $keyword): self
    {
        if ($keyword !== null && $keyword !== '') {
            $this->groupStart()
                ->like('nim', $keyword)
                ->orLike('nama', $keyword)
                ->orLike('jurusan', $keyword)
                ->groupEnd();
        }

        return $this;
    }
}
