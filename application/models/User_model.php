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

}
