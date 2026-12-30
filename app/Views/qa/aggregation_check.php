<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<h3>Cek Agregasi</h3>
<form action="/qc/aggregation-check" method="post" class="my-4">
    <div class="row">
        <div class="col-1">
            <button type="submit" id="check-btn" class="btn btn-info">Check</button>
        </div>
        <div class="col-8">
            <input type="text" class="form-control" name="agg-code" id="agg-code" list="agg-list" placeholder="Masukan kode agregasi ...">
            <datalist id="agg-list">
                <?php foreach ($aggs as $agg): ?>
                    <option value="<?= $agg['aggregation_code']; ?>"><?= $agg['aggregation_code']; ?></option>
                <?php endforeach; ?>
            </datalist>
        </div>
        <div class="col">
            <?php if (session()->getFlashdata('done')): ?>
                <div class="alert alert-info"><?= session()->getFlashdata('done'); ?></div>
            <?php endif; ?>
        </div>
    </div>
</form>

<?php if (session()->getFlashdata('checked')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('checked'); ?>
    </div>
<?php endif; ?>

<?php if (!empty($serials)): ?>

    <div class="card mb-4">
        <div class="row text-dark fw-bold p-2">
            <div class="col-8"><?= $aggCheck['aggregation_code']; ?></div>
            <div class="col"><?= $aggCheck['batch_number']; ?></div>
            <div class="col">Master Box <?= $aggCheck['master_box']; ?></div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form action="/qc/aggregation-check" method="post" class="row">
                <div class="col-1">
                    <button type="button" id="reset-btn" title="Kosongkan." class="btn btn-danger">&circlearrowleft;</button>
                </div>
                <div class="col">
                    <input
                        type="text"
                        class="form-control"
                        name="agg-input"
                        id="agg-input"
                        placeholder="Cek serial di sini ..."
                        <?= session()->getFlashdata('checked') ? 'disabled' : ''; ?>>
                    <span class="small text-success my-2" id="match-alert"></span>
                    <span class="small text-danger my-2" id="unmatch-alert"></span>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="card col">
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 5%;">#</th>
                            <th>Serial</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; ?>
                        <?php foreach ($serials as $serial): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= $serial['serial_code']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card col">
            <div class="card-body">
                <form action="/qc/ipc-aggregation-check" method="post">
                    <table class="table">
                        <input type="hidden" name="batch-number" value="<?= $aggCheck['batch_number']; ?>">
                        <input type="hidden" name="aggregation-code" value="<?= $aggCheck['aggregation_code']; ?>">
                        <input type="hidden" name="master-box" value="<?= $aggCheck['master_box']; ?>">
                        <thead>
                            <tr>
                                <th style="width: 15%;">
                                    <input type="text" name="product-name" id="product-name" style="width: 90%; border: none;" readonly>
                                </th>
                                <th>
                                    <input type="radio" class="ml-4" name="step" required value="awal" <?= count($awal) == 3 ? 'disabled' : ''; ?>> <span class="<?= count($awal) == 3 ? 'text-success' : 'text-secondary'; ?>">Awal</span>
                                    <input type="radio" class="ml-4" name="step" required value="tengah" <?= count($tengah) == 3 ? 'disabled' : ''; ?>> <span class="<?= count($tengah) == 3 ? 'text-success' : 'text-secondary'; ?>">Tengah</span>
                                    <input type="radio" class="ml-4" name="step" required value="akhir" <?= count($akhir) == 3 ? 'disabled' : ''; ?>> <span class="<?= count($akhir) == 3 ? 'text-success' : 'text-secondary'; ?>">Akhir</span>
                                    <button type="submit" id="finish-btn" class="btn btn-success ml-4">Selesai</button>
                                </th>
                            </tr>
                            <?php if (count($akhir) >= 1): ?>
                                <tr>
                                    <td colspan="2"><a href="/qc/ipc-aggregation-excel/<?= $aggCheck['batch_number']; ?>" class="btn btn-success" target="_blank">&#128196; Export Excel</a></td>
                                </tr>
                            <?php endif; ?>
                        </thead>
                        <tbody id="input-table">
                        </tbody>
                    </table>
                </form>
            </div>
        </div>
    </div>

<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const serialCodes = <?= json_encode(array_column($serials, 'serial_code')) ?>;

        const aggCode = document.getElementById('agg-code');
        const aggInput = document.getElementById('agg-input');
        const checkBtn = document.getElementById('check-btn');
        const resetBtn = document.getElementById('reset-btn');
        const finishBtn = document.getElementById('finish-btn');
        const macthAlr = document.getElementById('match-alert');
        const unmacthAlr = document.getElementById('unmatch-alert');

        const inputTbl = document.getElementById('input-table');
        const prodName = document.getElementById('product-name');
        let no = 1

        // checkBtn.disabled = true;
        finishBtn.disabled = true

        if (macthAlr || unmacthAlr) {
            macthAlr.style.display = 'none';
            unmacthAlr.style.display = 'none';
        }

        if (aggInput) {
            aggInput.focus();

            aggInput.addEventListener('input', () => {
                const value = aggInput.value.trim();
                prodName.value = value.substr(28, 3)
                if (serialCodes.includes(value)) {
                    unmacthAlr.style.display = 'none';
                    macthAlr.style.display = 'block';
                    macthAlr.textContent = `Match!`;
                    aggInput.focus();

                    const row = document.createElement('tr')
                    row.innerHTML = `
                        <td>${no++}</td>
                        <td>
                            <textarea type="text" rows="2" cols="40" class="ipc" name="ipc-serial[]" readonly style="border : none;">${value}</textarea>
                        </td>
                    `
                    inputTbl.appendChild(row)
                    let rows = document.querySelectorAll('.ipc')
                    if (rows.length === 2) {
                        finishBtn.disabled = false
                    }
                } else {
                    macthAlr.style.display = 'none';
                    unmacthAlr.style.display = 'block';
                    unmacthAlr.textContent = `No data match!`;
                    aggInput.focus();
                }
            });

            aggInput.addEventListener('keydown', (e) => {
                if (e.key === " ") {
                    e.preventDefault();
                    aggInput.value = '';
                    aggInput.focus();
                    macthAlr.style.display = 'none';
                    unmacthAlr.style.display = 'none';
                }
            });
        }

        resetBtn.addEventListener('click', () => {
            aggInput.value = ''
            unmacthAlr.style.display = 'none'
            macthAlr.style.display = 'none'
            aggInput.focus()
        })
    });

    document.getElementById('agg-input').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();

            // Kosongkan input setelah scan
            this.value = '';

            // Fokus kembali ke input agar siap scan berikutnya
            this.focus();
        }
    });
</script>

<?= $this->endSection(); ?>