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
		if ($this->session->userdata('logged_in'))
		{
			redirect('auth/dashboard');
		}

		$data['page_title'] = 'Login';
		$data['page_js']    = 'login-validation.js';

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');

			$this->form_validation->set_rules('email', 'Email Address', 'trim|required|valid_email|callback_valid_gmail');
			$this->form_validation->set_rules('password', 'Password', 'required');

			if ($this->form_validation->run() === TRUE)
			{
				$email    = strtolower($this->input->post('email', TRUE));
				$password = $this->input->post('password');

				$user = $this->User_model->get_user_by_email($email);

				if ($user && password_verify($password, $user->password))
				{
					// Regenerate session ID to prevent session fixation
					$this->session->sess_regenerate(TRUE);

					$this->session->set_userdata(array(
						'user_id'    => $user->id,
						'user_name'  => $user->first_name . ' ' . $user->last_name,
						'user_email' => $user->email,
						'logged_in'  => TRUE
					));

					redirect('auth/dashboard');
				}
				else
				{
					$this->session->set_flashdata('error', 'Invalid email or password.');
					redirect('auth/login');
				}
			}
		}

		$this->load->view('templates/header', $data);
		$this->load->view('auth/login', $data);
		$this->load->view('templates/footer', $data);
	}

	public function dashboard()
	{
		if (!$this->session->userdata('logged_in'))
		{
			$this->session->set_flashdata('error', 'Please login first.');
			redirect('auth/login');
		}

		$data['page_title'] = 'Dashboard';

		$this->load->view('templates/header', $data);
		$this->load->view('auth/dashboard', $data);
		$this->load->view('templates/footer', $data);
	}

	public function logout()
	{
		$this->session->unset_userdata(array('user_id', 'user_name', 'user_email', 'logged_in'));
		$this->session->sess_regenerate(TRUE);
		$this->session->set_flashdata('success', 'You have been logged out successfully.');
		redirect('auth/login');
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
				$email = strtolower($this->input->post('email', TRUE));
				$user  = $this->User_model->get_user_by_email($email);

				// Same generic message whether email exists or not (prevents email enumeration)
				$data['success_message'] = 'If that email is registered, a password reset link has been generated.';

				if ($user)
				{
					$token      = bin2hex(random_bytes(32));
					$token_hash = hash('sha256', $token);
					$expires_at = date('Y-m-d H:i:s', time() + 1800); // 30 minutes

					$this->User_model->save_reset_token($user->id, $token_hash, $expires_at);

					// Email/SMTP is not configured yet — show link only in local development
					if (ENVIRONMENT === 'development')
					{
						$data['dev_reset_link'] = site_url('auth/reset_password/' . $token);
					}
				}
			}
		}

		$this->load->view('templates/header', $data);
		$this->load->view('auth/forgot_password', $data);
		$this->load->view('templates/footer', $data);
	}

	public function reset_password($token = '')
	{
		if (!ctype_xdigit($token) || strlen($token) !== 64)
		{
			$this->session->set_flashdata('error', 'This password reset link is invalid or has expired.');
			redirect('auth/forgot_password');
		}

		$token_hash = hash('sha256', $token);
		$user       = $this->User_model->get_user_by_reset_token($token_hash);

		if (!$user)
		{
			$this->session->set_flashdata('error', 'This password reset link is invalid or has expired.');
			redirect('auth/forgot_password');
		}

		$data['page_title'] = 'Reset Password';
		$data['token']      = $token;

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');

			$this->form_validation->set_rules('password', 'New Password', 'required|min_length[6]');
			$this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');

			if ($this->form_validation->run() === TRUE)
			{
				$new_password_hash = password_hash($this->input->post('password'), PASSWORD_DEFAULT);

				if ($this->User_model->update_password_and_clear_token($user->id, $new_password_hash))
				{
					$this->session->set_flashdata('success', 'Your password has been reset! Please login.');
					redirect('auth/login');
				}
				else
				{
					$this->session->set_flashdata('error', 'Unable to reset password right now. Please try again.');
					redirect('auth/reset_password/' . $token);
				}
			}
		}

		$this->load->view('templates/header', $data);
		$this->load->view('auth/reset_password', $data);
		$this->load->view('templates/footer', $data);
	}
}
