
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Alumni extends CI_Controller {

    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Alumni_model');
        $this->load->library('upload');
    }

    // =========================================
    // DAFTAR ALUMNI
    // =========================================

    public function index() {
        $cari = trim((string)$this->input->get('cari'));
        $per_page = 10;
        $halaman = max(1, (int)$this->input->get('hal'));
        $total = $this->Alumni_model->count_all($cari);
        $total_halaman = max(1, (int)ceil($total / $per_page));
        $halaman = min($halaman, $total_halaman);
        $offset = ($halaman - 1) * $per_page;

        $data = array(
            'cari' => $cari,
            'alumni' => $this->Alumni_model->get_all_paginated($cari, $per_page, $offset),
            'total' => $total,
            'halaman' => $halaman,
            'total_halaman' => $total_halaman,
            'per_page' => $per_page,
            'offset' => $offset
        );

        $this->tampil('alumni/index', $data);
    }

    public function detail($id) {
        $data['a'] = $this->Alumni_model->get_by_id($id);

        if (!$data['a']) {
            show_404();
        }

        $this->tampil('alumni/detail', $data);
    }

    // =========================================
    // TAMBAH ALUMNI
    // =========================================

    public function tambah() {
        $this->wajib_admin();

        if ($this->validasi()) {
            $this->Alumni_model->insert($this->data_form());
            $this->session->set_flashdata('pesan', 'Data alumni berhasil ditambahkan.');
            redirect('alumni');
        }

        $this->tampil('alumni/tambah');
    }

    // =========================================
    // EDIT ALUMNI
    // =========================================

    public function edit($id) {
        $this->wajib_pemilik_atau_admin($id);

        $data['a'] = $this->Alumni_model->get_by_id($id);

        if (!$data['a']) {
            show_404();
        }

        if ($this->validasi()) {
            $this->Alumni_model->update($id, $this->data_form());
            $this->session->set_flashdata('pesan', 'Data alumni berhasil diperbarui.');
            redirect('alumni/detail/'.$id);
        }

        $this->tampil('alumni/edit', $data);
    }

    // =========================================
    // HAPUS ALUMNI
    // =========================================

    public function hapus($id) {
        $this->wajib_admin();

        if ($this->input->method() !== 'post') {
            show_404();
        }

        $this->Alumni_model->delete($id);
        $this->session->set_flashdata('pesan', 'Data alumni berhasil dihapus.');
        redirect('alumni');
    }

    // =========================================
    // DAFTAR PILIHAN PEKERJAAN
    // =========================================

    private function daftar_pekerjaan() {
        return array(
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
    }

    // =========================================
    // IMPOR DATA ALUMNI
    // =========================================

    public function impor() {
        $this->wajib_admin();
        $data['hasil'] = '';

        if ($this->input->method() === 'post') {

            if (empty($_FILES['file_excel']['name'])) {
                $data['hasil'] = 'Pilih file Excel (.xlsx) atau CSV terlebih dahulu.';
            } else {

                $ext = strtolower(pathinfo($_FILES['file_excel']['name'], PATHINFO_EXTENSION));

                if (!in_array($ext, array('xlsx', 'csv'), true)) {
                    $data['hasil'] = 'Format file harus .xlsx atau .csv.';
                } else {

                    $rows = ($ext === 'csv')
                        ? $this->baca_csv($_FILES['file_excel']['tmp_name'])
                        : $this->baca_xlsx($_FILES['file_excel']['tmp_name']);

                    if ($rows === FALSE || count($rows) < 2) {
                        $data['hasil'] = 'File tidak dapat dibaca atau tidak berisi data.';
                    } else {

                        $header = array_map(function($v) {
                            return strtolower(trim(str_replace("\xEF\xBB\xBF", '', (string)$v)));
                        }, array_shift($rows));

                        $wajib = array(
                            'nama',
                            'nim',
                            'tahun_masuk',
                            'tahun_lulus',
                            'pekerjaan',
                            'telepon'
                        );

                        $kurang = array_diff($wajib, $header);

                        if ($kurang) {
                            $data['hasil'] = 'Kolom wajib belum lengkap: '.implode(', ', $kurang).'.';
                        } else {

                            $berhasil = 0;
                            $gagal = 0;
                            $daftarPekerjaan = $this->daftar_pekerjaan();

                            // Nama bulan dipetakan ke angka.
                            $nomorBulan = array(
                                'januari' => 1,
                                'februari' => 2,
                                'maret' => 3,
                                'april' => 4,
                                'mei' => 5,
                                'juni' => 6,
                                'juli' => 7,
                                'agustus' => 8,
                                'september' => 9,
                                'oktober' => 10,
                                'november' => 11,
                                'desember' => 12
                            );

                            foreach ($rows as $row) {

                                if (!array_filter($row, function($v) {
                                    return trim((string)$v) !== '';
                                })) {
                                    continue;
                                }

                                $r = array();

                                foreach ($header as $i => $key) {
                                    $r[$key] = isset($row[$i]) ? trim((string)$row[$i]) : '';
                                }

                                $nama = isset($r['nama']) ? $r['nama'] : '';
                                $nim = isset($r['nim']) ? $r['nim'] : '';
                                $tahunMasuk = isset($r['tahun_masuk']) ? $r['tahun_masuk'] : '';
                                $tahunLulus = isset($r['tahun_lulus']) ? $r['tahun_lulus'] : '';
                                $pekerjaan = isset($r['pekerjaan']) ? $r['pekerjaan'] : '';
                                $mapel = isset($r['jenis_guru']) ? $r['jenis_guru'] : '';
                                $telepon = isset($r['telepon']) ? $r['telepon'] : '';

                                $bulanLulus = isset($r['bulan_lulus']) ? trim($r['bulan_lulus']) : '';
                                $bulanKerja = isset($r['bulan_mulai_kerja']) ? trim($r['bulan_mulai_kerja']) : '';
                                $tahunKerja = isset($r['tahun_mulai_kerja']) ? $r['tahun_mulai_kerja'] : '';

                                // Ubah nama bulan menjadi angka.
                                $namaBulanLulus = strtolower($bulanLulus);
                                $namaBulanKerja = strtolower($bulanKerja);

                                $angkaBulanLulus = ($bulanLulus !== '' && isset($nomorBulan[$namaBulanLulus]))
                                    ? $nomorBulan[$namaBulanLulus] : 0;

                                $angkaBulanKerja = ($bulanKerja !== '' && isset($nomorBulan[$namaBulanKerja]))
                                    ? $nomorBulan[$namaBulanKerja] : 0;

                                // Validasi data dasar.
                                $tidakValid =
                                    $nama === '' ||
                                    strlen($nim) !== 12 ||
                                    !ctype_digit($nim) ||
                                    !preg_match('/^[0-9]{10,15}$/', $telepon) ||
                                    !ctype_digit($tahunMasuk) ||
                                    !ctype_digit($tahunLulus) ||
                                    (int)$tahunMasuk < 1901 ||
                                    (int)$tahunMasuk > 2026 ||
                                    (int)$tahunLulus > 2026 ||
                                    (int)$tahunLulus <= (int)$tahunMasuk ||
                                    !in_array($pekerjaan, $daftarPekerjaan, true) ||
                                    ($pekerjaan === 'Guru' && $mapel === '');

                                // Validasi bulan kelulusan dan bulan mulai bekerja.
                                if (
                                    ($bulanLulus !== '' && $angkaBulanLulus === 0) ||
                                    ($bulanKerja !== '' && $angkaBulanKerja === 0)
                                ) {
                                    $tidakValid = TRUE;
                                }

                                // Validasi tahun mulai bekerja.
                                if ($tahunKerja !== '') {

                                    if (
                                        !ctype_digit($tahunKerja) ||
                                        (int)$tahunKerja < (int)$tahunLulus ||
                                        (int)$tahunKerja > 2026 ||
                                        $angkaBulanLulus === 0 ||
                                        $angkaBulanKerja === 0
                                    ) {
                                        $tidakValid = TRUE;
                                    } elseif (
                                        (int)$tahunKerja === (int)$tahunLulus &&
                                        $angkaBulanKerja < $angkaBulanLulus
                                    ) {
                                        $tidakValid = TRUE;
                                    }
                                }

                                // Data yang belum valid dilewati.
                                if ($tidakValid) {
                                    $gagal++;
                                    continue;
                                }

                                // Cek NIM duplikat.
                                if ($this->Alumni_model->get_by_nim($nim)) {
                                    $gagal++;
                                    continue;
                                }

                                // Simpan ke database.
                                $insert = array(
                                    'nama' => $nama,
                                    'nim' => $nim,
                                    'tahun_masuk' => (int)$tahunMasuk,
                                    'tahun_lulus' => (int)$tahunLulus,

                                    'pekerjaan' => $pekerjaan,
                                    'kategori_pekerjaan' => $pekerjaan,

                                    'jenis_guru' => ($pekerjaan === 'Guru' && $mapel !== '')
                                        ? $mapel : NULL,

                                    'telepon' => $telepon,
                                    'email' => isset($r['email']) && $r['email'] !== '' ? $r['email'] : NULL,
                                    'linkedin' => isset($r['linkedin']) && $r['linkedin'] !== '' ? $r['linkedin'] : NULL,
                                    'instansi' => isset($r['instansi']) && $r['instansi'] !== '' ? $r['instansi'] : NULL,

                                    // Database menyimpan angka bulan.
                                    'bulan_lulus' => $bulanLulus !== '' ? $angkaBulanLulus : NULL,
                                    'bulan_mulai_kerja' => $bulanKerja !== '' ? $angkaBulanKerja : NULL,
                                    'tahun_mulai_kerja' => $tahunKerja !== '' ? (int)$tahunKerja : NULL,

                                    'updated_at' => date('Y-m-d H:i:s')
                                );

                                if ($this->Alumni_model->insert($insert)) {
                                    $berhasil++;
                                } else {
                                    $gagal++;
                                }
                            }

                            $data['hasil'] = "Impor selesai. Berhasil: {$berhasil} data. Dilewati/gagal: {$gagal} data.";
                        }
                    }
                }
            }
        }

        $this->tampil('alumni/impor', $data);
    }

    // =========================================
    // MEMBACA FILE CSV
    // =========================================

    private function baca_csv($file) {
        $out = array();

        if (($h = fopen($file, 'r')) === FALSE) {
            return FALSE;
        }

        while (($row = fgetcsv($h, 0, ',')) !== FALSE) {
            $out[] = $row;
        }

        fclose($h);
        return $out;
    }

    // =========================================
    // MEMBACA FILE XLSX
    // =========================================

    private function baca_xlsx($file) {
        if (!class_exists('ZipArchive') || !function_exists('simplexml_load_string')) {
            return FALSE;
        }

        $zip = new ZipArchive();

        if ($zip->open($file) !== TRUE) {
            return FALSE;
        }

        $sheetPath = 'xl/worksheets/sheet1.xml';
        $workbookRaw = $zip->getFromName('xl/workbook.xml');
        $relsRaw = $zip->getFromName('xl/_rels/workbook.xml.rels');

        if ($workbookRaw && $relsRaw) {
            $workbook = @simplexml_load_string($workbookRaw);
            $rels = @simplexml_load_string($relsRaw);

            if ($workbook && $rels) {
                $sheets = $workbook->xpath('//*[local-name()="sheets"]/*[local-name()="sheet"]');

                if ($sheets && isset($sheets[0])) {
                    $rid = '';

                    foreach ($sheets[0]->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships') as $key => $value) {
                        if ($key === 'id') {
                            $rid = (string)$value;
                            break;
                        }
                    }

                    if ($rid !== '') {
                        $relationships = $rels->xpath('//*[local-name()="Relationship"]');

                        if ($relationships) {
                            foreach ($relationships as $rel) {
                                if ((string)$rel['Id'] === $rid) {
                                    $target = (string)$rel['Target'];

                                    $sheetPath = (strpos($target, '/') === 0)
                                        ? ltrim($target, '/')
                                        : 'xl/' . ltrim($target, '/');

                                    break;
                                }
                            }
                        }
                    }
                }
            }
        }

        $shared = array();
        $sharedRaw = $zip->getFromName('xl/sharedStrings.xml');

        if ($sharedRaw) {
            $sharedXml = @simplexml_load_string($sharedRaw);

            if ($sharedXml) {
                $items = $sharedXml->xpath('//*[local-name()="si"]');

                if ($items) {
                    foreach ($items as $item) {
                        $parts = $item->xpath('.//*[local-name()="t"]');
                        $value = '';

                        if ($parts) {
                            foreach ($parts as $part) {
                                $value .= (string)$part;
                            }
                        }

                        $shared[] = $value;
                    }
                }
            }
        }

        $sheetRaw = $zip->getFromName($sheetPath);

        if (!$sheetRaw) {
            $zip->close();
            return FALSE;
        }

        $xml = @simplexml_load_string($sheetRaw);

        if (!$xml) {
            $zip->close();
            return FALSE;
        }

        $rows = array();
        $xmlRows = $xml->xpath('//*[local-name()="sheetData"]/*[local-name()="row"]');

        if (!$xmlRows) {
            $zip->close();
            return FALSE;
        }

        foreach ($xmlRows as $row) {
            $line = array();
            $cells = $row->xpath('./*[local-name()="c"]');

            if (!$cells) {
                continue;
            }

            foreach ($cells as $cell) {
                $ref = (string)$cell['r'];
                preg_match('/([A-Z]+)/i', $ref, $match);

                $col = 0;

                if (!empty($match[1])) {
                    foreach (str_split(strtoupper($match[1])) as $char) {
                        $col = $col * 26 + ord($char) - 64;
                    }
                }

                $col = max(0, $col - 1);
                $type = (string)$cell['t'];
                $value = '';

                if ($type === 'inlineStr') {
                    $texts = $cell->xpath('.//*[local-name()="t"]');

                    if ($texts) {
                        foreach ($texts as $text) {
                            $value .= (string)$text;
                        }
                    }
                } else {
                    $values = $cell->xpath('./*[local-name()="v"]');
                    $value = ($values && isset($values[0])) ? (string)$values[0] : '';

                    if ($type === 's') {
                        $value = isset($shared[(int)$value]) ? $shared[(int)$value] : '';
                    }

                    if ($type === 'b') {
                        $value = ($value === '1') ? '1' : '0';
                    }
                }

                $line[$col] = $value;
            }

            if ($line) {
                ksort($line);
                $fixed = array_fill(0, max(array_keys($line)) + 1, '');

                foreach ($line as $index => $value) {
                    $fixed[$index] = $value;
                }

                $rows[] = $fixed;
            }
        }

        $zip->close();
        return $rows ? $rows : FALSE;
    }

    // =========================================
    // HAK AKSES
    // =========================================

    private function wajib_admin() {
        if (!$this->session->userdata('admin')) {
            redirect('auth/login');
        }
    }

    private function wajib_pemilik_atau_admin($id) {
        if ($this->session->userdata('admin')) {
            return;
        }

        if ((int)$this->session->userdata('alumni_id') !== (int)$id) {
            redirect('auth/login');
        }
    }

    // =========================================
    // VALIDASI FORM
    // =========================================

    private function validasi() {
        $tahun = 'required|exact_length[4]|integer|greater_than_equal_to[1901]|less_than_equal_to[2026]';

        $this->form_validation->set_rules('nama', 'Nama Lengkap', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('nim', 'NIM', 'trim|required|regex_match[/^[0-9]{12}$/]|callback_cek_nim_unik');
        $this->form_validation->set_rules('tahun_masuk', 'Tahun Masuk', $tahun);
        $this->form_validation->set_rules('tahun_lulus', 'Tahun Lulus', $tahun.'|callback_cek_tahun');

        $this->form_validation->set_rules(
            'kategori_pekerjaan',
            'Pekerjaan',
            'required|callback_cek_pekerjaan'
        );

        $this->form_validation->set_rules('jenis_guru', 'Jenis Guru', 'callback_cek_jenis_guru');
        $this->form_validation->set_rules('telepon', 'Nomor Telepon', 'trim|required|numeric|min_length[10]|max_length[15]');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[100]');
        $this->form_validation->set_rules('linkedin', 'LinkedIn', 'trim|callback_cek_linkedin|max_length[255]');
        $this->form_validation->set_rules('instansi', 'Instansi', 'trim|max_length[150]');
        $this->form_validation->set_rules('bulan_lulus', 'Bulan Lulus', 'trim|integer|greater_than_equal_to[1]|less_than_equal_to[12]');
        $this->form_validation->set_rules('bulan_mulai_kerja', 'Bulan Mulai Bekerja', 'trim|integer|greater_than_equal_to[1]|less_than_equal_to[12]');
        $this->form_validation->set_rules('tahun_mulai_kerja', 'Tahun Mulai Bekerja', 'trim|integer|greater_than_equal_to[1901]|less_than_equal_to[2026]|callback_cek_data_waktu_kerja');

        $this->form_validation->set_message('required', '{field} wajib diisi.');
        $this->form_validation->set_message('valid_email', 'Format email tidak valid.');
        $this->form_validation->set_message('regex_match', 'NIM harus terdiri dari tepat 12 angka.');
        $this->form_validation->set_message('numeric', '{field} hanya boleh berisi angka.');
        $this->form_validation->set_message('less_than_equal_to', '{field} tidak boleh lebih dari tahun 2026.');

        return $this->form_validation->run();
    }

    public function cek_pekerjaan($value) {
        if (!in_array($value, $this->daftar_pekerjaan(), true)) {
            $this->form_validation->set_message(
                'cek_pekerjaan',
                'Silakan pilih pekerjaan yang tersedia.'
            );
            return FALSE;
        }

        return TRUE;
    }

    public function cek_nim_unik($nim) {
        $ada = $this->Alumni_model->get_by_nim($nim);
        $id = (int)$this->uri->segment(3);

        if ($ada && (int)$ada->id !== $id) {
            $this->form_validation->set_message(
                'cek_nim_unik',
                'NIM tersebut sudah digunakan oleh alumni lain.'
            );
            return FALSE;
        }

        return TRUE;
    }

    public function cek_jenis_guru($value) {
        if ($this->input->post('kategori_pekerjaan') === 'Guru' && trim($value) === '') {
            $this->form_validation->set_message(
                'cek_jenis_guru',
                'Jenis guru wajib diisi jika pekerjaan Guru.'
            );
            return FALSE;
        }

        return TRUE;
    }

    public function cek_data_waktu_kerja($tahunKerja) {
        if ($tahunKerja === '') {
            return TRUE;
        }

        $tahunLulus = (int)$this->input->post('tahun_lulus');
        $bulanLulus = (int)$this->input->post('bulan_lulus');
        $bulanKerja = (int)$this->input->post('bulan_mulai_kerja');

        if ($bulanLulus < 1 || $bulanLulus > 12 || $bulanKerja < 1 || $bulanKerja > 12) {
            $this->form_validation->set_message(
                'cek_data_waktu_kerja',
                'Isi Bulan Lulus dan Bulan Mulai Bekerja jika Tahun Mulai Bekerja diisi.'
            );
            return FALSE;
        }

        if (
            (int)$tahunKerja < $tahunLulus ||
            ((int)$tahunKerja === $tahunLulus && $bulanKerja < $bulanLulus)
        ) {
            $this->form_validation->set_message(
                'cek_data_waktu_kerja',
                'Waktu mulai bekerja tidak boleh sebelum bulan kelulusan.'
            );
            return FALSE;
        }

        return TRUE;
    }

    public function cek_linkedin($url) {
        if ($url === '') {
            return TRUE;
        }

        if (
            filter_var($url, FILTER_VALIDATE_URL) &&
            preg_match('~^https?://(www\.)?linkedin\.com/~i', $url)
        ) {
            return TRUE;
        }

        $this->form_validation->set_message(
            'cek_linkedin',
            'Masukkan tautan profil LinkedIn yang valid.'
        );
        return FALSE;
    }

    public function cek_tahun($lulus) {
        if ((int)$lulus <= (int)$this->input->post('tahun_masuk')) {
            $this->form_validation->set_message(
                'cek_tahun',
                'Tahun Lulus harus lebih besar daripada Tahun Masuk.'
            );
            return FALSE;
        }

        return TRUE;
    }

    // =========================================
    // DATA FORM TAMBAH DAN EDIT
    // =========================================

    private function data_form() {
        $kategori = $this->input->post('kategori_pekerjaan', TRUE);
        $jenis = $this->input->post('jenis_guru', TRUE);

        return array(
            'nama' => $this->input->post('nama', TRUE),
            'nim' => $this->input->post('nim', TRUE),
            'tahun_masuk' => $this->input->post('tahun_masuk'),
            'tahun_lulus' => $this->input->post('tahun_lulus'),

            'kategori_pekerjaan' => $kategori,
            'jenis_guru' => $kategori === 'Guru' ? $jenis : NULL,
            'pekerjaan' => $kategori,

            'telepon' => $this->input->post('telepon', TRUE),
            'email' => $this->input->post('email', TRUE),
            'linkedin' => $this->input->post('linkedin', TRUE),
            'instansi' => $this->input->post('instansi', TRUE),

            'bulan_lulus' => ($this->input->post('bulan_lulus') !== NULL && $this->input->post('bulan_lulus') !== '')
                ? (int)$this->input->post('bulan_lulus') : NULL,

            'bulan_mulai_kerja' => ($this->input->post('bulan_mulai_kerja') !== NULL && $this->input->post('bulan_mulai_kerja') !== '')
                ? (int)$this->input->post('bulan_mulai_kerja') : NULL,

            'tahun_mulai_kerja' => ($this->input->post('tahun_mulai_kerja') !== NULL && $this->input->post('tahun_mulai_kerja') !== '')
                ? (int)$this->input->post('tahun_mulai_kerja') : NULL,

            'updated_at' => date('Y-m-d H:i:s')
        );
    }

    // =========================================
    // TAMPILAN
    // =========================================

    private function tampil($view, $data = array()) {
        $this->load->view('templates/header');
        $this->load->view($view, $data);
        $this->load->view('templates/footer');
    }
}
