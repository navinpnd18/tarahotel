<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Contact extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Contact_model');

		// Check if the request is JSON and manually populate $_POST
		if (
			$this->input->server('REQUEST_METHOD') == 'POST' &&
			strpos($this->input->server('CONTENT_TYPE'), 'application/json') !== false
		) {
			$_POST = json_decode(file_get_contents('php://input'), true);
		}

		// REMOVED the header from here because it breaks normal page views
	}

	public function post_message()
	{
		// Add the JSON header ONLY here
		header('Content-Type: application/json');

		$this->form_validation->set_rules('name', 'Name', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
		$this->form_validation->set_rules('subject', 'Subject', 'required|trim');
		$this->form_validation->set_rules('message', 'Message', 'required|trim');

		if ($this->form_validation->run() == FALSE) {
			echo json_encode([
				'status' => 'error',
				'message' => strip_tags(validation_errors())
			]);
		} else {
			$data = [
				'name'    => $this->input->post('name', TRUE),
				'email'   => $this->input->post('email', TRUE),
				'subject' => $this->input->post('subject', TRUE),
				'message' => $this->input->post('message', TRUE)
			];

			if ($this->Contact_model->save_message($data)) {
				echo json_encode(['status' => 'success', 'message' => 'Thank you! Your message has been received.']);
			} else {
				echo json_encode(['status' => 'error', 'message' => 'Database error.']);
			}
		}
	}

	public function user_messages()
	{
		// 1. Check if user is logged in AND is an admin
		// Adjust 'role' and 'admin' to match your session keys exactly
		if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'admin') {

			// Option A: Redirect to home with an error message
			$this->session->set_flashdata('error', 'Access denied. Admins only.');
			redirect(base_url());
			return;
		}

		$this->load->model('Contact_model');

		// 2. Fetch all messages, newest first
		$data['messages'] = $this->db->order_by('created_at', 'DESC')->get('contact_messages')->result();
		$data['title'] = "Guest Messages & Complaints";

		// 3. Load your layout
		$this->load->view('includes/header', $data);
		$this->load->view('user_messages_view', $data);
		$this->load->view('includes/footer');
	}
}
