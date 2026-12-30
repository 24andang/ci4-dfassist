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

            <form id="dataForm" method="post" action="/biodata/personal-data/<?= session()->get('inisial'); ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="form-section shadow-sm">
                    <h3 class="mb-3">Data Pribadi</h3>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="idNumber" class="form-label">Nomor KTP</label>
                            <input type="text" class="form-control" id="idNumber" name="idNumber" required>
                        </div>
                        <div class="col-md-4">
                            <label for="fullName" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="fullName" name="fullName" value="<?= $user['nama']; ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="nickname" class="form-label">Nama Panggilan</label>
                            <input type="text" class="form-control" id="nickname" name="nickname">
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label for="birthPlace" class="form-label">Tempat & Tanggal Lahir</label>
                            <div class="row px-3">
                                <input type="text" class="form-control col" id="birthPlace" name="birthPlace" placeholder="Kota/Kab Tempat Lahir" required>
                                <input type="date" class="form-control col ml-2" id="birthDate" name="birthDate" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label d-block">Status Keluarga</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="familyStatus" id="unmarried" value="Tidak Kawin">
                                <label class="form-check-label" for="unmarried">Tidak Kawin</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="familyStatus" id="married0" value="Kawin0" required>
                                <label class="form-check-label" for="married0">Kawin (K0)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="familyStatus" id="married1" value="Kawin1" required>
                                <label class="form-check-label" for="married1">Kawin (K1)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="familyStatus" id="married2" value="Kawin2" required>
                                <label class="form-check-label" for="married2">Kawin (K2)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="familyStatus" id="married3" value="Kawin3" required>
                                <label class="form-check-label" for="married3">Kawin (K3)</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="familyStatus" id="divorce" value="Duda/Janda" required>
                                <label class="form-check-label" for="divorce">Duda/Janda</label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-4">
                            <label class="form-label d-block">Jenis Kelamin</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" id="male" value="Laki-laki" required>
                                <label class="form-check-label" for="male">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="gender" id="female" value="Perempuan">
                                <label class="form-check-label" for="female">Perempuan</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">Golongan Darah</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="bloodType" id="aType" value="A">
                                <label class="form-check-label" for="aType">A</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="bloodType" id="bType" value="B">
                                <label class="form-check-label" for="bType">B</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="bloodType" id="oType" value="O">
                                <label class="form-check-label" for="oType">O</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="bloodType" id="abType" value="AB">
                                <label class="form-check-label" for="abType">AB</label>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label d-block">Kewarganegaraan</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="nationality" id="idn" value="Indonesia" required>
                                <label class="form-check-label" for="idn">Indonesia</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="nationality" id="otherNationality" value="Lainnya">
                                <label class="form-check-label" for="otherNationality">Lainnya</label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="form-label d-block">Agama</label>
                            <div class="d-flex flex-wrap">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="religion" id="islam" value="Islam" required>
                                    <label class="form-check-label" for="islam">Islam</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="religion" id="kristen" value="Kristen">
                                    <label class="form-check-label" for="kristen">Kristen</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="religion" id="katolik" value="Katolik">
                                    <label class="form-check-label" for="katolik">Katolik</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="religion" id="hindu" value="Hindu">
                                    <label class="form-check-label" for="hindu">Hindu</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="religion" id="budha" value="Budha">
                                    <label class="form-check-label" for="budha">Budha</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="religion" id="konghucu" value="Konghucu">
                                    <label class="form-check-label" for="konghucu">Konghucu</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label for="foto" class="form-label">Upload Foto</label>
                            <input class="form-control" type="file" name="foto" id="foto" accept="images/*" required>
                        </div>
                    </div>
                </div>

                <div class="form-section shadow-sm">
                    <h3 class="mb-3">Alamat Tinggal Saat Ini</h3>
                    <div class="mb-3">
                        <label for="addressCurrent" class="form-label">Alamat Tinggal</label>
                        <textarea class="form-control" id="addressCurrent" name="addressCurrent" rows="2" required></textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="rtCurrent" class="form-label">RT</label>
                            <input type="number" class="form-control" id="rtCurrent" name="rtCurrent">
                        </div>
                        <div class="col-md-3">
                            <label for="rwCurrent" class="form-label">RW</label>
                            <input type="number" class="form-control" id="rwCurrent" name="rwCurrent">
                        </div>
                        <div class="col-md-6">
                            <label for="suburbCurrent" class="form-label">Kelurahan / Desa</label>
                            <input type="text" class="form-control" id="suburbCurrent" name="suburbCurrent">
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-4">
                            <label for="districtCurrent" class="form-label">Kecamatan</label>
                            <input type="text" class="form-control" id="districtCurrent" name="districtCurrent">
                        </div>
                        <div class="col-md-4">
                            <label for="cityCurrent" class="form-label">Kota / Kabupaten</label>
                            <input type="text" class="form-control" id="cityCurrent" name="cityCurrent" required>
                        </div>
                        <div class="col-md-4">
                            <label for="postalCodeCurrent" class="form-label">Kode Pos</label>
                            <input type="text" class="form-control" id="postalCodeCurrent" name="postalCodeCurrent">
                        </div>
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label for="provinceCurrent" class="form-label">Propinsi</label>
                            <input type="text" class="form-control" id="provinceCurrent" name="provinceCurrent">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label d-block">Status Kepemilikan Rumah</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ownershipCurrent" id="privateCurrent" value="Pribadi" required>
                                <label class="form-check-label" for="privateCurrent">Pribadi</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ownershipCurrent" id="rentCurrent" value="Sewa">
                                <label class="form-check-label" for="rentCurrent">Sewa</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ownershipCurrent" id="parentCurrent" value="Orang Tua">
                                <label class="form-check-label" for="parentCurrent">Orang Tua</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="ownershipCurrent" id="otherCurrent" value="Lain-lain">
                                <label class="form-check-label" for="otherCurrent">Lain-lain</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-section shadow-sm">
                    <h3 class="mb-3">Alamat Sesuai KTP</h3>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="sameAddressCheck">
                        <label class="form-check-label" for="sameAddressCheck">Alamat Tinggal Sama dengan Alamat KTP</label>
                    </div>

                    <div id="ktpAddressFields">
                        <div class="mb-3">
                            <label for="addressKtp" class="form-label">Alamat Tinggal Sesuai KTP</label>
                            <textarea class="form-control" id="addressKtp" name="addressKtp" rows="2" required></textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="rtKtp" class="form-label">RT</label>
                                <input type="number" class="form-control" id="rtKtp" name="rtKtp">
                            </div>
                            <div class="col-md-3">
                                <label for="rwKtp" class="form-label">RW</label>
                                <input type="number" class="form-control" id="rwKtp" name="rwKtp">
                            </div>
                            <div class="col-md-6">
                                <label for="suburbKtp" class="form-label">Kelurahan / Desa</label>
                                <input type="text" class="form-control" id="suburbKtp" name="suburbKtp">
                            </div>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-4">
                                <label for="districtKtp" class="form-label">Kecamatan</label>
                                <input type="text" class="form-control" id="districtKtp" name="districtKtp">
                            </div>
                            <div class="col-md-4">
                                <label for="cityKtp" class="form-label">Kota / Kabupaten</label>
                                <input type="text" class="form-control" id="cityKtp" name="cityKtp" required>
                            </div>
                            <div class="col-md-4">
                                <label for="postalCodeKtp" class="form-label">Kode Pos</label>
                                <input type="text" class="form-control" id="postalCodeKtp" name="postalCodeKtp">
                            </div>
                        </div>
                        <div class="row g-3 mt-2">
                            <div class="col-md-6">
                                <label for="provinceKtp" class="form-label">Propinsi</label>
                                <input type="text" class="form-control" id="provinceKtp" name="provinceKtp">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label d-block">Status Kepemilikan Rumah</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="ownershipKtp" id="privateKtp" value="Pribadi" required>
                                    <label class="form-check-label" for="privateKtp">Pribadi</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="ownershipKtp" id="rentKtp" value="Sewa">
                                    <label class="form-check-label" for="rentKtp">Sewa</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="ownershipKtp" id="parentKtp" value="Orang Tua">
                                    <label class="form-check-label" for="parentKtp">Orang Tua</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="ownershipKtp" id="otherKtp" value="Lain-lain">
                                    <label class="form-check-label" for="otherKtp">Lain-lain</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-section shadow-sm">
                    <h3 class="mb-3">Kontak</h3>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="homePhone" class="form-label">No. Telepon Rumah</label>
                            <input type="tel" class="form-control" id="homePhone" name="homePhone">
                        </div>
                        <div class="col-md-4">
                            <label for="mobilePhone" class="form-label">No. Telepon Genggam</label>
                            <input type="tel" class="form-control" id="mobilePhone" name="mobilePhone" required>
                        </div>
                        <div class="col-md-4">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email">
                        </div>
                    </div>
                </div>

                <div class="form-section shadow-sm">
                    <h3 class="mb-3">Kontak Darurat (Tidak Serumah)</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="emergencyName" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="emergencyName" name="emergencyName" required>
                        </div>
                        <div class="col-md-6">
                            <label for="emergencyRelationship" class="form-label">Hubungan Keluarga</label>
                            <input type="text" class="form-control" id="emergencyRelationship" name="emergencyRelationship" required>
                        </div>
                    </div>

                    <div class="mb-3 mt-3">
                        <label for="emergencyAddress" class="form-label">Alamat Tinggal</label>
                        <textarea class="form-control" id="emergencyAddress" name="emergencyAddress" rows="2" required></textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-2">
                            <label for="emergencyRt" class="form-label">RT</label>
                            <input type="number" class="form-control" id="emergencyRt" name="emergencyRt">
                        </div>
                        <div class="col-md-2">
                            <label for="emergencyRw" class="form-label">RW</label>
                            <input type="number" class="form-control" id="emergencyRw" name="emergencyRw">
                        </div>
                        <div class="col-md-4">
                            <label for="emergencySuburb" class="form-label">Kelurahan</label>
                            <input type="text" class="form-control" id="emergencySuburb" name="emergencySuburb">
                        </div>
                        <div class="col-md-4">
                            <label for="emergencyDistrict" class="form-label">Kecamatan</label>
                            <input type="text" class="form-control" id="emergencyDistrict" name="emergencyDistrict">
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-4">
                            <label for="emergencyCity" class="form-label">Kota/Kabupaten</label>
                            <input type="text" class="form-control" id="emergencyCity" name="emergencyCity" required>
                        </div>
                        <div class="col-md-4">
                            <label for="emergencyProvince" class="form-label">Propinsi</label>
                            <input type="text" class="form-control" id="emergencyProvince" name="emergencyProvince">
                        </div>
                        <div class="col-md-4">
                            <label for="emergencyPostalCode" class="form-label">Kode Pos</label>
                            <input type="text" class="form-control" id="emergencyPostalCode" name="emergencyPostalCode">
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label for="emergencyHomePhone" class="form-label">No. Telepon Rumah</label>
                            <input type="tel" class="form-control" id="emergencyHomePhone" name="emergencyHomePhone">
                        </div>
                        <div class="col-md-6">
                            <label for="emergencyMobilePhone" class="form-label">No. Telepon Genggam</label>
                            <input type="tel" class="form-control" id="emergencyMobilePhone" name="emergencyMobilePhone">
                        </div>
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
            </from>
        </div>
    </div>
</div>

<script>
    document.getElementById('sameAddressCheck').addEventListener('change', function() {
        const isChecked = this.checked;
        const currentPrefix = 'Current'; // Suffix untuk alamat tinggal saat ini
        const ktpPrefix = 'Ktp'; // Suffix untuk alamat KTP

        const fields = [
            'address', 'rt', 'rw', 'suburb', 'district',
            'city', 'postalCode', 'province'
        ];

        // Fungsionalitas untuk mengisi data teks
        fields.forEach(field => {
            const currentId = field + currentPrefix;
            const ktpId = field + ktpPrefix;
            const currentEl = document.getElementById(currentId);
            const ktpEl = document.getElementById(ktpId);

            if (currentEl && ktpEl) {
                if (isChecked) {
                    ktpEl.value = currentEl.value;
                    ktpEl.setAttribute('readonly', 'readonly'); // Buat input menjadi read-only
                } else {
                    ktpEl.removeAttribute('readonly'); // Hapus read-only
                    //ktpEl.value = ''; // Opsional: Kosongkan jika uncheck
                }
            }
        });

        // Fungsionalitas untuk mengisi radio button 'Status Kepemilikan'
        const currentOwnershipRadios = document.querySelectorAll('input[name="ownershipCurrent"]');
        const ktpOwnershipRadios = document.querySelectorAll('input[name="ownershipKtp"]');

        ktpOwnershipRadios.forEach(ktpRadio => {
            if (isChecked) {
                // Nonaktifkan radio KTP dan hapus status 'required'
                ktpRadio.removeAttribute('required');
            } else {
                // Aktifkan radio KTP dan tambahkan status 'required' kembali
                ktpRadio.setAttribute('required', 'required');
                // Hapus checked status pada KTP saat uncheck (opsional)
                ktpRadio.checked = false;
            }
        });

        if (isChecked) {
            // Cari radio button di alamat saat ini yang ter-check
            const checkedCurrentRadio = Array.from(currentOwnershipRadios).find(radio => radio.checked);

            if (checkedCurrentRadio) {
                // Tentukan value dari radio yang ter-check
                const valueToCopy = checkedCurrentRadio.value;

                // Set radio button yang sesuai di alamat KTP menjadi checked
                ktpOwnershipRadios.forEach(ktpRadio => {
                    if (ktpRadio.value === valueToCopy) {
                        ktpRadio.checked = true;
                    }
                });
            }
        }
    });

    // Tambahkan event listener untuk memantau perubahan pada input alamat tinggal saat ini
    // sehingga perubahan otomatis tercopy jika checkbox di-check
    document.getElementById('dataForm').addEventListener('input', function(event) {
        if (document.getElementById('sameAddressCheck').checked) {
            const currentPrefix = 'Current';
            const ktpPrefix = 'Ktp';

            const fieldsMap = {
                'addressCurrent': 'addressKtp',
                'rtCurrent': 'rtKtp',
                'rwCurrent': 'rwKtp',
                'suburbCurrent': 'suburbKtp',
                'districtCurrent': 'districtKtp',
                'cityCurrent': 'cityKtp',
                'postalCodeCurrent': 'postalCodeKtp',
                'provinceCurrent': 'provinceKtp'
            };

            if (fieldsMap[event.target.id]) {
                document.getElementById(fieldsMap[event.target.id]).value = event.target.value;
            }

            // Untuk radio button (Status Kepemilikan)
            if (event.target.name === 'ownershipCurrent') {
                const valueToCopy = event.target.value;
                document.querySelectorAll('input[name="ownershipKtp"]').forEach(ktpRadio => {
                    ktpRadio.checked = ktpRadio.value === valueToCopy;
                });
            }
        }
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