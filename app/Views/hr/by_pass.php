<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>
<h1>By Pass Approval</h1>
<div class="row">
    <div class="col mb-4 ml-3">
        <form action="/by-pass" method="post" class="row">
            <select class="col-10 mr-2 form-select" name="departement" id="departement">
                <option value="">All Dept</option>
                <?php foreach ($departement as $dept): ?>
                    <option value="<?= $dept['departemen']; ?>"><?= $dept['departemen']; ?></option>
                <?php endforeach; ?>
            </select>
            <button class="col btn btn-primary">Filter</button>
        </form>
    </div>
    <div class="col">
        <?php if (session()->getFlashdata('radio_zero')) : ?>
            <div class="alert alert-warning">
                <?= session()->getFlashdata('radio_zero') ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<table class="table bg-light">
    <thead>
        <tr>
            <th scope="col" style="vertical-align : middle;text-align:center; width: 5%;">No</th>
            <th scope="col" style="vertical-align : middle;text-align:center;">Nama</th>
            <th scope="col" style="vertical-align : middle;text-align:center;">Departemen</th>
            <th scope="col" style="vertical-align : middle;text-align:center;">Cuti/Izin</th>
            <th scope="col" style="vertical-align : middle;text-align:center;">Alasan</th>
            <th scope="col" style="vertical-align : middle;text-align:center;">Detail</th>
            <th scope="col" style="vertical-align : middle;text-align:center;">Atasan - HR/Kadep</th>
        </tr>
    <tbody>
        <?php $no = 1; ?>
        <?php foreach ($izin as $i) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $i['nama']; ?></td>
                <td><?= $i['departemen']; ?></td>
                <td>
                    <?= $i['alasan_izin'] == 'cuti' ? 'Cuti' : 'Izin'; ?>
                </td>
                <td><?= $i['keterangan']; ?></td>
                <td>
                    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#detailModal<?= $i['id_izin'] ?>">
                        Detail
                    </button>
                    <?= $i['approval1'] == 1 ? '<span style="color: green; font-weight:bold">✓</span>' : '<span style="color: red; font-weight:bold">✗</span>' ?> - <?= $i['atasan']; ?>
                </td>
                <td>
                    <form action="/approval_satu/<?= $i['id_izin']; ?>" method="post">
                        <input type="text" name="alasan_izin" value="<?= $i['alasan_izin']; ?>" hidden>
                        <input type="checkbox" name="approval3" value=1> <span style="color: green; font-weight:bold">✓</span>
                        <input type="text" name="atasan" value="<?= session()->get('inisial'); ?>" hidden>
                        <button class="btn btn-primary">Save</button>
                    </form>
                </td>
            </tr>
            <!-- modal -->
            <div class="modal fade" id="detailModal<?= $i['id_izin'] ?>" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel<?= $i['id_izin'] ?>" aria-hidden="true">
                <div class="modal-dialog modal-l" role="document">
                    <div class="card shadow-sm text-dark">
                        <div class="card-header">
                            <h5 class="mb-0">Detail</h5>
                        </div>
                        <div class="card-body">
                            <div class="container">
                                <form action="/hr/izin/create" method="post">
                                    Dibuat Pada : <?= $i['tanggal_dibuat'] ?>
                                    <div class="form-row border-top border-muted form mt-3">
                                        <div class="form-group col-md-6">
                                            <label for="alasan_izin">Alasan Izin :</label>
                                            <input type="text" class="form-control" name="keterangan_waktu" value="<?= $i['alasan_izin'] ?>" disabled>
                                        </div>
                                        <div class="form-group col-md-6" id="keterangan_waktu"> <!-- start_time -->
                                            <label for="keterangan_waktu" style="color: white;">Sub :</label>
                                            <input type="text" class="form-control" name="keterangan_waktu" value="<?= $i['sub_alasan'] ?>" disabled>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="alasan_izin">Tanggal Izin :</label>
                                            <input type="text" class="form-control" name="keterangan_waktu" value="<?= date('d-m-Y', strtotime($i['izin_awal'])); ?>" disabled>
                                        </div>
                                        <div class="form-group col-md-6" id="keterangan_waktu"> <!-- start_time -->
                                            <label for="keterangan_waktu">Sampai Dengan :</label>
                                            <input type="text" class="form-control" name="keterangan_waktu" value="<?= $i['izin_akhir'] ? date('d-m-Y', strtotime($i['izin_akhir'])) : ''; ?>" disabled>
                                        </div>
                                    </div>
                                    <div class="form-row border-top border-bottom border-muted form mt-3">
                                        <div class="form-group col-md-12">
                                            <label for="reason">Keterangan</label>
                                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" disabled><?= $i['keterangan']; ?></textarea>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="reason">Kendaraan yang digunakan</label>
                                            <input type="text" class="form-control" value="<?= $i['kendaraan'] ?>" disabled>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="reason">Pengemudi</label>
                                            <input type="text" class="form-control" name="keterangan_waktu" value="<?= $i['pengemudi'] ?>" disabled>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="reason">Approval Atasan</label> <br>
                                            <?= $i['approval1'] == 1 ? '<span style="color: green; font-weight:bold">✓</span>' : '<span style="color: red; font-weight:bold">✗</span>' ?> - <?= $i['atasan']; ?>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="reason">Approval HR/Kadept</label> <br>
                                            <?= $i['approval2'] == 1 ? '<span style="color: green; font-weight:bold">✓</span>' : '<span style="color: red; font-weight:bold">✗</span>' ?>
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
    </thead>
</table>

<div class="d-flex justify-content-center">
    <nav>
        <ul class="pagination">
            <?= $pager->links('default', 'bootstrap'); ?>
        </ul>
    </nav>
</div>
<?= $this->endSection(); ?>