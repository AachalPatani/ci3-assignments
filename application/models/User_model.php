<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * User_model
 * Handles all database operations for the "users" table using
 * CodeIgniter's Query Builder (parameterized queries to prevent SQL injection).
 */
class User_model extends CI_Model {

	/**
	 * Inserts a new user record into the users table.
	 *
	 * @param array $data Associative array of column => value pairs (first_name, last_name, email, password).
	 * @return bool TRUE on success, FALSE on failure.
	 */
	public function create_user($data)
	{
		return $this->db->insert('users', $data);
	}

	/**
	 * Fetches a single user record matching the given email address.
	 * Used during login and forgot password flows.
	 *
	 * @param string $email User's email address.
	 * @return object|null User row object if found, NULL otherwise.
	 */
	public function get_user_by_email($email)
	{
		return $this->db
			->where('email', $email)
			->get('users')
			->row();
	}

	/**
	 * Saves a hashed password reset token and its expiration timestamp for a user.
	 *
	 * @param int    $user_id    ID of the user requesting a password reset.
	 * @param string $token_hash SHA-256 hash of the generated reset token.
	 * @param string $expires_at Expiration datetime string (Y-m-d H:i:s).
	 * @return bool TRUE on success, FALSE on failure.
	 */
	public function save_reset_token($user_id, $token_hash, $expires_at)
	{
		return $this->db
			->where('id', $user_id)
			->update('users', array(
				'reset_token_hash'       => $token_hash,
				'reset_token_expires_at' => $expires_at
			));
	}

	/**
	 * Fetches a user matching a valid, non-expired reset token hash.
	 *
	 * @param string $token_hash SHA-256 hash of the reset token from the URL.
	 * @return object|null User row object if token is valid and not expired, NULL otherwise.
	 */
	public function get_user_by_reset_token($token_hash)
	{
		return $this->db
			->where('reset_token_hash', $token_hash)
			->where('reset_token_expires_at >=', date('Y-m-d H:i:s'))
			->get('users')
			->row();
	}

	/**
	 * Updates a user's password hash and clears reset token columns
	 * so the reset link can only be used once.
	 *
	 * @param int    $user_id       ID of the user whose password is being updated.
	 * @param string $password_hash New bcrypt password hash from password_hash().
	 * @return bool TRUE on success, FALSE on failure.
	 */
	public function update_password_and_clear_token($user_id, $password_hash)
	{
		return $this->db
			->where('id', $user_id)
			->update('users', array(
				'password'               => $password_hash,
				'reset_token_hash'       => NULL,
				'reset_token_expires_at' => NULL
			));
	}

		/**
	 * Saves or clears the SHA-256 hash of a Remember Me cookie token.
	 *
	 * @param int         $user_id    User's ID.
	 * @param string|null $token_hash SHA-256 token hash, or NULL to clear on logout.
	 * @return bool TRUE on success, FALSE on failure.
	 */
	public function save_remember_token($user_id, $token_hash)
	{
		return $this->db
			->where('id', $user_id)
			->update('users', array('remember_token_hash' => $token_hash));
	}

	/**
	 * Fetches an active user matching the given Remember Me token hash.
	 *
	 * @param string $token_hash SHA-256 hash of the remember_token cookie.
	 * @return object|null Active user row object if found, NULL otherwise.
	 */
	public function get_user_by_remember_token($token_hash)
	{
		return $this->db
			->where('remember_token_hash', $token_hash)
			->where('status', 'active')
			->get('users')
			->row();
	}

	/**
	 * Counts total users matching an optional search term (name or email).
	 * Used by CodeIgniter's Pagination library for total_rows.
	 *
	 * @param string $search Optional search keyword for first name, last name, or email.
	 * @return int Total matching user count.
	 */
	public function count_users($search = '')
	{
		if ($search !== '')
		{
			$this->db->group_start()
				->like('first_name', $search)
				->or_like('last_name', $search)
				->or_like('email', $search)
				->group_end();
		}

		return $this->db->count_all_results('users');
	}

	/**
	 * Fetches a paginated list of users matching an optional search term.
	 * Excludes sensitive columns (password, reset/remember token hashes).
	 *
	 * @param int    $limit  Maximum number of rows to fetch per page.
	 * @param int    $offset Starting row offset for pagination.
	 * @param string $search Optional search keyword for first name, last name, or email.
	 * @return array Array of user row objects.
	 */
	public function get_users($limit, $offset, $search = '')
	{
		$this->db->select('id, first_name, last_name, email, role, status, profile_photo, created_at');

		if ($search !== '')
		{
			$this->db->group_start()
				->like('first_name', $search)
				->or_like('last_name', $search)
				->or_like('email', $search)
				->group_end();
		}

		return $this->db
			->order_by('id', 'DESC')
			->limit((int) $limit, (int) $offset)
			->get('users')
			->result();
	}

	/**
	 * Fetches a single user's safe profile details by ID (excludes password and tokens).
	 *
	 * @param int $user_id User's ID.
	 * @return object|null User row object if found, NULL otherwise.
	 */
	public function get_user_by_id($user_id)
	{
		return $this->db
			->select('id, first_name, last_name, email, role, status, profile_photo, created_at')
			->where('id', (int) $user_id)
			->get('users')
			->row();
	}

	/**
	 * Updates a user's account status ("active" or "inactive").
	 *
	 * @param int    $user_id User's ID.
	 * @param string $status  New status value ("active" or "inactive").
	 * @return bool TRUE on success, FALSE on failure.
	 */
	public function update_status($user_id, $status)
	{
		return $this->db
			->where('id', (int) $user_id)
			->update('users', array('status' => $status));
	}

	/**
	 * Deletes a user record by ID.
	 *
	 * @param int $user_id User's ID.
	 * @return bool TRUE on success, FALSE on failure.
	 */
	public function delete_user($user_id)
	{
		return $this->db
			->where('id', (int) $user_id)
			->delete('users');
	}

	/**
	 * Checks whether an email address is already used by another user account.
	 * Allows the current user to keep their own email while editing their profile.
	 *
	 * @param string $email   Email address to check.
	 * @param int    $user_id ID of the user currently editing their profile.
	 * @return bool TRUE if another user already owns this email, FALSE otherwise.
	 */
	public function email_exists_for_other_user($email, $user_id)
	{
		return $this->db
			->where('email', $email)
			->where('id !=', (int) $user_id)
			->count_all_results('users') > 0;
	}

	/**
	 * Updates a user's own profile details (first name, last name, email, and optional photo).
	 *
	 * @param int   $user_id ID of the user updating their profile.
	 * @param array $data    Associative array of allowed profile columns to update.
	 * @return bool TRUE on success, FALSE on failure.
	 */
	public function update_profile($user_id, $data)
	{
		return $this->db
			->where('id', (int) $user_id)
			->update('users', $data);
	}
}
