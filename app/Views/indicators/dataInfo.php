<?= $this->extend('layouts/template'); ?>

<?= $this->section('content'); ?>
<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded shadow-sm">
                <h2 class="h4 mb-0"><?= $indicator['indikator']; ?> Kabupaten Kepulauan Aru</h2>
                <a href="/indikator" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= session()->getFlashdata('success'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="text-center" style="width: 80px;">No.</th>
                                    <th scope="col">Tahun</th>
                                    <th scope="col" class="text-center">Value</th>
                                    <th scope="col" class="text-center">Satuan</th>
                                    <th scope="col" class="text-center" style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $currentPage = $pager->getCurrentPage();
                                $perPage = $pager->getPerPage();
                                $startNumber = ($currentPage - 1) * $perPage;
                                $i = 1;
                                ?>
                                <?php foreach ($indicatorYear as $ind) : ?>
                                    <tr>
                                        <th class="text-center text-muted" scope="row">
                                            <?= $startNumber + $i++; ?>
                                        </th>
                                        <td class="fw-bold text-center"><?= $ind['tahun']; ?></td>
                                        <?php
                                        $value = (float)$ind['value'];
                                        $temp_formatted = number_format($value, 2, ',', '.');
                                        $formatted_value = rtrim(rtrim($temp_formatted, '0'), ',');
                                        ?>
                                        <td class="text-center"><?= $formatted_value ?></td>
                                        <td class="text-center"><span class="badge bg-light text-dark border"><?= $indicator['satuan']; ?></span></td>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="/indikator/edit/<?= $ind['tahun']; ?>" class="btn btn-sm btn-outline-warning" title="Edit Data">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="/indikator/delete/<?= $ind['tahun']; ?>" method="post" class="d-inline">
                                                    <?= csrf_field(); ?>
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Data" onclick="return confirm('Apakah Anda yakin ingin menghapus data tahun <?= $ind['tahun']; ?>?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-4">
                <?= $pager->links('default', 'bootstrap_full') ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>