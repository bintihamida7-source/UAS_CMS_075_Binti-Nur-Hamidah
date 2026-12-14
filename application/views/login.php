
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Data Alumni</title>
    <link href="<?= base_url('assets/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/style.css?v=20261214') ?>" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">

<div class="card w-100" style="max-width:440px">
    <div class="card-body p-4">

        <div class="text-center mb-4">
            <div class="logo-bulat mb-2">🎓</div>
            <h3>Data Alumni</h3>
            <p class="text-muted">Masuk Admin dan Alumni Pendidikan Informatika</p>
        </div>

        <p class="text-danger small">* Wajib diisi</p>

        <?php if($this->session->flashdata('pesan')): ?>
            <div class="alert alert-success">
                <?= html_escape($this->session->flashdata('pesan')) ?>
            </div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="alert alert-danger">
                <?= html_escape($error) ?>
            </div>
        <?php endif; ?>

        <?= validation_errors('<div class="alert alert-danger">','</div>') ?>

        <?= form_open('auth/login') ?>

        <label class="form-label">Masuk sebagai <span class="text-danger">*</span></label>
        <select class="form-select mb-3" name="peran" required>
            <option value="">Pilih jenis akun</option>
            <option value="admin">Admin</option>
            <option value="alumni">Alumni</option>
        </select>

        <label class="form-label">Username / NIM <span class="text-danger">*</span></label>
        <input type="text" class="form-control mb-1"
            name="identitas" required
            placeholder="Masukkan username atau NIM"
            value="<?= set_value('identitas') ?>">
        <small class="text-muted d-block mb-3">Wajib diisi.</small>

        <label class="form-label">Kata Sandi <span class="text-danger">*</span></label>
        <input type="password" class="form-control mb-1"
            name="password" required
            placeholder="Masukkan kata sandi">
        <small class="text-muted d-block mb-4">Wajib diisi.</small>

        <button class="btn btn-primary w-100" type="submit">
            Masuk
        </button>

        <?= form_close() ?>

        <div class="text-center mt-3">
            <a href="<?= base_url('auth/daftar-alumni') ?>">Daftar akun alumni</a>
        </div>

        <div class="text-center mt-3">
            <a href="<?= base_url() ?>">&larr; Kembali ke Beranda</a>
        </div>

    </div>
</div>

</body>
</html>
