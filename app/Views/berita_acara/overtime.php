<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<form action="/berita_acara/overtime-submit" method="post">
    <div class="row py-2">
        <div class="col-6">
            <h3>Berita Acara Overtime</h3>
        </div>
        <div class="col-4">
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-info">
                    <?= session()->getFlashdata('success'); ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
        </div>
        <div class="col-2 position-relative">
            <button type="submit" class="btn btn-primary position-absolute end-0 mr-4">Approve</button>
        </div>
    </div>
    <table class="table table-striped bg-light">
        <thead>
            <tr>
                <th scope="col" style="width: 5%;">#</th>
                <th scope="col" style="width: 10%;">Dept</th>
                <th scope="col" style="width: 10%;">Token</th>
                <th scope="col" style="width: 7%;">Inisial</th>
                <th scope="col">Nama</th>
                <th scope="col">Alasan</th>
                <th scope="col" style="width: 7%;">Atasan</th>
                <th scope="col" style="width: 5%;" id="check-all" role="button">HR</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($employees as $index => $e): ?>
                <tr>
                    <th scope="row"><?= $no++; ?></th>
                    <td><?= $e['departement']; ?></td>
                    <td>
                        <?= $e['token']; ?>
                        <input type="hidden" name="token[]" value="<?= $e['token']; ?>">
                    </td>
                    <td>
                        <?= $e['initial']; ?>
                        <input type="hidden" name="initial[]" value="<?= $e['initial']; ?>">
                    </td>
                    <td><?= $e['name']; ?></td>
                    <td><?= $e['reason']; ?></td>
                    <td><?= $e['created_by']; ?></td>
                    <td>
                        <input type="checkbox" class="check-item" name="hr-approval[<?= $index; ?>]" value="<?= session()->get('inisial'); ?>">
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</form>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const checkAll = document.getElementById('check-all');
        const checkItems = document.querySelectorAll('.check-item');

        checkAll.addEventListener('click', () => {
            checkItems.forEach(item => {
                item.checked = !item.checked
            })
        })
    })
</script>
<?= $this->endSection(); ?>