<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <h1 class="text-center mb-4">Formulir Data Diri</h1>

            <?php if (session()->getFlashData('message')) : ?>
                <div class="alert alert-info">
                    <?= session()->getFlashData('message'); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="/biodata/employee-data/<?= session()->get('inisial'); ?>">
                <div class="form-section shadow-sm">
                    <h3 class="mb-3 text-primary">Data Kepegawaian</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="startDate" class="form-label">Tgl. Mulai Bekerja</label>
                            <input type="text" class="form-control" id="startDate" name="startDate" value="<?= $user['tgl_join'] ?>" readonly required>
                        </div>
                        <div class="col-md-6">
                            <label for="employeeNumber" class="form-label">No. Induk Pegawai</label>
                            <input type="text" class="form-control" id="employeeNumber" name="employeeNumber" value="<?= $user['nik']; ?>" readonly required>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label for="currentPosition" class="form-label">Jabatan Saat Ini</label>
                            <!-- <input type="text" class="form-control" id="currentPosition" name="currentPosition"  required> -->
                            <select name="currentPosition" id="currentPosition" class="form-select">
                                <?php foreach ($positions as $pos) : ?>
                                    <option value="<?= $pos['jabatan'] ?>" <?= $user['jabatan'] == $pos['jabatan'] ? 'selected' : '' ?>><?= $pos['jabatan'] ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="division" class="form-label">Dept./Divisi</label>
                            <!-- <input type="text" class="form-control" id="division" name="division" required> -->
                            <select name="division" id="division" class="form-select">
                                <?php foreach ($departements as $dept) : ?>
                                    <option value="<?= $dept['departemen'] ?>" <?= $user['departemen'] == $dept['departemen'] ? 'selected' : '' ?>><?= $dept['departemen'] ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mt-3">
                        <div class="col-md-6">
                            <label class="form-label d-block">Golongan Pegawai</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="employeeGroup" id="groupKaryawan" value="Karyawan">
                                <label class="form-check-label" for="groupKaryawan">Karyawan</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="employeeGroup" id="groupStaff" value="Staff" required>
                                <label class="form-check-label" for="groupStaff">Staff</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="employeeGroup" id="groupSupervisor" value="Supervisor">
                                <label class="form-check-label" for="groupSpv">Supervisor</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="employeeGroup" id="groupManager" value="Manager">
                                <label class="form-check-label" for="groupManager">Manager</label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label d-block">Status Pegawai</label>
                            <div class="d-flex flex-wrap">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="employeeStatus" id="statusTetap" value="Karyawan Tetap" required>
                                    <label class="form-check-label" for="statusTetap">Karyawan Tetap</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="employeeStatus" id="statusKontrak" value="Karyawan Kontrak">
                                    <label class="form-check-label" for="statusKontrak">Karyawan Kontrak</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-section shadow-sm">
                    <h3 class="mb-3 text-success">Data Remunerasi</h3>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label d-block">BPJS Ketenagakerjaan</label>
                        </div>
                        <div class="col-md-8">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="bpjsKt" id="bpjsKtNo" value="Tidak" required>
                                <label class="form-check-label" for="bpjsKtNo">Tidak</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="bpjsKt" id="bpjsKtYes" value="Ya">
                                <label class="form-check-label" for="bpjsKtYes">Ya</label>
                            </div>
                            <div class="mt-2">
                                <label for="bpjsKtNumber" class="form-label">No. Kartu Kepersertaan</label>
                                <input type="text" class="form-control" id="bpjsKtNumber" name="bpjsKtNumber" placeholder="Contoh: 1234567890">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label d-block">BPJS Kesehatan</label>
                        </div>
                        <div class="col-md-8">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="bpjsKs" id="bpjsKsNo" value="Tidak" required>
                                <label class="form-check-label" for="bpjsKsNo">Tidak</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="bpjsKs" id="bpjsKsYes" value="Ya">
                                <label class="form-check-label" for="bpjsKsYes">Ya</label>
                            </div>
                            <div class="mt-2">
                                <label for="bpjsKsNumber" class="form-label">No. Kartu Kepersertaan</label>
                                <input type="text" class="form-control" id="bpjsKsNumber" name="bpjsKsNumber" placeholder="Contoh: 000111222333">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label d-block">Asuransi Kesehatan Lain</label>
                        </div>
                        <div class="col-md-8">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="insurance" id="insuranceNo" value="Tidak" required>
                                <label class="form-check-label" for="insuranceNo">Tidak</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="insurance" id="insuranceYes" value="Ya">
                                <label class="form-check-label" for="insuranceYes">Ya</label>
                            </div>
                            <div class="mt-2">
                                <label for="insuranceNumber" class="form-label">Nama Asuransi</label>
                                <input type="text" class="form-control" id="insuranceNumber" name="insuranceNumber" placeholder="Nama Asuransi">
                            </div>
                            <div class="mt-2">
                                <label for="insuranceNumber" class="form-label">No. Kartu Kepersertaan</label>
                                <input type="text" class="form-control" id="insuranceNumber" name="insuranceNumber" placeholder="No. Kartu">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label d-block">NPWP</label>
                        </div>
                        <div class="col-md-8">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="npwp" id="npwpNo" value="Tidak">
                                <label class="form-check-label" for="npwpNo">Tidak</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="npwp" id="npwpYes" value="Ya">
                                <label class="form-check-label" for="npwpYes">Ya</label>
                            </div>
                            <div class="mt-2">
                                <label for="npwpNumber" class="form-label">No. Kartu</label>
                                <input type="text" class="form-control" id="npwpNumber" name="npwpNumber" placeholder="No. NPWP">
                            </div>
                            <div class="mt-2">
                                <label for="npwpAddress" class="form-label">Alamat Sesuai NPWP</label>
                                <input type="text" class="form-control" id="npwpAddress" name="npwpAddress" placeholder="Alamat NPWP">
                            </div>
                        </div>
                    </div>

                    <hr>

                    <h5 class="mt-4 mb-3 text-muted">Data Rekening Bank</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="bankName" class="form-label">Nama Bank Payroll</label>
                            <input type="text" class="form-control" id="bankName" name="bankName" required>
                        </div>
                        <div class="col-md-4">
                            <label for="accountNumber" class="form-label">No. Rekening</label>
                            <input type="text" class="form-control" id="accountNumber" name="accountNumber" required>
                        </div>
                        <div class="col-md-4">
                            <label for="accountHolderName" class="form-label">Atas Nama</label>
                            <input type="text" class="form-control" id="accountHolderName" name="accountHolderName" required>
                        </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-4">
                            <label for="bprnatasha" class="form-label">Tabungan Wajib</label>
                            <input type="text" class="form-control" id="bprnatasha" name="bprnatasha" placeholder="BPR Natasha Edelweis" value="BPR Natasha Edelweis" required readonly>
                        </div>
                        <div class="col-md-4">
                            <label for="bprnatashanumber" class="form-label">No. Rekening</label>
                            <input type="text" class="form-control" id="bprnatashanumber" name="bprnatashanumber" required>
                        </div>
                        <div class="col-md-4">
                            <label for="bpr_natasha_name" class="form-label">Atas Nama</label>
                            <input type="text" class="form-control" id="bpr_natasha_name" name="bpr_natasha_name" required>
                        </div>
                    </div>
                </div>

                <div class="form-section shadow-sm">
                    <h3 class="mb-4 text-info">Data Pendidikan Formal</h3>

                    <div class="row text-muted small border-bottom mb-3 pb-1 fw-bold">
                        <div class="col-md-2">Jenjang</div>
                        <div class="col-md-3">Lembaga/ Institusi & Kota</div>
                        <div class="col-md-2">Jurusan</div>
                        <div class="col-md-3 text-center">Periode Studi</div>
                        <div class="col-md-2 text-center">Status</div>
                    </div>

                    <?php
                    // Array Jenjang untuk mempermudah perulangan dan penamaan input
                    $levels = [
                        'SD' => 'SD',
                        'SLTP' => 'SLTP/SMP',
                        'SLTA' => 'SLTA/SMA',
                        'D3' => 'D3/Akademi',
                        'S1' => 'Universitas (S1)',
                        'Sekolah Profesi' => 'Sekolah Provesi',
                        'S2S3' => 'Pasca Sarjana (S2/S3)'
                    ];

                    foreach ($levels as $prefix => $label):
                    ?>
                        <div class="row g-3 mb-4 align-items-center">
                            <div class="col-md-2 data-label"><?= $label ?></div>

                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm mb-1" name="<?= strtolower($prefix) ?>Institution" placeholder="Nama Lembaga/Institusi" <?= ($prefix === 'SD' || $prefix === 'SLTP' || $prefix === 'SLTA') ? 'required' : '' ?>>
                                <input type="text" class="form-control form-control-sm" name="<?= strtolower($prefix) ?>City" placeholder="Kota Institusi" <?= ($prefix === 'SD' || $prefix === 'SLTP' || $prefix === 'SLTA') ? 'required' : '' ?>>
                            </div>

                            <div class="col-md-2">
                                <input type="text" class="form-control form-control-sm" name="<?= strtolower($prefix) ?>Major" placeholder="<?= ($prefix === 'SD' || $prefix === 'SLTP') ? '-' : 'Jurusan / Bidang Studi' ?>" <?= ($prefix === 'SD' || $prefix === 'SLTP') ? 'disabled' : '' ?>>
                            </div>

                            <div class="col-md-3">
                                <div class="input-group input-group-sm">
                                    <input type="month"
                                        class="form-control text-center"
                                        name="<?= strtolower($prefix) ?>StartMonth"
                                        placeholder="Dari">
                                    <span class="input-group-text">-</span>
                                    <input type="month"
                                        class="form-control text-center"
                                        name="<?= strtolower($prefix) ?>EndMonth"
                                        placeholder="S/D">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="<?= strtolower($prefix) ?>Status" id="<?= strtolower($prefix) ?>Lulus" value="Lulus" <?= ($prefix === 'SD') ?: '' ?>>
                                    <label class="form-check-label small" for="<?= strtolower($prefix) ?>Lulus">Lulus</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="<?= strtolower($prefix) ?>Status" id="<?= strtolower($prefix) ?>Belajar" value="Masih Belajar">
                                    <label class="form-check-label small" for="<?= strtolower($prefix) ?>Belajar">Belajar</label>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="alert alert-info small mt-4" role="alert">
                        *Mohon isi data pendidikan secara urut dari yang paling awal (SD).
                    </div>
                </div>

                <div class="form-section shadow-sm">
                    <h3 class="mb-4 text-warning">Data Pelatihan / Sertifikasi</h3>

                    <div class="row text-muted small border-bottom mb-3 pb-1 fw-bold">
                        <div class="col-md-3">Nama Pelatihan/Sertifikasi</div>
                        <div class="col-md-3">Tempat/Kota</div>
                        <div class="col-md-3">Lembaga/Penyelenggara</div>
                        <div class="col-md-1 text-center">Tahun Pelaksanaan</div>
                        <div class="col-md-2 text-center">Berijasah</div>
                    </div>

                    <div id="trainingContainer">
                        <div class="training-row row g-3 mb-3 align-items-center" data-index="0">
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm" name="training[0][name]" placeholder="Nama Pelatihan">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm" name="training[0][city]" placeholder="Tempat/Kota">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control form-control-sm" name="training[0][organizer]" placeholder="Lembaga Penyelenggara">
                            </div>
                            <div class="col-md-1">
                                <!-- <input type="text" class="form-control form-control-sm text-center" name="training[0][date]" placeholder="Bln/Thn"> -->
                                <input type="month"
                                    class="form-control text-center"
                                    name="<?= strtolower($prefix) ?>StartMonth"
                                    placeholder="Dari">
                                </input>
                            </div>
                            <div class="col-md-2 d-flex justify-content-center">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="training[0][certified]" id="certifiedYes0" value="Ya">
                                    <label class="form-check-label small" for="certifiedYes0">Ya</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="training[0][certified]" id="certifiedNo0" value="Tidak">
                                    <label class="form-check-label small" for="certifiedNo0">Tidak</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="addTrainingRow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />
                            </svg>
                            Tambah Pelatihan
                        </button>
                    </div>
                </div>

                <div class="form-section shadow-sm">
                    <h3 class="mb-4">Kemampuan Bahasa Asing</h3>

                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle">
                            <thead class="table-dark text-center align-middle">
                                <tr>
                                    <th rowspan="2" class="align-middle" style="width: 20%;">BAHASA</th>
                                    <th colspan="3">MENDENGAR</th>
                                    <th colspan="3">MEMBACA</th>
                                    <th colspan="3">BICARA</th>
                                    <th colspan="3">MENULIS</th>
                                    <th rowspan="2" class="align-middle" style="width: 25px;"></th>
                                </tr>
                                <tr>
                                    <th>B</th>
                                    <th>C</th>
                                    <th>K</th>
                                    <th>B</th>
                                    <th>C</th>
                                    <th>K</th>
                                    <th>B</th>
                                    <th>C</th>
                                    <th>K</th>
                                    <th>B</th>
                                    <th>C</th>
                                    <th>K</th>
                                </tr>
                            </thead>
                            <tbody id="languageTableBody">
                                <tr class="language-row" data-index="0">
                                    <td>
                                        <select class="form-control form-control-sm mb-1"
                                            name="language[0][name]"
                                            onchange="if(this.value==='Lainnya'){this.nextElementSibling.classList.remove('d-none')}else{this.nextElementSibling.classList.add('d-none');this.nextElementSibling.value='';}">
                                            <option value="">-- Pilih Bahasa --</option>
                                            <option value="Inggris">Bahasa Inggris</option>
                                            <option value="Jepang">Bahasa Jepang</option>
                                            <option value="China">Bahasa China</option>
                                            <option value="Jerman">Bahasa Jerman</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>

                                        <input type="text"
                                            class="form-control form-control-sm d-none"
                                            placeholder="Tulis bahasa lainnya">
                                    </td>

                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][listening]" value="B"><label class="form-check-label visually-hidden">B</label></div>
                                    </td>
                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][listening]" value="C"><label class="form-check-label visually-hidden">C</label></div>
                                    </td>
                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][listening]" value="K"><label class="form-check-label visually-hidden">K</label></div>
                                    </td>

                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][reading]" value="B"><label class="form-check-label visually-hidden">B</label></div>
                                    </td>
                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][reading]" value="C"><label class="form-check-label visually-hidden">C</label></div>
                                    </td>
                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][reading]" value="K"><label class="form-check-label visually-hidden">K</label></div>
                                    </td>

                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][speaking]" value="B"><label class="form-check-label visually-hidden">B</label></div>
                                    </td>
                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][speaking]" value="C"><label class="form-check-label visually-hidden">C</label></div>
                                    </td>
                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][speaking]" value="K"><label class="form-check-label visually-hidden">K</label></div>
                                    </td>

                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][writing]" value="B"><label class="form-check-label visually-hidden">B</label></div>
                                    </td>
                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][writing]" value="C"><label class="form-check-label visually-hidden">C</label></div>
                                    </td>
                                    <td class="text-center p-0" style="width: 50px;">
                                        <div class="form-check d-flex justify-content-center m-0 p-1"><input class="form-check-input" type="radio" name="language[0][writing]" value="K"><label class="form-check-label visually-hidden">K</label></div>
                                    </td>

                                    <td class="text-center p-0 align-middle" style="width: 25px;"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 d-flex justify-content-between">
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="addLanguageRow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />
                            </svg>
                            Tambah Bahasa
                        </button>
                        <p class="small mb-0">B = Baik | C = Cukup | K = Kurang</p>
                    </div>
                </div>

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

        </div>
    </div>
</div>

<script>
    document.getElementById('addTrainingRow').addEventListener('click', function() {
        const container = document.getElementById('trainingContainer');
        const lastRow = container.querySelector('.training-row:last-child');
        let newIndex = 0;

        // Tentukan indeks baru
        if (lastRow) {
            const lastIndex = parseInt(lastRow.getAttribute('data-index'));
            newIndex = lastIndex + 1;
        }

        // Ambil HTML baris terakhir
        // Clone menggunakan template string dari baris pertama untuk memastikan kebersihan
        const newRowHtml = `
            <div class="training-row row g-3 mb-3 align-items-center" data-index="${newIndex}">
                <div class="col-md-3">
                    <input type="text" class="form-control form-control-sm" name="training[${newIndex}][name]" placeholder="Nama Pelatihan">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control form-control-sm" name="training[${newIndex}][city]" placeholder="Tempat/Kota">
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control form-control-sm" name="training[${newIndex}][organizer]" placeholder="Lembaga Penyelenggara">
                </div>
                <div class="col-md-1">
                    <input type="month"
                                    class="form-control text-center"
                                    name="<?= strtolower($prefix) ?>StartMonth"
                                    placeholder="Dari">
                                </input>
                </div>
                <div class="col-md-2 d-flex justify-content-center align-items-center">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="training[${newIndex}][certified]" id="certifiedYes${newIndex}" value="Ya">
                        <label class="form-check-label small" for="certifiedYes${newIndex}">Ya</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="training[${newIndex}][certified]" id="certifiedNo${newIndex}" value="Tidak" checked>
                        <label class="form-check-label small" for="certifiedNo${newIndex}">Tidak</label>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-training-row" style="--bs-btn-padding-y: .1rem; --bs-btn-padding-x: .3rem; --bs-btn-font-size: .75rem;">
                        X
                    </button>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', newRowHtml);
    });

    // Fungsi untuk menghapus baris (Delegation event)
    document.getElementById('trainingContainer').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-training-row')) {
            const rowToRemove = e.target.closest('.training-row');
            if (rowToRemove) {
                // Pastikan setidaknya ada satu baris tersisa
                if (document.querySelectorAll('.training-row').length > 1) {
                    rowToRemove.remove();
                } else {
                    alert('Minimal harus ada satu baris pelatihan.');
                }
            }
        }
    });

    // Fungsi bantuan untuk membuat HTML input radio skill
    function generateSkillInputs(skillName, index) {
        const levels = ['B', 'C', 'K'];
        let html = '';
        levels.forEach(level => {
            html += `
                <td class="text-center p-0" style="width: 50px;">
                    <div class="form-check d-flex justify-content-center m-0 p-1">
                        <input class="form-check-input" type="radio" 
                            name="language[${index}][${skillName}]" 
                            id="lang${index}${skillName}${level}" 
                            value="${level}">
                        <label class="form-check-label visually-hidden" for="lang${index}${skillName}${level}">${level}</label>
                    </div>
                </td>
            `;
        });
        return html;
    }

    // Fungsi untuk membuat baris baru
    function createNewLanguageRow(newIndex) {
        const row = document.createElement('tr');
        row.className = 'language-row';
        row.setAttribute('data-index', newIndex);
        row.innerHTML = `
            <td>
                                        <select class="form-control form-control-sm mb-1"
                                            name="language[${newIndex}][name]"
                                            onchange="if(this.value==='Lainnya'){this.nextElementSibling.classList.remove('d-none')}else{this.nextElementSibling.classList.add('d-none');this.nextElementSibling.value='';}">
                                            <option value="">-- Pilih Bahasa --</option>
                                            <option value="Inggris">Bahasa Inggris</option>
                                            <option value="Jepang">Bahasa Jepang</option>
                                            <option value="China">Bahasa China</option>
                                            <option value="Jerman">Bahasa Jerman</option>
                                            <option value="Lainnya">Lainnya</option>
                                        </select>

                                        <input type="text"
                                            class="form-control form-control-sm d-none"
                                            placeholder="Tulis bahasa lainnya">
                                    </td>
            
            ${generateSkillInputs('listening', newIndex)}
            
            ${generateSkillInputs('reading', newIndex)}

            ${generateSkillInputs('speaking', newIndex)}

            ${generateSkillInputs('writing', newIndex)}
            
            <td class="text-center p-0 align-middle" style="width: 25px;">
                <button type="button" class="btn btn-sm btn-outline-danger remove-language-row" style="--bs-btn-padding-y: .1rem; --bs-btn-padding-x: .3rem; --bs-btn-font-size: .75rem;">
                    X
                </button>
            </td>
        `;
        return row;
    }


    document.addEventListener('DOMContentLoaded', function() {
        const tableBody = document.getElementById('languageTableBody');
        const addRowButton = document.getElementById('addLanguageRow');
        let indexCounter = 1; // Mulai dari 1 karena indeks 0 sudah ada

        // Event listener untuk menambah baris
        addRowButton.addEventListener('click', function() {
            const newRow = createNewLanguageRow(indexCounter);
            tableBody.appendChild(newRow);
            indexCounter++;
        });

        // Event listener untuk menghapus baris (Delegation event)
        tableBody.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-language-row')) {
                const rowToRemove = e.target.closest('.language-row');
                // Pastikan setidaknya ada satu baris tersisa
                if (tableBody.querySelectorAll('.language-row').length > 1) {
                    rowToRemove.remove();
                } else {
                    alert('Minimal harus ada satu baris bahasa.');
                }
            }
        });
    });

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