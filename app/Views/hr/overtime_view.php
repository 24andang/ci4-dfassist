<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<div class="d-flex justify-content-between align-items-center mt-2">
    <h1>Overtime List</h1>
    <div>
        <span class="me-2"><span style="color: red; font-weight:bold">*</span>1 = Kadept | 2 = PM | 3 = HR</span>
    </div>
</div>

<?php if (session()->getFlashdata('view')) : ?>
    <div class="alert alert-info mt-4">
        <?= session()->getFlashdata('view'); ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<form action="/overtime/view" method="get" class="mt-3 mb-3">
    <div class="row align-items-end">
        <div class="col-md-3 mb-2 mb-md-0">
            <label for="tanggal_awal" class="form-label">Mulai Dari</label>
            <input
                type="date"
                name="tanggal_awal"
                id="tanggal_awal"
                class="form-control"
                value="<?= esc($tanggal_awal ?? ''); ?>">
        </div>
        <div class="col-md-3 mb-2 mb-md-0">
            <label for="tanggal_akhir" class="form-label">Sampai Dengan</label>
            <input
                type="date"
                name="tanggal_akhir"
                id="tanggal_akhir"
                class="form-control"
                value="<?= esc($tanggal_akhir ?? ''); ?>">
        </div>
        <div class="col-md-3 mb-2 mb-md-0">
            <label for="departemen" class="form-label">Departemen</label>
            <select
                name="departemen"
                id="departemen"
                class="form-control"
                onchange="this.form.submit()">
                <?php if (!empty($can_view_all_dept)) : ?>
                    <option value="">-- Semua Departemen --</option>
                <?php endif; ?>
                <?php foreach (($departemen ?? []) as $dept) : ?>
                    <option
                        value="<?= esc($dept['departemen']); ?>"
                        <?= (($selected_departemen ?? '') === $dept['departemen']) ? 'selected' : ''; ?>>
                        <?= esc($dept['departemen']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3 d-flex align-items-end" style="gap: 0.5rem;">
            <button type="submit" class="btn btn-primary">Filter</button>
            <a href="/overtime/view" class="btn btn-secondary">Reset</a>
        </div>
    </div>
</form>

<form action="/overtime/bulk-acknowledge" method="post">
    <button
        type="submit"
        class="btn btn-primary"
        id="approve-selected"
        disabled>
        Approve
    </button>
    <table class="table table-striped bg-light mt-2">
        <thead>
            <tr>
                <th scope="col" style="width: 5%;">#</th>
                <th scope="col" style="width: 15%;">Token</th>
                <th scope="col" style="width: 12%;">Departemen</th>
                <th scope="col">Agenda</th>
                <th scope="col" style="width: 15%;" class="text-center">Tanggal & Jam</th>
                <th scope="col" style="width: 15%;" class="text-center">Opsi</th>

                <th scope="col" style="width: 7%;"
                    class="text-center sortable"
                    data-column="6"
                    style="cursor:pointer;">
                    1 <span class="sort-icon"></span>
                </th>

                <th scope="col" style="width: 7%;"
                    class="text-center sortable"
                    data-column="7"
                    style="cursor:pointer;">
                    2 <span class="sort-icon"></span>
                </th>

                <th scope="col" style="width: 7%;"
                    class="text-center sortable"
                    data-column="8"
                    style="cursor:pointer;">
                    3 <span class="sort-icon"></span>
                </th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($overtimes)) : ?>
                <tr>
                    <td colspan="9" class="text-center">Data overtime tidak ditemukan.</td>
                </tr>
            <?php else : ?>
                <?php $no = 1; ?>
                <?php foreach ($overtimes as $ot): ?>
                    <tr>
                        <th scope="row" class="align-middle"><?= $no++; ?></th>
                        <td class="align-middle">
                            <?= $ot['token']; ?>
                            <a href="/overtime/generate-pdf/<?= $ot['token']; ?>" class="border bg-secondary rounded p-1" target="_blank">&#128196;</a>
                        </td>
                        <td class="align-middle">
                            <?= esc($ot['departement'] ?? '-'); ?>
                        </td>
                        <td class="align-middle">
                            <?= $ot['reason']; ?>
                        </td>
                        <td class="text-center align-middle">
                            <?= date('d-m-Y', strtotime($ot['date'])) ?><br>
                            <?= substr($ot['start_time'], 0, 5) ?> - <?= substr($ot['end_time'], 0, 5) ?>
                        </td>
                        <td class="text-center align-middle">
                            <button type="button" class="btn btn-danger <?= in_array(session()->get('inisial'), ['IAI', 'AWK', 'DKA', 'ODP', 'OAL']) || $ot['hr_acknowledge'] == null ? '' : 'disabled'; ?>" data-toggle="modal" data-target="#cancel-<?= $ot['token']; ?>">
                                Batalkan
                            </button>
                            <?php if (
                                $ot['head_acknowledge'] == 1 &&
                                $ot['pm_acknowledge'] != null &&
                                $ot['created_by'] == session()->get('inisial') &&
                                $ot['edited_at'] == null
                            ): ?>
                                <a href="/overtime/edit/<?= $ot['id']; ?>" class="btn btn-warning mt-1">
                                    Edit
                                </a>
                            <?php endif; ?>
                        </td>
                        <td class="text-center align-middle" data-sort="<?= $ot['head_acknowledge'] != null ? 1 : 0; ?>">
                            <?php if ($ot['head_acknowledge'] != null): ?>
                                ✔
                            <?php elseif ($ot['departement'] == 'HR & GA' || $ot['departement'] == 'HR & GA Plant 2' && in_array(session()->get('inisial'), ['IAI', 'AWK', 'DKA', 'ODP'])): ?>
                                <input
                                    type="checkbox"
                                    name="head_tokens[]"
                                    data-approval="head"
                                    value="<?= $ot['token']; ?>"
                                    class="approval-checkbox">
                                <!-- <input type="checkbox" name="head_acknowledge" class="acknowledge-checkbox" data-target="#head-btn-<?= $ot['token']; ?>" value=1> -->
                                <!-- <button type="submit" class="btn btn-primary ml-2 acknowledge-btn" id="head-btn-<?= $ot['token']; ?>" disabled>OK</button> -->
                            <?php elseif (session()->get('level') > 2 && session()->get('level') < 4 && $ot['departement'] == session()->get('departemen')): ?>
                                <input
                                    type="checkbox"
                                    name="head_tokens[]"
                                    data-approval="head"
                                    value="<?= $ot['token']; ?>"
                                    class="approval-checkbox">
                                <!-- <input type="checkbox" name="head_acknowledge" class="acknowledge-checkbox" data-target="#head-btn-<?= $ot['token']; ?>" value=1> -->
                                <!-- <button type="submit" class="btn btn-primary ml-2 acknowledge-btn" id="head-btn-<?= $ot['token']; ?>" disabled>OK</button> -->
                            <?php else: ?>
                                &#9888; Wait.
                            <?php endif; ?>
                        </td>
                        <td class="text-center align-middle"
                            data-sort="<?= $ot['pm_acknowledge'] != null ? 1 : 0; ?>">

                            <?php if ($ot['pm_acknowledge'] != null): ?>

                                ✔ <?= $ot['pm_acknowledge']; ?>

                            <?php elseif (
                                $ot['head_acknowledge'] == 1 &&
                                session()->get('departemen') == 'Directorate'
                            ): ?>

                                <input
                                    type="checkbox"
                                    name="pm_tokens[]"
                                    data-approval="pm"
                                    value="<?= $ot['token']; ?>"
                                    class="approval-checkbox">

                            <?php else: ?>

                                &#9888; Wait.

                            <?php endif; ?>

                        </td>
                        <td class="text-center align-middle" data-sort="<?= $ot['pm_acknowledge'] != null ? 1 : 0; ?>">
                            <?php if ($ot['hr_acknowledge'] != null): ?>
                                ✔ <?= $ot['hr_acknowledge']; ?>
                            <?php elseif (in_array(session()->get('inisial'), ['IAI', 'AWK', 'DKA', 'ODP', 'OAL', 'HKO']) && $ot['edited_at'] != null): ?>
                                <input
                                    type="checkbox"
                                    name="pm_tokens[]"
                                    data-approval="pm"
                                    value="<?= $ot['token']; ?>"
                                    class="approval-checkbox">
                                <!-- <input type="checkbox" name="pm_acknowledge" class="acknowledge-checkbox" data-target="#hr-btn-<?= $ot['token']; ?>" value="<?= session()->get('inisial'); ?>"> -->
                                <!-- <button type="submit" class="btn btn-primary ml-2 acknowledge-btn" id="hr-btn-<?= $ot['token']; ?>" disabled>OK</button> -->
                            <?php else: ?>
                                &#9888; Wait.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</form>

<!-- Cancel Modal -->
<?php foreach ($overtimes as $ot) : ?>
    <div class="modal fade" id="cancel-<?= $ot['token']; ?>" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
        <div class="modal-dialog text-dark" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="rejectModalLabel">Alasan membatalkan overtime <?= $ot['token']; ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="/overtime/view-cancel/<?= $ot['token']; ?>" method="post">
                    <div class="modal-body">
                        <textarea name="employee_reason" id="canceled_reason" rows="2" class="form-control" required></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Batalkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.body.addEventListener('change', (event) => {
            if (event.target.classList.contains('acknowledge-checkbox')) {
                const buttonSelector = event.target.dataset.target;
                const button = document.querySelector(buttonSelector);
                button.disabled = !event.target.checked;
            }
        });
    })

    document.querySelectorAll('.sortable').forEach(header => {
        header.addEventListener('click', function() {

            const table = this.closest('table');
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr'));

            const column = parseInt(this.dataset.column);

            // ASC -> DESC -> ASC
            const currentOrder = this.dataset.order || 'asc';
            const newOrder = currentOrder === 'asc' ? 'desc' : 'asc';

            // Reset icon dan order header lain
            document.querySelectorAll('.sortable').forEach(h => {
                h.dataset.order = '';
                h.querySelector('.sort-icon').textContent = '';
            });

            this.dataset.order = newOrder;
            this.querySelector('.sort-icon').textContent =
                newOrder === 'asc' ? ' ↑' : ' ↓';

            rows.sort((a, b) => {

                const aCell = a.children[column];
                const bCell = b.children[column];

                const aValue = parseInt(aCell.dataset.sort || 0);
                const bValue = parseInt(bCell.dataset.sort || 0);

                return newOrder === 'asc' ?
                    aValue - bValue :
                    bValue - aValue;
            });

            rows.forEach(row => tbody.appendChild(row));

            // Update nomor #
            rows.forEach((row, index) => {
                row.querySelector('th[scope="row"]').textContent = index + 1;
            });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {

        const checkboxes = document.querySelectorAll('.approval-checkbox');
        const approveButton = document.querySelector('#approve-selected');

        function updateButton() {
            const checked = document.querySelectorAll(
                '.approval-checkbox:checked'
            ).length;

            approveButton.disabled = checked === 0;
        }

        checkboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', updateButton);
        });

        updateButton();
    });
</script>
<?= $this->endSection(); ?>