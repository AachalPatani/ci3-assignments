<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Auth Controller
 * Handles user registration, login, session-protected dashboard,
 * logout, forgot password, and token-based password reset.
 */
class Auth extends CI_Controller {

	/**
	 * Initializes the Auth controller and loads User_model once
	 * so all authentication methods can interact with the users table.
	 *
	 * @param null
	 * @return void
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
	}

	/**
	 * Displays the registration form (GET) and processes new user sign-ups (POST).
	 * Runs server-side validation with user-friendly messages, checks for duplicate emails,
	 * hashes the password with md5() as required by Assignment 2, and redirects to login.
	 *
	 * @param null
	 * @return void
	 */
	public function register()
	{
		$data['page_title'] = 'Register';
		$data['page_js']    = 'register-validation.js';

		// Validate and process the form only on POST submission
		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');

			$this->form_validation->set_rules(
				'first_name',
				'First Name',
				'trim|required|alpha|min_length[3]|max_length[15]',
				array(
					'required'   => 'Please enter your first name.',
					'alpha'      => 'First name must contain only letters (no numbers or spaces).',
					'min_length' => 'First name must be at least 3 letters long.',
					'max_length' => 'First name cannot exceed 15 letters.'
				)
			);
			$this->form_validation->set_rules(
				'last_name',
				'Last Name',
				'trim|required|alpha|min_length[3]|max_length[15]',
				array(
					'required'   => 'Please enter your last name.',
					'alpha'      => 'Last name must contain only letters (no numbers or spaces).',
					'min_length' => 'Last name must be at least 3 letters long.',
					'max_length' => 'Last name cannot exceed 15 letters.'
				)
			);
			$this->form_validation->set_rules(
				'email',
				'Email Address',
				'trim|required|valid_email|callback_valid_gmail|is_unique[users.email]',
				array(
					'required'    => 'Please enter your email address.',
					'valid_email' => 'Please enter a valid email address.',
					'is_unique'   => 'This email address is already registered. Please login instead.'
				)
			);
			$this->form_validation->set_rules(
				'password',
				'Password',
				'required|min_length[6]|max_length[12]',
				array(
					'required'   => 'Please enter a password.',
					'min_length' => 'Password must be at least 6 characters long.',
					'max_length' => 'Password cannot exceed 12 characters.'
				)
			);
			$this->form_validation->set_rules(
				'confirm_password',
				'Confirm Password',
				'required|matches[password]',
				array(
					'required' => 'Please confirm your password.',
					'matches'  => 'Password and Confirm Password do not match.'
				)
			);

			if ($this->form_validation->run() === TRUE)
			{
				// XSS-clean text inputs (TRUE). Note: md5() is used strictly per Assignment 2;
				$user_data = array(
					'first_name' => $this->input->post('first_name', TRUE),
					'last_name'  => $this->input->post('last_name', TRUE),
					'email'      => strtolower($this->input->post('email', TRUE)),
					'password'   => md5($this->input->post('password'))
				);

				$upload_error   = '';
				$uploaded_photo = NULL;

				// Handle optional profile photo upload during registration
				if (!empty($_FILES['profile_photo']['name']))
				{
					$upload_dir = FCPATH . 'public/uploads/profiles/';
					if (!is_dir($upload_dir))
					{
						mkdir($upload_dir, 0755, TRUE);
					}

					$upload_config = array(
						'upload_path'   => $upload_dir,
						'allowed_types' => 'jpg|jpeg|png',
						'max_size'      => 2047, // Strictly less than 2 MB (in KB)
						'max_width'     => 299,  // Strictly less than 300px
						'max_height'    => 199,  // Strictly less than 200px
						'encrypt_name'  => TRUE  // Safe random filename
					);

					$this->load->library('upload', $upload_config);

					if (!$this->upload->do_upload('profile_photo'))
					{
						$upload_error = $this->upload->display_errors('', '');
					}
					else
					{
						$upload_data                = $this->upload->data();
						$uploaded_photo             = $upload_data['file_name'];
						$user_data['profile_photo'] = $uploaded_photo;
					}
				}

				if ($upload_error !== '')
				{
					$data['upload_error'] = $upload_error;
				}
				elseif ($this->User_model->create_user($user_data))
				{
					$this->session->set_flashdata('success', 'Registration successful! Please login.');
					redirect('login');
				}
				else
				{
					// Remove uploaded file if database insert fails
					if ($uploaded_photo !== NULL)
					{
						$photo_path = FCPATH . 'public/uploads/profiles/' . basename($uploaded_photo);
						if (is_file($photo_path))
						{
							unlink($photo_path);
						}
					}

					$this->session->set_flashdata('error', 'Unable to register right now. Please try again.');
					redirect('register');
				}
			}
		}

		$this->load->view('templates/header', $data);
		$this->load->view('auth/register', $data);
		$this->load->view('templates/footer', $data);
	}

	/**
	 * Custom form_validation callback to ensure the email ends with "@gmail.com".
	 *
	 * @param string $email Email address submitted by the user.
	 * @return bool TRUE if valid @gmail.com address, FALSE otherwise.
	 */
	public function valid_gmail($email)
	{
		// Case-insensitive match requiring a full "@gmail.com" domain
		if (preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/i', $email))
		{
			return TRUE;
		}

		$this->form_validation->set_message('valid_gmail', 'Please enter a complete Gmail address ending with @gmail.com.');
		return FALSE;
	}

	/**
	 * Stores safe authenticated user details in the CI3 session after regenerating
	 * the session ID to prevent session fixation attacks.
	 *
	 * @param object $user User row object from the database.
	 * @return void
	 */
	private function _set_user_session($user)
	{
		$this->session->sess_regenerate(TRUE);

		// Never store the password hash inside session data
		$this->session->set_userdata(array(
			'user_id'    => $user->id,
			'user_name'  => $user->first_name . ' ' . $user->last_name,
			'user_email' => $user->email,
			'user_role'  => $user->role,
			'user_photo' => $user->profile_photo,
			'logged_in'  => TRUE
		));
	}

	/**
	 * Attempts automatic login if a valid "remember_token" cookie is present.
	 * Never stores passwords in cookies — matches only the SHA-256 token hash in DB.
	 *
	 * @param null
	 * @return void
	 */
	private function _check_remember_me()
	{
		if ($this->session->userdata('logged_in'))
		{
			return;
		}

		$token = get_cookie('remember_token');
		if (!$token || !ctype_xdigit($token) || strlen($token) !== 64)
		{
			return;
		}

		$token_hash = hash('sha256', $token);
		$user       = $this->User_model->get_user_by_remember_token($token_hash);

		if ($user)
		{
			$this->_set_user_session($user);
		}
		else
		{
			delete_cookie('remember_token');
		}
	}

	/**
	 * Displays the login form (GET) and authenticates user credentials (POST).
	 * Checks that the email exists, password matches, and account is active.
	 * Supports Remember Me via a secure cookie token hashed in the database.
	 *
	 * @param null
	 * @return void
	 */
	public function login()
	{
		// Auto-login if a valid Remember Me cookie exists
		$this->_check_remember_me();

		// Skip login page if the user already has an active session
		if ($this->session->userdata('logged_in'))
		{
			redirect('dashboard');
		}

		$data['page_title'] = 'Login';
		$data['page_js']    = 'login-validation.js';

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');

			$this->form_validation->set_rules(
				'email',
				'Email Address',
				'trim|required|valid_email|callback_valid_gmail',
				array(
					'required'    => 'Please enter your email address.',
					'valid_email' => 'Please enter a valid email address.'
				)
			);
			$this->form_validation->set_rules(
				'password',
				'Password',
				'required',
				array(
					'required' => 'Please enter your password.'
				)
			);

			if ($this->form_validation->run() === TRUE)
			{
				$email    = strtolower($this->input->post('email', TRUE));
				$password = $this->input->post('password');

				$user = $this->User_model->get_user_by_email($email);

				// Assignment 2 explicitly asks for separate checks and md5 password matching;
				// in production, prefer password_verify() with a single generic error message.
				if (!$user)
				{
					$this->session->set_flashdata('error', 'This email address is not registered.');
					redirect('login');
				}
				elseif (!hash_equals($user->password, md5($password)))
				{
					$this->session->set_flashdata('error', 'Incorrect password. Please try again.');
					redirect('login');
				}
				elseif ($user->status !== 'active')
				{
					$this->session->set_flashdata('error', 'Your account is inactive. Please contact admin.');
					redirect('login');
				}
				else
				{
					$this->_set_user_session($user);

					// Remember Me cookie (30 days) — store random token, hash it in DB
					if ($this->input->post('remember') === '1')
					{
						$token      = bin2hex(random_bytes(32));
						$token_hash = hash('sha256', $token);

						$this->User_model->save_remember_token($user->id, $token_hash);

						set_cookie(array(
							'name'     => 'remember_token',
							'value'    => $token,
							'expire'   => 2592000, // 30 days in seconds
							'httponly' => TRUE,
							'samesite' => 'Lax'
						));
					}
					else
					{
						$this->User_model->save_remember_token($user->id, NULL);
						delete_cookie('remember_token');
					}

					redirect('dashboard');
				}
			}
		}

		$this->load->view('templates/header', $data);
		$this->load->view('auth/login');
		$this->load->view('templates/footer', $data);
	}

	/**
	 * Displays the protected user dashboard.
	 * Redirects unauthenticated visitors back to the login page.
	 *
	 * @param null
	 * @return void
	 */
	public function dashboard()
	{
		// Auto-login if a valid Remember Me cookie exists
		$this->_check_remember_me();

		// Guard route: only logged-in users may access the dashboard
		if (!$this->session->userdata('logged_in'))
		{
			$this->session->set_flashdata('error', 'Please login first.');
			redirect('login');
		}

		$data['page_title'] = 'Dashboard';

		$this->load->view('templates/header', $data);
		$this->load->view('auth/dashboard');
		$this->load->view('templates/footer');
	}

	/**
	 * Logs the current user out by clearing any Remember Me token/cookie,
	 * destroying the session, and redirecting to the login page.
	 *
	 * @param null
	 * @return void
	 */
	public function logout()
	{
		$user_id = $this->session->userdata('user_id');
		if ($user_id)
		{
			$this->User_model->save_remember_token($user_id, NULL);
		}

		delete_cookie('remember_token');
		$this->session->sess_destroy();
		redirect('login');
	}

	/**
	 * Displays the forgot password form (GET) and verifies whether the email exists
	 * in the database (POST). Shows an error if not registered; otherwise generates
	 * a secure single-use reset token and redirects directly to the reset form
	 * (per Assignment 2 flow, since SMTP is not configured).
	 *
	 * @param null
	 * @return void
	 */
	public function forgot_password()
	{
		$data['page_title'] = 'Forgot Password';
		$data['page_js']    = 'forgot-password-validation.js';

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');

			$this->form_validation->set_rules(
				'email',
				'Email Address',
				'trim|required|valid_email|callback_valid_gmail',
				array(
					'required'    => 'Please enter your email address.',
					'valid_email' => 'Please enter a valid email address.'
				)
			);

			if ($this->form_validation->run() === TRUE)
			{
				$email = strtolower($this->input->post('email', TRUE));
				$user  = $this->User_model->get_user_by_email($email);

				// Assignment 2 asks to display an error when the email does not exist;
				// in production, return a generic message and email the link instead.
				if (!$user)
				{
					$this->session->set_flashdata('error', 'This email address is not registered.');
					redirect('forgot-password');
				}

				// Generate a cryptographically secure 64-char hex token; store only its SHA-256 hash
				$token      = bin2hex(random_bytes(32));
				$token_hash = hash('sha256', $token);
				$expires_at = date('Y-m-d H:i:s', time() + 1800); // Expires in 30 minutes

				$this->User_model->save_reset_token($user->id, $token_hash, $expires_at);

				redirect('reset-password/' . $token);
			}
		}

		$this->load->view('templates/header', $data);
		$this->load->view('auth/forgot_password');
		$this->load->view('templates/footer', $data);
	}

	/**
	 * Validates a password reset token from the URL, displays the reset form (GET),
	 * and updates the user's password in md5 format (per Assignment 2) while clearing
	 * the single-use token (POST).
	 *
	 * @param string $token Raw 64-character hexadecimal reset token from the URL (defaults to empty string).
	 * @return void
	 */
	public function reset_password($token = '')
	{
		// Reject malformed tokens before querying the database
		if (!ctype_xdigit($token) || strlen($token) !== 64)
		{
			$this->session->set_flashdata('error', 'This password reset link is invalid or has expired.');
			redirect('forgot-password');
		}

		// Hash the incoming token to match the SHA-256 hash stored in the database
		$token_hash = hash('sha256', $token);
		$user       = $this->User_model->get_user_by_reset_token($token_hash);

		if (!$user)
		{
			$this->session->set_flashdata('error', 'This password reset link is invalid or has expired.');
			redirect('forgot-password');
		}

		$data['page_title'] = 'Reset Password';
		$data['token']      = $token;

		if ($this->input->method() === 'post')
		{
			$this->load->library('form_validation');

			$this->form_validation->set_rules(
				'password',
				'New Password',
				'required|min_length[6]|max_length[12]',
				array(
					'required'   => 'Please enter a new password.',
					'min_length' => 'New password must be at least 6 characters long.',
					'max_length' => 'New password cannot exceed 12 characters.'
				)
			);
			$this->form_validation->set_rules(
				'confirm_password',
				'Confirm Password',
				'required|matches[password]',
				array(
					'required' => 'Please confirm your new password.',
					'matches'  => 'New Password and Confirm Password do not match.'
				)
			);

			if ($this->form_validation->run() === TRUE)
			{
				// md5() used strictly per Assignment 2; prefer password_hash() in production
				$new_password_hash = md5($this->input->post('password'));

				// Update password and clear token so the reset link cannot be reused
				if ($this->User_model->update_password_and_clear_token($user->id, $new_password_hash))
				{
					$this->session->set_flashdata('success', 'Your password has been reset! Please login.');
					redirect('login');
				}
				else
				{
					$this->session->set_flashdata('error', 'Unable to reset password right now. Please try again.');
					redirect('reset-password/' . $token);
				}
			}
		}

		$this->load->view('templates/header', $data);
		$this->load->view('auth/reset_password', $data);
		$this->load->view('templates/footer');
	}
}
