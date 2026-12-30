<?= $this->extend('login/layouts/layout'); ?>

<?= $this->section('content'); ?>
<?= $this->include('login/layouts/navbar'); ?>

<?php if (session()->getFlashdata('message')) : ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('message') ?>
    </div>
<?php endif; ?>
<button type="button" class="btn btn-primary mt-3 mb-3" data-toggle="modal" data-target="#addModal">
    Tambah Data
</button>

<a href="/kontrak" class="btn btn-warning mt-3 mb-3">
    Akhir Kontrak
</a>

<button type="button"
    class="btn btn-danger"
    id="btnDelete"
    disabled>
    <i class="bi bi-trash"></i> Delete
</button>

<div class="table-responsive" style="max-height: 80vh; overflow-x: auto;">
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
            foreach ($user as $u): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $u['inisial'] ?></td>
                    <td><?= $u['nama'] ?></td>
                    <td><?= $u['departemen'] ?></td>
                    <td class="text-center align-middle">
                        <div class="d-flex justify-content-center align-items-center gap-2">
                            <button type="button" class="btn btn-info me-3" data-bs-toggle="modal" data-bs-target="#detailModal<?= $u['id'] ?>">
                                Detail
                            </button>
                            <button type="button" class="btn btn-warning me-3" data-bs-toggle="modal" data-bs-target="#editModal<?= $u['id'] ?>">
                                Edit
                            </button>
                            <?php if (session()->get('departemen') === 'HR & GA') : ?>
                                <div class="form-check m-0 d-flex align-items-center">
                                    <input
                                        class="form-check-input user-checkbox"
                                        type="checkbox"
                                        value="<?= $u['id'] ?>"
                                        data-nama="<?= esc($u['nama']) ?>"
                                        id="delete<?= $u['id'] ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>

                <!-- Detail Modal -->
                <div class="modal fade" id="detailModal<?= $u['id'] ?>" tabindex="-1" role="dialog" aria-labelledby="detailModalLabel<?= $u['id'] ?>" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content bg-dark">
                            <div class="modal-header">
                                <h5 class="modal-title" id="detailModalLabel<?= $u['id'] ?>">Detail Data User</h5>
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <p><strong>NIK:</strong> <?= $u['nik'] ?></p>
                                <p><strong>Inisial:</strong> <?= $u['inisial'] ?></p>
                                <p><strong>Nama:</strong> <?= $u['nama'] ?></p>
                                <p><strong>Departemen:</strong> <?= $u['departemen'] ?></p>
                                <p><strong>Jabatan:</strong> <?= $u['jabatan'] ?></p>
                                <p><strong>Tanggal Join:</strong> <?= $u['tgl_join'] ?></p>
                                <p><strong>Status:</strong> <?= $u['status'] ? "Kontrak | " . date('d-m-Y', strtotime($u['status'])) : "Tetap"; ?></p>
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
                                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form action="/admin/update/<?= $u['id'] ?>" method="post">
                                <?= csrf_field() ?>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="nik_<?= $u['nik'] ?>">NIK</label>
                                        <input type="text" class="form-control" id="nik<?= $u['id'] ?>" name="nik" value="<?= $u['nik'] ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="inisial_<?= $u['id'] ?>">Inisial</label>
                                        <input type="text" class="form-control" id="inisial_<?= $u['id'] ?>" name="inisial" value="<?= $u['inisial'] ?>" required maxlength="3">
                                    </div>
                                    <div class="form-group">
                                        <label for="nama_<?= $u['id'] ?>">Nama</label>
                                        <input type="text" class="form-control" id="nama_<?= $u['id'] ?>" name="nama" value="<?= $u['nama'] ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label>Departemen</label>
                                        <select class="form-control" name="dept" required>
                                            <?php
                                            $listDept = [
                                                'Directorate',
                                                'Engineering',
                                                'Finance & Accounting',
                                                'HR & GA',
                                                'HR & GA Plant-2',
                                                'IT',
                                                'Laboratorium',
                                                'PBF',
                                                'PPIC',
                                                'PPIC Plant-2',
                                                'Production',
                                                'Production Plant-2',
                                                'Purchasing',
                                                'Quality Assurance',
                                                'Quality Control',
                                                'Quality Control Plant-2',
                                                'Quality System',
                                                'RND',
                                                'Supply Chain'
                                            ];

                                            foreach ($listDept as $dept):
                                            ?>
                                                <option value="<?= $dept ?>"
                                                    <?= (($u['departemen'] ?? '') == $dept) ? 'selected' : '' ?>>
                                                    <?= $dept ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="jabatan_<?= $u['id'] ?>">Jabatan</label>
                                        <input type="text" class="form-control" id="jabatan_<?= $u['id'] ?>" name="jabatan" value="<?= $u['jabatan'] ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="tgl_join_<?= $u['id'] ?>">Tanggal Join</label>
                                        <input type="date" class="form-control" id="tgl_join_<?= $u['id'] ?>" name="tgl_join" value="<?= date('Y-m-d', strtotime($u['tgl_join'])) ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="status_<?= $u['id'] ?>">Akhir Kontrak</label>
                                        <input type="date" class="form-control" id="status_<?= $u['id'] ?>" name="status" value="<?= $u['status'] ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="pass_<?= $u['id'] ?>">Password</label>
                                        <input type="password" class="form-control" id="pass_<?= $u['id'] ?>" name="pass" value="<?= $u['pass'] ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary">Save changes</button>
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
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    Konfirmasi Hapus User
                </h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="<?= base_url('admin/deleteSelected') ?>" method="post">
                <?= csrf_field() ?>

                <div class="modal-body text-dark">

                    <p>User berikut akan dihapus :</p>

                    <ul id="deleteUserList" class="mb-3"></ul>

                    <!-- Tempat menyimpan id yang dipilih -->
                    <div id="deleteHiddenInputs"></div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>

                    <button type="submit"
                        class="btn btn-danger">
                        Ya, Hapus
                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const btnDelete = document.getElementById('btnDelete');
        const checkboxes = document.querySelectorAll('.user-checkbox');
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        const deleteUserList = document.getElementById('deleteUserList');
        const deleteHiddenInputs = document.getElementById('deleteHiddenInputs');

        // Enable / Disable tombol Delete
        function toggleDeleteButton() {
            const adaYangDicentang = [...checkboxes].some(cb => cb.checked);
            btnDelete.disabled = !adaYangDicentang;
        }

        checkboxes.forEach(cb => {
            cb.addEventListener('change', toggleDeleteButton);
        });

        toggleDeleteButton();

        // Klik tombol Delete
        btnDelete.addEventListener('click', function() {

            deleteUserList.innerHTML = '';
            deleteHiddenInputs.innerHTML = '';

            const checkedUsers = document.querySelectorAll('.user-checkbox:checked');

            checkedUsers.forEach(function(cb) {

                const li = document.createElement('li');
                li.textContent = cb.dataset.nama;

                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;

                deleteHiddenInputs.appendChild(input);

                deleteUserList.appendChild(li);

            });

            deleteModal.show();

        });

    });
</script>

<?= $this->endSection(); ?>