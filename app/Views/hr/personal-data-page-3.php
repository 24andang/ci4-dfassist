<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<form action="/biodata/family-data/<?= session()->get('inisial'); ?>" method="post">

    <div class="container my-5">
        <?php if (session()->getFlashData('message')) : ?>
            <div class="alert alert-info">
                <?= session()->getFlashData('message'); ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="form-section shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">🧑‍💻 Formulir Keahlian</h4>
            <div class="card-body">
                <div id="form-keahlian">
                    <div class="row g-3 align-items-end mb-3">
                        <div class="col-md-5">
                            <label for="jenisKeahlian" class="form-label">Jenis Keahlian</label>
                            <input type="text" class="form-control" id="jenisKeahlian" placeholder="Contoh: Komputer, dll." name="skill_type">
                        </div>

                        <div class="col-md-5 ">
                            <label class="form-label d-block">Tingkat Keahlian</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="skill_level" id="tingkatBaik" value="Baik">
                                <label class="form-check-label" for="tingkatBaik">Baik</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="skill_level" id="tingkatCukup" value="Cukup">
                                <label class="form-check-label" for="tingkatCukup">Cukup</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="skill_level" id="tingkatKurang" value="Kurang">
                                <label class="form-check-label" for="tingkatKurang">Kurang</label>
                            </div>
                        </div>

                        <div class="col-md-2 d-grid">
                            <button type="button" class="btn btn-success" onclick="tambahKeahlian()">
                                <i class="bi bi-plus-lg"></i> Tambah
                            </button>
                        </div>
                        <label class="form-label fst-italic ">*klik tombol "Tambah" disamping untuk menyimpan data</label>
                    </div>
                </div>

                <hr>

                <h5 class="">Daftar Keahlian Anda:</h5>
                <ul id="list-keahlian" class="list-group">
                    <li class="list-group-item text-muted">Belum ada keahlian ditambahkan.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="form-section shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">👨‍👩‍👧 Formulir Data Keluarga</h4>
        </div>

        <!-- ================= SUAMI / ISTRI ================= -->
        <div class="card-body">
            <h5 class="mb-3">Data Suami / Istri</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Lahir</th>
                            <th>Pendidikan</th>
                            <th>Pekerjaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input type="text" class="form-control form-control-sm"
                                    name="spouse_name" placeholder="Nama Pasangan">
                            </td>

                            <td class="text-center">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input"
                                        type="radio" name="spouse_gender" value="L">
                                    <label class="form-check-label text-white">L</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input"
                                        type="radio" name="spouse_gender" value="P">
                                    <label class="form-check-label text-white">P</label>
                                </div>
                            </td>

                            <td>
                                <input type="date" class="form-control form-control-sm"
                                    name="spouse_birth_date">
                            </td>

                            <td>
                                <input type="text" class="form-control form-control-sm"
                                    name="spouse_education">
                            </td>

                            <td>
                                <input type="text" class="form-control form-control-sm"
                                    name="spouse_job">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <hr class="my-0">

        <!-- ================= ANAK ================= -->
        <div class="card-body">
            <h5 class="mb-3">Daftar Anak</h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="childrenTable">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Nama Anak</th>
                            <th>Jenis Kelamin</th>
                            <th>Tanggal Lahir</th>
                            <th>Pendidikan</th>
                            <th>Pekerjaan</th>
                            <th width="70">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <input type="text" class="form-control form-control-sm" name="children[0][name]">
                            </td>

                            <td class="text-center">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input"
                                        type="radio" name="children[0][gender]" value="L">
                                    <label class="form-check-label text-white">L</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input"
                                        type="radio" name="children[0][gender]" value="P">
                                    <label class="form-check-label text-white">P</label>
                                </div>
                            </td>

                            <td>
                                <input type="date" class="form-control form-control-sm"
                                    name="children[0][birth_date]">
                            </td>

                            <td>
                                <input type="text" class="form-control form-control-sm"
                                    name="children[0][education]">
                            </td>

                            <td>
                                <input type="text" class="form-control form-control-sm"
                                    name="children[0][job]">
                            </td>

                            <td class="text-center">
                                <button type="button"
                                    class="btn btn-sm btn-danger"
                                    onclick="removeRow(this)">✕</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button type="button"
                class="btn btn-sm btn-primary mt-2"
                onclick="addRow()">
                + Tambah Anak
            </button>
        </div>

        <div class="card shadow-sm mb-4 bg-dark">

            <!-- Header -->
            <div class="card-header">
                <h4 class="mb-0">👨‍👩‍👧‍👦 Susunan Anggota Keluarga Anda (Termasuk Anda)</h4>
            </div>

            <!-- ================= AYAH & IBU ================= -->
            <div class="card-body">
                <h5 class="mb-3">Orang Tua</h5>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light text-center">
                            <tr>
                                <th>Hubungan</th>
                                <th>Nama</th>
                                <th>Tanggal Lahir</th>
                                <th>Pendidikan</th>
                                <th>Pekerjaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Ayah -->
                            <tr>
                                <td class="text-center fw-semibold text-white">Ayah Kandung</td>
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        name="family[father][name]" required>
                                </td>
                                <td>
                                    <input type="date" class="form-control form-control-sm"
                                        name="family[father][birth_date]" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        name="family[father][education]" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        name="family[father][job]" required>
                                </td>
                            </tr>

                            <!-- Ibu -->
                            <tr>
                                <td class="text-center fw-semibold text-white">Ibu Kandung</td>
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        name="family[mother][name]" required>
                                </td>
                                <td>
                                    <input type="date" class="form-control form-control-sm"
                                        name="family[mother][birth_date]" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        name="family[mother][education]" required>
                                </td>
                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        name="family[mother][job]" required>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <hr class="my-0">

            <!-- ================= ANAK ================= -->
            <div class="card-body">
                <h5 class="mb-3">Anak</h5>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle" id="familyChildrenTable">
                        <thead class="table-light text-center">
                            <tr>
                                <th>Nama Anda/Saudara</th>
                                <th>Jenis Kelamin</th>
                                <th>Tanggal Lahir</th>
                                <th>Pendidikan</th>
                                <th>Pekerjaan</th>
                                <th width="70">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <input type="text" class="form-control form-control-sm" name="family_children[0][name]" required>
                                </td>

                                <td class="text-center">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"
                                            type="radio"
                                            name="family_children[0][gender]"
                                            value="L" required>
                                        <label class="form-check-label text-white">L</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input"
                                            type="radio"
                                            name="family_children[0][gender]"
                                            value="P" required>
                                        <label class="form-check-label text-white">P</label>
                                    </div>
                                </td>

                                <td>
                                    <input type="date" class="form-control form-control-sm"
                                        name="family_children[0][birth_date]" required>
                                </td>

                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        name="family_children[0][education]" required>
                                </td>

                                <td>
                                    <input type="text" class="form-control form-control-sm"
                                        name="family_children[0][job]" required>
                                </td>

                                <td class="text-center">
                                    <button type="button"
                                        class="btn btn-sm btn-danger"
                                        onclick="removeFamilyChild(this)">✕</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="alert alert-info small mt-4" role="alert">
                        *Mohon isi data anggota keluarga dimulai dari anak pertama
                    </div>
                </div>

                <button type="button"
                    class="btn btn-sm btn-primary mt-2"
                    onclick="addFamilyChild()">
                    + Tambah Anggota
                </button>
            </div>

        </div>
    </div>

    <!-- <div class="container mb-5">
        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary btn-lg">Selesai</button>
        </div>
    </div> -->

    <div class="d-grid mt-4">
        <button type="button" class="btn btn-primary btn-lg" onclick="openConfirmModal()">
            Simpan dan Lanjutkan
        </button>
    </div>
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title text-dark">Konfirmasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center text-dark">
                    Apakah anda yakin sudah mengisi data dengan benar?
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-primary w-100" onclick="submitForm()">Iya</button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    // --- Fungsi Keahlian ---
    function tambahKeahlian() {
        const jenisInput = document.getElementById('jenisKeahlian');
        const tingkatRadios = document.querySelectorAll('input[name="skill_level"]');
        const listKeahlian = document.getElementById('list-keahlian');

        const jenisKeahlian = jenisInput.value.trim();
        let tingkatKeahlian = '';

        tingkatRadios.forEach(radio => {
            if (radio.checked) {
                tingkatKeahlian = radio.value;
            }
        });

        if (jenisKeahlian === '' || tingkatKeahlian === '') {
            alert('Jenis Keahlian dan Tingkat Keahlian harus diisi.');
            return;
        }

        if (listKeahlian.querySelector('.text-muted')) {
            listKeahlian.innerHTML = '';
        }

        const listItem = document.createElement('li');
        listItem.className = 'list-group-item d-flex justify-content-between align-items-center';
        listItem.innerHTML = `
        ${jenisKeahlian} 
        <span class="badge ${getBadgeClass(tingkatKeahlian)} rounded-pill me-auto ms-3">${tingkatKeahlian}</span>
        
        <input type="hidden" name="skills[${jenisKeahlian}][type]" value="${jenisKeahlian}">
        <input type="hidden" name="skills[${jenisKeahlian}][level]" value="${tingkatKeahlian}">

        <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusItem(this, 'list-keahlian', 'skills[]', 'keahlian')">Hapus</button>
    `;

        listKeahlian.appendChild(listItem);

        jenisInput.value = '';
        tingkatRadios.forEach(radio => radio.checked = false);
        jenisInput.focus();
    }

    function getBadgeClass(tingkat) {
        switch (tingkat) {
            case 'Baik':
                return 'bg-success';
            case 'Cukup':
                return 'bg-warning text-dark';
            case 'Kurang':
                return 'bg-danger';
            default:
                return 'bg-secondary';
        }
    }


    // --- Fungsi Anak ---
    function tambahAnak() {
        const inputAnak = document.getElementById('inputNamaAnak');
        const listAnak = document.getElementById('list-anak');
        const namaAnak = inputAnak.value.trim();

        if (namaAnak === '') {
            alert('Nama Anak tidak boleh kosong.');
            inputAnak.focus();
            return;
        }

        const placeholder = listAnak.querySelector('.list-anak-placeholder');
        if (placeholder) {
            placeholder.remove();
        }

        const listItem = document.createElement('li');
        listItem.className = 'list-group-item d-flex justify-content-between align-items-center';
        listItem.innerHTML = `
        ${namaAnak} 
        
        <input type="hidden" name="children[]" value="${namaAnak}">
        
        <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusItem(this, 'list-anak', 'list-anak-placeholder', 'anak')">Hapus</button>
    `;

        listAnak.appendChild(listItem);

        inputAnak.value = '';
        inputAnak.focus();
    }


    // --- Fungsi Saudara ---
    function tambahSaudara() {
        const inputSaudara = document.getElementById('inputNamaSaudara');
        const listSaudara = document.getElementById('list-saudara');
        const namaSaudara = inputSaudara.value.trim();

        if (namaSaudara === '') {
            alert('Nama Saudara tidak boleh kosong.');
            inputSaudara.focus();
            return;
        }

        const placeholder = listSaudara.querySelector('.list-saudara-placeholder');
        if (placeholder) {
            placeholder.remove();
        }

        const listItem = document.createElement('li');
        listItem.className = 'list-group-item d-flex justify-content-between align-items-center';
        listItem.innerHTML = `
        ${namaSaudara} 
        
        <input type="hidden" name="siblings[]" value="${namaSaudara}">
        
        <button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusItem(this, 'list-saudara', 'list-saudara-placeholder', 'saudara')">Hapus</button>
    `;

        listSaudara.appendChild(listItem);

        inputSaudara.value = '';
        inputSaudara.focus();
    }


    // --- Fungsi Umum untuk Menghapus Item ---
    function hapusItem(buttonElement, listId, placeholderClass, itemName) {
        const listItem = buttonElement.closest('li');
        listItem.remove();

        const listContainer = document.getElementById(listId);

        if (listContainer.children.length === 0) {
            const placeholder = document.createElement('li');
            placeholder.className = `list-group-item text-muted ${placeholderClass}`;
            placeholder.textContent = `Belum ada ${itemName} ditambahkan.`;
            listContainer.appendChild(placeholder);
        }
    }

    let childIndex = 1;

    function addRow() {
        const tableBody = document.querySelector('#childrenTable tbody');

        const row = `
    <tr>
        <td>
            <input type="text" class="form-control form-control-sm"
                   name="children[${childIndex}][name]">
        </td>

        <td class="text-center">
            <div class="form-check form-check-inline">
                <input class="form-check-input"
                       type="radio"
                       id="child_${childIndex}_L"
                       name="children[${childIndex}][gender]"
                       value="L">
                <label class="form-check-label text-white"
                       for="child_${childIndex}_L">L</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input"
                       type="radio"
                       id="child_${childIndex}_P"
                       name="children[${childIndex}][gender]"
                       value="P">
                <label class="form-check-label text-white"
                       for="child_${childIndex}_P">P</label>
            </div>
        </td>

        <td>
            <input type="date" class="form-control form-control-sm"
                   name="children[${childIndex}][birth_date]">
        </td>

        <td>
            <input type="text" class="form-control form-control-sm"
                   name="children[${childIndex}][education]">
        </td>

        <td>
            <input type="text" class="form-control form-control-sm"
                   name="children[${childIndex}][job]">
        </td>

        <td class="text-center">
            <button type="button"
                    class="btn btn-sm btn-danger"
                    onclick="removeRow(this)">
                ✕
            </button>
        </td>
    </tr>
    `;

        tableBody.insertAdjacentHTML('beforeend', row);
        childIndex++;
    }

    function removeRow(btn) {
        const row = btn.closest('tr');
        row.remove();
    }

    let familyChildIndex = 1;

    function addFamilyChild() {
        const tbody = document.querySelector('#familyChildrenTable tbody');

        const row = `
        <tr>
            <td>
                <input type="text" class="form-control form-control-sm"
                       name="family_children[${familyChildIndex}][name]">
            </td>

            <td class="text-center">
                <div class="form-check form-check-inline">
                    <input class="form-check-input"
                           type="radio"
                           name="family_children[${familyChildIndex}][gender]"
                           value="L">
                    <label class="form-check-label text-white">L</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input"
                           type="radio"
                           name="family_children[${familyChildIndex}][gender]"
                           value="P">
                    <label class="form-check-label text-white">P</label>
                </div>
            </td>

            <td>
                <input type="date" class="form-control form-control-sm"
                       name="family_children[${familyChildIndex}][birth_date]">
            </td>

            <td>
                <input type="text" class="form-control form-control-sm"
                       name="family_children[${familyChildIndex}][education]">
            </td>

            <td>
                <input type="text" class="form-control form-control-sm"
                       name="family_children[${familyChildIndex}][job]">
            </td>

            <td class="text-center">
                <button type="button"
                        class="btn btn-sm btn-danger"
                        onclick="removeFamilyChild(this)">✕</button>
            </td>
        </tr>
    `;

        tbody.insertAdjacentHTML('beforeend', row);
        familyChildIndex++;
    }

    function removeFamilyChild(btn) {
        btn.closest('tr').remove();
    }

    function openConfirmModal() {
        const form = document.querySelector('form');

        if (!form.checkValidity()) {
            form.reportValidity(); // tampilkan pesan required
            return;
        }

        const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
        modal.show();
    }

    function submitForm() {
        document.querySelector('form').submit();
    }
</script>
<?= $this->endSection(); ?>