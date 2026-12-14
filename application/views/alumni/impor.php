
<div class="row justify-content-center">
    <div class="col-lg-8">

        <a href="<?= base_url('alumni') ?>" class="btn btn-outline-secondary btn-sm mb-3">
            &larr; Kembali
        </a>

        <div class="card">
            <div class="card-body p-4">

                <span class="section-kicker">PENGELOLAAN DATA</span>
                <h3>Impor Data Alumni</h3>

                <p class="text-muted">
                    Unggah file Excel (.xlsx) atau CSV agar data dapat dimasukkan sekaligus.
                </p>

                <?php if($hasil): ?>
                    <div class="alert alert-info">
                        <?= html_escape($hasil) ?>
                    </div>
                <?php endif; ?>

                <?= form_open_multipart('alumni/impor') ?>

                    <label class="form-label">Pilih file (.xlsx / .csv)</label>
                    <input type="file" name="file_excel" class="form-control" accept=".xlsx,.csv" required>

                    <button class="btn btn-primary mt-3" type="submit">
                        Mulai Impor
                    </button>

                <?= form_close() ?>

                <hr>

                <h6>Susunan Kolom File</h6>

                <p class="small text-muted">
                    Baris pertama file harus berisi nama kolom berikut:
                </p>

                <code>
                    nama, nim, tahun_masuk, tahun_lulus, pekerjaan, jenis_guru, telepon, instansi, email, linkedin, bulan_lulus, bulan_mulai_kerja, tahun_mulai_kerja
                </code>

                <p class="small mt-2">
                    <a href="<?= base_url('template_import_alumni.xlsx') ?>">
                        Unduh template Excel (.xlsx)
                    </a>
                    ·
                    <a href="<?= base_url('template_import_alumni.csv') ?>">
                        Unduh template CSV
                    </a>
                </p>

                <p class="small text-muted mt-2 mb-0">
                    <strong>Kolom wajib:</strong> nama, nim, tahun_masuk, tahun_lulus, pekerjaan, dan telepon.
                    Pilihan pekerjaan harus sesuai dengan pilihan yang tersedia pada formulir.
                    Jika pekerjaan adalah Guru, isi jenis_guru dengan nama mata pelajaran saja
                    (contoh: Informatika). Jika bukan Guru, kolom jenis_guru boleh dikosongkan.
                    NIM harus terdiri dari 12 angka. Data dengan NIM yang sudah terdaftar akan dilewati.
                    Kolom bulan dan tahun mulai bekerja boleh dikosongkan jika belum bekerja atau sedang melanjutkan studi.
                </p>

            </div>
        </div>

    </div>
</div>
