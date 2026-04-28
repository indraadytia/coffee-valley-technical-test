<?php
class Auth extends CI_controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
	}

	public function index()
	{
		if ($this->session->userdata('user_id') != NULL) {
			redirect('auth/logout');
		} else {
			redirect("auth/login");
		}
	}

	public function Login()
	{

		$data['title'] = "Login";
		$this->form_validation->set_rules('username', 'Username', 'trim|required');
		$this->form_validation->set_rules('password', 'Password', 'trim|required');

		if ($this->form_validation->run() == false) {
			$this->load->view('template/login', $data);
		} else {
			$username = $this->input->post('username');
			$password = $this->input->post('password');

			$cekData = $this->db->get_where('user', ['username' => $username])->row_array();

			if ($cekData) {
				if (password_verify($password, $cekData['password'])) {
					$userSession = [
						'user_id' => $cekData['user_id'],
						'username' => $cekData['username'],
						'name' => $cekData['name'],
						'level' => $cekData['level'],
					];
					$this->session->set_userdata($userSession);
					if ($cekData['level'] == 1) {
						redirect('Admin');
					} elseif ($cekData['level'] == 2) {
						redirect('User');
					}
				} else {
					$this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Password</strong> Salah!<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
					redirect('auth/login');
				}
			} else {
				$this->session->set_flashdata('message', '<div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Username</strong> Tidak Ditemukan!<button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
				redirect('auth/login');
			}
		}
	}



	function logout()
	{
		$this->session->unset_userdata('user_id');
		$this->session->unset_userdata('username');
		$this->session->unset_userdata('name');
		$this->session->unset_userdata('level');
		$this->session->set_flashdata('message', '<div class="alert alert-success alert-dismissible fade show" role="alert"><strong>Anda Berhasil Keluar!</strong><button	button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>');
		redirect('auth/login');
	}

	function blocked()
	{
		$this->load->view('template/blocked');
	}
}
