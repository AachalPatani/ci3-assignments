<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Controller
 * Handles admin-only user management pages: paginated user listing,
 * search, status toggle (AJAX), view details, and deletion.
 */
class Admin extends CI_Controller {

	/**
	 * Ensures only authenticated admin users can access any Admin controller route.
	 * Non-admin users receive an "Access Denied" response (HTTP 403).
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

		// Role-based access control: block non-admin users with HTTP 403
		if ($this->session->userdata('user_role') !== 'admin')
		{
			show_error('Access denied. You do not have permission to access admin pages.', 403, 'Access Denied');
		}
	}

	/**
	 * Displays a paginated, searchable list of registered users.
	 * Uses query string pagination (?search=...&per_page=...) so search filters
	 * stay intact while moving between pages.
	 *
	 * @param null
	 * @return void
	 */
	public function users()
	{
		$this->load->library('pagination');

		$search   = trim((string) $this->input->get('search', TRUE));
		$per_page = 5;
		$offset   = (int) $this->input->get('per_page');
		if ($offset < 0)
		{
			$offset = 0;
		}

		$total_rows = $this->User_model->count_users($search);

		// Pagination configuration with Bootstrap 4 markup
		$config = array(
			'base_url'             => site_url('admin/users'),
			'total_rows'           => $total_rows,
			'per_page'             => $per_page,
			'page_query_string'    => TRUE,
			'query_string_segment' => 'per_page',
			'reuse_query_string'   => TRUE,
			'full_tag_open'        => '<nav><ul class="pagination justify-content-center mb-0">',
			'full_tag_close'       => '</ul></nav>',
			'first_tag_open'       => '<li class="page-item">',
			'first_tag_close'      => '</li>',
			'last_tag_open'        => '<li class="page-item">',
			'last_tag_close'       => '</li>',
			'next_tag_open'        => '<li class="page-item">',
			'next_tag_close'       => '</li>',
			'prev_tag_open'        => '<li class="page-item">',
			'prev_tag_close'       => '</li>',
			'cur_tag_open'         => '<li class="page-item active"><span class="page-link">',
			'cur_tag_close'        => '</span></li>',
			'num_tag_open'         => '<li class="page-item">',
			'num_tag_close'        => '</li>',
			'attributes'           => array('class' => 'page-link')
		);

		$this->pagination->initialize($config);

		$data = array(
			'page_title'       => 'Manage Users',
			'page_js'          => 'admin-users.js',
			'users'            => $this->User_model->get_users($per_page, $offset, $search),
			'search'           => $search,
			'total_rows'       => $total_rows,
			'pagination_links' => $this->pagination->create_links()
		);

		$this->load->view('templates/header', $data);
		$this->load->view('admin/users', $data);
		$this->load->view('templates/footer', $data);
	}

	/**
	 * Toggles a user's status between "active" and "inactive" via jQuery AJAX (POST).
	 * Returns a JSON response containing the new status and feedback message.
	 *
	 * @param int $user_id ID of the user to toggle.
	 * @return void Outputs JSON response.
	 */
	public function toggle_status($user_id = 0)
	{
		if ($this->input->method() !== 'post')
		{
			$this->_json_response(array('success' => FALSE, 'message' => 'Invalid request method.'), 405);
			return;
		}

		$user_id = (int) $user_id;
		$user    = $this->User_model->get_user_by_id($user_id);

		if (!$user)
		{
			$this->_json_response(array('success' => FALSE, 'message' => 'User not found.'), 404);
			return;
		}

		// Prevent admin from deactivating their own currently logged-in account
		if ($user_id === (int) $this->session->userdata('user_id'))
		{
			$this->_json_response(array('success' => FALSE, 'message' => 'You cannot deactivate your own account.'), 400);
			return;
		}

		$new_status = ($user->status === 'active') ? 'inactive' : 'active';

		if ($this->User_model->update_status($user_id, $new_status))
		{
			// Revoke Remember Me cookie token if user is marked inactive
			if ($new_status === 'inactive')
			{
				$this->User_model->save_remember_token($user_id, NULL);
			}

			$this->_json_response(array(
				'success'    => TRUE,
				'new_status' => $new_status,
				'message'    => 'User status updated to ' . ucfirst($new_status) . '.'
			));
		}
		else
		{
			$this->_json_response(array('success' => FALSE, 'message' => 'Unable to update status. Please try again.'), 500);
		}
	}

	/**
	 * Returns a single user's safe profile details as JSON for the View modal popup.
	 *
	 * @param int $user_id ID of the user to view.
	 * @return void Outputs JSON response.
	 */
	public function view_user($user_id = 0)
	{
		$user = $this->User_model->get_user_by_id((int) $user_id);

		if (!$user)
		{
			$this->_json_response(array('success' => FALSE, 'message' => 'User not found.'), 404);
			return;
		}

		$user->photo_url = !empty($user->profile_photo)
			? base_url('public/uploads/profiles/' . $user->profile_photo)
			: '';

		$this->_json_response(array(
			'success' => TRUE,
			'user'    => $user
		));
	}

	/**
	 * Deletes a user record (POST only) and removes their profile photo file if present.
	 * Prevents the logged-in admin from deleting their own account.
	 *
	 * @param int $user_id ID of the user to delete.
	 * @return void Redirects back to admin/users with flash message.
	 */
	public function delete_user($user_id = 0)
	{
		if ($this->input->method() !== 'post')
		{
			show_error('Method Not Allowed', 405);
		}

		$user_id = (int) $user_id;

		if ($user_id === (int) $this->session->userdata('user_id'))
		{
			$this->session->set_flashdata('error', 'You cannot delete your own account.');
			redirect('admin/users');
		}

		$user = $this->User_model->get_user_by_id($user_id);
		if (!$user)
		{
			$this->session->set_flashdata('error', 'User not found.');
			redirect('admin/users');
		}

		if ($this->User_model->delete_user($user_id))
		{
			// Remove uploaded profile photo file from disk if it exists
			if (!empty($user->profile_photo))
			{
				$photo_path = FCPATH . 'public/uploads/profiles/' . basename($user->profile_photo);
				if (is_file($photo_path))
				{
					unlink($photo_path);
				}
			}

			$this->session->set_flashdata('success', 'User deleted successfully.');
		}
		else
		{
			$this->session->set_flashdata('error', 'Unable to delete user. Please try again.');
		}

		redirect('admin/users');
	}

	/**
	 * Sends a JSON HTTP response with proper content-type header and status code.
	 *
	 * @param array $payload Associative array to encode as JSON.
	 * @param int   $status  HTTP status code (defaults to 200).
	 * @return void
	 */
	private function _json_response($payload, $status = 200)
	{
		$this->output
			->set_status_header($status)
			->set_content_type('application/json')
			->set_output(json_encode($payload));
	}
}
