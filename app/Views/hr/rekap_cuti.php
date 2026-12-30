<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<!-- Dropdown Filter -->
<div class="row">
    <form method="get" action="" class="col-8">
        <div class="form-group row mt-3">
            <label for="departemen" class="col-3 col-form-label">Filter Departemen:</label>
            <div class="col-6">
                <select class="form-control" id="departemen" name="departemen" onchange="this.form.submit()">
                    <option value="">Semua Departemen</option>
                    <?php foreach ($departemen as $dept) : ?>
                        <option value="<?= $dept ?>" <?= ($selectedDept == $dept) ? 'selected' : '' ?>>
                            <?= $dept ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </form>

    <div class="col mt-3">
        <button onclick="exportTableToExcel('table-id', 'sisa-cuti')" class="btn btn-success ml-3">Excel</button>
    </div>
</div>


<!-- Tabel Daftar Cuti -->
<div class="table-wrapper">
    <table class="table table-striped table-hover bg-light mt-3" id="table-id">
        <thead>
            <tr>
                <th style="width: 10%;">No</th>
                <th style="width: 70%;">Nama</th>
                <th style="width: 30%;">tgl_join</th>
                <th style="width: 30%;">Sisa Cuti</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($users)) : ?>
                <?php foreach ($users as $index => $user) : ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= $user['nama'] ?></td>
                        <td><?= $user['tgl_join'] ?></td>
                        <td><?= $user['sisa_cuti'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="3">Tidak ada data.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.17.5/xlsx.full.min.js"></script>
<script>
    function exportTableToExcel(tableId, filename = 'data') {
        // Ambil tabel HTML berdasarkan ID
        const table = document.getElementById(tableId);
        const wb = XLSX.utils.table_to_book(table, {
            sheet: "Sheet1"
        });

        // Buat file Excel
        XLSX.writeFile(wb, `${filename}.xlsx`);
    }
</script>

<?= $this->endSection(); ?>