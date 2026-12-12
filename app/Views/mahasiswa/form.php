<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
    $isEdit = $mhs !== null;
    $errors = session()->getFlashdata('errors') ?? [];
    $val    = static fn (string $field) => old($field, $mhs[$field] ?? '');
    $cls    = static fn (string $field) => isset($errors[$field]) ? 'form-control is-invalid' : 'form-control';
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white"><h5 class="mb-0"><?= esc($title) ?></h5></div>
            <div class="card-body">
                <form action="<?= $isEdit ? site_url('mahasiswa/' . $mhs['id']) : site_url('mahasiswa') ?>" method="post" novalidate>
                    <?= csrf_field() ?>
                    <?php if ($isEdit): ?>
                        <input type="hidden" name="_method" value="PUT">
                    <?php endif ?>

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" value="<?= esc($val('nim')) ?>" class="<?= $cls('nim') ?>">
                        <div class="invalid-feedback"><?= esc($errors['nim'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" value="<?= esc($val('nama')) ?>" class="<?= $cls('nama') ?>">
                        <div class="invalid-feedback"><?= esc($errors['nama'] ?? '') ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <select name="jurusan" class="<?= isset($errors['jurusan']) ? 'form-select is-invalid' : 'form-select' ?>">
                            <option value="">-- Pilih Jurusan --</option>
                            <?php foreach ($jurusan as $j): ?>
                                <option value="<?= esc($j) ?>" <?= $val('jurusan') === $j ? 'selected' : '' ?>><?= esc($j) ?></option>
                            <?php endforeach ?>
                        </select>
                        <div class="invalid-feedback"><?= esc($errors['jurusan'] ?? '') ?></div>
                    </div>
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="<?= esc($val('email')) ?>" class="<?= $cls('email') ?>">
                            <div class="invalid-feedback"><?= esc($errors['email'] ?? '') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Angkatan</label>
                            <input type="number" name="angkatan" value="<?= esc($val('angkatan')) ?>" class="<?= $cls('angkatan') ?>">
                            <div class="invalid-feedback"><?= esc($errors['angkatan'] ?? '') ?></div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= site_url('mahasiswa') ?>" class="btn btn-outline-secondary">Kembali</a>
                        <button class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan' ?></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
