
<section class="hero-panel mb-4">
    <div class="hero-content">
        <span class="section-kicker">DIREKTORI ALUMNI</span>
        <h1>Jejaring Alumni<br>Pendidikan Informatika</h1>
        <p>Temukan informasi lulusan dan perjalanan karier alumni Program Studi Pendidikan Informatika.</p>
        <form method="get" action="<?= base_url('alumni') ?>" class="search-panel">
            <input type="text" name="cari" class="form-control" placeholder="Cari nama, pekerjaan, atau instansi...">
            <button type="submit" class="btn btn-primary">Cari Alumni</button>
        </form>
    </div>
    <div class="hero-mark">🎓</div>
</section>

<?php
// Menghitung status alumni berdasarkan kategori pekerjaan
$status_alumni = array(
    'Bekerja' => 0,
    'Melanjutkan Studi' => 0,
    'Belum Bekerja' => 0
);

foreach ($stat_status as $s) {
    $kategori = trim($s['label']);

    if ($kategori === 'Melanjutkan Studi') {
        $status_alumni['Melanjutkan Studi'] += (int) $s['jumlah'];
    } elseif ($kategori === 'Belum Bekerja') {
        $status_alumni['Belum Bekerja'] += (int) $s['jumlah'];
    } else {
        $status_alumni['Bekerja'] += (int) $s['jumlah'];
    }
}

$jumlah_bekerja = $status_alumni['Bekerja'];
$jumlah_studi = $status_alumni['Melanjutkan Studi'];
$jumlah_belum = $status_alumni['Belum Bekerja'];

// Kategori bidang pekerjaan yang ditampilkan
$kategori_bidang = array(
    'Guru',
    'Pengembang Perangkat Lunak',
    'PNS / ASN',
    'Karyawan Swasta',
    'Wirausaha',
    'Lainnya'
);

$bidang_alumni = array();

foreach ($kategori_bidang as $kategori) {
    $bidang_alumni[$kategori] = 0;
}

foreach ($stat_bidang as $s) {
    $kategori = trim($s['label']);

    if (isset($bidang_alumni[$kategori])) {
        $bidang_alumni[$kategori] += (int) $s['jumlah'];
    }
}
?>

<!-- KARTU STATISTIK -->
<div class="row g-3 mb-4">

    <?php
    $statistik = array(
        array('Total Alumni', $total, 'Seluruh data lulusan', '✦'),
        array('Bekerja', $jumlah_bekerja, 'Alumni yang telah bekerja', '↗'),
        array('Melanjutkan Studi', $jumlah_studi, 'Alumni yang sedang melanjutkan pendidikan', '🎓'),
        array('Belum Bekerja', $jumlah_belum, 'Alumni yang belum memiliki pekerjaan', '◎')
    );

    foreach ($statistik as $stat):
    ?>

    <div class="col-md-3">
        <div class="card stat-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-number"><?= $stat[1] ?></div>
                    <div class="stat-label"><?= $stat[0] ?></div>
                    <small class="text-muted"><?= $stat[2] ?></small>
                </div>
                <div class="stat-icon"><?= $stat[3] ?></div>
            </div>
        </div>
    </div>

    <?php endforeach; ?>
</div>

<!-- STATISTIK ALUMNI -->
<section class="mb-5">

    <div class="mb-3">
        <span class="section-kicker">RINGKASAN DATA</span>
        <h3 class="mb-1">Statistik Alumni</h3>
        <p class="text-muted mb-0">
            Diagram diperbarui otomatis berdasarkan data yang tersimpan di database.
        </p>
    </div>

    <div class="row g-3">

        <!-- DIAGRAM STATUS ALUMNI -->
        <div class="col-lg-5">
            <div class="card chart-card h-100">
                <div class="card-body">

                    <h5 class="mb-1">Status Alumni</h5>
                    <p class="text-muted small">
                        Perbandingan alumni bekerja, melanjutkan studi, dan belum bekerja.
                    </p>

                    <?php if ($total > 0): ?>
                        <div class="chart-wrap chart-doughnut">
                            <canvas id="chartStatus"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="chart-empty">
                            Belum ada data alumni untuk ditampilkan.
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <!-- DIAGRAM TAHUN LULUS -->
        <div class="col-lg-7">
            <div class="card chart-card h-100">
                <div class="card-body">

                    <h5 class="mb-1">Jumlah Alumni per Tahun Lulus</h5>
                    <p class="text-muted small">
                        Jumlah lulusan pada setiap tahun kelulusan.
                    </p>

                    <?php if (!empty($stat_tahun)): ?>
                        <div class="chart-wrap">
                            <canvas id="chartTahun"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="chart-empty">
                            Belum ada data tahun kelulusan.
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

        <!-- DIAGRAM BIDANG PEKERJAAN -->
        <div class="col-12">
            <div class="card chart-card">
                <div class="card-body">

                    <h5 class="mb-1">Bidang Pekerjaan Alumni</h5>
                    <p class="text-muted small">
                        Jumlah alumni berdasarkan kategori bidang pekerjaan.
                    </p>

                    <?php if ($jumlah_bekerja > 0): ?>
                        <div class="chart-wrap chart-horizontal">
                            <canvas id="chartBidang"></canvas>
                        </div>
                    <?php else: ?>
                        <div class="chart-empty">
                            Belum ada data bidang pekerjaan alumni.
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>

    </div>
</section>

<!-- ALUMNI TERBARU -->
<div class="d-flex justify-content-between align-items-end mb-3">
    <div>
        <span class="section-kicker">LULUSAN TERBARU</span>
        <h3 class="mb-0">Alumni Terbaru</h3>
    </div>
    <a href="<?= base_url('alumni') ?>" class="btn btn-secondary btn-sm">
        Lihat Semua &rarr;
    </a>
</div>

<div class="row g-3">

    <?php foreach ($terbaru as $a): ?>

    <div class="col-md-4">
        <div class="card alumni-card h-100">
            <div class="card-body">

                <div class="d-flex align-items-start gap-3">
                    <div class="avatar-alumni">🎓</div>

                    <div class="min-w-0">
                        <h5 class="mb-1"><?= html_escape($a->nama) ?></h5>

                        <p class="mb-1">
                            <?= html_escape($a->pekerjaan) ?>
                        </p>

                        <small class="text-muted">
                            <?= html_escape($a->tahun_lulus) ?> ·
                            <?= html_escape(!empty($a->instansi) ? $a->instansi : 'Instansi belum diisi') ?>
                        </small>
                    </div>
                </div>

                <a href="<?= base_url('alumni/detail/'.$a->id) ?>"
                   class="btn btn-outline-light btn-sm mt-3">
                    Lihat Profil
                </a>

            </div>
        </div>
    </div>

    <?php endforeach; ?>

    <?php if (empty($terbaru)): ?>
        <div class="col-12">
            <div class="card">
                <div class="card-body text-muted">
                    Belum ada data alumni.
                </div>
            </div>
        </div>
    <?php endif; ?>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // DATA STATUS ALUMNI
    const labelsStatus = [
        "Bekerja",
        "Melanjutkan Studi",
        "Belum Bekerja"
    ];

    const valuesStatus = [
        <?= $jumlah_bekerja ?>,
        <?= $jumlah_studi ?>,
        <?= $jumlah_belum ?>
    ];

    // DATA TAHUN LULUS
    const labelsTahun = <?= json_encode(array_map('strval', array_column($stat_tahun, 'label')), JSON_UNESCAPED_UNICODE) ?>;

    const valuesTahun = <?= json_encode(array_map('intval', array_column($stat_tahun, 'jumlah'))) ?>;

    // DATA BIDANG PEKERJAAN
    const labelsBidang = <?= json_encode(array_keys($bidang_alumni), JSON_UNESCAPED_UNICODE) ?>;

    const valuesBidang = <?= json_encode(array_values($bidang_alumni)) ?>;

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false
    };

    // =================================
    // DIAGRAM BULAT STATUS ALUMNI
    // =================================

    const statusCanvas = document.getElementById('chartStatus');

    if (statusCanvas) {
        new Chart(statusCanvas, {
            type: 'doughnut',

            data: {
                labels: labelsStatus,

                datasets: [{
                    data: valuesStatus,

                    backgroundColor: [
                        '#39866B',
                        '#D6A85F',
                        '#A5ADB5'
                    ],

                    borderColor: '#ffffff',
                    borderWidth: 3
                }]
            },

            options: {
                ...commonOptions,
                cutout: '66%',

                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#ffffff',
                            usePointStyle: true,
                            padding: 18
                        }
                    }
                }
            }
        });
    }

    // =================================
    // DIAGRAM TAHUN LULUS
    // =================================

    const tahunCanvas = document.getElementById('chartTahun');

    if (tahunCanvas) {
        new Chart(tahunCanvas, {
            type: 'bar',

            data: {
                labels: labelsTahun,

                datasets: [{
                    label: 'Jumlah alumni',
                    data: valuesTahun,
                    backgroundColor: '#527b64',
                    borderRadius: 7,
                    maxBarThickness: 48
                }]
            },

            options: {
                ...commonOptions,

                scales: {
                    x: {
                        ticks: {
                            color: '#ffffff'
                        },
                        grid: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#ffffff'
                        },
                        grid: {
                            color: 'rgba(82,100,91,.12)'
                        }
                    }
                },

                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    // =================================
    // DIAGRAM BIDANG PEKERJAAN
    // =================================

    const bidangCanvas = document.getElementById('chartBidang');

    if (bidangCanvas) {
        new Chart(bidangCanvas, {
            type: 'bar',

            data: {
                labels: labelsBidang,

                datasets: [{
                    label: 'Jumlah alumni',
                    data: valuesBidang,
                    backgroundColor: '#c8b28e',
                    borderRadius: 7,
                    maxBarThickness: 34
                }]
            },

            options: {
                ...commonOptions,

                indexAxis: 'y',

                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#ffffff'
                        },
                        grid: {
                            color: 'rgba(82,100,91,.12)'
                        }
                    },

                    y: {
                        ticks: {
                            color: '#ffffff'
                        },
                        grid: {
                            display: false
                        }
                    }
                },

                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

});
</script>
