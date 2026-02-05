<?= $this->extend('layouts/template'); ?>

<?= $this->section('content'); ?>
<div class="container">
    <div class="row">
        <div class="col">
            <h2 class="mt-2">Detail Indikator</h2>
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                    <div class="col-md-4 d-flex align-items-center justify-content-center">
                        <i class="fa-solid fa-list-check text-primary fa-4x" style="font-size: 4rem;"></i>
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <h1 class="card-title mb-3"><b><?= $indicator['indikator']; ?> Kabupaten Kepulauan Aru</b></h1><br><br>
                            <p class="card-text"><b>Satuan :</b> <?= $indicator['satuan']; ?></p>

                            <a href="" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#editIndikatorModal">Edit</a>
                            <a href="" class="btn btn-danger">Delete</a>

                            <div class="mt-3">
                                <a href="javascript:history.back()" class="btn btn-secondary">Kembali</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editIndikatorModal" tabindex="-1" aria-labelledby="editIndikatorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="" method="post">
                <?= csrf_field(); ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="indikator_id" class="form-label">ID Indikator</label>
                        <input type="text" class="form-control" id="indikator_id" name="indikator_id" value="<?= esc($indicator['indikator_id']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="indikator" class="form-label">Nama Indikator</label>
                        <input type="text" class="form-control" id="indikator" name="indikator" value="<?= esc($indicator['indikator']); ?> Kabupaten Kepulauan Aru" required>
                    </div>

                    <div class="mb-3">
                        <label for="satuan" class="form-label">Satuan</label>
                        <input type="text" class="form-control" id="satuan" name="satuan" value="<?= esc($indicator['satuan']); ?>" required>
                    </div>

                </div>
                <div class="modal-footer">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>

                        <button type="submit" class="btn btn-primary">Simpan Tabel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>