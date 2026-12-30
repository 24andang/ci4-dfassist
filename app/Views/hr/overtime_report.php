<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<h3 class="mt-2">
    Form Berita Acara Overtime <?= $token; ?>
</h3>

<div class="row">
    <div class="col-4">
        <label for="token">Token</label>
        <input type="text" class="form-control" id="token" list="token-list" placeholder="Pilih Token...">
        <datalist id="token-list">
            <?php foreach ($overtimes as $ot): ?>
                <option value="<?= $ot['token']; ?>">Tanggal overtime : <?= date('d-m-y', strtotime($ot['date'])); ?></option>
            <?php endforeach; ?>
        </datalist>
    </div>
    <div class="col-2 position-relative">
        <form action="/overtime/report" method="post">
            <input type="text" id="token-input" name="token-input" hidden>
            <button class="btn btn-primary position-absolute bottom-0">Tampilkan</button>
        </form>
    </div>
    <div class="col-4 position-relative">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-info alert-dismissible fade show position-absolute bottom-0" role="alert">
                <?= session()->getFlashdata('success'); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-2 position-relative">
        <form action="/overtime/report-submit" method="post">
            <?php if (!empty($employees)): ?>
                <button class="btn btn-primary position-absolute bottom-0 end-0 mr-4">Submit</button>
            <?php endif; ?>
    </div>
</div>

<?php if (!empty($employees)): ?>
    <input type="hidden" name="token" value="<?= $token; ?>">
    <table class="table table-striped bg-light mt-4">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 7%;">Inisial</th>
                <th style="width: 32%;">Nama</th>
                <th style="width: 5%;">✔</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($employees as $index => $e): ?>
                <tr class="<?= $e['created_by'] == null ? '' : 'bg-warning'; ?>">
                    <th><?= $no++; ?></th>
                    <td><?= $e['initial']; ?>
                        <input type="hidden" name="initial[]" value="<?= $e['initial']; ?>">
                    </td>
                    <td><?= $e['name']; ?></td>
                    <td>
                        <input type="checkbox" name="select[<?= $index; ?>]" value="1" <?= $e['created_by'] == null ? '' : 'checked'; ?>>
                    </td>
                    <td>
                        <input type="text" class="form-control" name="reason[]" placeholder="Masukkan alasan" value="<?= $e['reason']; ?>">
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    </form>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const token = document.getElementById('token');
        const tokenInput = document.getElementById('token-input');

        token.addEventListener('change', function() {
            tokenInput.value = token.value
        });
    })
</script>

<?= $this->endSection(); ?>