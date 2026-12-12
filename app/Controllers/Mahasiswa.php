<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Mahasiswa extends BaseController
{
    protected $helpers = ['form'];

    private MahasiswaModel $model;

    private array $daftarJurusan = [
        'Teknik Informatika',
        'Sistem Informasi',
        'Teknologi Informasi',
        'Teknik Komputer',
        'Data Science',
    ];

    public function __construct()
    {
        $this->model = new MahasiswaModel();
    }

    // READ: daftar mahasiswa + pencarian + pagination
    public function index()
    {
        $keyword = $this->request->getGet('q');

        return view('mahasiswa/index', [
            'title'     => 'Data Mahasiswa',
            'keyword'   => $keyword,
            'mahasiswa' => $this->model->search($keyword)->orderBy('nim', 'ASC')->paginate(5),
            'pager'     => $this->model->pager,
        ]);
    }

    // READ: detail satu mahasiswa
    public function show(int $id)
    {
        return view('mahasiswa/show', [
            'title' => 'Detail Mahasiswa',
            'mhs'   => $this->findOrFail($id),
        ]);
    }

    // CREATE: tampilkan form tambah
    public function new()
    {
        return view('mahasiswa/form', [
            'title'   => 'Tambah Mahasiswa',
            'mhs'     => null,
            'jurusan' => $this->daftarJurusan,
        ]);
    }

    // CREATE: simpan data baru
    public function create()
    {
        $data = $this->request->getPost(['nim', 'nama', 'jurusan', 'email', 'angkatan']);

        if (! $this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    // UPDATE: tampilkan form edit
    public function edit(int $id)
    {
        return view('mahasiswa/form', [
            'title'   => 'Edit Mahasiswa',
            'mhs'     => $this->findOrFail($id),
            'jurusan' => $this->daftarJurusan,
        ]);
    }

    // UPDATE: simpan perubahan
    public function update(int $id)
    {
        $this->findOrFail($id);

        $data       = $this->request->getPost(['nim', 'nama', 'jurusan', 'email', 'angkatan']);
        $data['id'] = $id; // dipakai aturan is_unique[...,id,{id}]

        if (! $this->model->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    // DELETE: hapus data
    public function delete(int $id)
    {
        $mhs = $this->findOrFail($id);
        $this->model->delete($id);

        return redirect()->to('/mahasiswa')->with('success', 'Data ' . $mhs['nama'] . ' berhasil dihapus.');
    }

    private function findOrFail(int $id): array
    {
        $mhs = $this->model->find($id);

        if ($mhs === null) {
            throw PageNotFoundException::forPageNotFound('Mahasiswa dengan id ' . $id . ' tidak ditemukan.');
        }

        return $mhs;
    }
}
