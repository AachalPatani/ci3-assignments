<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Profile Controller
 * Allows logged-in non-admin users to edit their own profile details
 * and upload a profile photo with strict type, size, and dimension limits.
 */
class Profile extends CI_Controller {

	/**
	 * Ensures only authenticated users can access profile routes.
	 *
	 * @param null
	 * @return void
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');

		if (!$this->session->userdata('logged_in'))
		{
			$this->session->set_flashdata('error', 'Please login first.');
			redirect('login');
		}
	}

	/**
	 * Displays the Edit Profile form (GET) and saves profile updates plus an
	 * optional profile photo upload (POST).
	 * Photo rules: jpg/png, < 2 MB (2047 KB), < 300px wide, < 200px tall.
	 *
	 * @param null
	 * @return void
	 */
	public function edit()
	{
		$user_id = (int) $this->session->userdata('user_id');
		$user    = $this->User_model->get_user_by_id($user_id);

		if (!$user)
		{
			$this->session->sess_destroy();
			redirect('login');
		}

		$data = array(
			'page_title' => 'Edit Profile',
			'user'       => $user
		);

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
				'trim|required|valid_email|callback_valid_gmail|callback_unique_email_for_user',
				array(
					'required'    => 'Please enter your email address.',
					'valid_email' => 'Please enter a valid email address.'
				)
			);

			if ($this->form_validation->run() === TRUE)
			{
				$update_data = array(
					'first_name' => $this->input->post('first_name', TRUE),
					'last_name'  => $this->input->post('last_name', TRUE),
					'email'      => strtolower($this->input->post('email', TRUE))
				);

				$upload_error = '';
				$new_photo    = NULL;

				// Handle optional profile photo upload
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
						$upload_data                  = $this->upload->data();
						$new_photo                    = $upload_data['file_name'];
						$update_data['profile_photo'] = $new_photo;
					}
				}

				if ($upload_error !== '')
				{
					$data['upload_error'] = $upload_error;
				}
				elseif ($this->User_model->update_profile($user_id, $update_data))
				{
					// Delete old profile photo file only after the DB update succeeds
					if ($new_photo !== NULL && !empty($user->profile_photo))
					{
						$old_path = FCPATH . 'public/uploads/profiles/' . basename($user->profile_photo);
						if (is_file($old_path))
						{
							unlink($old_path);
						}
					}

					// Refresh session values so the top-right navbar updates immediately
					$this->session->set_userdata(array(
						'user_name'  => $update_data['first_name'] . ' ' . $update_data['last_name'],
						'user_email' => $update_data['email'],
						'user_photo' => ($new_photo !== NULL) ? $new_photo : $user->profile_photo
					));

					$this->session->set_flashdata('success', 'Profile updated successfully!');
					redirect('profile/edit');
				}
				else
				{
					// Remove newly uploaded file if DB update failed
					if ($new_photo !== NULL)
					{
						$new_path = FCPATH . 'public/uploads/profiles/' . basename($new_photo);
						if (is_file($new_path))
						{
							unlink($new_path);
						}
					}

					$this->session->set_flashdata('error', 'Unable to update profile right now. Please try again.');
					redirect('profile/edit');
				}
			}
		}

		$this->load->view('templates/header', $data);
		$this->load->view('profile/edit', $data);
		$this->load->view('templates/footer');
	}

	/**
	 * Custom validation callback ensuring the email ends with "@gmail.com".
	 *
	 * @param string $email Email address submitted by the user.
	 * @return bool TRUE if valid @gmail.com address, FALSE otherwise.
	 */
	public function valid_gmail($email)
	{
		if (preg_match('/^[a-zA-Z0-9._%+-]+@gmail\.com$/i', $email))
		{
			return TRUE;
		}

		$this->form_validation->set_message('valid_gmail', 'Please enter a complete Gmail address ending with @gmail.com.');
		return FALSE;
	}

	/**
	 * Custom validation callback ensuring the email is not taken by another user.
	 *
	 * @param string $email Email address submitted by the user.
	 * @return bool TRUE if available or belongs to the current user, FALSE otherwise.
	 */
	public function unique_email_for_user($email)
	{
		$user_id = (int) $this->session->userdata('user_id');

		if ($this->User_model->email_exists_for_other_user(strtolower($email), $user_id))
		{
			$this->form_validation->set_message('unique_email_for_user', 'This email address is already registered by another user.');
			return FALSE;
		}

		return TRUE;
	}
}
