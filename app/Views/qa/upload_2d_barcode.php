<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<h3>Upload File Serialisasi 2d Barcode</h3>

<?php if (session()->getFlashdata('done')): ?>
    <div class="alert alert-success" style="width: 18rem;">
        <?= session()->getFlashdata('done'); ?>
    </div>
<?php endif; ?>

<div class="mt-4 card text-dark" style="width: 18rem;">
    <form action="/qa/upload-csv" method="post" enctype="multipart/form-data" class="card-body" id="csv-form">
        <div class="mb-3">
            <label for="no-batch" class="form-label">No Batch</label>
            <input class="form-control text-uppercase" type="text" minlength="8" maxlength="8" id="no-batch" name="no-batch">
            <span class="small fst-italic text-danger" id="invalid-batch">Invalid batch number.</span>
        </div>
        <div class="mb-3">
            <label for="csv-file" class="form-label">Input File (.csv)</label>
            <input class="form-control" type="file" id="csv-file" name="csv-file">
            <span class="small fst-italic text-danger" id="invalid-file">Invalid file.</span>
        </div>
        <div class="mb-3">
            <label for="mfg-date" class="form-label">Mfg Date</label>
            <input class="form-control" type="date" id="mfg-date" name="mfg-date" required>
        </div>
        <div class="mb-3">
            <label for="pcs" class="form-label">Packaging</label>
            <select class="form-select" name="pcs" id="pcs">
                <option id="sel">Pilih Packaging</option>
                <option value="77">Tube 10 g : 77 pcs</option>
                <option value="60">Tube 20 g : 60 pcs</option>
                <option value="75">Pot 10 g : 75 pcs</option>
                <option value="32">Pot 15 g : 32 pcs</option>
                <option value="ketengan">Ketengan</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Upload</button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const noBatch = document.getElementById('no-batch')
        const invalidBatch = document.getElementById('invalid-batch')
        const csvForm = document.getElementById('csv-form')
        const csvFile = document.getElementById('csv-file')
        const invalidFile = document.getElementById('invalid-file')

        invalidBatch.style.display = 'none'
        invalidFile.style.display = 'none'

        csvForm.addEventListener('submit', (e) => {
            let file = csvFile.value
            let ext = /(\.csv)$/i

            if (!ext.exec(file)) {
                invalidFile.style.display = 'block'
                e.preventDefault()
            } else {
                invalidFile.style.display = 'none'
            }

            if (noBatch.value == '') {
                invalidBatch.style.display = 'block'
                e.preventDefault()
            } else {
                invalidBatch.style.display = 'none'
            }
        })
    })
</script>

<?= $this->endSection(); ?>