<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */
	public function index()
	{
		$this->load->view('login');

	}

	public function login()
	{
		$this->form_validation->set_default_rules_login();

		if ($this->form_validation->run() == false) {
			$this->load->view('login');
		} else {
			if ($this->input->post('login') == 'Submit') {

				$email = $this->input->post('email');
				$password = $this->input->post('password');

				$login_details = array(
					'email' => $email,
					'password' => md5($password)
				);
				$login_user = $this->User_model->match_user($login_details);

				if ($login_user > 0) {
					$this->session->set_userdata('email', $email);
					$this->session->set_flashdata('success_msg', 'Welcome Back to our Expense tracker panel');
					redirect('Dashboard/index');
				} else {
					$this->session->set_flashdata('login_fail', 'Username or Password not matched');
					redirect('Login/index');

				}

			}
		}


	}
	public function reg()
	{
		$this->load->view('reg');
	}

	public function regUserData()
	{
		$this->form_validation->set_default_rules();

		if ($this->form_validation->run() == false) {
			$this->load->view('reg');
		} else {
			if ($this->input->post('submit') == 'Submit') {

				$fname = $this->input->post('fname');
				$lname = $this->input->post('lname');
				$email = $this->input->post('email');
				$mobile = $this->input->post('mobile');
				$password = $this->input->post('password');
				$role = $this->input->post('role');


				$userDetailes = array(
					'fname' => $fname,
					'lname' => $lname,
					'email' => $email,
					'mobile' => $mobile,
					'password' => md5($password),
					// 'isActive' => '1',
					'role' => $role
				);

				$result = $this->User_model->addUserData($userDetailes);

				if ($result) {
					$this->session->set_flashdata('success_msg', 'Congratulatios and Welcome to our Expense tracker panel');
					redirect('Dashboard/index');
				}
			}

		}
	}

	public function forgetPassword()
	{
		$this->load->view('forgetPassword');
	}

	public function logout()
	{
		$this->session->sess_destroy();

		// Redirect to the login page or any other page as needed
		redirect('Login/index');
	}
	// public function dashboard()
	// {
	// 	$this->load->view('dashboard');
	// }
}
