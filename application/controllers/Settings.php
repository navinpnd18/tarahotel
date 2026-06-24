<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Settings extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->library(['session', 'form_validation']);
		$this->load->model('User_model');
	}

	public function recover_password()
	{
		// 1. Rules: Email must exist, Password must be 6+ chars
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email|callback_check_email_exists');
		$this->form_validation->set_rules('new_password', 'New Password', 'required|min_length[6]');

		if ($this->form_validation->run() == FALSE) {
			// Load your public header/footer or a blank layout
			$this->load->view('includes/header');
			$this->load->view('settings_view');
			$this->load->view('includes/footer');
		} else {
			$email = $this->input->post('email');
			$new_p = $this->input->post('new_password');

			// Model attempts to find the user by Email + Name
			$status = $this->User_model->reset_without_old_pass($email, $new_p);

			if ($status) {
				$this->session->set_flashdata('success', 'Password reset! You can now login.');
				redirect('Settings/recover_password');
			} else {
				$this->session->set_flashdata('error', 'The email provided does not match our records.');
				redirect('Settings/recover_password');
			}
		}
	}

	// Callback to check if email is in DB
	public function check_email_exists($email)
	{
		$exists = $this->db->where('email', $email)->get('users')->num_rows();
		if ($exists > 0) {
			return TRUE;
		} else {
			$this->form_validation->set_message('check_email_exists', 'This email is not registered.');
			return FALSE;
		}
	}
}
