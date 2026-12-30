<?= $this->extend('login/layouts/layout'); ?>

<?= $this->section('content'); ?>
<?= $this->include('login/layouts/navbar'); ?>

<?php if (session()->getFlashdata('message')) : ?>
    <div id="flashMessage" class="alert alert-success alert-dismissible fade show" role="alert">
        <?= session()->getFlashdata('message'); ?>
    </div>
<?php endif; ?>

<div class="table-responsive mt-3" style="max-height: 80vh; overflow-x: auto;">
    <table class="table table-striped table-bordered bg-light opacity-75" style="table-layout: fixed; width: 100%;">
        <!-- Atur Lebar Kolom dengan colgroup -->
        <colgroup>
            <col style="width: 5%;">
            <col style="width: 15%;">
            <col style="width: 30%;">
            <col style="width: 25%;">
            <col style="width: 25%;">
        </colgroup>

        <thead style="position: sticky; top: 0; background-color: #fff;">
            <tr>
                <th>No</th>
                <th>Inisial</th>
                <th>Nama</th>
                <th>Departemen</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            foreach ($user as $u) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $u['inisial'] ?></td>
                    <td><?= $u['nama'] ?></td>
                    <td><?= $u['departemen'] ?></td>
                    <td>
                        <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#detailModal<?= $u['id'] ?>">
                            Detail
                        </button>
                        <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#editModal<?= $u['id'] ?>">
                            Edit
                        </button>
                        <a href="/admin/delete/<?= $u['id'] ?>" class="btn btn-danger" onclick="confirm('Hapus data user')">Delete</a>
                    </td>
                </tr>

                <!-- Detail Modal -->
                <div class="modal fade" id="detailModal<?= $u['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel<?= $u['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content bg-dark">
                            <div class="modal-header">
                                <h5 class="modal-title" id="detailModalLabel<?= $u['id'] ?>">Detail Data User</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p><strong>Inisial:</strong> <?= $u['inisial'] ?></p>
                                <p><strong>Nama:</strong> <?= $u['nama'] ?></p>
                                <p><strong>Departemen:</strong> <?= $u['departemen'] ?></p>
                                <p><strong>Jabatan:</strong> <?= $u['jabatan'] ?></p>
                                <p><strong>Tanggal Join:</strong> <?= $u['tgl_join'] ?></p>
                                <p><strong>Status:</strong> <?= $u['status'] ? "kontrak | " . date('d-m-Y', strtotime($u['status'])) : "Tetap"; ?></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Modal -->
                <div class="modal fade" id="editModal<?= $u['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="editModalLabel<?= $u['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content bg-dark">
                            <div class="modal-header">
                                <h5 class="modal-title" id="editModalLabel<?= $u['id'] ?>">Edit Data User</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form action="/admin/update/<?= $u['id'] ?>" method="post">
                                <?= csrf_field() ?>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="inisial">Inisial</label>
                                        <input type="text" class="form-control" id="inisial" name="inisial" value="<?= $u['inisial'] ?>" readonly maxlength="3">
                                    </div>
                                    <div class="form-group">
                                        <label for="nama">Nama</label>
                                        <input type="text" class="form-control" id="nama" name="nama" value="<?= $u['nama'] ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="dept">Dept</label>
                                        <input type="text" class="form-control" id="departemen" name="departemen" value="<?= $u['departemen'] ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="jabatan">Jabatan</label>
                                        <input type="text" class="form-control" id="jabatan" name="jabatan" value="<?= $u['jabatan'] ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="status">Status</label>
                                        <input type="date" class="form-control" id="status" name="status" value="<?= $u['status'] ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pass">Pass</label>
                                        <input type="password" class="form-control" id="pass" name="pass" value="<?= $u['pass'] ?>" readonly>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-primary">Save changes</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">Tambah Data User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="/admin/create" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nik">NIK</label>
                        <input type="number" class="form-control" id="nik" name="nik" required>
                    </div>
                    <div class="form-group">
                        <label for="inisial">Inisial</label>
                        <input type="text" class="form-control" id="inisial" name="inisial" maxlength="3" required>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label for="departemen">Departemen</label>
                        <select name="departemen" id="departemen" class="form-select">
                            <?php foreach ($departemen as $dept) : ?>
                                <option value="<?= $dept['departemen']; ?>"><?= $dept['departemen']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jabatan">Jabatan</label>
                        <select name="jabatan" id="jabatan" class="form-select">
                            <?php foreach ($jabatan as $jab) : ?>
                                <option value="<?= $jab['jabatan']; ?>"><?= $jab['jabatan']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tgl_join">Tanggal Join :</label>
                        <input type="date" name="tgl_join" id="tgl_join" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="pass">Pass</label>
                        <input type="password" class="form-control" id="pass" name="pass" required>
                    </div>
                    <div class="form-group">
                        <label for="pass">Status</label>
                        <input type="date" class="form-control" id="status" name="status" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Tunggu 2 detik lalu sembunyikan elemen flashMessage
    setTimeout(() => {
        const flashMessage = document.getElementById('flashMessage');
        if (flashMessage) {
            flashMessage.classList.remove('show');
            flashMessage.classList.add('fade');
            setTimeout(() => flashMessage.remove(), 500); // Hapus elemen setelah animasi
        }
    }, 2000);
</script>



<?= $this->endSection(); ?>