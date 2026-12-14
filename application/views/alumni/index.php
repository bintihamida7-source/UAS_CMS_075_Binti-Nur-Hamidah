
<div class="page-heading d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
    <div>
        <span class="section-kicker">DIREKTORI LULUSAN</span>
        <h2 class="mb-1">Data Alumni</h2>
        <p class="text-muted mb-0">Daftar alumni Program Studi Pendidikan Informatika.</p>
    </div>

    <?php if ($this->session->userdata('admin')): ?>
        <div class="d-flex gap-2 flex-wrap"><a href="<?= base_url('alumni/tambah') ?>" class="btn btn-primary">+ Tambah Alumni</a><a href="<?= base_url('alumni/impor') ?>" class="btn btn-secondary">Impor Excel</a></div>
    <?php endif; ?>
</div>

<?php if ($this->session->flashdata('pesan')): ?>
    <div class="alert alert-success">
        <?= $this->session->flashdata('pesan') ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body p-3 p-md-4">

        <!-- Form Pencarian -->
        <form method="get" action="<?= base_url('alumni') ?>"
              class="row g-2 align-items-center mb-3">

            <div class="col-md">
                <input type="text"
                       name="cari"
                       class="form-control"
                       placeholder="Cari nama, pekerjaan, instansi, atau tahun lulus..."
                       value="<?= html_escape($cari) ?>">
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Cari</button>
            </div>

            <div class="col-auto">
                <a href="<?= base_url('alumni') ?>" class="btn btn-secondary">
                    Reset
                </a>
            </div>
        </form>

        <!-- Informasi Jumlah Data -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-muted small">
                Menampilkan
                <strong><?= count($alumni) ?></strong>
                dari
                <strong><?= $total ?></strong>
                data alumni
            </span>
        </div>

        <!-- Tabel Alumni -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>No.</th>

                        <th>NIM</th>

                        <th>Nama Alumni</th>
                        <th>Tahun Lulus</th>
                        <th>Pekerjaan</th>
                        <th>Instansi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($alumni)): ?>
                        <tr>
                            <td colspan="7"
                                class="text-center py-4 text-muted">
                                Data alumni tidak ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($alumni as $index => $a): ?>
                        <tr>
                            <td><?= $offset + $index + 1 ?></td>
                            <td><?= html_escape(isset($a->nim) ? $a->nim : '-') ?></td>
                            <td class="fw-semibold">
                                <?= html_escape($a->nama) ?>
                            </td>

                            <td>
                                <span class="year-pill">
                                    <?= html_escape($a->tahun_lulus) ?>
                                </span>
                            </td>

                            <td>
                                <?= html_escape($a->pekerjaan) ?>
                            </td>

                            <td>
                                <?= html_escape(!empty($a->instansi) ? $a->instansi : '-') ?>
                            </td>

                            <td class="text-nowrap">
                                <a href="<?= base_url('alumni/detail/'.$a->id) ?>"
                                   class="btn btn-sm btn-outline-light">
                                    Detail
                                </a>

                                <?php if ($this->session->userdata('admin')): ?>
                                    <a href="<?= base_url('alumni/edit/'.$a->id) ?>"
                                       class="btn btn-sm btn-secondary">
                                        Edit
                                    </a>

                                    <?= form_open('alumni/hapus/'.$a->id, array(
                                        'class' => 'd-inline',
                                        'onsubmit' => "return confirm('Yakin ingin menghapus data alumni ini?')"
                                    )) ?>
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    <?= form_close() ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_halaman > 1): ?>
            <nav class="mt-4" aria-label="Navigasi halaman alumni">
                <ul class="pagination justify-content-center flex-wrap">

                    <!-- Sebelumnya -->
                    <li class="page-item <?= ($halaman <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link"
                           href="<?= base_url('alumni?cari='.urlencode($cari).'&hal='.max(1, $halaman - 1)) ?>">
                            &laquo; Sebelumnya
                        </a>
                    </li>

                    <!-- Nomor Halaman -->
                    <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                        <li class="page-item <?= ($halaman == $i) ? 'active' : '' ?>">
                            <a class="page-link"
                               href="<?= base_url('alumni?cari='.urlencode($cari).'&hal='.$i) ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <!-- Selanjutnya -->
                    <li class="page-item <?= ($halaman >= $total_halaman) ? 'disabled' : '' ?>">
                        <a class="page-link"
                           href="<?= base_url('alumni?cari='.urlencode($cari).'&hal='.min($total_halaman, $halaman + 1)) ?>">
                            Selanjutnya &raquo;
                        </a>
                    </li>

                </ul>
            </nav>
        <?php endif; ?>

    </div>
</div>
