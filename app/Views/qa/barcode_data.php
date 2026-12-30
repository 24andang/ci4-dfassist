<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>
<h3>Barcode Data Preview</h3>

<div class="row">
    <form action="/qa/barcode-data" method="post" class="col mb-4">
        <div class="row">
            <div class="col-2">
                <button type="submit" class="btn btn-info" id="show-btn" disabled>Show</button>
            </div>
            <div class="col-4">
                <input type="text" name="batch-number" id="batch-number" list="batch-list" class="form-control" minlength="8" maxlength="8" placeholder="Pilih Batch ..." value="<?= $batchNumber ? $batchNumber : ''; ?>">
                <datalist id="batch-list">
                    <?php foreach ($barcode as $b): ?>
                        <option value="<?= $b['batch_number']; ?>"></option>
                    <?php endforeach; ?>
                </datalist>
            </div>
            <div class="col">
                <?php if ($batchNumber): ?>
                    <a href="/qa/excel-production/<?= $batchNumber; ?>" title="Export ke excel." class="btn btn-success" target="_blank">&#128196;</a>
                    <a href="/qa/print-all-qrcode/<?= $batchNumber; ?>" class="btn btn-info" target="_blank">Print All QRCodes</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
    <div class="col">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php elseif (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success'); ?>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php if (!empty($aggregation)): ?>
    <div style="overflow-y: auto; max-height: 62vh;">
        <table class="table table-hover bg-light">
            <thead>
                <tr>
                    <th scope="col" style="width: 3%;">#</th>
                    <th scope="col">Kode Agregasi</th>
                    <th scope="col" style="width: 13%;">Box</th>
                    <th scope="col" style="width: 10%;">Print QR</th>
                </tr>
            </thead>
            <tbody id="tbody">
                <?php $no = 1; ?>
                <?php foreach ($aggregation as $agg): ?>
                    <form action="/qa/print-qrcode" target="_blank" method="post">
                        <tr>
                            <th scope="row"><?= $no++; ?></th>
                            <td>
                                <input type="text" name="aggregation-code" style="width: 100%; border: 0; background-color: transparent;" maxlength="65" value="<?= $agg['aggregation_code']; ?>" readonly>
                            </td>
                            <td>
                                Master Box <?= $agg['master_box']; ?>
                            </td>
                            <td>
                                <button type="submit" class="btn btn-info" title="Print">&#x1F5B6;</button>
                            </td>
                            <!-- <td>
                                <button type="button" class="btn btn-success" title="TTAC" data-bs-toggle="modal" data-bs-target="#ttac-<?= $agg['id']; ?>">&#x21D7;</button>
                            </td> -->
                        </tr>
                    </form>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<!-- ttac modal  -->
<?php foreach ($aggregation as $agg): ?>
    <div class="modal fade text-dark" id="ttac-<?= $agg['id']; ?>" tabindex="-1" aria-labelledby="ttacModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="ttacModalLabel">Submit TTAC BPOM</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="d-flex flex-row-reverse overflow-hidden text-nowrap text-truncate">
                        <strong class="text-start"><?= $agg['aggregation_code']; ?></strong>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <form action="/qa/ttac" method="post">
                        <input type="hidden" name="aggregation-ttac" value="<?= $agg['aggregation_code']; ?>">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const batchNumber = document.getElementById('batch-number');
        const showBtn = document.getElementById('show-btn');

        batchNumber.addEventListener('input', function() {
            if (batchNumber.value != '') {
                showBtn.disabled = false
            } else {
                showBtn.disabled = true
            }
        });
    })
</script>

<?= $this->endSection() ?>