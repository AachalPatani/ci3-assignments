<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function register()
	{
		$data['page_title'] = 'Register';
		$data['page_js']    = 'register-validation.js';

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');

			$this->form_validation->set_rules('first_name', 'First Name', 'trim|required|min_length[2]');
			$this->form_validation->set_rules('last_name', 'Last Name', 'trim|required|min_length[2]');
			$this->form_validation->set_rules('email', 'Email Address', 'trim|required|valid_email|callback_valid_gmail');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
			$this->form_validation->set_rules('confirm_password', 'Repeat Password', 'required|matches[password]');

			if ($this->form_validation->run() === TRUE)
			{
				// Temporary confirmation until Step 10-13 (DB & User_model)
				$data['success_message'] = 'Server-side validation passed! Next step: save user to database.';
			}
		}

		$this->load->view('templates/header', $data);
		$this->load->view('auth/register', $data);
		$this->load->view('templates/footer', $data);
	}

	public function valid_gmail($email)
	{
		if (preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/i', $email))
		{
			return TRUE;
		}

		$this->form_validation->set_message('valid_gmail', 'Please enter a complete Gmail address ending with @gmail.com.');
		return FALSE;
	}

	public function login()
	{
		$data['page_title'] = 'Login';
		$data['page_js']    = 'login-validation.js';

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');

			$this->form_validation->set_rules('email', 'Email Address', 'trim|required|valid_email|callback_valid_gmail');
			$this->form_validation->set_rules('password', 'Password', 'required');

			if ($this->form_validation->run() === TRUE)
			{
				// Temporary confirmation until Step 14-15 (Login authentication & sessions)
				$data['success_message'] = 'Server-side validation passed! Next step: verify user credentials.';
			}
		}

		$this->load->view('templates/header', $data);
		$this->load->view('auth/login', $data);
		$this->load->view('templates/footer', $data);
	}

	public function forgot_password()
	{
		$data['page_title'] = 'Forgot Password';
		$data['page_js']    = 'forgot-password-validation.js';

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');

			$this->form_validation->set_rules('email', 'Email Address', 'trim|required|valid_email|callback_valid_gmail');

			if ($this->form_validation->run() === TRUE)
			{
				// Temporary confirmation until Step 16 (Password reset token)
				$data['success_message'] = 'Server-side validation passed! Next step: generate reset token.';
			}
		}

		$this->load->view('templates/header', $data);
		$this->load->view('auth/forgot_password', $data);
		$this->load->view('templates/footer', $data);
	}
}
