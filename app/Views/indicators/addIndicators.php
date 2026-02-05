<?= $this->extend('layouts/template'); ?>

<?= $this->section('content'); ?>
<div class="container">
    <div class="row">
        <div class="col">
            <h2 class="mt-2">Input Data</h2>
            <div class="card mb-3" style="max-width: 540px;">
                <div class="row g-0">
                    <div class="col-md-12">
                        <div class="card-body">
                            <h1 class="card-title mb-3"><b><?= $indicator['indikator']; ?> Kabupaten Kepulauan Aru</b></h1><br><br>
                            <p class="card-text"><b>Satuan :</b> <?= $indicator['satuan']; ?></p>

                            <form action="<?= base_url('indikator/save/' . $indicator['indikator_id']); ?>" method="POST">
                                <?= csrf_field(); ?>
                                <div class="row mb-3">
                                    <label for="periode" class="col-sm-3 col-form-label">Periode</label>
                                    <div class="col-sm-9">
                                        <input type="text"
                                            name="tahun"
                                            class="form-control"
                                            id="tahun"
                                            placeholder="Contoh: 2024"
                                            pattern="\d{4}"
                                            maxlength="4"
                                            title="Periode harus berupa 4 digit angka (contoh: 2024)"
                                            required>
                                        <div class="form-text">Masukkan 4 digit tahun.</div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="value" class="col-sm-3 col-form-label">Nilai</label>
                                    <div class="col-sm-9">
                                        <input type="text"
                                            name="value"
                                            class="form-control"
                                            id="value`"
                                            placeholder="Contoh: 1250,50"
                                            oninput="this.value = this.value.replace(/[^0-9,]/g, '')"
                                            required>
                                        <div class="form-text">Hanya angka dan tanda koma (,) yang diperbolehkan.</div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <a href="javascript:history.back()" class="btn btn-secondary">Kembali</a>
                                    <button type="submit" class="btn btn-primary px-4">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>