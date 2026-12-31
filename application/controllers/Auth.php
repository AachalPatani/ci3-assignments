<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
	}

	public function register()
	{
		$data['page_title'] = 'Register';
		$data['page_js']    = 'register-validation.js';

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');

			$this->form_validation->set_rules('first_name', 'First Name', 'trim|required|min_length[2]');
			$this->form_validation->set_rules('last_name', 'Last Name', 'trim|required|min_length[2]');
			$this->form_validation->set_rules(
				'email',
				'Email Address',
				'trim|required|valid_email|callback_valid_gmail|is_unique[users.email]',
				array('is_unique' => 'This email address is already registered.')
			);
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
			$this->form_validation->set_rules('confirm_password', 'Repeat Password', 'required|matches[password]');

			if ($this->form_validation->run() === TRUE)
			{
				$user_data = array(
					'first_name' => $this->input->post('first_name', TRUE),
					'last_name'  => $this->input->post('last_name', TRUE),
					'email'      => strtolower($this->input->post('email', TRUE)),
					'password'   => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
				);

				if ($this->User_model->create_user($user_data))
				{
					$this->session->set_flashdata('success', 'Registration successful! Please login.');
					redirect('auth/login');
				}
				else
				{
					$this->session->set_flashdata('error', 'Unable to register right now. Please try again.');
					redirect('auth/register');
				}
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
