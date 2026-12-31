<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	public function create_user($data)
	{
		return $this->db->insert('users', $data);
	}

	public function get_user_by_email($email)
	{
		return $this->db
			->where('email', $email)
			->get('users')
			->row();
	}

	public function save_reset_token($user_id, $token_hash, $expires_at)
	{
		return $this->db
			->where('id', $user_id)
			->update('users', array(
				'reset_token_hash'       => $token_hash,
				'reset_token_expires_at' => $expires_at
			));
	}

	public function get_user_by_reset_token($token_hash)
	{
		return $this->db
			->where('reset_token_hash', $token_hash)
			->where('reset_token_expires_at >=', date('Y-m-d H:i:s'))
			->get('users')
			->row();
	}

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
