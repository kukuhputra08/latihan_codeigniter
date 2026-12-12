<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Mahasiswa</h5>
        <div class="d-flex gap-2">
            <form method="get" action="<?= site_url('mahasiswa') ?>" class="d-flex gap-2">
                <input type="text" name="q" value="<?= esc($keyword ?? '') ?>" class="form-control form-control-sm" placeholder="Cari NIM, nama, jurusan">
                <button class="btn btn-sm btn-outline-primary">Cari</button>
            </form>
            <a href="<?= site_url('mahasiswa/new') ?>" class="btn btn-sm btn-primary">+ Tambah</a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover table-striped mb-0 align-middle">
            <thead class="table-light">
            <tr>
                <th class="ps-3">No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Email</th>
                <th>Angkatan</th>
                <th class="text-end pe-3">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($mahasiswa)): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data mahasiswa.</td></tr>
            <?php endif ?>
            <?php $no = 1 + (($pager->getCurrentPage() - 1) * $pager->getPerPage()); ?>
            <?php foreach ($mahasiswa as $m): ?>
                <tr>
                    <td class="ps-3"><?= $no++ ?></td>
                    <td><?= esc($m['nim']) ?></td>
                    <td><?= esc($m['nama']) ?></td>
                    <td><?= esc($m['jurusan']) ?></td>
                    <td><?= esc($m['email']) ?></td>
                    <td><?= esc($m['angkatan']) ?></td>
                    <td class="text-end pe-3 text-nowrap">
                        <a href="<?= site_url('mahasiswa/' . $m['id']) ?>" class="btn btn-sm btn-outline-secondary">Detail</a>
                        <a href="<?= site_url('mahasiswa/' . $m['id'] . '/edit') ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                        <form action="<?= site_url('mahasiswa/' . $m['id']) ?>" method="post" class="d-inline"
                              onsubmit="return confirm('Hapus data <?= esc($m['nama'], 'js') ?>?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
        <small class="text-muted">Total: <?= $pager->getTotal() ?> mahasiswa</small>
        <?= $pager->links('default', 'default_full') ?>
    </div>
</div>
<?= $this->endSection() ?>
