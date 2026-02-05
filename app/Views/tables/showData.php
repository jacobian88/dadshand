<?= $this->extend('layouts/template'); ?>

<?= $this->section('content'); ?>
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><?= $results['table_name']; ?> Kabupaten Kepulauan Aru</h2>
                <a href="javascript:history.back()" class="btn btn-primary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th scope="col" class="text-center">No.</th>
                        <th scope="col">Tahun</th>
                        <th scope="col" class="text-center">Value</th>
                        <th scope="col" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // $currentPage = $pager->getCurrentPage();
                    // $perPage = $pager->getPerPage();
                    // $startNumber = ($currentPage - 1) * $perPage;
                    // $i = 1;
                    ?>
                    <?php foreach ($results as $res) : ?>
                        <tr>
                            <th class="text-center" scope="row">

                            </th>
                            <td class="text-center"><?= $res['time_ref']; ?></td>
                            <?php
                            $value = (float)$res['value'];
                            // Format dengan 2 desimal, menggunakan koma sebagai desimal dan titik sebagai ribuan
                            $temp_formatted = number_format($value, 2, ',', '.');

                            // Hapus '.00' (jika Anda menggunakan titik sebagai ribuan) 
                            // atau ',00' (jika Anda menggunakan koma sebagai desimal, seperti di sini)
                            $formatted_value = rtrim(rtrim($temp_formatted, '0'), ',');
                            ?>
                            <td class="text-center"><?= $formatted_value ?></td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="" class="btn btn-sm btn-warning" title="Edit Data">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="" class="btn btn-sm btn-danger text-white" title="Hapus Data">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <!-- <div class="d-flex justify-content-center mt-4">
                <!?= $pager->links('default', 'bootstrap_full') ?>
            </div> -->
        </div>
    </div>
</div>
<!-- <div class="modal fade" id="addTableModal" tabindex="-1" aria-labelledby="addTableModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="<!?= base_url('tables/save'); ?>" method="post">
                <!?= csrf_field(); ?>
                <div class="modal-body">

                    <div class="mb-3">
                        <label for="sector_id" class="form-label">Sektor</label>
                        <select class="form-select" id="sector_id" name="sector_id" required>
                            <option value="">Pilih Sektor</option>
                            <!?php foreach ($sectors as $sector) : ?>
                                <option value="<!?= esc($sector['sector_id']); ?>">
                                    <!?= esc($sector['sector_id']); ?> - <!?= esc($sector['sector_name']); ?>
                                </option>
                            <!?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="sumber" class="form-label">Sumber Data</label>
                        <input type="text" class="form-control" id="sumber" name="sumber" required>
                    </div>

                    <div class="mb-3">
                        <label for="table_name" class="form-label">Nama Tabel</label>
                        <input type="text" class="form-control" id="table_name" name="table_name" required>
                    </div>

                    <div class="mb-3">
                        <label for="table_id" class="form-label">Table ID</label>
                        <input type="text" class="form-control" id="table_id" name="table_id" required>
                    </div>

                    <div class="mb-3">
                        <label for="alias" class="form-label">Alias (Slug)</label>
                        <input type="text" class="form-control" id="alias" name="alias" required>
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
</div> -->

<?= $this->endSection(); ?>