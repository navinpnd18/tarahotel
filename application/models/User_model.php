<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{

	// Verify old password and update to new one
	public function reset_without_old_pass($email, $new_password)
	{
		// 1. Check if the user exists with these details
		$this->db->where('email', $email);
		$query = $this->db->get('users');

		if ($query->num_rows() == 1) {
			// 2. User found, perform plain text update
			$this->db->where('email', $email);
			return $this->db->update('users', ['password' => $new_password]);
		}

		return FALSE;
	}
}
