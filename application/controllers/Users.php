<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Users extends CI_Controller
{
    private function cek_login()
    {
        $username = $this->session->userdata('duodragondev@gmail.com');
        if (!isset($username)) redirect('web/login');
        return $username;
    }

    private function base_data($judul)
    {
        $username = $this->cek_login();
        return [
            'user'      => $this->Mcrud->get_users_by_un($username),
            'judul_web' => $judul . ' - SINOPAL',
        ];
    }

    private function is_admin()
    {
        $username = $this->session->userdata('duodragondev@gmail.com');
        $user = $this->Mcrud->get_users_by_un($username)->row();
        return $user && $user->level === 'admin';
    }

    private function flash($tipe, $pesan)
    {
        $label = $tipe === 'ok' ? 'success' : 'danger';
        $teks  = $tipe === 'ok' ? 'Berhasil!' : 'Gagal!';
        $this->session->set_flashdata('msg',
            '<div class="alert alert-' . $label . ' alert-dismissible fade show">
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                <strong>' . $teks . '</strong> ' . $pesan . '
            </div>'
        );
    }

    private function view($halaman, $data = [])
    {
        $this->load->view('users/header', $data);
        $this->load->view($halaman, $data);
        $this->load->view('users/footer');
    }

    public function index()
    {
        $data = $this->base_data('Beranda');
        $data['count_sm']   = $this->Mcrud->count_sm();
        $data['count_sk']   = $this->Mcrud->count_sk();
        $data['count_klas'] = $this->Mcrud->count_klasifikasi();
        $data['count_link'] = $this->Mcrud->count_link();
        $data['recent_sm']  = $this->Mcrud->get_surat_masuk()->result();
        $data['recent_sk']  = $this->Mcrud->get_surat_keluar()->result();
        $this->view('users/beranda', $data);
    }

    public function nomor_surat()
    {
        $data = $this->base_data('Nomor Surat Otomatis');
        $data['klasifikasi'] = $this->Mcrud->get_klasifikasi()->result();
        $this->view('users/persuratan/nomor_surat', $data);
    }

    public function surat_masuk()
    {
        $data = $this->base_data('Surat Masuk');
        $filter = [
            'search'     => $this->input->get('search'),
            'tgl_dari'   => $this->input->get('tgl_dari'),
            'tgl_sampai' => $this->input->get('tgl_sampai'),
        ];
        $data['list']   = $this->Mcrud->get_surat_masuk($filter)->result();
        $data['filter'] = $filter;
        $this->view('users/persuratan/surat_masuk', $data);
    }

    public function surat_masuk_tambah()
    {
        $data = $this->base_data('Tambah Surat Masuk');
        if ($this->input->post('btnsimpan')) {
            $this->Mcrud->save_sm([
                'no_surat'     => $this->input->post('no_surat'),
                'tgl_diterima' => $this->input->post('tgl_diterima'),
                'perihal'      => $this->input->post('perihal'),
                'pengirim'     => $this->input->post('pengirim'),
                'keterangan'   => $this->input->post('keterangan'),
                'id_user'      => $this->session->userdata('duodragondev'),
            ]);
            $this->flash('ok', 'Surat masuk berhasil ditambahkan.');
            redirect('users/surat_masuk');
        }
        $this->view('users/persuratan/surat_masuk_form', $data);
    }

    public function surat_masuk_edit($id = '')
    {
        $data = $this->base_data('Edit Surat Masuk');
        $data['row'] = $this->Mcrud->get_sm_by_id($id);
        if (!$data['row']) redirect('users/surat_masuk');
        if ($this->input->post('btnsimpan')) {
            $this->Mcrud->update_sm($id, [
                'no_surat'     => $this->input->post('no_surat'),
                'tgl_diterima' => $this->input->post('tgl_diterima'),
                'perihal'      => $this->input->post('perihal'),
                'pengirim'     => $this->input->post('pengirim'),
                'keterangan'   => $this->input->post('keterangan'),
            ]);
            $this->flash('ok', 'Surat masuk berhasil diperbarui.');
            redirect('users/surat_masuk');
        }
        $this->view('users/persuratan/surat_masuk_form', $data);
    }

    public function surat_masuk_hapus($id = '')
    {
        $this->cek_login();
        $this->Mcrud->delete_sm($id);
        $this->flash('ok', 'Surat masuk berhasil dihapus.');
        redirect('users/surat_masuk');
    }

    public function surat_keluar()
    {
        $data = $this->base_data('Surat Keluar');
        $filter = [
            'search'         => $this->input->get('search'),
            'tgl_dari'       => $this->input->get('tgl_dari'),
            'tgl_sampai'     => $this->input->get('tgl_sampai'),
            'id_klasifikasi' => $this->input->get('id_klasifikasi'),
        ];
        $data['list']        = $this->Mcrud->get_surat_keluar($filter)->result();
        $data['filter']      = $filter;
        $data['klasifikasi'] = $this->Mcrud->get_klasifikasi()->result();
        $this->view('users/persuratan/surat_keluar', $data);
    }

    public function surat_keluar_tambah()
    {
        $data = $this->base_data('Tambah Surat Keluar');
        $data['klasifikasi'] = $this->Mcrud->get_klasifikasi()->result();
        if ($this->input->post('btnsimpan')) {
            $id_klas  = $this->input->post('id_klasifikasi');
            $agenda   = str_pad((int)$this->input->post('no_agenda'), 3, '0', STR_PAD_LEFT);
            $tahun    = date('Y', strtotime($this->input->post('tgl_pembuatan')));
            $klas     = $this->Mcrud->get_klasifikasi_by_id($id_klas);
            $no_surat = $klas ? $klas->kode . '/F.XVIII.15.2/' . $agenda . '/' . $tahun : '';
            $this->Mcrud->save_sk([
                'id_klasifikasi'    => $id_klas,
                'kode_pengolah'     => 'F.XVIII.15.2',
                'no_agenda'         => $this->input->post('no_agenda'),
                'no_surat'          => $no_surat,
                'tgl_pembuatan'     => $this->input->post('tgl_pembuatan'),
                'tgl_pelaksanaan'   => $this->input->post('tgl_pelaksanaan') ?: null,
                'tujuan'            => $this->input->post('tujuan'),
                'tembusan'          => $this->input->post('tembusan'),
                'perihal'           => $this->input->post('perihal'),
                'lampiran'          => $this->input->post('lampiran') ?: '-',
                'jumlah_no_dipakai' => (int)$this->input->post('jumlah_no_dipakai') ?: 1,
                'catatan'           => $this->input->post('catatan'),
                'unit_pengolah'     => $this->input->post('unit_pengolah'),
                'jenis_naskah'      => $this->input->post('jenis_naskah'),
                'id_user'           => $this->session->userdata('duodragondev'),
            ]);
            $this->flash('ok', 'Surat keluar berhasil ditambahkan.');
            redirect('users/surat_keluar');
        }
        $this->view('users/persuratan/surat_keluar_form', $data);
    }

    public function surat_keluar_edit($id = '')
    {
        $data = $this->base_data('Edit Surat Keluar');
        $data['row']         = $this->Mcrud->get_sk_by_id($id);
        $data['klasifikasi'] = $this->Mcrud->get_klasifikasi()->result();
        if (!$data['row']) redirect('users/surat_keluar');
        if ($this->input->post('btnsimpan')) {
            $id_klas  = $this->input->post('id_klasifikasi');
            $agenda   = str_pad((int)$this->input->post('no_agenda'), 3, '0', STR_PAD_LEFT);
            $tahun    = date('Y', strtotime($this->input->post('tgl_pembuatan')));
            $klas     = $this->Mcrud->get_klasifikasi_by_id($id_klas);
            $no_surat = $klas ? $klas->kode . '/F.XVIII.15.2/' . $agenda . '/' . $tahun : '';
            $this->Mcrud->update_sk($id, [
                'id_klasifikasi'    => $id_klas,
                'no_agenda'         => $this->input->post('no_agenda'),
                'no_surat'          => $no_surat,
                'tgl_pembuatan'     => $this->input->post('tgl_pembuatan'),
                'tgl_pelaksanaan'   => $this->input->post('tgl_pelaksanaan') ?: null,
                'tujuan'            => $this->input->post('tujuan'),
                'tembusan'          => $this->input->post('tembusan'),
                'perihal'           => $this->input->post('perihal'),
                'lampiran'          => $this->input->post('lampiran') ?: '-',
                'jumlah_no_dipakai' => (int)$this->input->post('jumlah_no_dipakai') ?: 1,
                'catatan'           => $this->input->post('catatan'),
                'unit_pengolah'     => $this->input->post('unit_pengolah'),
                'jenis_naskah'      => $this->input->post('jenis_naskah'),
            ]);
            $this->flash('ok', 'Surat keluar berhasil diperbarui.');
            redirect('users/surat_keluar');
        }
        $this->view('users/persuratan/surat_keluar_form', $data);
    }

    public function surat_keluar_hapus($id = '')
    {
        $this->cek_login();
        $this->Mcrud->delete_sk($id);
        $this->flash('ok', 'Surat keluar berhasil dihapus.');
        redirect('users/surat_keluar');
    }

    public function klasifikasi()
    {
        $data = $this->base_data('Daftar Klasifikasi Surat');
        $filter = ['search' => $this->input->get('search')];
        $data['list']   = $this->Mcrud->get_klasifikasi($filter)->result();
        $data['filter'] = $filter;
        $this->view('users/klasifikasi/klasifikasi', $data);
    }

    public function klasifikasi_tambah()
    {
        if (!$this->is_admin()) redirect('users/klasifikasi');
        $data = $this->base_data('Tambah Klasifikasi');
        if ($this->input->post('btnsimpan')) {
            $kode = strtoupper(trim($this->input->post('kode')));
            $cek  = $this->db->get_where('tbl_klasifikasi', ['kode' => $kode]);
            if ($cek->num_rows() > 0) {
                $this->flash('err', 'Kode klasifikasi sudah ada.');
            } else {
                $this->Mcrud->save_klasifikasi([
                    'kode'        => $kode,
                    'keterangan'  => $this->input->post('keterangan'),
                ]);
                $this->flash('ok', 'Klasifikasi berhasil ditambahkan.');
                redirect('users/klasifikasi');
            }
        }
        $this->view('users/klasifikasi/klasifikasi_form', $data);
    }

    public function klasifikasi_edit($id = '')
    {
        if (!$this->is_admin()) redirect('users/klasifikasi');
        $data = $this->base_data('Edit Klasifikasi');
        $data['row'] = $this->Mcrud->get_klasifikasi_by_id($id);
        if (!$data['row']) redirect('users/klasifikasi');
        if ($this->input->post('btnsimpan')) {
            $this->Mcrud->update_klasifikasi($id, [
                'kode'        => strtoupper(trim($this->input->post('kode'))),
                'keterangan'  => $this->input->post('keterangan'),
            ]);
            $this->flash('ok', 'Klasifikasi berhasil diperbarui.');
            redirect('users/klasifikasi');
        }
        $this->view('users/klasifikasi/klasifikasi_form', $data);
    }

    public function klasifikasi_hapus($id = '')
    {
        if (!$this->is_admin()) redirect('users/klasifikasi');
        $this->Mcrud->delete_klasifikasi($id);
        $this->flash('ok', 'Klasifikasi berhasil dihapus.');
        redirect('users/klasifikasi');
    }

    public function klasifikasi_import()
    {
        if (!$this->is_admin()) redirect('users/klasifikasi');
        if (!isset($_POST['btnimport'])) redirect('users/klasifikasi');

        if (empty($_FILES['file_csv']) || $_FILES['file_csv']['error'] !== 0 || empty($_FILES['file_csv']['tmp_name'])) {
            $this->flash('err', 'File tidak valid.');
            redirect('users/klasifikasi');
        }
        $file = $_FILES['file_csv'];
        if (strtolower(pathinfo($file['name'], PATHINFO_EXTENSION)) !== 'csv') {
            $this->flash('err', 'Hanya file CSV yang didukung.');
            redirect('users/klasifikasi');
        }
        $handle   = fopen($file['tmp_name'], 'r');
        $baris    = 0;
        $imported = 0;
        $skipped  = 0;
        while (($row = fgetcsv($handle, 1000, ',')) !== false) {
            if (++$baris === 1 || empty($row[0])) continue;
            $kode = strtoupper(trim($row[0]));
            $ket  = isset($row[1]) ? trim($row[1]) : '';
            if ($this->db->get_where('tbl_klasifikasi', ['kode' => $kode])->num_rows() === 0) {
                $this->Mcrud->save_klasifikasi(['kode' => $kode, 'keterangan' => $ket]);
                $imported++;
            } else { $skipped++; }
        }
        fclose($handle);
        $this->flash('ok', $imported.' data berhasil diimport'.($skipped?" ($skipped dilewati karena kode sudah ada)":'').'.');
        redirect('users/klasifikasi');
    }

    public function link()
    {
        $data = $this->base_data('Pengumpulan Link');
        $filter = ['search' => $this->input->get('search')];
        $data['list']   = $this->Mcrud->get_link($filter)->result();
        $data['filter'] = $filter;
        $this->view('users/link/link', $data);
    }

    public function link_tambah()
    {
        $data = $this->base_data('Tambah Link');
        if ($this->input->post('btnsimpan')) {
            $this->Mcrud->save_link([
                'url'        => $this->input->post('url'),
                'keterangan' => $this->input->post('keterangan'),
                'id_user'    => $this->session->userdata('duodragondev'),
            ]);
            $this->flash('ok', 'Link berhasil ditambahkan.');
            redirect('users/link');
        }
        $this->view('users/link/link_form', $data);
    }

    public function link_edit($id = '')
    {
        $data = $this->base_data('Edit Link');
        $data['row'] = $this->Mcrud->get_link_by_id($id);
        if (!$data['row']) redirect('users/link');
        if ($this->input->post('btnsimpan')) {
            $this->Mcrud->update_link($id, [
                'url'        => $this->input->post('url'),
                'keterangan' => $this->input->post('keterangan'),
            ]);
            $this->flash('ok', 'Link berhasil diperbarui.');
            redirect('users/link');
        }
        $this->view('users/link/link_form', $data);
    }

    public function link_hapus($id = '')
    {
        $this->cek_login();
        $this->Mcrud->delete_link($id);
        $this->flash('ok', 'Link berhasil dihapus.');
        redirect('users/link');
    }

    public function lap_sm()
    {
        $data = $this->base_data('Laporan Surat Masuk');
        $filter = [
            'search'     => $this->input->get('search'),
            'tgl_dari'   => $this->input->get('tgl_dari'),
            'tgl_sampai' => $this->input->get('tgl_sampai'),
        ];
        $data['list']   = $this->Mcrud->get_surat_masuk($filter)->result();
        $data['filter'] = $filter;
        $this->view('users/pelaporan/lap_sm', $data);
    }

    public function lap_sk()
    {
        $data = $this->base_data('Laporan Surat Keluar');
        $filter = [
            'search'         => $this->input->get('search'),
            'tgl_dari'       => $this->input->get('tgl_dari'),
            'tgl_sampai'     => $this->input->get('tgl_sampai'),
            'id_klasifikasi' => $this->input->get('id_klasifikasi'),
        ];
        $data['list']        = $this->Mcrud->get_surat_keluar($filter)->result();
        $data['filter']      = $filter;
        $data['klasifikasi'] = $this->Mcrud->get_klasifikasi()->result();
        $this->view('users/pelaporan/lap_sk', $data);
    }

    public function lap_link()
    {
        $data = $this->base_data('Laporan Pengumpulan Link');
        $filter = ['search' => $this->input->get('search')];
        $data['list']   = $this->Mcrud->get_link($filter)->result();
        $data['filter'] = $filter;
        $this->view('users/pelaporan/lap_link', $data);
    }

    public function export_sm()
    {
        $this->cek_login();
        $filter = [
            'search'     => $this->input->get('search'),
            'tgl_dari'   => $this->input->get('tgl_dari'),
            'tgl_sampai' => $this->input->get('tgl_sampai'),
        ];
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="surat_masuk_' . date('Ymd') . '.xls"');
        header('Pragma: no-cache');
        $this->load->view('users/pelaporan/export_sm', ['list' => $this->Mcrud->get_surat_masuk($filter)->result()]);
    }

    public function export_sk()
    {
        $this->cek_login();
        $filter = [
            'search'         => $this->input->get('search'),
            'tgl_dari'       => $this->input->get('tgl_dari'),
            'tgl_sampai'     => $this->input->get('tgl_sampai'),
            'id_klasifikasi' => $this->input->get('id_klasifikasi'),
        ];
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="surat_keluar_' . date('Ymd') . '.xls"');
        header('Pragma: no-cache');
        $this->load->view('users/pelaporan/export_sk', ['list' => $this->Mcrud->get_surat_keluar($filter)->result()]);
    }

    public function export_link()
    {
        $this->cek_login();
        $filter = ['search' => $this->input->get('search')];
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment; filename="link_' . date('Ymd') . '.xls"');
        header('Pragma: no-cache');
        $this->load->view('users/pelaporan/export_link', ['list' => $this->Mcrud->get_link($filter)->result()]);
    }

    public function pengguna()
    {
        if (!$this->is_admin()) redirect('users');
        $data = $this->base_data('Pengguna');
        $data['list'] = $this->Mcrud->get_users()->result();
        $this->view('users/pengguna/pengguna', $data);
    }

    public function pengguna_tambah()
    {
        if (!$this->is_admin()) redirect('users');
        $data = $this->base_data('Tambah Pengguna');
        if ($this->input->post('btnsimpan')) {
            $username = $this->input->post('username');
            if ($this->Mcrud->get_users_by_un($username)->num_rows() > 0) {
                $this->flash('err', 'Username sudah digunakan.');
            } else {
                $this->Mcrud->save_user([
                    'username'     => $username,
                    'password'     => md5($this->input->post('password')),
                    'nama_lengkap' => $this->input->post('nama_lengkap'),
                    'email'        => $this->input->post('email'),
                    'level'        => $this->input->post('level'),
                    'status'       => 'aktif',
                    'tgl_daftar'   => date('Y-m-d'),
                ]);
                $this->flash('ok', 'Pengguna berhasil ditambahkan.');
                redirect('users/pengguna');
            }
        }
        $this->view('users/pengguna/pengguna_form', $data);
    }

    public function pengguna_edit($id = '')
    {
        if (!$this->is_admin()) redirect('users');
        $data = $this->base_data('Edit Pengguna');
        $data['row'] = $this->Mcrud->get_user_by_id($id);
        if (!$data['row']) redirect('users/pengguna');
        if ($this->input->post('btnsimpan')) {
            $save = [
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'email'        => $this->input->post('email'),
                'level'        => $this->input->post('level'),
                'status'       => $this->input->post('status'),
            ];
            if ($this->input->post('password')) {
                $save['password'] = md5($this->input->post('password'));
            }
            $this->Mcrud->update_user(['id_user' => $id], $save);
            $this->flash('ok', 'Pengguna berhasil diperbarui.');
            redirect('users/pengguna');
        }
        $this->view('users/pengguna/pengguna_form', $data);
    }

    public function pengguna_hapus($id = '')
    {
        if (!$this->is_admin()) redirect('users');
        if ($id == $this->session->userdata('duodragondev')) {
            $this->flash('err', 'Tidak bisa menghapus akun sendiri.');
            redirect('users/pengguna');
        }
        $this->Mcrud->delete_user($id);
        $this->flash('ok', 'Pengguna berhasil dihapus.');
        redirect('users/pengguna');
    }

    public function profile()
    {
        $data = $this->base_data('Profile');
        $this->view('users/profile', $data);
    }
}
