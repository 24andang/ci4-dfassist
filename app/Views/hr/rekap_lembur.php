<?= $this->extend('\Login\layouts\layout') ?>

<?= $this->section('content') ?>
<?= $this->include('\Login\layouts\navbar') ?>

<?php
$inisial  = $inisial ?? [];
$overtime = $overtime ?? [];
?>

<div class="container-fluid">

    <h2 class="mt-3 mb-2">Rekap Lembur</h5>
        <div class="card shadow-sm">

            <div class="card-body">

                <!-- FILTER -->
                <form method="get">

                    <div class="row align-items-end">

                        <!-- INISIAL -->
                        <div class="col-md-3">
                            <label class="form-label text-dark">
                                Pilih Departemen
                            </label>

                            <select name="departemen" class="form-control">

                                <option value="">
                                    -- Pilih Departemen --
                                </option>

                                <?php $departemen = $departemen ?? []; ?>

                                <?php foreach ($departemen as $row): ?>

                                    <option value="<?= esc($row['departemen']) ?>"
                                        <?= (request()->getGet('departemen') == $row['departemen']) ? 'selected' : '' ?>>

                                        <?= esc($row['departemen']) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>
                        </div>

                        <!-- TANGGAL AWAL -->
                        <div class="col-md-3">
                            <label class="form-label">
                                Tanggal Awal
                            </label>

                            <input type="date"
                                name="tanggal_awal"
                                class="form-control"
                                value="<?= esc(request()->getGet('tanggal_awal')) ?>">
                        </div>

                        <!-- TANGGAL AKHIR -->
                        <div class="col-md-3">
                            <label class="form-label">
                                Tanggal Akhir
                            </label>

                            <input type="date"
                                name="tanggal_akhir"
                                class="form-control"
                                value="<?= esc(request()->getGet('tanggal_akhir')) ?>">
                        </div>

                        <!-- BUTTON -->
                        <div class="col-md-3">

                            <div class="d-flex gap-2">

                                <button type="submit" class="btn btn-primary w-100">
                                    Filter
                                </button>

                                <?php

                                $query = http_build_query([
                                    'departemen'    => request()->getGet('departemen'),
                                    'tanggal_awal'  => request()->getGet('tanggal_awal'),
                                    'tanggal_akhir' => request()->getGet('tanggal_akhir'),
                                ]);

                                ?>

                                <a href="<?= base_url('hr/overtime/export-all?' . $query) ?>"
                                    class="btn btn-success w-100">

                                    Export All

                                </a>

                            </div>

                        </div>

                    </div>

                </form>

                <!-- TABLE -->
                <?php $employee = $employee ?? []; ?>

                <div class="table-responsive mt-4">

                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-dark">
                            <tr class="text-center">
                                <th style="width:60px">No</th>
                                <th>Nama</th>
                                <th style="width:120px"></th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php if (!empty($employee)): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($employee as $row): ?>

                                    <tr>

                                        <td class="text-center">
                                            <?= $no++ ?>
                                        </td>

                                        <td>
                                            <?= esc($row['name']) ?>
                                        </td>

                                        <td class="text-center">

                                            <a href="<?= base_url('hr/rekap/export_lembur') ?>?name=<?= urlencode($row['name']) ?>&departemen=<?= urlencode(request()->getGet('departemen')) ?>&tanggal_awal=<?= urlencode(request()->getGet('tanggal_awal')) ?>&tanggal_akhir=<?= urlencode(request()->getGet('tanggal_akhir')) ?>" class="btn btn-success btn-sm">

                                                Export

                                            </a>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>
                                    <td colspan="3" class="text-center py-4">
                                        Tidak ada data
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>
        </div>

</div>


<?= $this->endsection() ?>