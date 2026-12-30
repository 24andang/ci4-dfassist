<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>
<h3>Semangat Scan Barcode</h3>

<!-- FORM PERTAMA -->
<div class="row">
    <form action="/qa/batch-filter" method="post" class="col row">
        <div class="col-2">
            <button type="submit" class="btn btn-info mb-4" id="filter-btn" disabled>Filter</button>
        </div>
        <div class="col-6">
            <input type="text" class="form-control" name="batch-filter" id="batch-filter" list="batch-list" placeholder="Pilih Nomor Batch ...">
            <datalist id="batch-list">
                <?php foreach ($batch_number as $batch): ?>
                    <option value="<?= $batch['batch_number']; ?>"><?= $batch['batch_number']; ?></option>
                <?php endforeach; ?>
            </datalist>
        </div>
    </form>
    <form action="/qa/print-qrcode" method="post" target="_blank" class="col row">
        <div class="col-4">
            <?php if (!empty($batch_data)): ?>
                <strong><?= $batch_data['batch_number']; ?></strong></br>
                <strong><?= $batch_data['packaging']; ?></strong></br>
                <strong id="pcs"><?= $batch_data['pcs']; ?> PCS</strong></br>
                <input type="hidden" id="product-type" value="<?= $batch_data['pcs']; ?>">
            <?php endif; ?>
        </div>
        <div class="col-4">
            <button type="submit" class="btn btn-info" <?= session()->getFlashdata('done') ? '' : 'disabled'; ?>>&#x1F5B6; Print</button>
        </div>
        <div class="col-4">
            <?php if (!empty($batch_data)): ?>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#close-modal">Close Batch</button>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- FORM KEDUA -->
<form action="/qa/barcode-scan-submit" method="post" id="serial-form">
    <div class="row">
        <div class="col-1">
            <button type="submit" class="btn btn-primary mb-4" id="submit-btn" disabled>Submit</button>
        </div>
        <div class="col-3">
            <input type="checkbox" name="ketengan" id="ketengan">
            <label for="ketengan">Ketengan</label>
        </div>
        <div class="alert alert-info col-2" id="full-alert" style="display: none;">
            Full.
        </div>
        <div class="alert alert-danger col-2" id="duplicate-alert" style="display: none;">
            Duplicate.
        </div>
        <div class="alert alert-danger col-2" id="invalid-alert" style="display: none;"></div>

        <?php if (session()->getFlashdata('done')) : ?>
            <div class="alert alert-info col-3">
                <?= session()->getFlashdata('done'); ?>
            </div>
        <?php elseif (session()->getFlashdata('message')): ?>
            <div class="alert alert-danger col-3">
                <?= session()->getFlashdata('message'); ?>
            </div>
        <?php endif; ?>
    </div>

    <div style="overflow-y: auto; max-height: 62vh;">
        <table class="table table-hover bg-light">
            <thead>
                <tr>
                    <th scope="col" style="width: 5%;">#</th>
                    <th scope="col" style="width: 85%;">Serial</th>
                    <th scope="col" style="width: 10%;">Act</th>
                </tr>
            </thead>
            <tbody id="tbody">
                <tr>
                    <th scope="row">1</th>
                    <td>
                        <input type="text" name="serial[]" class="serial-input" id="serial-master" style="width: 100%;" maxlength="65">
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger delete-btn" id="delete-button">&circlearrowleft;</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <input type="hidden" name="aggregation" id="aggregation">
    <!-- <input type="hidden" name="batch_number" id="batch_number"> -->
    <input type="hidden" name="batch_number" value="<?= $batch_data['batch_number'] ?? '' ?>">
</form>

<!-- CLOSE MODAL  -->
<div class="modal fade text-dark" aria-hidden="true" id="close-modal" aria-labelledby="closeModalLabel">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3>
                    Yakin Close Batch <strong><?= $no_batch; ?></strong> ?
                </h3>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex" style="gap: 2%;">
                <form action="\qa\close-batch" method="post">
                    <input type="hidden" name="closed-batch" value="<?= $no_batch; ?>">
                    <button type="submit" class="btn btn-danger">Ya, Close!</button>
                </form>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            </div>
            <div class="modal-footer">
                <small><i>
                        *Setelah di-close, batch tidak akan bisa dimuat kembali.
                    </i></small>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {

        const serials = <?= json_encode(array_column($serials, 'serial_code')) ?>;

        const tbody = document.getElementById('tbody');
        const fullAlert = document.getElementById('full-alert');
        const dupAlert = document.getElementById('duplicate-alert');
        const invAlert = document.getElementById('invalid-alert');
        const submitBtn = document.getElementById('submit-btn');
        const delBtn = document.getElementById('delete-button');
        const filterBtn = document.getElementById('filter-btn');
        const batchFilter = document.getElementById('batch-filter');
        const productType = document.getElementById('product-type');
        const sMaster = document.getElementById('serial-master');
        const sel = document.getElementById('sel');
        const ketengan = document.getElementById('ketengan');
        const pcs = document.getElementById('pcs');

        let limit = null;
        let serialSet = new Set();

        sMaster.disabled = true;
        delBtn.disabled = true;

        /* ===================== HELPER ===================== */

        /*ketengan.addEventListener('change', () => {
            const limit = ketengan.checked ? 'ketengan' : productType.value;
            ketengan.checked ? pcs.style.textDecoration = 'line-through' : pcs.style.textDecoration = 'none';
        });*/
        ketengan.addEventListener('change', () => {
            limit = ketengan.checked ? 'ketengan' : productType.value;

            pcs.style.textDecoration = ketengan.checked ? 'line-through' : 'none';

            updateSubmitState(); // biar langsung update tombol
        });

        function generateAggregationCode() {
            const batch = document.getElementById('batch_number').value;
            return batch + '-' + Date.now();
        }

        document.getElementById('serial-form').addEventListener('submit', function() {
            document.getElementById('aggregation').value = generateAggregationCode();
        });

        function updateSubmitState() {
            if (limit === 'ketengan') {
                submitBtn.disabled = serialSet.size < 1;
            } else if (!isNaN(limit)) {
                submitBtn.disabled = serialSet.size < Number(limit);
            } else {
                submitBtn.disabled = true;
            }
        }

        function updateRowNumbers() {
            tbody.querySelectorAll('tr').forEach((row, i) => {
                row.querySelector('th').textContent = i + 1;
            });
        }

        function resetAlerts() {
            fullAlert.style.display = 'none';
            dupAlert.style.display = 'none';
            invAlert.style.display = 'none';
        }

        /* ===================== FILTER ===================== */

        batchFilter.addEventListener('input', () => {
            filterBtn.disabled = batchFilter.value.trim() === "";
        });

        /* ===================== PRODUCT ===================== */

        if (productType.value) {
            limit = productType.value;
            // limit = 5;
            // sel.style.display = 'none';

            serialSet.clear();
            resetAlerts();

            tbody.querySelectorAll('tr').forEach((row, i) => {
                if (i === 0) {
                    row.querySelector('input').value = '';
                } else {
                    row.remove();
                }
            });

            sMaster.disabled = false;
            delBtn.disabled = false;
            sMaster.focus();

            updateSubmitState();
        };

        /* ===================== ENTER SERIAL ===================== */

        tbody.addEventListener('keydown', (e) => {
            if (!e.target.classList.contains('serial-input') || e.key !== 'Enter') return;

            e.preventDefault();
            const val = e.target.value.trim();
            resetAlerts();

            // ⬇️ CEGAH BABLAS
            if (serialSet.size >= limit) {
                fullAlert.style.display = 'block';
                updateSubmitState();
                return;
            }

            if (val === "") {
                invAlert.style.display = 'block';
                invAlert.textContent = 'Jangan dikosongkan.';
                updateSubmitState();
                return;
            }

            if (!serials.map(s => s.trim()).includes(val.trim())) {
                invAlert.style.display = 'block';
                invAlert.textContent = 'Invalid serial.';
                updateSubmitState();
                return;
            }

            if (serialSet.has(val)) {
                dupAlert.style.display = 'block';
                updateSubmitState();
                return;
            }

            serialSet.add(val); // ✅ pastikan data masuk dulu
            updateSubmitState(); // ✅ update tombol

            if (limit !== 'ketengan' && serialSet.size >= Number(limit)) {
                fullAlert.style.display = 'block';
                return; // stop di sini
            }

            serialSet.add(val);
            updateSubmitState();

            const row = document.createElement('tr');
            row.innerHTML = `
            <th></th>
            <td><input type="text" name="serial[]" class="serial-input" style="width:100%" maxlength="65"></td>
            <td><button type="button" class="btn btn-danger delete-btn">&circlearrowleft;</button></td>
        `;
            tbody.appendChild(row);
            updateRowNumbers();
            row.querySelector('input').focus();
        });

        /* ===================== DELETE ===================== */

        tbody.addEventListener('click', (e) => {
            if (!e.target.classList.contains('delete-btn')) return;

            const row = e.target.closest('tr');
            const input = row.querySelector('input');
            serialSet.delete(input.value.trim());

            input.value = '';
            input.focus();

            resetAlerts();
            updateSubmitState();
        });

        /* ===================== LIVE VALIDATION ===================== */

        tbody.addEventListener('input', (e) => {
            if (!e.target.classList.contains('serial-input')) return;

            const val = e.target.value.trim();
            resetAlerts();

            if (val === "") {
                invAlert.style.display = 'block';
                invAlert.textContent = 'Jangan dikosongkan.';
                updateSubmitState();
                return;
            }

            if (!serials.includes(val)) {
                invAlert.style.display = 'block';
                invAlert.textContent = 'Invalid serial.';
                updateSubmitState();
                return;
            }

            updateSubmitState();
        });

    });
</script>



<?= $this->endSection(); ?>