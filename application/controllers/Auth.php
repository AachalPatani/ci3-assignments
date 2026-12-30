<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function register()
	{
		$data['page_title'] = 'Register';
		$data['page_js']    = 'register-validation.js';

		$this->load->view('templates/header', $data);
		$this->load->view('auth/register');
		$this->load->view('templates/footer', $data);
	}

	public function login()
	{
		$data['page_title'] = 'Login';
		$data['page_js']    = 'login-validation.js';

		$this->load->view('templates/header', $data);
		$this->load->view('auth/login');
		$this->load->view('templates/footer', $data);
	}

	public function forgot_password()
	{
		$data['page_title'] = 'Forgot Password';
		$data['page_js']    = 'forgot-password-validation.js';

		$this->load->view('templates/header', $data);
		$this->load->view('auth/forgot_password');
		$this->load->view('templates/footer', $data);
	}
}
