<?= $this->extend('\layouts\layout\main') ?>

<?= $this->section('content') ?>
<?= $this->include('\layouts\layout\navbar') ?>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <h1 class="text-center mb-5 text-white">Detail Data Pribadi Pengguna</h1>

            <?php if (!empty($user)): ?>

                <div class="data-section shadow-sm p-4 mb-4">
                    <h3 class="mb-4 text-dark">👤 Data Pribadi</h3>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="data-label">Nomor ID</div>
                                    <div class="data-value"><?= esc($user['id_number'] ?? '-') ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="data-label">Nama Lengkap</div>
                                    <div class="data-value"><?= esc($user['full_name'] ?? '-') ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="data-label">Nama Panggilan</div>
                                    <div class="data-value"><?= esc($user['nickname'] ?? '-') ?></div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="data-label">Tempat & Tanggal Lahir</div>
                                    <div class="data-value"><?= esc($user['birth_place_date'] ?? '-') ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="data-label">Jenis Kelamin</div>
                                    <div class="data-value"><?= esc($user['gender'] ?? '-') ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="data-label">Golongan Darah</div>
                                    <div class="data-value"><?= esc($user['blood_type'] ?? '-') ?></div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <div class="data-label">Kewarganegaraan</div>
                                    <div class="data-value"><?= esc($user['nationality'] ?? '-') ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="data-label">Agama</div>
                                    <div class="data-value"><?= esc($user['religion'] ?? '-') ?></div>
                                </div>
                                <div class="col-md-4">
                                    <div class="data-label">Status Keluarga</div>
                                    <div class="data-value"><?= esc($user['family_status'] ?? '-') ?></div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 d-flex justify-content-center align-items-start">
                            <div class="text-center">

                                <div class="mb-3 p-2 border rounded" style="width: 150px; height: 200px; overflow: hidden;">
                                    <?php
                                    $photoName = $user['photo'] ?? 'default.png'; // Asumsi nama file foto disimpan di $user['photo']
                                    $photoUrl = base_url('biodata-photos/' . $photoName);
                                    ?>

                                    <?php if (isset($user['photo']) && $user['photo']): ?>
                                        <img src="<?= $photoUrl ?>" class="img-fluid rounded" alt="Foto Profil" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <span class="text-muted d-block pt-5">Photo</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">🏠 Alamat Tinggal Saat Ini</h3>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="data-label">Alamat Tinggal</div>
                            <div class="data-value"><?= esc($user['address_current'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="data-label">RT/RW</div>
                            <div class="data-value"><?= esc($user['rt_current'] ?? '-') ?> / <?= esc($user['rw_current'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="data-label">Kelurahan / Kecamatan</div>
                            <div class="data-value"><?= esc($user['suburb_current'] ?? '-') ?> / <?= esc($user['district_current'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="data-label">Kota/Kabupaten & Kode Pos</div>
                            <div class="data-value"><?= esc($user['city_current'] ?? '-') ?> (<?= esc($user['postal_code_current'] ?? '-') ?>)</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="data-label">Propinsi</div>
                            <div class="data-value"><?= esc($user['province_current'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="data-label">Status Kepemilikan Rumah</div>
                            <div class="data-value"><?= esc($user['ownership_current'] ?? '-') ?></div>
                        </div>
                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">🏘️ Alamat Sesuai KTP</h3>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <div class="data-label">Alamat KTP</div>
                            <div class="data-value"><?= esc($user['address_ktp'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="data-label">RT/RW KTP</div>
                            <div class="data-value"><?= esc($user['rt_ktp'] ?? '-') ?> / <?= esc($user['rw_ktp'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="data-label">Kelurahan / Kecamatan KTP</div>
                            <div class="data-value"><?= esc($user['suburb_ktp'] ?? '-') ?> / <?= esc($user['district_ktp'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="data-label">Kota/Kabupaten & Kode Pos KTP</div>
                            <div class="data-value"><?= esc($user['city_ktp'] ?? '-') ?> (<?= esc($user['postal_code_ktp'] ?? '-') ?>)</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="data-label">Propinsi KTP</div>
                            <div class="data-value"><?= esc($user['province_ktp'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="data-label">Status Kepemilikan Rumah KTP</div>
                            <div class="data-value"><?= esc($user['ownership_ktp'] ?? '-') ?></div>
                        </div>
                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">📞 Kontak</h3>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="data-label">No. Telepon Rumah</div>
                            <div class="data-value"><?= esc($user['home_phone'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="data-label">No. Telepon Genggam</div>
                            <div class="data-value"><?= esc($user['mobile_phone'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="data-label">Email</div>
                            <div class="data-value"><?= esc($user['email'] ?? '-') ?></div>
                        </div>
                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">🆘Kontak Darurat (Tidak Serumah)</h3>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="data-label">Nama</div>
                            <div class="data-value"><?= esc($emergency['emergency_name'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="data-label">Hubungan</div>
                            <div class="data-value"><?= esc($emergency['emergency_relationship'] ?? '-') ?></div>
                        </div>
                        <div class="row">
                            <div class="col-12 mb-3">
                                <div class="data-label">Alamat</div>
                                <div class="data-value"><?= esc($emergency['emergency_address'] ?? '-') ?></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="data-label">RT/RW</div>
                                <div class="data-value"><?= esc($emergency['emergency_rt'] ?? '-') ?> / <?= esc($emergency['emergency_rw'] ?? '-') ?></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="data-label">Kelurahan / Kecamatan</div>
                                <div class="data-value"><?= esc($emergency['emergency_suburb'] ?? '-') ?> / <?= esc($emergency['emergency_district'] ?? '-') ?></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="data-label">Kota/Kabupaten & Kode Pos</div>
                                <div class="data-value"><?= esc($emergency['emergency_city'] ?? '-') ?> (<?= esc($emergency['emergency_postal_code'] ?? '-') ?>)</div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="data-label">Propinsi</div>
                                <div class="data-value"><?= esc($emergency['emergency_province'] ?? '-') ?></div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="data-label">No. Telepon Rumah</div>
                                <div class="data-value"><?= esc($emergency['emergency_home_phone'] ?? '-') ?></div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="data-label">No. Telepon Genggam</div>
                                <div class="data-value"><?= esc($emergency['emergency_mobile_phone'] ?? '-') ?></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">👨‍💻Data Pegawai</h3>
                    <div class="row text-dark">
                        <div class="col-md-6 mb-3">
                            <strong>Inisial:</strong>
                            <p><?= esc($employee['initial']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Tgl. Mulai Bekerja:</strong>
                            <p><?= esc(date('d M Y', strtotime($employee['start_date']))) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>No. Induk Pegawai:</strong>
                            <p><?= esc($employee['employee_number']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Jabatan Saat Ini:</strong>
                            <p><?= esc($employee['current_position']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Dept./Divisi:</strong>
                            <p><?= esc($employee['division']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Golongan Pegawai:</strong>
                            <p><?= esc($employee['employee_group']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Status Pegawai:</strong>
                            <p class="badge bg-info text-light"><?= esc($employee['employee_status']) ?></p>
                        </div>
                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">🏷️Data Remunerasi</h3>
                    <div class="row text-dark">
                        <div class="col-md-6 mb-3">
                            <strong>BPJS Ketenagakerjaan:</strong>
                            <p><?= esc($employee['bpjs_kt']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>No. Kartu BPJS Ketenagakerjaan:</strong>
                            <p><?= esc($employee['bpjs_kt_number'] ?: '-') ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>BPJS Kesehatan:</strong>
                            <p><?= esc($employee['bpjs_ks']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>No. Kartu BPJS Kesehatan:</strong>
                            <p><?= esc($employee['bpjs_ks_number'] ?: '-') ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>Asuransi Kesehatan Lain:</strong>
                            <p><?= esc($employee['insurance']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>No. Kartu Asuransi Lain:</strong>
                            <p><?= esc($employee['insurance_number'] ?: '-') ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>NPWP:</strong>
                            <p><?= esc($employee['npwp']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong>No. NPWP</strong>
                            <p><?= esc($employee['npwp_number'] ?: '-') ?> (<?= esc($employee['npwp_address'] ?: '-') ?>)</p>
                        </div>
                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">🏦 Data Rekening Bank</h3>
                    <div class="row text-dark">
                        <div class="col-md-4 mb-3">
                            <strong>Nama Bank:</strong>
                            <p><?= esc($employee['bank_name']) ?></p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>No. Rekening:</strong>
                            <p><?= esc($employee['account_number']) ?></p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Atas Nama:</strong>
                            <p><?= esc($employee['account_holder_name']) ?></p>
                        </div>
                    </div>
                    <div class="row text-dark">
                        <div class="col-md-4 mb-3">
                            <strong>Nama Bank:</strong>
                            <p><?= esc($employee['bpr_natasha']) ?></p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>No. Rekening:</strong>
                            <p><?= esc($employee['bpr_natasha_number']) ?></p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <strong>Atas Nama:</strong>
                            <p><?= esc($employee['bpr_natasha_name']) ?></p>
                        </div>
                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">🎓Riwayat Pendidikan</h3>
                    <div class="row text-dark">

                        <?php if (!empty($employee_edu)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 15%;">Jenjang</th>
                                            <th style="width: 35%;">Lembaga/Institusi & Kota</th>
                                            <th style="width: 20%;">Jurusan</th>
                                            <th class="text-center" style="width: 20%;">Periode Studi</th>
                                            <th class="text-center" style="width: 10%;">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Lakukan perulangan untuk setiap baris pendidikan yang ditemukan di database
                                        foreach ($employee_edu as $edu):
                                        ?>
                                            <?php if (is_array($edu)): ?>
                                                <tr>
                                                    <td class="fw-bold"><?= esc($edu['level']) ?></td>
                                                    <td>
                                                        <?= esc($edu['institution']) ?><br>
                                                        <small class="text-muted"><?= esc($edu['city']) ?></small>
                                                    </td>
                                                    <td><?= esc($edu['major'] ?: '-') ?></td>
                                                    <td class="text-center">
                                                        <?= date('M Y', strtotime($edu['start_year'])) ?> - <?= date('M Y', strtotime($edu['end_year'])) ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php
                                                        $badgeColor = ($edu['status'] == 'Lulus' ? 'bg-success' : 'bg-warning text-dark');
                                                        ?>
                                                        <span class="badge <?= $badgeColor ?>">
                                                            <?= esc($edu['status']) ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-secondary text-center" role="alert">
                                <i class="bi bi-info-circle me-2"></i> Belum ada data yang diinput.
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">🥋Pelatihan/Kursus</h3>
                    <div class="row text-dark">

                        <?php if (!empty($employee_train)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 35%;">Nama Pelatihan</th>
                                            <th style="width: 25%;">Penyelenggara & Kota</th>
                                            <th class="text-center" style="width: 15%;">Tanggal</th>
                                            <th class="text-center" style="width: 10%;">Bersertifikat</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Lakukan perulangan untuk setiap baris pelatihan yang ditemukan di database
                                        foreach ($employee_train as $train):
                                        ?>
                                            <?php if (is_array($train)): // Proteksi dari nilai NULL 
                                            ?>
                                                <tr>
                                                    <td class="fw-bold"><?= esc($train['name']) ?></td>
                                                    <td>
                                                        <?= esc($train['organizer'] ?: '-') ?><br>
                                                        <small class="text-muted"><?= esc($train['city'] ?: '-') ?></small>
                                                    </td>
                                                    <td class="text-center">
                                                        <?= esc($train['date_month_year'] ?: '-') ?>
                                                    </td>
                                                    <td class="text-center">
                                                        <?php
                                                        // Menyesuaikan warna badge berdasarkan status certified
                                                        $certifiedStatus = esc($train['certified']);
                                                        $badgeColor = ($certifiedStatus == 'Ya' ? 'bg-success' : 'bg-secondary');
                                                        ?>
                                                        <span class="badge <?= $badgeColor ?>">
                                                            <?= $certifiedStatus ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-secondary text-center" role="alert">
                                <i class="bi bi-patch-exclamation me-2"></i> Pegawai belum memiliki riwayat pelatihan formal yang tersimpan.
                            </div>
                        <?php endif; ?>

                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">👨🏻‍🏫Penguasaan Bahasa</h3>
                    <div class="row text-dark">

                        <?php if (!empty($employee_lang)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 15%;">Bahasa</th>
                                            <th class="text-center">Mendengar</th>
                                            <th class="text-center">Membaca</th>
                                            <th class="text-center">Biacara</th>
                                            <th class="text-center">Menulis</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Lakukan perulangan untuk setiap baris pendidikan yang ditemukan di database
                                        foreach ($employee_lang as $lang):
                                        ?>
                                            <?php if (is_array($lang)): ?>
                                                <tr>
                                                    <td class="fw-bold"><?= esc($lang['language_name']) ?></td>
                                                    <td class="text-center"><?= esc($lang['listening_skill']) ?></td>
                                                    <td class="text-center"><?= esc($lang['reading_skill']) ?></td>
                                                    <td class="text-center"><?= esc($lang['speaking_skill']) ?></td>
                                                    <td class="text-center"><?= esc($lang['writing_skill']) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-secondary text-center" role="alert">
                                <i class="bi bi-info-circle me-2"></i> Belum ada data yang diinput.
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">🍳Daftar Kemampuan</h3>
                    <div class="row text-dark">

                        <?php if (!empty($skills)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Jenis Kemampuan/Keahlian</th>
                                            <th class="text-center">Penguasaan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Lakukan perulangan untuk setiap baris pendidikan yang ditemukan di database
                                        foreach ($skills as $skill):
                                        ?>
                                            <?php if (is_array($skill)): ?>
                                                <tr>
                                                    <td class="fw-bold"><?= esc($skill['skill_type']) ?></td>
                                                    <td class="text-center"><?= esc($skill['skill_level']) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-secondary text-center" role="alert">
                                <i class="bi bi-info-circle me-2"></i> Belum ada data yang diinput.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">🧑 Data Keluarga Inti</h3>
                    <div class="row">
                        <div class="col-md-4 mb-2">
                            <div class="data-label">Nama Pasangan</div>
                            <div class="data-value"><?= esc($fam_core['spouse_name'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-1">
                            <div class="data-label">Jenis Kelamin</div>
                            <div class="data-value"><?= esc($fam_core['spouse_gender'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="data-label">Tanggal Lahir</div>
                            <div class="data-value"><?= esc($fam_core['spouse_birth_date'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="data-label">Pendidikan</div>
                            <div class="data-value"><?= esc($fam_core['spouse_education'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="data-label">Pekerjaan</div>
                            <div class="data-value"><?= esc($fam_core['spouse_job'] ?? '-') ?></div>
                        </div>
                    </div>
                    <div class="row text-dark">
                        <?php if (!empty($fam_children)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 5%;">No</th>
                                            <th style="width: 25%;">Nama Anak</th>
                                            <th style="width: 5%;" class="text-center">L/P</th>
                                            <th style="width: 20%;" class="text-center">Tanggal Lahir</th>
                                            <th style="width: 15%;" class="text-center">Pendidikan</th>
                                            <th style="width: 20%;" class="text-center">Pekerjaan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Lakukan perulangan untuk setiap baris pendidikan yang ditemukan di database
                                        foreach ($fam_children as $index => $child):
                                        ?>
                                            <?php if (is_array($child)): ?>
                                                <tr>
                                                    <td class="text-center"><?= $index + 1 ?></td>
                                                    <td><?= esc($child['child_name']) ?></td>
                                                    <td class="text-center"><?= esc($child['child_gender']) ?></td>
                                                    <td class="text-center"><?= esc($child['child_birth_date']) ?></td>
                                                    <td class="text-center"><?= esc($child['child_education']) ?></td>
                                                    <td class="text-center"><?= esc($child['child_job']) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-secondary text-center" role="alert">
                                <i class="bi bi-info-circle me-2"></i> Belum ada data yang diinput.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="data-section shadow-sm">
                    <h3 class="mb-4 text-dark">🧓🏻 Susunan Anggota Keluarga (Termasuk Anda)</h3>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <div class="data-label">Nama Ayah</div>
                            <div class="data-value"><?= esc($fam_parents['father_name'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="data-label text-center">Tanggal Lahir</div>
                            <div class="data-value text-center"><?= esc($fam_parents['father_birth_date'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="data-label text-center">Pendidikan</div>
                            <div class="data-value text-center"><?= esc($fam_parents['father_education'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="data-label text-center">Pekerjaan</div>
                            <div class="data-value text-center"><?= esc($fam_parents['father_job'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="data-label">Nama Ibu</div>
                            <div class="data-value"><?= esc($fam_parents['mother_name'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="data-label text-center">Tanggal Lahir</div>
                            <div class="data-value text-center"><?= esc($fam_parents['mother_birth_date'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="data-label text-center">Pendidikan</div>
                            <div class="data-value text-center"><?= esc($fam_parents['mother_education'] ?? '-') ?></div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="data-label text-center">Pekerjaan</div>
                            <div class="data-value text-center"><?= esc($fam_parents['mother_job'] ?? '-') ?></div>
                        </div>
                    </div>
                    <div class="row text-dark">
                        <?php if (!empty($fam_siblings)): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped table-sm align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th style="width: 5%;">No</th>
                                            <th style="width: 25%;">Nama Saudara</th>
                                            <th style="width: 5%;" class="text-center">L/P</th>
                                            <th style="width: 20%;" class="text-center">Tanggal Lahir</th>
                                            <th style="width: 15%;" class="text-center">Pendidikan</th>
                                            <th style="width: 20%;" class="text-center">Pekerjaan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Lakukan perulangan untuk setiap baris pendidikan yang ditemukan di database
                                        foreach ($fam_siblings as $index => $sib):
                                        ?>
                                            <?php if (is_array($sib)): ?>
                                                <tr>
                                                    <td class="text-center"><?= $index + 1 ?></td>
                                                    <td><?= esc($sib['sibling_name']) ?></td>
                                                    <td class="text-center"><?= esc($sib['sibling_gender']) ?></td>
                                                    <td class="text-center"><?= esc($sib['sibling_birth_date']) ?></td>
                                                    <td class="text-center"><?= esc($sib['sibling_education']) ?></td>
                                                    <td class="text-center"><?= esc($sib['sibling_job']) ?></td>
                                                </tr>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-secondary text-center" role="alert">
                                <i class="bi bi-info-circle me-2"></i> Belum ada data yang diinput.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            <?php else: ?>
                <div class="alert alert-danger text-center" role="alert">
                    Data pengguna tidak ditemukan.
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?= $this->endSection(); ?>