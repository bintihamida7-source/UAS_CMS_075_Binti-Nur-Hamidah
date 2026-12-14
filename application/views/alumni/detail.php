<div class="row justify-content-center"><div class="col-lg-9">
<a href="<?= base_url('alumni') ?>" class="btn btn-secondary btn-sm mb-3">&larr; Kembali ke Daftar</a>
<div class="card profile-card"><div class="profile-top text-center p-4 p-md-5"><div class="profile-icon mb-3">🎓</div><span class="section-kicker">ALUMNI PENDIDIKAN INFORMATIKA</span><h2><?= html_escape($a->nama) ?></h2><p class="mb-1"><?= html_escape($a->pekerjaan) ?></p><?php if(!empty($a->instansi)): ?><div class="text-muted"><?= html_escape($a->instansi) ?></div><?php endif; ?></div>
<div class="card-body p-4"><h5 class="mb-3">Informasi Alumni</h5><div class="detail-grid">
<div><small>NIM</small><strong><?= html_escape($a->nim ?: '-') ?></strong></div>
<div><small>Tahun Masuk</small><strong><?= html_escape($a->tahun_masuk) ?></strong></div>
<div><small>Tahun Lulus</small><strong><?= html_escape($a->tahun_lulus) ?></strong></div>
<div><small>Lama Studi</small><strong><?= (int)$a->tahun_lulus-(int)$a->tahun_masuk ?> tahun</strong></div>
<?php if (!empty($a->bulan_lulus) && !empty($a->bulan_mulai_kerja) && !empty($a->tahun_mulai_kerja)): ?>
<?php $selisihBulan = (((int)$a->tahun_mulai_kerja - (int)$a->tahun_lulus) * 12) + ((int)$a->bulan_mulai_kerja - (int)$a->bulan_lulus); ?>
<div><small>Waktu Tunggu Kerja</small><strong><?= max(0, $selisihBulan) ?> bulan</strong></div>
<?php elseif (($a->kategori_pekerjaan ?: '') === 'Belum Bekerja'): ?>
<div><small>Waktu Tunggu Kerja</small><strong>Belum bekerja</strong></div>
<?php endif; ?>
<div><small>Kategori Pekerjaan</small><strong><?= html_escape($a->kategori_pekerjaan ?: $a->pekerjaan) ?></strong></div>
<?php if(!empty($a->jenis_guru)): ?><div><small>Mapel</small><strong><?= html_escape($a->jenis_guru) ?></strong></div><?php endif; ?>
<div><small>Instansi / Perusahaan</small><strong><?= html_escape($a->instansi ?: '-') ?></strong></div>
<div><small>Nomor Telepon</small><strong><?= html_escape($a->telepon ?: '-') ?></strong></div>
<div><small>Email</small><strong><?php if($a->email): ?><a href="mailto:<?= html_escape($a->email) ?>"><?= html_escape($a->email) ?></a><?php else: ?>-<?php endif; ?></strong></div>
<div><small>LinkedIn</small><strong><?php if($a->linkedin): ?><a href="<?= html_escape($a->linkedin) ?>" target="_blank" rel="noopener">Lihat Profil</a><?php else: ?>-<?php endif; ?></strong></div>
<div><small>Terakhir Diperbarui</small><strong><?= !empty($a->updated_at) ? date('d-m-Y H:i',strtotime($a->updated_at)).' WIB' : '-' ?></strong></div>
</div>
<?php if($this->session->userdata('admin') || (int)$this->session->userdata('alumni_id') === (int)$a->id): ?><div class="mt-4"><a href="<?= base_url('alumni/edit/'.$a->id) ?>" class="btn btn-primary">Perbarui Data</a></div><?php endif; ?>
<p class="form-note mt-3 mb-0">Informasi kontak ditampilkan sesuai data yang diisikan alumni.</p></div></div></div></div>
