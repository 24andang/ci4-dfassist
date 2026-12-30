<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<div class="row mt-2 px-2">
    <h3 class="col-4">Edit Perintah Overtime</h3>
</div>

<div class="bg-light text-dark p-4">

    <div class="row mt-2 px-2">
        <h3 class="col-4">Token : <?= $overtime['token']; ?></h3>
    </div>

    <div class="bg-light text-dark p-4">

        <form class="row" action="/overtime/edit-submit" method="post">

            <input type="hidden" name="id" value="<?= $overtime['id']; ?>">

            <!-- TANGGAL -->
            <div class="form-group col-3">
                <label for="date">Tanggal</label>
                <input
                    type="date"
                    class="form-control"
                    id="date-input"
                    value="<?= $overtime['date']; ?>"
                    readonly>
            </div>

            <!-- JAM MULAI -->
            <div class="form-group col-2">
                <label for="start-time">Dari Jam</label>
                <input
                    type="time"
                    class="form-control"
                    id="start-time"
                    name="start-time"
                    value="<?= $overtime['start_time']; ?>"
                    required>
            </div>

            <!-- JAM SELESAI -->
            <div class="form-group col-2">
                <label for="end-time">Sampai Jam</label>
                <input
                    type="time"
                    class="form-control"
                    id="end-time"
                    name="end-time"
                    value="<?= $overtime['end_time']; ?>"
                    required>
            </div>

            <!-- TOTAL
            <div class="col-3">
                <p class="alert alert-info mt-4" id="total"></p>
            </div> -->

            <!-- SUBMIT -->
            <div class="col-2 mt-2">
                <button
                    type="submit"
                    class="btn btn-primary mt-4 w-100"
                    id="btn-submit">
                    Simpan
                </button>
            </div>

            <!-- ALASAN -->
            <div class="form-group col-md-6">
                <label for="reason">Alasan</label>

                <textarea
                    class="form-control"
                    id="reason"
                    rows="3"
                    readonly><?= esc($overtime['reason']); ?></textarea>
            </div>

            <!-- KARYAWAN -->
            <div class="col-md-6 mt-4">
                <label>Karyawan</label>

                <table class="table table-striped" id="selected-employees">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 5%;">#</th>
                            <th scope="col" style="width: 15%;">Inisial</th>
                            <th scope="col">Nama</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no = 1; ?>

                        <?php foreach ($employees as $employee): ?>
                            <tr>
                                <th><?= $no++; ?></th>
                                <td><?= esc($employee['initial']); ?></td>
                                <td><?= esc($employee['name']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- HARI LIBUR -->
            <div class="col-md-4 mt-3">
                <label class="d-block">
                    Hari Libur
                </label>

                <div class="form-check form-check-inline">
                    <input
                        class="form-check-input"
                        type="radio"
                        <?= $overtime['hari_libur'] == 1 ? 'checked' : ''; ?>
                        disabled>

                    <label class="form-check-label">
                        Ya
                    </label>
                </div>

                <div class="form-check form-check-inline">
                    <input
                        class="form-check-input"
                        type="radio"
                        <?= $overtime['hari_libur'] == 0 ? 'checked' : ''; ?>
                        disabled>

                    <label class="form-check-label">
                        Tidak
                    </label>
                </div>
            </div>

            <!-- UANG MAKAN -->
            <div class="col-md-4 mt-3">
                <label class="d-block">
                    Uang Makan
                </label>

                <div class="form-check form-check-inline">
                    <input
                        class="form-check-input"
                        type="radio"
                        <?= $overtime['uang_makan'] == 1 ? 'checked' : ''; ?>
                        disabled>

                    <label class="form-check-label">
                        Ya
                    </label>
                </div>

                <div class="form-check form-check-inline">
                    <input
                        class="form-check-input"
                        type="radio"
                        <?= $overtime['uang_makan'] == 0 ? 'checked' : ''; ?>
                        disabled>

                    <label class="form-check-label">
                        Tidak
                    </label>
                </div>
            </div>

            <!-- SHIFT -->
            <div class="col-md-4 mt-3">
                <label for="shift">
                    Shift
                </label>

                <select
                    id="shift"
                    class="form-control"
                    disabled>

                    <option value="1" <?= $overtime['shift'] == 1 ? 'selected' : ''; ?>>
                        Shift 1
                    </option>

                    <option value="2" <?= $overtime['shift'] == 2 ? 'selected' : ''; ?>>
                        Shift 2
                    </option>

                    <option value="3" <?= $overtime['shift'] == 3 ? 'selected' : ''; ?>>
                        Shift 3
                    </option>

                </select>
            </div>

        </form>

    </div>

</div>

<?= $this->endSection(); ?>