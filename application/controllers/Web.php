<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Web extends CI_Controller
{

	public function index()
	{
		$ceks = $this->session->userdata('duodragondev@gmail.com');
		if (!isset($ceks)) {
			redirect('web/login');
		} else {
			redirect('users');
		}
	}

	public function login()
	{
		if ($this->session->userdata('duodragondev@gmail.com')) {
			redirect('users');
			return;
		}

		if ($this->input->post('btnlogin')) {
			$username = htmlentities(strip_tags($this->input->post('username')));
			$pass     = md5(htmlentities(strip_tags($this->input->post('password'))));

			$query  = $this->Mcrud->get_users_by_un($username);

			if ($query->num_rows() === 0) {
				$this->session->set_flashdata('msg',
					'<div class="alert alert-danger alert-dismissible fade show">
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
						<strong>Username "' . $username . '"</strong> belum terdaftar.
					</div>'
				);
				redirect('web/login');
				return;
			}

			$row = $query->row();
			if ($row->password !== $pass) {
				$this->session->set_flashdata('msg',
					'<div class="alert alert-warning alert-dismissible fade show">
						<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
						<strong>Username atau Password Salah!</strong>
					</div>'
				);
				redirect('web/login');
				return;
			}

			$this->session->set_userdata('duodragondev@gmail.com', $row->username);
			$this->session->set_userdata('duodragondev', $row->id_user);
			$this->Mcrud->update_user(
				array('username' => $row->username),
				array('terakhir_login' => date('d-m-Y H:i:s'))
			);
			redirect('users');
			return;
		}

		$this->load->view('web/header');
		$this->load->view('web/login');
		$this->load->view('web/footer');
	}

	public function logout()
	{
		if ($this->session->has_userdata('duodragondev@gmail.com') and $this->session->has_userdata('duodragondev@gmail.com')) {
			$this->session->sess_destroy();
			redirect('web');
	// print_r ($this->session->userdata()); 
		}
		// print_r ($this->session->userdata());
		redirect('web');
	}

	public function lupa_password()
	{
		$ceks = $this->session->userdata('duodragondev@gmail.com');
		if (isset($ceks)) {
			$this->load->view('404_content');
		} else {
			$this->load->view('web/header');
			$this->load->view('web/lupa_password');
			$this->load->view('web/footer');

			if (isset($_POST['btnkirim'])) {
				$email = htmlentities(strip_tags($_POST['email']));
				date_default_timezone_set('Asia/Jakarta');
				$tgl	 = date('d-m-Y');

				$cek_id = md5("$email * $tgl");
				$cek_mail  = $this->db->get_where('tbl_user', array('email' => $email));
				if ($cek_mail->num_rows() == 0) {

					$this->session->set_flashdata(
						'msg',
						'
						<div class="alert alert-warning alert-dismissible" role="alert">
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">&times;&nbsp;</span>
								</button>
								<strong>Gagal!</strong> Email "' . $email . '" belum terdaftar.
						</div>'
					);
					redirect('web/lupa_password');
				} else {

					$this->Mcrud->sent_mail($cek_mail->row()->username, $email, 'lp');

					if ($this->email->send()) {

						$this->session->set_flashdata(
							'msg',
							'
							<div class="alert alert-success alert-dismissible" role="alert">
									<button type="button" class="close" data-dismiss="alert" aria-label="Close">
										<span aria-hidden="true">&times;&nbsp;</span>
									</button>
										<strong>Sukses!</strong> Cek email untuk membuat password baru.
							</div>'
						);
					} else {
						$this->session->set_flashdata(
							'msg',
							'
							<div class="alert alert-warning alert-dismissible" role="alert">
									<button type="button" class="close" data-dismiss="alert" aria-label="Close">
										<span aria-hidden="true">&times;&nbsp;</span>
									</button>
										<strong>Gagal!</strong> Ada kesalahan, silahkan cek koneksi lalu segarkan browser dan coba lagi.
							</div>'
						);
					}
					redirect('web/login');
				}
			}
		}
	}

	public function konfirm_pass($id = '', $un = '')
	{
		date_default_timezone_set('Asia/Jakarta');
		$tgl	 = date('d-m-Y');

		if ($id != '' or $un != '') {

			$cek_un  = $this->db->get_where('tbl_user', array('username' => $un));

			if ($cek_un->num_rows() == 0) {
				$this->session->set_flashdata(
					'msg',
					'
					<div class="alert alert-warning alert-dismissible" role="alert">
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;&nbsp;</span>
							</button>
							<strong>Gagal!</strong> Data user tidak ditemukan.</a>
					</div>'
				);
				redirect('web/login');
			}

			$email  = $cek_un->row()->email;

			$cek_id = md5("$email * $tgl");
			if ($id == $cek_id) {

				$this->load->view('web/header');
				$this->load->view('web/reset_pass');
				$this->load->view('web/footer');

				if (isset($_POST['btnkirim'])) {
					$pass  			= htmlentities(strip_tags($this->input->post('password')));
					$pass2 			= htmlentities(strip_tags($this->input->post('password2')));

					if ($pass == $pass2) {
						$data = array(
							'password'		=> md5($pass),
						);
						$this->Mcrud->update_user(array('username' => $un), $data);
						$this->session->set_flashdata(
							'msg',
							'
							<div class="alert alert-success alert-dismissible" role="alert">
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">&times;&nbsp;</span>
								</button>
									<strong>Sukses!</strong> Password berhasil diperbarui.
							</div>'
						);
						redirect('web/login');
					} else {
						$this->session->set_flashdata(
							'msg',
							'
							<div class="alert alert-warning alert-dismissible" role="alert">
								<button type="button" class="close" data-dismiss="alert" aria-label="Close">
									<span aria-hidden="true">&times;&nbsp;</span>
								</button>
									<strong>Gagal!</strong> Password Baru dan Ulangi Password Baru tidak cocok, silahkan coba lagi.
							</div>'
						);
					}

					redirect('web/konfirm_pass/' . $id . '/' . $un . '');
				}
			} else {

				$this->session->set_flashdata(
					'msg',
					'
					 <div class="alert alert-warning alert-dismissible" role="alert">
							<button type="button" class="close" data-dismiss="alert" aria-label="Close">
								<span aria-hidden="true">&times;&nbsp;</span>
							</button>
							 <strong>Gagal!</strong> Ubah Password baru kadaluarsa.</a>
					 </div>'
				);
			}
		} else {
			redirect('web/login');
		}
	}

	function error_not_found()
	{
		$this->load->view('404_content');
	}
}
