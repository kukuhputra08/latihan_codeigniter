<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0">Detail Mahasiswa</h5></div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><th style="width:35%">NIM</th><td><?= esc($mhs['nim']) ?></td></tr>
                    <tr><th>Nama</th><td><?= esc($mhs['nama']) ?></td></tr>
                    <tr><th>Jurusan</th><td><?= esc($mhs['jurusan']) ?></td></tr>
                    <tr><th>Email</th><td><?= esc($mhs['email']) ?></td></tr>
                    <tr><th>Angkatan</th><td><?= esc($mhs['angkatan']) ?></td></tr>
                    <tr><th>Dibuat</th><td><?= esc($mhs['created_at']) ?></td></tr>
                    <tr><th>Diperbarui</th><td><?= esc($mhs['updated_at']) ?></td></tr>
                </table>
            </div>
            <div class="card-footer bg-white d-flex justify-content-between">
                <a href="<?= site_url('mahasiswa') ?>" class="btn btn-outline-secondary">Kembali</a>
                <a href="<?= site_url('mahasiswa/' . $mhs['id'] . '/edit') ?>" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
