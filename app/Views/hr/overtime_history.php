<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<div class="container-fluid">

    <h3 class="mb-3">
        History Lembur
    </h3>

    <form method="get">

        <div class="row align-items-end mb-3">

            <div class="col-md-4">

                <label>
                    Tanggal Awal
                </label>

                <input
                    type="date"
                    name="tanggal_awal"
                    class="form-control"
                    value="<?= esc($tanggal_awal ?? '') ?>">

            </div>

            <div class="col-md-4">

                <label>
                    Tanggal Akhir
                </label>

                <input
                    type="date"
                    name="tanggal_akhir"
                    class="form-control"
                    value="<?= esc($tanggal_akhir ?? '') ?>">

            </div>

            <div class="col-md-4">

                <button
                    type="submit"
                    class="btn btn-primary w-100">

                    Filter

                </button>

            </div>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table bg-light">

            <thead>

                <tr class="text-center">

                    <th width="60">No</th>
                    <th>Tanggal</th>
                    <th>Shift</th>
                    <th>Jam Lembur</th>
                    <th>Hari Libur</th>
                    <th>Uang Makan</th>
                    <th>Head Knowledge</th>
                    <th>HR Knowledge</th>
                    <th width="100">Action</th>

                </tr>

            </thead>

            <tbody>

                <?php if (!empty($overtime)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($overtime as $row): ?>

                        <tr>

                            <td class="text-center">
                                <?= $no++ ?>
                            </td>

                            <td>
                                <?= esc($row['date']) ?>
                            </td>

                            <td class="text-center">
                                <?= esc($row['shift']) ?>
                            </td>

                            <td class="text-center">
                                <?= esc($row['start_time']) ?>
                                -
                                <?= esc($row['end_time']) ?>
                            </td>

                            <td class="text-center">
                                <?= $row['hari_libur'] == 1 ? 'Y' : 'N' ?>
                            </td>

                            <td class="text-center">
                                <?= $row['uang_makan'] == 1 ? 'Y' : 'N' ?>
                            </td>

                            <td class="text-center">
                                <?= $row['head_acknowledge'] ? '✔' : '-' ?>
                            </td>

                            <td class="text-center">
                                <?= $row['hr_acknowledge'] ? '✔' : '-' ?>
                            </td>

                            <td class="text-center">

                                <button
                                    type="button"
                                    class="btn btn-info btn-sm btn-detail"

                                    data-bs-toggle="modal"
                                    data-bs-target="#detailModal"

                                    data-token="<?= esc($row['token']) ?>"
                                    data-departement="<?= esc($row['departement']) ?>"
                                    data-date="<?= esc($row['date']) ?>"
                                    data-shift="<?= esc($row['shift']) ?>"
                                    data-start="<?= esc($row['start_time']) ?>"
                                    data-end="<?= esc($row['end_time']) ?>"
                                    data-holiday="<?= esc($row['hari_libur']) ?>"
                                    data-meal="<?= esc($row['uang_makan']) ?>"
                                    data-reason="<?= esc($row['reason']) ?>"
                                    data-head="<?= esc($row['head_acknowledge']) ?>"
                                    data-hr="<?= esc($row['hr_acknowledge']) ?>">

                                    Detail

                                </button>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="8" class="text-center">

                            Tidak ada data.

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <div class="modal fade" id="detailModal">

            <div class="modal-dialog modal-lg">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title text-dark">
                            Detail Lembur
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                        </button>

                    </div>

                    <div class="modal-body">

                        <table class="table table-bordered align-middle">

                            <tr>
                                <th style="width: 20px;">Departemen</th>
                                <td id="modal_departement"></td>
                            </tr>

                            <tr>
                                <th>Token</th>
                                <td id="modal_token"></td>
                            </tr>

                            <tr>
                                <th>Tanggal</th>
                                <td id="modal_date"></td>
                            </tr>

                            <tr>
                                <th>Shift</th>
                                <td id="modal_shift"></td>
                            </tr>

                            <tr>
                                <th>Alasan Lembur</th>
                                <td id="modal_reason"></td>
                            </tr>

                            <tr>
                                <th>Jam Lembur</th>
                                <td id="modal_time"></td>
                            </tr>

                            <tr>
                                <th>Hari Libur</th>
                                <td id="modal_holiday"></td>
                            </tr>

                            <tr>
                                <th>Uang Makan</th>
                                <td id="modal_meal"></td>
                            </tr>

                            <tr>
                                <th>HR</th>
                                <td id="modal_head"></td>
                            </tr>

                            <tr>
                                <th>Kadept</th>
                                <td id="modal_hr"></td>
                            </tr>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>
    document.querySelectorAll('.btn-detail').forEach(function(button) {

        button.addEventListener('click', function() {

            document.getElementById('modal_token').innerHTML =
                this.dataset.token;

            document.getElementById('modal_date').innerHTML =
                this.dataset.date;

            document.getElementById('modal_shift').innerHTML =
                this.dataset.shift;

            document.getElementById('modal_time').innerHTML =
                this.dataset.start + ' - ' + this.dataset.end;

            document.getElementById('modal_holiday').innerHTML =
                this.dataset.holiday == 1 ? 'Ya' : 'Tidak';

            document.getElementById('modal_meal').innerHTML =
                this.dataset.meal == 1 ? 'Ya' : 'Tidak';

            document.getElementById('modal_head').innerHTML =
                this.dataset.head ? 'Known' : '-';

            document.getElementById('modal_hr').innerHTML =
                this.dataset.hr ? 'Known' : '-';

            document.getElementById('modal_departement').innerHTML =
                this.dataset.departement;

            document.getElementById('modal_reason').innerHTML =
                this.dataset.reason;

        });

    });
</script>

<?= $this->endSection() ?>