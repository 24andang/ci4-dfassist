<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<h3 class="my-3">History</h3>

<form action="/info/history-paket" method="get">
    <div class="row">
        <div class="col-4">
            <label for="category">Kategori</label>
            <select class="form-select" id="category" name="category">
                <option value="paket" <?= $category == 'paket' ? 'selected' : ''; ?>>Paket</option>
                <option value="tamu" <?= $category == 'tamu' ? 'selected' : ''; ?>>Tamu</option>
                <option value="bahan" <?= $category == 'bahan' ? 'selected' : ''; ?>>Bahan Baku</option>
            </select>
        </div>
        <div class="col-3">
            <label for="date1">Dari</label>
            <input class="form-control" type="date" name="date1" id="date1">
        </div>
        <div class="col-3">
            <label for="date2">Sampai</label>
            <span class="bg-danger text-white ml-5 fst-italic" id="span-date2" style="display: none;">Tanggal tidak valid.</span>
            <input class="form-control" type="date" name="date2" id="date2">
        </div>
        <div class="col row align-items-end mr-2">
            <button type="submit" class="btn btn-info">Filter</button>
        </div>
</form>

<?php if (!empty($logs)): ?>
    <table class="table table-light mt-3">
        <thead>
            <tr>
                <th scope="col" style="width: 5%;">#</th>
                <th scope="col" style="width: 20%;"><?= $category == 'bahan' ? 'Vendor' : 'Kepada'; ?></th>
                <th scope="col"><?= $category == 'tamu' ? 'Keperluan' : 'Paket / Barang'; ?></th>
                <th scope="col"><?= $category == 'tamu' ? 'Nama' : ($category == 'paket' ? 'Pengirim' : ($category == 'bahan' ? 'Ekspedisi' : 'Tidak Dikenali')); ?></th>
                <th scope="col">Asal / Instansi</th>
                <th scope="col"><?= $category == 'tamu' ? 'ID Card' : ($category == 'paket' ? 'Diterima Oleh' : ($category == 'bahan' ? 'Driver' : 'Tidak Dikenali')); ?></th>
                <th scope="col"><?= $category == 'tamu' ? 'Telephone' : ($category == 'paket' ? 'Diambil Tanggal' : ($category == 'bahan' ? '' : 'Tidak Dikenali')); ?></th>
                <th scope="col"><?= $category == 'tamu' ? '' : ($category == 'paket' ? 'No Resi' : ($category == 'bahan' ? '' : 'Tidak Dikenali')); ?></th>
                <th scope="col">Petugas</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <th scope="row"><?= $no++; ?></th>
                    <td><?= $category == 'bahan' ? $log['instansi'] : $log['penerima']; ?></td>
                    <td><?= $log['keterangan']; ?></td>
                    <td><?= $category == 'bahan' ? $log['ekspedisi'] : $log['nama']; ?></td>
                    <td><?= $category == 'tamu' ? $log['alamat_instansi'] : ($category == 'bahan' ? $log['alamat_instansi'] : $log['instansi']); ?></td>
                    <td><?= $category == 'tamu' ? $log['titip'] : ($category == 'paket' ? $log['pengambil'] : $log['driver']); ?></td>
                    <td><?= $category == 'tamu' ? $log['hp'] : $log['keluar']; ?></td>
                    <td><?= $log['no_resi']; ?></td>
                    <td><?= $log['petugas']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>Data Empty.</p>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const date1 = document.getElementById('date1');
        const date2 = document.getElementById('date2');
        const spanDate2 = document.getElementById('span-date2');

        date2.disabled = true;

        date1.addEventListener('change', function() {
            date2.disabled = false;
            date2.value = date1.value;
        });

        date2.addEventListener('change', function() {
            if (date2.value < date1.value) {
                spanDate2.style.display = 'inline';
                date2.value = '';
            }
        });
    });
</script>
<?= $this->endSection(); ?>