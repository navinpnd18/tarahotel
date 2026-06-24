<?php
class Contact_model extends CI_Model
{
	public function save_message($data)
	{
		return $this->db->insert('contact_messages', $data);
	}
}
