
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun Alumni</title>
    <link href="<?= base_url('assets/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/style.css?v=20261214') ?>" rel="stylesheet">
</head>

<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">

<div class="card w-100" style="max-width:440px">
    <div class="card-body p-4">

        <h3>Daftar Akun Alumni</h3>

        <p class="text-muted">
            Gunakan NIM yang sudah terdaftar pada direktori alumni.
        </p>

        <p class="text-danger small mb-3">
            * Wajib diisi
        </p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= html_escape($error) ?>
            </div>
        <?php endif; ?>

        <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>

        <?= form_open('auth/daftar-alumni') ?>

        <label class="form-label">
            NIM (12 angka) <span class="text-danger">*</span>
        </label>
        <input
            type="text"
            class="form-control mb-3"
            name="nim"
            placeholder="Masukkan NIM"
            required
            minlength="12"
            maxlength="12"
            pattern="[0-9]{12}"
            title="NIM harus terdiri dari 12 angka"
            inputmode="numeric"
            value="<?= set_value('nim') ?>"
        >

        <label class="form-label">
            Kata Sandi (minimal 8 karakter)
            <span class="text-danger">*</span>
        </label>
        <input
            type="password"
            class="form-control mb-3"
            name="password"
            placeholder="Buat kata sandi"
            required
            minlength="8"
        >

        <label class="form-label">
            Konfirmasi Kata Sandi
            <span class="text-danger">*</span>
        </label>
        <input
            type="password"
            class="form-control mb-3"
            name="konfirmasi"
            placeholder="Ulangi kata sandi"
            required
            minlength="8"
        >

        <button class="btn btn-primary w-100" type="submit">
            Buat Akun
        </button>

        <?= form_close() ?>

        <div class="text-center mt-3">
            <a href="<?= base_url('auth/login') ?>">
                Kembali ke Masuk
            </a>
        </div>

    </div>
</div>

</body>
</html>
