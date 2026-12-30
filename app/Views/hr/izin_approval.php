<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>


<div class="d-flex justify-content-between align-items-center">
    <h1>Approval</h1>
    <div>
        <span class="me-2"><span style="color: red; font-weight:bold">*</span>Untuk Cuti, Approval2 = Manager/Kadept</span>
    </div>
</div>

<?php if (session()->getFlashdata('radio_zero')) : ?>
    <div class="alert alert-warning">
        <?= session()->getFlashdata('radio_zero') ?>
    </div>
<?php endif; ?>

<?php if (in_array(session()->get('inisial'), ['IAI', 'AWK', 'DKA', 'ODP', 'OAL'])): ?>
    <form method="get" action="<?= site_url('approval') ?>" class="mb-3">
        <div class="row">
            <div class="col-md-6">
                <label for="filter_departemen" class="form-label">Filter Departemen:</label>
                <select name="filter_departemen" id="filter_departemen" class="form-select">
                    <option value="">-- Semua Departemen --</option>
                    <option value="Directorate" <?= ($filter_departemen ?? '') === 'Directorate' ? 'selected' : '' ?>>Directorate</option>
                    <option value="Engineering" <?= ($filter_departemen ?? '') === 'Engineering' ? 'selected' : '' ?>>Engineering</option>
                    <option value="Finance & Accounting" <?= ($filter_departemen ?? '') === 'Finance & Accounting' ? 'selected' : '' ?>>Finance & Accounting</option>
                    <option value="HR & GA" <?= ($filter_departemen ?? '') === 'HR & GA' ? 'selected' : '' ?>>HR & GA</option>
                    <option value="HR & GA Plant-2" <?= ($filter_departemen ?? '') === 'HR & GA Plant-2' ? 'selected' : '' ?>>HR & GA Plant-2</option>
                    <option value="IT" <?= ($filter_departemen ?? '') === 'IT' ? 'selected' : '' ?>>IT</option>
                    <option value="Laboratorium" <?= ($filter_departemen ?? '') === 'Laboratorium' ? 'selected' : '' ?>>Laboratorium</option>
                    <option value="PBF" <?= ($filter_departemen ?? '') === 'PBF' ? 'selected' : '' ?>>PBF</option>
                    <option value="PPIC" <?= ($filter_departemen ?? '') === 'PPIC' ? 'selected' : '' ?>>PPIC</option>
                    <option value="PPIC Plant-2" <?= ($filter_departemen ?? '') === 'PPIC Plant-2' ? 'selected' : '' ?>>PPIC Plant-2</option>
                    <option value="Production" <?= ($filter_departemen ?? '') === 'Production' ? 'selected' : '' ?>>Production</option>
                    <option value="Production Plant-2" <?= ($filter_departemen ?? '') === 'Production Plant-2' ? 'selected' : '' ?>>Production Plant-2</option>
                    <option value="Purchasing" <?= ($filter_departemen ?? '') === 'Purchasing' ? 'selected' : '' ?>>Purchasing</option>
                    <option value="Quality Assurance" <?= ($filter_departemen ?? '') === 'Quality Assurance' ? 'selected' : '' ?>>Quality Assurance</option>
                    <option value="Quality Control" <?= ($filter_departemen ?? '') === 'Quality Control' ? 'selected' : '' ?>>Quality Control</option>
                    <option value="Quality Control Plant-2" <?= ($filter_departemen ?? '') === 'Quality Control Plant-2' ? 'selected' : '' ?>>Quality Control Plant-2</option>
                    <option value="Quality System" <?= ($filter_departemen ?? '') === 'Quality System' ? 'selected' : '' ?>>Quality System</option>
                    <option value="RND" <?= ($filter_departemen ?? '') === 'RND' ? 'selected' : '' ?>>RND</option>
                    <option value="Supply Chain" <?= ($filter_departemen ?? '') === 'Supply Chain' ? 'selected' : '' ?>>Supply Chain</option>
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">Terapkan Filter</button>
            </div>
        </div>
    </form>
<?php endif; ?>

<form action="/approval_bulk_all" method="post">
    <!-- Approval Atasan -->
    <input type="hidden"
        name="atasan"
        value="<?= session()->get('inisial'); ?>">

    <!-- Approval HR -->
    <input type="hidden"
        name="atasan2"
        value="<?= session()->get('inisial'); ?>">

    <table class="table bg-light">
        <thead>
            <tr>
                <th scope="col" rowspan="2" style="vertical-align : middle;text-align:center;">Nama</th>
                <th scope="col" rowspan="2" style="vertical-align : middle;text-align:center;">Cuti/Izin</th>
                <th scope="col" rowspan="2" style="vertical-align : middle;text-align:center;">
                    <a href="?<?= http_build_query([
                                    'filter_departemen' => $filterDepartemen,
                                    'sort' => 'izin_awal',
                                    'order' => ($sort == 'izin_awal' && $order == 'ASC') ? 'DESC' : 'ASC'
                                ]) ?>">
                        Tanggal
                        <?= ($sort == 'izin_awal') ? ($order == 'ASC' ? ' ▲' : ' ▼') : '' ?>
                    </a>
                </th>
                <th scope="col" rowspan="2" style="vertical-align : middle;text-align:center;">Alasan</th>
                <th scope="col" rowspan="2" style="vertical-align : middle;text-align:center;">Detail</th>
                <th colspan="2">
                    <center>Approve</center>
                </th>
            </tr>
            <tr>
                <th scope="col" style="vertical-align : middle;text-align:center;">
                    <a href="?<?= http_build_query([
                                    'filter_departemen' => $filterDepartemen,
                                    'sort' => 'approval1',
                                    'order' => ($sort == 'approval1' && $order == 'ASC') ? 'DESC' : 'ASC'
                                ]) ?>">
                        Atasan
                        <?= ($sort == 'approval1') ? ($order == 'ASC' ? ' ▲' : ' ▼') : '' ?>
                    </a>
                </th>

                <th scope="col" style="vertical-align : middle;text-align:center;">
                    <a href="?<?= http_build_query([
                                    'filter_departemen' => $filterDepartemen,
                                    'sort' => 'approval2',
                                    'order' => ($sort == 'approval2' && $order == 'ASC') ? 'DESC' : 'ASC'
                                ]) ?>">
                        HR/Kadep
                        <?= ($sort == 'approval2') ? ($order == 'ASC' ? ' ▲' : ' ▼') : '' ?>
                    </a>
                </th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($surat_izin as $izin) : ?>
                <tr>
                    <td><?= $izin['nama']; ?></td>
                    <td style="text-align: center;">
                        <?= $izin['alasan_izin'] == 'cuti' ? 'Cuti' : 'Izin'; ?>
                    </td>
                    <td style="text-align: center;">
                        <?= $izin['izin_awal']; ?>
                    </td>
                    <td><?= $izin['keterangan']; ?></td>
                    <td>
                        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#detailModal<?= $izin['id_izin'] ?>">
                            Detail
                        </button>
                    </td>
                    <td class="text-center align-middle">
                        <?php if ($izin['approval1'] == 1) : ?>
                            <span style="color: green; font-weight:bold">✓</span> Approved

                        <?php elseif ($izin['approval1'] == 9) : ?>
                            <span style="color: red; font-weight:bold">✗</span> Rejected

                        <?php elseif (
                            (session()->get('level') > $izin['level'] && session()->get('departemen') == $izin['departemen'])
                            || (session()->get('level') == 4 && in_array($izin['level'], [2, 3]))
                        ) : ?>

                            <input type="checkbox"
                                name="izin_satu_ids[]"
                                value="<?= $izin['id_izin']; ?>">

                        <?php else : ?>
                            <span class="fst-italic text-muted">Tunggu Approval</span>
                        <?php endif; ?>

                    </td>
                    <td class="text-center align-middle">
                        <?php if (
                            (
                                $izin['alasan_izin'] == 'cuti' &&
                                (session()->get('departemen') == $izin['departemen']
                                    || session()->get('departemen') == 'Directorate') &&
                                in_array(session()->get('level'), [3, 4]) &&
                                $izin['approval1'] == 1
                            )
                            ||
                            (
                                $izin['alasan_izin'] !== 'cuti' &&
                                session()->get('departemen') == 'HR & GA' &&
                                in_array(session()->get('inisial'), ['DKA', 'ODP', 'IAI', 'AWK', 'OAL']) &&
                                $izin['approval1'] == 1
                            )
                        ) : ?>

                            <input type="checkbox"
                                name="izin_hr_ids[]"
                                value="<?= $izin['id_izin']; ?>">
                        <?php elseif ($izin['approval2'] == 1) : ?>
                            <span style="color: green; font-weight:bold">✓</span> Approved

                        <?php elseif ($izin['approval2'] == 9) : ?>
                            <span style="color: red; font-weight:bold">✗</span> Rejected
                        <?php endif; ?>

                    </td>
                </tr>

                <!-- modal -->
                <div class="modal fade" id="detailModal<?= $izin['id_izin'] ?>" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel<?= $izin['id_izin'] ?>" aria-hidden="true">
                    <div class="modal-dialog modal-l" role="document">
                        <div class="card shadow-sm text-dark">
                            <div class="card-header">
                                <h5 class="mb-0">Detail</h5>
                            </div>
                            <div class="card-body">
                                <div class="container">
                                    <form action="/hr/izin/create" method="post">
                                        Dibuat Pada : <?= $izin['tanggal_dibuat'] ?>
                                        <div class="form-row border-top border-muted form mt-3">
                                            <div class="form-group col-md-6">
                                                <label for="alasan_izin">Alasan Izin :</label>
                                                <input type="text" class="form-control" name="keterangan_waktu" value="<?= $izin['alasan_izin'] . ($izin['alasan_izin'] === 'cuti' ? ' - (Periode ' . $izin['periode_cuti'] . ')' : '') ?>" disabled>
                                            </div>
                                            <div class="form-group col-md-6" id="keterangan_waktu"> <!-- start_time -->
                                                <label for="keterangan_waktu" style="color: white;">Sub :</label>
                                                <input type="text" class="form-control" name="keterangan_waktu" value="<?= $izin['sub_alasan'] ?>" disabled>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="alasan_izin">Tanggal Izin :</label>
                                                <input type="text" class="form-control" name="keterangan_waktu" value="<?= date('d-m-Y', strtotime($izin['izin_awal'])); ?>" disabled>
                                            </div>
                                            <div class="form-group col-md-6" id="keterangan_waktu"> <!-- start_time -->
                                                <label for="keterangan_waktu">Sampai Dengan :</label>
                                                <input type="text" class="form-control" name="keterangan_waktu" value="<?= $izin['izin_akhir'] ? date('d-m-Y', strtotime($izin['izin_akhir'])) : ''; ?>" disabled>
                                            </div>
                                        </div>
                                        <div class="form-row border-top border-bottom border-muted form mt-3">
                                            <div class="form-group col-md-12">
                                                <label for="reason">Keterangan</label>
                                                <textarea class="form-control" id="keterangan" name="keterangan" rows="3" disabled><?= $izin['keterangan']; ?></textarea>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="reason">Kendaraan yang digunakan</label>
                                                <input type="text" class="form-control" value="<?= $izin['kendaraan'] ?>" disabled>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="reason">Pengemudi</label>
                                                <input type="text" class="form-control" name="keterangan_waktu" value="<?= $izin['pengemudi'] ?>" disabled>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="reason">Approval Atasan</label> <br>
                                                <?= $izin['approval1'] == 1 ? '<span style="color: green; font-weight:bold">✓</span>' : ($izin['approval1'] == 9 ? '<span style="color: red; font-weight:bold">✗</span>' : '<span style="color: orchid; font-weight:bold">?</span>'); ?> - <?= $izin['atasan']; ?>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="reason">Approval HR/Kadept</label> <br>
                                                <?= $izin['approval2'] == 1 ? '<span style="color: green; font-weight:bold">✓</span>' : ($izin['approval2'] == 9 ? '<span style="color: red; font-weight:bold">✗</span>' : '<span style="color: orchid; font-weight:bold">?</span>'); ?>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="mt-3 border p-3 rounded bg-light">
        <label class="me-3">
            <input type="radio" name="status" value="1" required>
            <span style="color:green;font-weight:bold">✓ Approve</span>
        </label>

        <label>
            <input type="radio" name="status" value="9">
            <span style="color:red;font-weight:bold">✗ Reject</span>
        </label>

        <button class="btn btn-success ms-3">
            Save All
        </button>

        <!-- <label>
            <span style="color:black; font-style:italic;">*note : Pilih salah satu Approve atau Reject baru klik "Save All"</span>
        </label> -->
    </div>

</form>

<div class="d-flex justify-content-center mt-3">
    <nav>
        <ul class="pagination">
            <?= $pager->links('default', 'bootstrap'); ?>
        </ul>
    </nav>
</div>

<?= $this->endSection() ?>