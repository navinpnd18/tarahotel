<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		// Load necessary libraries
		$this->load->library(['form_validation', 'session']);
		$this->load->helper('url');

		// Ensure the response is always JSON
		header('Content-Type: application/json');
	}

	/**
	 * REGISTRATION API
	 * Creates a new user with 'user' role by default.
	 * Passwords are saved in plain text.
	 */
	// public function register_api()
	// {
	// 	$this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
	// 	$this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
	// 	$this->form_validation->set_rules('phone', 'Phone Number', 'required|numeric|exact_length[10]|regex_match[/^[6-9]\d{9}$/]');
	// 	$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

	// 	if ($this->form_validation->run() == FALSE) {
	// 		echo json_encode([
	// 			'status' => 'error',
	// 			'message' => strip_tags(validation_errors())
	// 		]);
	// 	} else {
	// 		$data = [
	// 			'full_name'     => $this->input->post('full_name', TRUE),
	// 			'email'         => $this->input->post('email', TRUE),
	// 			'phone'      => $this->input->post('phone', TRUE),
	// 			'password' => $this->input->post('password'), // Plain text
	// 			'role'          => 'user', // Default role
	// 			'created_at'    => date('Y-m-d H:i:s')
	// 		];

	// 		if ($this->db->insert('users', $data)) {
	// 			echo json_encode([
	// 				'status' => 'success',
	// 				'message' => 'Registration successful! You can now login.'
	// 			]);
	// 		} else {
	// 			echo json_encode([
	// 				'status' => 'error',
	// 				'message' => 'Database error. Please try again later.'
	// 			]);
	// 		}
	// 	}
	// }


	public function register_api()
	{
		$this->form_validation->set_rules('full_name', 'Full Name', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
		$this->form_validation->set_rules('phone', 'Phone Number', 'required|numeric|exact_length[10]|regex_match[/^[6-9]\d{9}$/]');
		$this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

		if ($this->form_validation->run() == FALSE) {
			echo json_encode([
				'status' => 'error',
				'message' => strip_tags(validation_errors())
			]);
		} else {
			// Store password in a variable before inserting so we can send it in the email
			$plain_password = $this->input->post('password');

			$data = [
				'full_name'  => $this->input->post('full_name', TRUE),
				'email'      => $this->input->post('email', TRUE),
				'phone'      => $this->input->post('phone', TRUE),
				'password'   => $plain_password,
				'role'       => 'user',
				'created_at' => date('Y-m-d H:i:s')
			];

			if ($this->db->insert('users', $data)) {

				// --- LOAD EMAIL SERVICE ---
				$this->load->library('email_service');

				$to = $data['email'];
				$subject = "Welcome to Hotel Tara - Account Created";

				// Professional HTML Email Body
				$message = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: auto; border: 1px solid #eee; padding: 20px;'>
                <div style='text-align: center; background-color: #333; padding: 10px;'>
                    <h2 style='color: #ffbb33; margin: 0;'>HOTEL TARA</h2>
                </div>
                <br>
                <p>Hello <strong>" . $data['full_name'] . "</strong>,</p>
                <p>Congratulations! Your account has been created successfully at Hotel Tara.</p>
                
                <div style='background-color: #f9f9f9; padding: 15px; border-left: 4px solid #ffbb33; margin: 20px 0;'>
                    <p style='margin: 0;'><strong>Login Credentials:</strong></p>
                    <p style='margin: 5px 0;'>Email ID: " . $data['email'] . "</p>
                    <p style='margin: 5px 0;'>Password: " . $plain_password . "</p>
                </div>

                <p>You can now log in to manage your bookings and enjoy exclusive member features.</p>
                
                <div style='text-align: center; margin-top: 30px;'>
                    <a href='" . base_url('') . "' style='background: #333; color: #fff; padding: 12px 25px; text-decoration: none; border-radius: 5px; font-weight: bold;'>Login Now</a>
                </div>

                <hr style='border: 0; border-top: 1px solid #eee; margin-top: 30px;'>
                <p style='font-size: 11px; color: #888; text-align: center;'>If you did not create this account, please ignore this email or contact support.</p>
            </div>";

				// Send the mail via your library
				$this->email_service->send_mail($to, $subject, $message);

				echo json_encode([
					'status' => 'success',
					'message' => 'Registration successful! Check your email for login details.'
				]);
			} else {
				echo json_encode([
					'status' => 'error',
					'message' => 'Database error. Please try again later.'
				]);
			}
		}
	}

	/**
	 * LOGIN API
	 * Checks email and plain-text password.
	 * Sets session data including the role.
	 */
	public function login_api()
	{
		$email    = $this->input->post('email', TRUE);
		$password = $this->input->post('password', TRUE);

		if (empty($email) || empty($password)) {
			echo json_encode(['status' => 'error', 'message' => 'Email and Password are required.']);
			return;
		}

		// Match email and plain text password
		$user = $this->db->get_where('users', [
			'email' => $email,
			'password' => $password
		])->row_array();

		if ($user) {
			// Set CodeIgniter Session
			$session_data = [
				'user_id'   => $user['user_id'],
				'full_name' => $user['full_name'],
				'email'     => $user['email'],
				'role'      => $user['role'],
				'logged_in' => TRUE
			];
			$this->session->set_userdata($session_data);

			echo json_encode([
				'status'  => 'success',
				'message' => 'Login successful',
				'role'    => $user['role'],
				'user'    => [
					'id'   => $user['user_id'],
					'name' => $user['full_name']
				]
			]);
		} else {
			echo json_encode([
				'status'  => 'error',
				'message' => 'Invalid email or password.'
			]);
		}
	}

	/**
	 * LOGOUT API
	 */
	public function logout()
	{
		// Destroy all session data
		$this->session->sess_destroy();

		// Redirect to the home page (base_url)
		redirect(base_url());
	}
}
