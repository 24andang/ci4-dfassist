<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<div class="row mt-2 px-2">
    <h3 class="col-4">Buat Perintah Overtime</h3>
    <?php if (session()->getFlashdata('order')) : ?>
        <div class="alert alert-info col-6">
            <?= session()->getFlashdata('order'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>
</div>
<div class=" bg-light text-dark p-4">
    <form class="row" action="/overtime/create-submit" method="post">
        <div class="form-group col-3">
            <label for="date">Tanggal</label>
            <input type="date" class="form-control" id="date-input" name="date">
            <span class="text-sm text-danger" style="display: none;" id="warn-date">&#9888; Tanggal tidak valid.</span>
        </div>
        <div class="form-group col-2">
            <label for="start-time">Dari Jam</label>
            <input type="time" class="form-control" id="start-time" name="start-time">
            <span class="text-sm text-danger" style="display: none;" id="warn-start">&#9888; Jam tidak valid.</span>
        </div>
        <div class="form-group col-2">
            <label for="end-time">Sampai Jam</label>
            <input type="time" class="form-control" id="end-time" name="end-time">
            <span class="text-sm text-danger" style="display: none;" id="warn-end">&#9888; Jam tidak valid.</span>
        </div>
        <div class="col-3">
            <p class="alert alert-info mt-4" id="total"></p>
            <span class="text-sm text-danger" style="display: none;" id="warn-total">&#9888; Pilih karyawan terlebih dulu.</span>
        </div>
        <div class="col-2">
            <button type="submit" class="btn btn-primary mt-4 w-100" id="btn-submit">Submit</button>
        </div>
        <!-- ALASAN -->
        <div class="form-group col-md-6">
            <label for="reason">Alasan</label>

            <textarea class="form-control"
                id="reason"
                name="reason"
                rows="3"></textarea>

            <span class="text-sm text-danger"
                style="display: none;"
                id="warn-reason">

                &#9888; Alasan lembur wajib diisi.

            </span>
        </div>
        <!-- PILIH KARYAWAN -->
        <div class="dropdown col-6 mt-4 w-100">
            <button class="btn dropdown-toggle" type="button" id="dropdown-overtime" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" data-bs-auto-close="false">
                Pilih Karyawan
            </button>
            <div class="dropdown-menu p-3" aria-labelledby="dropdown-overtime">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 5%;"><input type="checkbox" id="check-all" aria-label="Checkbox for following text input"></th>
                            <th scope="col" style="width: 20%;">Inisial</th>
                            <th scope="col" style="width: 20%;">Nama</th>
                            <th scope="col"><input type="text" name="search" id="search-box" class="mr-4 form-control" placeholder="&#9992; Cari..." disabled></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $employee): ?>
                            <tr
                                class="dfa-dropdown-row"
                                data-checkbox-id="checkbox-<?= $employee['inisial']; ?>"
                                data-nik="<?= $employee['nik']; ?>">
                                <th scope="row">
                                    <input
                                        type="checkbox"
                                        class="dfa-check-item"
                                        id="checkbox-<?= $employee['inisial']; ?>"
                                        name="item-row"
                                        aria-label="Checkbox for following text input">
                                </th>

                                <td><?= $employee['inisial']; ?></td>
                                <td colspan="2"><?= $employee['nama']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="row mt-3">

            <div class="row mt-3">

                <!-- HARI LIBUR -->
                <div class="col-md-4">

                    <label class="d-block">
                        Hari Libur
                    </label>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input"
                            type="radio"
                            name="is_holiday"
                            id="holiday_yes"
                            value="1"
                            required>

                        <label class="form-check-label" for="holiday_yes">
                            Ya
                        </label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input"
                            type="radio"
                            name="is_holiday"
                            id="holiday_no"
                            value="0">

                        <label class="form-check-label" for="holiday_no">
                            Tidak
                        </label>
                    </div>

                </div>

                <!-- UANG MAKAN -->
                <div class="col-md-4">

                    <label class="d-block">
                        Uang Makan
                    </label>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input"
                            type="radio"
                            name="meal_allowance"
                            id="meal_yes"
                            value="1"
                            required>

                        <label class="form-check-label" for="meal_yes">
                            Ya
                        </label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input"
                            type="radio"
                            name="meal_allowance"
                            id="meal_no"
                            value="0">

                        <label class="form-check-label" for="meal_no">
                            Tidak
                        </label>
                    </div>

                </div>

                <!-- SHIFT -->
                <div class="col-md-4">

                    <label for="shift">
                        Shift
                    </label>

                    <select name="shift"
                        id="shift"
                        class="form-control"
                        required>

                        <option value="" selected disabled>
                            -- Pilih Shift --
                        </option>

                        <option value="1">Shift 1</option>
                        <option value="2">Shift 2</option>
                        <option value="3">Shift 3</option>

                    </select>

                </div>

            </div>

            <table class="table table-striped mt-4" id="selected-employees">
                <thead>
                    <tr>
                        <th scope="col" style="width: 5%;">#</th>
                        <th scope="col" style="width: 10%;">Inisial</th>
                        <th scope="col">Nama</th>
                        <th scope="col" style="width: 10%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Di sini -->
                </tbody>
            </table>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkAll = document.getElementById('check-all');
        const checkItems = document.querySelectorAll('.dfa-check-item');
        const searchBox = document.getElementById('search-box');
        const dropdownRows = document.querySelectorAll('.dfa-dropdown-row');
        const selectedEmployeesTable = document.getElementById('selected-employees').querySelector('tbody');
        // const countRows = document.getElementById('selected-employees').querySelector('tbody').querySelectorAll('tr').length;
        const total = document.getElementById('total');
        let no = 1;

        const dateInput = document.getElementById('date-input');
        const startTime = document.getElementById('start-time');
        const endTime = document.getElementById('end-time');
        const reason = document.getElementById('end-time');

        const warnDate = document.getElementById('warn-date');
        const warnStart = document.getElementById('warn-start');
        const warnEnd = document.getElementById('warn-end');
        const warnReason = document.getElementById('warn-reason');
        const warnTotal = document.getElementById('warn-total');
        const submitBtn = document.getElementById('btn-submit');

        async function filterEmployeesByOvertimeDate() {
            const tanggal = dateInput.value;

            // Kalau tanggal belum dipilih, tampilkan semua karyawan
            if (!tanggal) {
                dropdownRows.forEach(row => {
                    row.style.display = '';
                });

                return;
            }

            try {
                const response = await fetch(
                    `/overtime/check-employee?date=${encodeURIComponent(tanggal)}`
                );

                const result = await response.json();

                // Ambil daftar NIK yang sudah ikut lembur
                const overtimeNiks = result.data || [];

                dropdownRows.forEach(row => {
                    const nik = row.dataset.nik;

                    if (overtimeNiks.includes(nik)) {
                        // Karyawan sudah lembur di tanggal tersebut
                        row.style.display = 'none';

                        // Pastikan tidak terpilih
                        const checkbox = row.querySelector('.dfa-check-item');
                        if (checkbox) {
                            checkbox.checked = false;
                        }

                        // Hapus dari tabel karyawan terpilih jika ada
                        if (checkbox) {
                            removeEmployeeFromTable(checkbox.id);
                        }
                    } else {
                        // Karyawan belum lembur
                        row.style.display = '';
                    }
                });

                // Reset checkbox "Pilih Semua"
                checkAll.checked = false;

            } catch (error) {
                console.error('Gagal mengecek karyawan lembur:', error);
            }
        }

        dateInput.addEventListener('change', function() {
            filterEmployeesByOvertimeDate();
        });

        total.innerHTML = `Belum memilih karyawan.`;

        submitBtn.addEventListener('click', (e) => {
            const rowCount = selectedEmployeesTable.querySelectorAll('tr').length;
            if (dateInput.value === '') {
                e.preventDefault()
                warnDate.style.display = 'block'
            } else if (startTime.value === '') {
                e.preventDefault()
                warnStart.style.display = 'block'
            } else if (endTime.value === '') {
                e.preventDefault()
                warnEnd.style.display = 'block'
            } else if (reason.value === '') {
                e.preventDefault()
                warnReason.style.display = 'block'
            } else if (rowCount <= 0) {
                e.preventDefault()
                warnTotal.style.display = 'block'
            } else {
                warnDate.style.display = 'none'
                warnStart.style.display = 'none'
                warnEnd.style.display = 'none'
                warnReason.style.display = 'none'
                warnTotal.style.display = 'none'
            }
        })

        checkAll.addEventListener('change', () => {
            checkItems.forEach(item => {
                item.checked = checkAll.checked;
                toggleEmployeeInTable(item);
            });
        });

        checkItems.forEach(item => {
            item.addEventListener('change', () => {
                toggleEmployeeInTable(item);

                if (![...checkItems].every(item => item.checked)) {
                    checkAll.checked = false;
                } else {
                    checkAll.checked = true;
                }
            });
        });

        searchBox.addEventListener('input', () => {
            const searchValue = searchBox.value.toLowerCase();
            dropdownRows.forEach(row => {
                const inisial = row.cells[1].textContent.toLowerCase();
                const nama = row.cells[2].textContent.toLowerCase();
                if (inisial.includes(searchValue) || nama.includes(searchValue)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        function toggleEmployeeInTable(checkbox) {
            const row = checkbox.closest('tr');

            const inisial = row.cells[1].textContent.trim();
            const nama = row.cells[2].textContent.trim();
            const nik = row.dataset.nik;

            if (checkbox.checked) {
                addEmployeeToTable(inisial, nama, nik, checkbox.id);
            } else {
                removeEmployeeFromTable(checkbox.id);
            }
        }

        function addEmployeeToTable(inisial, nama, nik, checkboxId) {
            // Cek apakah karyawan sudah ada di tabel
            if (document.querySelector(`#row-${checkboxId}`)) return;

            const newRow = document.createElement('tr');
            newRow.id = `row-${checkboxId}`;
            newRow.innerHTML = `
            <td>${no++}</td>
            <td>${inisial}</td>
            <td>${nama}</td>
            <input type='text' hidden name='initial[]' value=${inisial}>
            <input type='text' hidden name='name[]' value="${nama}">
            <input type='text' hidden name='nik[]' value="${nik}">
            <td>
                <button class="btn btn-danger btn-sm remove-btn" data-checkbox-id="${checkboxId}">Hapus</button>
            </td>`;
            selectedEmployeesTable.appendChild(newRow);
            total.innerHTML = `${no - 1} Karyawan terpilih.`;

            newRow.querySelector('.remove-btn').addEventListener('click', () => {
                removeEmployeeFromTable(checkboxId);
                document.getElementById(checkboxId).checked = false;
                if (![...checkItems].some(item => item.checked)) {
                    checkAll.checked = false;
                }
            });
        }

        function removeEmployeeFromTable(checkboxId) {
            const row = document.querySelector(`#row-${checkboxId}`);
            if (row) {
                row.remove();
                const rows = selectedEmployeesTable.querySelectorAll('tr');
                no = 1;
                rows.forEach(r => {
                    r.cells[0].textContent = no++;
                });

                if (rows.length > 0) {
                    total.innerHTML = `${rows.length} Karyawan terpilih.`;
                } else {
                    total.innerHTML = `Belum memilih karyawan.`;
                }
            }
        }

        endTime.addEventListener('change', function() {
            if (endTime.value < startTime.value) {
                warnEnd.style.display = 'block'
                endTime.value = ''
            }
        });

    });
</script>
<?= $this->endSection(); ?>