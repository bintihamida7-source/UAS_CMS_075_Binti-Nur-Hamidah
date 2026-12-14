
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function index()
    {
        // =====================================
        // 1. TOTAL ALUMNI
        // =====================================

        $data['total'] = (int) $this->db->count_all('alumni');

        // =====================================
        // 2. STATUS ALUMNI
        // =====================================

        // Menghitung alumni yang bekerja
        $data['bekerja'] = (int) $this->db
            ->where_in('kategori_pekerjaan', array(
                'Guru',
                'Pengembang Perangkat Lunak',
                'PNS / ASN',
                'Karyawan Swasta',
                'Wirausaha',
                'Lainnya'
            ))
            ->count_all_results('alumni');

        // Menghitung alumni yang melanjutkan studi
        $data['melanjutkan_studi'] = (int) $this->db
            ->where('kategori_pekerjaan', 'Melanjutkan Studi')
            ->count_all_results('alumni');

        // Menghitung alumni yang belum bekerja
        $data['belum_bekerja'] = (int) $this->db
            ->where('kategori_pekerjaan', 'Belum Bekerja')
            ->count_all_results('alumni');

        // Data untuk diagram bulat
        $data['stat_status'] = array(
            array(
                'label' => 'Bekerja',
                'jumlah' => $data['bekerja']
            ),
            array(
                'label' => 'Melanjutkan Studi',
                'jumlah' => $data['melanjutkan_studi']
            ),
            array(
                'label' => 'Belum Bekerja',
                'jumlah' => $data['belum_bekerja']
            )
        );

        // =====================================
        // 3. JUMLAH ALUMNI PER TAHUN LULUS
        // =====================================

        $data['stat_tahun'] = $this->db
            ->select('tahun_lulus AS label, COUNT(*) AS jumlah', FALSE)
            ->from('alumni')
            ->group_by('tahun_lulus')
            ->order_by('tahun_lulus', 'ASC')
            ->get()
            ->result_array();

        // =====================================
        // 4. BIDANG PEKERJAAN ALUMNI
        // =====================================

        // Hanya menampilkan enam kategori pekerjaan.
        // Melanjutkan Studi dan Belum Bekerja tidak dimasukkan.

        $kategori_bidang = array(
            'Guru',
            'Pengembang Perangkat Lunak',
            'PNS / ASN',
            'Karyawan Swasta',
            'Wirausaha',
            'Lainnya'
        );

        $data['stat_bidang'] = $this->db
            ->select('kategori_pekerjaan AS label, COUNT(*) AS jumlah', FALSE)
            ->from('alumni')
            ->where_in('kategori_pekerjaan', $kategori_bidang)
            ->group_by('kategori_pekerjaan')
            ->order_by('kategori_pekerjaan', 'ASC')
            ->get()
            ->result_array();

        // =====================================
        // 5. ALUMNI TERBARU
        // =====================================

        $data['terbaru'] = $this->db
            ->order_by('id', 'DESC')
            ->limit(3)
            ->get('alumni')
            ->result();

        // =====================================
        // 6. TAMPILAN BERANDA
        // =====================================

        $this->load->view('templates/header');
        $this->load->view('home', $data);
        $this->load->view('templates/footer');
    }

    public function tentang()
    {
        $this->load->view('templates/header');
        $this->load->view('tentang');
        $this->load->view('templates/footer');
    }
}
