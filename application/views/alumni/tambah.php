
<?php $mode = 'tambah'; ?>

<div class="row justify-content-center">
    <div class="col-lg-9">

        <a href="<?= base_url('alumni') ?>" class="btn btn-outline-secondary btn-sm mb-3">
            &larr; Kembali ke Daftar
        </a>

        <div class="card">
            <div class="card-body p-4">

                <span class="section-kicker">
                    <?= $mode === 'edit' ? 'PEMUTAKHIRAN DATA' : 'PENDATAAN ALUMNI' ?>
                </span>

                <h3 class="mb-1">
                    <?= $mode === 'edit' ? 'Edit Data Alumni' : 'Tambah Alumni' ?>
                </h3>

                <p class="text-muted">Isi informasi dengan benar. NIM harus terdiri dari 12 angka.</p>

                <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

                <?= form_open($mode === 'edit' ? 'alumni/edit/'.$a->id : 'alumni/tambah') ?>

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap <span class="wajib">*</span></label>
                        <input class="form-control" name="nama" required maxlength="100"
                            value="<?= set_value('nama', isset($a) ? $a->nama : '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">NIM (12 angka) <span class="wajib">*</span></label>
                        <input class="form-control" name="nim" required inputmode="numeric"
                            pattern="[0-9]{12}" minlength="12" maxlength="12"
                            value="<?= set_value('nim', isset($a) ? $a->nim : '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tahun Masuk <span class="wajib">*</span></label>
                        <input type="number" class="form-control" name="tahun_masuk"
                            min="1901" max="2026" required
                            value="<?= set_value('tahun_masuk', isset($a) ? $a->tahun_masuk : '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tahun Lulus <span class="wajib">*</span></label>
                        <input type="number" class="form-control" name="tahun_lulus"
                            min="1901" max="2026" required
                            value="<?= set_value('tahun_lulus', isset($a) ? $a->tahun_lulus : '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Pekerjaan <span class="wajib">*</span></label>

                        <?php
                        $kat = set_value(
                            'kategori_pekerjaan',
                            isset($a->kategori_pekerjaan) && $a->kategori_pekerjaan
                                ? $a->kategori_pekerjaan
                                : (isset($a->pekerjaan) ? $a->pekerjaan : '')
                        );

                        $daftarPekerjaan = array(
                            'Guru',
                            'Pengembang Perangkat Lunak',
                            'Pengembang Media Pembelajaran Digital',
                            'Pengembang Game Edukasi',
                            'IT Support',
                            'Administrator Jaringan',
                            'PNS / ASN',
                            'Karyawan Swasta',
                            'Wirausaha',
                            'Melanjutkan Studi',
                            'Belum Bekerja',
                            'Lainnya'
                        );
                        ?>

                        <select class="form-select" name="kategori_pekerjaan"
                            id="kategori_pekerjaan" required>
                            <option value="">Pilih pekerjaan</option>

                            <?php foreach ($daftarPekerjaan as $opsi): ?>
                                <option value="<?= html_escape($opsi) ?>"
                                    <?= $kat === $opsi ? 'selected' : '' ?>>
                                    <?= html_escape($opsi) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6" id="jenisGuruWrap">
                        <label class="form-label">Jenis Guru <span class="wajib">*</span></label>
                        <input class="form-control" name="jenis_guru" id="jenis_guru"
                            placeholder="Contoh: Informatika"
                            value="<?= set_value('jenis_guru', isset($a->jenis_guru) ? $a->jenis_guru : '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Bulan Lulus</label>
                        <?php $bulanLulus = set_value('bulan_lulus', isset($a->bulan_lulus) ? $a->bulan_lulus : ''); ?>

                        <select class="form-select" name="bulan_lulus">
                            <option value="">Pilih bulan (opsional)</option>
                            <?php foreach (array(
                                1=>'Januari', 2=>'Februari', 3=>'Maret',
                                4=>'April', 5=>'Mei', 6=>'Juni',
                                7=>'Juli', 8=>'Agustus', 9=>'September',
                                10=>'Oktober', 11=>'November', 12=>'Desember'
                            ) as $angka => $namaBulan): ?>
                                <option value="<?= $angka ?>"
                                    <?= (string)$bulanLulus === (string)$angka ? 'selected' : '' ?>>
                                    <?= $namaBulan ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Bulan Mulai Bekerja</label>
                        <?php $bulanKerja = set_value('bulan_mulai_kerja', isset($a->bulan_mulai_kerja) ? $a->bulan_mulai_kerja : ''); ?>

                        <select class="form-select" name="bulan_mulai_kerja">
                            <option value="">Pilih bulan (opsional)</option>
                            <?php foreach (array(
                                1=>'Januari', 2=>'Februari', 3=>'Maret',
                                4=>'April', 5=>'Mei', 6=>'Juni',
                                7=>'Juli', 8=>'Agustus', 9=>'September',
                                10=>'Oktober', 11=>'November', 12=>'Desember'
                            ) as $angka => $namaBulan): ?>
                                <option value="<?= $angka ?>"
                                    <?= (string)$bulanKerja === (string)$angka ? 'selected' : '' ?>>
                                    <?= $namaBulan ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Tahun Mulai Bekerja</label>
                        <input type="number" class="form-control" name="tahun_mulai_kerja"
                            min="1901" max="2026" placeholder="Contoh: 2024"
                            value="<?= set_value('tahun_mulai_kerja', isset($a->tahun_mulai_kerja) ? $a->tahun_mulai_kerja : '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Nomor Telepon <span class="wajib">*</span></label>
                        <input class="form-control" name="telepon" required
                            inputmode="numeric" maxlength="15"
                            placeholder="Contoh: 081234567890"
                            value="<?= set_value('telepon', isset($a->telepon) ? $a->telepon : '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Instansi / Perusahaan</label>
                        <input class="form-control" name="instansi" maxlength="150"
                            value="<?= set_value('instansi', isset($a->instansi) ? $a->instansi : '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" maxlength="100"
                            value="<?= set_value('email', isset($a->email) ? $a->email : '') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Profil LinkedIn</label>
                        <input type="url" class="form-control" name="linkedin" maxlength="255"
                            placeholder="https://www.linkedin.com/in/..."
                            value="<?= set_value('linkedin', isset($a->linkedin) ? $a->linkedin : '') ?>">
                    </div>

                </div>

                <p class="form-note mt-3">
                    <span class="wajib">*</span> Wajib diisi. Data kontak yang ditampilkan pada profil publik sebaiknya sudah mendapat persetujuan pemilik data.
                </p>

                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-primary px-4" type="submit">Simpan Data</button>
                    <a class="btn btn-secondary" href="<?= base_url('alumni') ?>">Batal</a>
                </div>

                <?= form_close() ?>

            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var kategori = document.getElementById('kategori_pekerjaan');
    var wrap = document.getElementById('jenisGuruWrap');
    var input = document.getElementById('jenis_guru');

    function atur() {
        var guru = kategori.value === 'Guru';

        wrap.style.display = guru ? 'block' : 'none';
        input.required = guru;

        if (!guru) {
            input.value = '';
        }
    }

    kategori.addEventListener('change', atur);
    atur();
})();
</script>
