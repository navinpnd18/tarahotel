<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Reservation extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		// Load database and model in constructor so they are available in all methods
		$this->load->database();
		$this->load->model('Availability_model');
		$this->load->model('Reservation_model');
		$this->load->helper('url');
		$this->load->helper('form');
	}

	public function dashboard()
	{
		// Security: Redirect if not logged in
		if (!$this->session->userdata('logged_in')) {
			redirect(base_url());
			return;
		}

		$user_id = $this->session->userdata('user_id');

		// 1. Get User Details
		$data['user'] = $this->db->where('user_id', $user_id)->get('users')->row_array();

		// 2. Modified Query: Join both booking_items AND cancellation_records
		$this->db->select('bookings_multi.*, COUNT(booking_items.id) as room_count, cancellation_records.cancelled_at');
		$this->db->from('bookings_multi');

		// Join 1: To get room counts (Active bookings)
		$this->db->join('booking_items', 'bookings_multi.id = booking_items.booking_id', 'left');

		// Join 2: To get cancellation date (Cancelled bookings)
		$this->db->join('cancellation_records', 'cancellation_records.booking_ref = bookings_multi.booking_ref', 'left');

		$this->db->where('bookings_multi.user_id', $user_id);

		// Grouping by both ID and the cancelled date to satisfy SQL requirements
		$this->db->group_by('bookings_multi.id, cancellation_records.cancelled_at');
		$this->db->order_by('bookings_multi.created_at', 'DESC');

		$data['bookings'] = $this->db->get()->result_array();

		$this->load->view('includes/header');
		$this->load->view('user_dashboard', $data);
		$this->load->view('includes/footer');
	}

	public function initiate_multi_booking()
	{
		// 1. Get the array of selected room IDs and dates
		$selected_ids = $this->input->post('selected_rooms');
		$arrival = $this->input->post('arrival');
		$departure = $this->input->post('departure');

		// 2. Validation: If no rooms selected, send them back
		if (empty($selected_ids)) {
			$this->session->set_flashdata('error', 'Please select at least one room to proceed.');
			redirect($_SERVER['HTTP_REFERER']);
			return;
		}

		// 3. Fetch full details for all selected rooms via Model
		$rooms_data = $this->Availability_model->get_multiple_rooms_details($selected_ids);

		// 4. Calculate total nights
		$check_in = new DateTime($arrival);
		$check_out = new DateTime($departure);
		$interval = $check_in->diff($check_out);
		$nights = $interval->days;
		if ($nights <= 0) $nights = 1;

		// 5. Prepare data for the checkout view
		$data = [
			'selected_rooms' => $rooms_data,
			'arrival'        => $arrival,
			'departure'      => $departure,
			'nights'         => $nights,
			'total_rooms'    => count($rooms_data)
		];

		// 6. Load the Confirmation/Checkout UI
		$this->load->view('includes/header', $data);
		$this->load->view('checkout_multi', $data);
		$this->load->view('includes/footer');
	}


	public function finalize_multi_booking()
	{
		if (!$this->session->userdata('logged_in')) {
			redirect(base_url());
			return;
		}

		$user_id = $this->session->userdata('user_id');
		$search  = $this->session->userdata('hotel_search');

		// 1. Collect POST data
		$data['room_ids'] = $this->input->post('room_ids', TRUE);
		$data['arrival']  = $this->input->post('arrival', TRUE);
		$data['departure'] = $this->input->post('departure', TRUE);
		// $data['total_bill'] = $this->input->post('total_amount', TRUE);
		$data['total_bill'] = (float)$this->input->post('total_amount', TRUE);

		// Fetch user data from the 'users' table
		$user = $this->db->get_where('users', ['user_id' => $user_id])->row();

		// Map the database columns correctly
		if ($user) {
			$data['user_name']  = $user->full_name; // Changed from 'name' to 'full_name'
			$data['user_email'] = $user->email;
			$data['user_phone'] = $user->phone;     // Matches your 'phone' column
		} else {
			// Fallback if user session exists but DB record is missing
			$data['user_name']  = 'Guest User';
			$data['user_email'] = '';
			$data['user_phone'] = '';
		}

		// Generate Temporary Reference
		$data['booking_reference'] = 'TARA-' . strtoupper(substr(md5(time() . $user_id), 0, 8));

		// 2. Instead of saving, we load the Payment View
		$this->load->view('reservation/payment_gateway', $data);
	}

	public function complete_booking_after_payment()
	{
		// 1. Capture data from Razorpay redirect
		$payment_id        = $this->input->get('pay_id', TRUE);
		$booking_reference = $this->input->get('ref', TRUE);
		$room_ids_string   = $this->input->get('rooms', TRUE);
		$arrival           = $this->input->get('arr', TRUE);
		$departure         = $this->input->get('dep', TRUE);
		$total_bill        = $this->input->get('amt', TRUE);

		$user_id = $this->session->userdata('user_id');
		$search  = $this->session->userdata('hotel_search');

		if (!$payment_id || !$user_id) {
			$this->session->set_flashdata('error', 'Invalid transaction attempt.');
			redirect(base_url());
			return;
		}

		$room_ids = explode(',', $room_ids_string);

		// 2. Save Main Booking to 'bookings_multi'
		// Ensure your model returns the inserted ID
		$new_booking_id = $this->Availability_model->save_bulk_booking(
			$room_ids,
			$arrival,
			$departure,
			$booking_reference,
			$user_id,
			$search['adults'],
			$search['children'],
			$total_bill,
			'confirmed' // Setting status to confirmed directly
		);

		if ($new_booking_id) {
			// 3. Log Payment to 'payments' table
			$this->db->insert('payments', [
				'booking_reference' => $booking_reference,
				'payment_id'        => $payment_id,
				'amount'            => $total_bill,
				'status'            => 'success',
				'method'            => 'razorpay'
			]);

			// 4. Email Logic
			$user = $this->db->get_where('users', ['user_id' => $user_id])->row();
			$guest_email = ($user) ? $user->email : null;

			if ($guest_email) {
				$this->load->library('email_service');
				$subject = "Booking Confirmed - #" . $booking_reference;

				// Reusing your styled mail body
				$mail_body = "
            <div style='font-family: Segoe UI, sans-serif; max-width: 600px; margin: auto; border: 1px solid #eee; padding: 20px;'>
                <h2 style='color: #ffbb33; text-align: center;'>Booking Successful!</h2>
                <p>Your payment of <strong>₹" . number_format($total_bill, 2) . "</strong> was received.</p>
                <hr>
                <p><strong>Ref:</strong> #{$booking_reference}</p>
                <p><strong>Check-in:</strong> {$arrival}</p>
                <p><strong>Check-out:</strong> {$departure}</p>
                <div style='text-align: center; margin-top: 20px;'>
                    <a href='" . base_url('') . "' style='background: #333; color: #fff; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>View My Bookings</a>
                </div>
            </div>";

				$this->email_service->send_mail($guest_email, $subject, $mail_body);
			}

			// 5. Admin Alert
			$this->email_service->send_mail('navinpnd18@gmail.com', "PAID BOOKING: $booking_reference", "Payment ID: $payment_id received.");

			// 6. Cleanup & Success
			$this->session->unset_userdata('hotel_search');
			redirect('Reservation/booking_success/' . $booking_reference);
		} else {
			$this->session->set_flashdata('error', 'Payment successful but database failed. Contact support with ID: ' . $payment_id);
			redirect(base_url());
		}
	}

	public function booking_success($ref)
	{
		// We pass the reference to the view so the user sees it
		$data['ref'] = $ref;

		$this->load->view('includes/header');
		$this->load->view('booking_success', $data); // Make sure this view file exists
		$this->load->view('includes/footer');
	}

	// Generate the slip view
	public function view_slip($ref)
	{
		if (!$this->session->userdata('logged_in')) {
			redirect(base_url());
		}

		$data['details'] = $this->Availability_model->get_booking_full_details($ref);

		if (empty($data['details'])) {
			show_404();
		}

		$this->load->view('includes/header', $data);
		$this->load->view('print_slip', $data);
		$this->load->view('includes/footer');
	}



	public function admin_dashboard()
	{
		if ($this->session->userdata('role') !== 'admin') redirect(base_url());

		$this->load->model('Reservation_model');

		// Prepare filters from GET inputs
		$filters = [];
		$filter_type = $this->input->get('filter_type');

		if ($filter_type == 'daily' && $this->input->get('date')) {
			$filters['date'] = $this->input->get('date');
		} elseif ($filter_type == 'monthly' && $this->input->get('month')) {
			$year_month = explode('-', $this->input->get('month'));
			$filters['year'] = $year_month[0];
			$filters['month'] = $year_month[1];
		}

		// Call the single model function
		$result = $this->Reservation_model->get_admin_dashboard_special($filters);

		$data['stats'] = $result['stats'];
		$data['all_data'] = $result['bookings'];

		// --- ADDED: Calculate Total Refunds ---
		// This pulls the sum of all successful refunds from your cancellation_records table
		$refund_sum = $this->db->select_sum('refund_amount')
			->get('cancellation_records')
			->row()
			->refund_amount;

		// Add it to the stats array so the view can find "total_refunds"
		$data['stats']['total_refunds'] = $refund_sum ? $refund_sum : 0.00;
		// --------------------------------------

		$this->load->view('includes/header');
		$this->load->view('admin_dashboard_view', $data);
		$this->load->view('includes/footer');
	}

	/* --- Manager Dashboard: View operational data --- */
	public function manager_dashboard()
	{
		if ($this->session->userdata('role') !== 'manager') redirect(base_url());

		$this->load->model('Reservation_model');

		// Prepare filters from GET inputs
		$filters = [];
		$filter_type = $this->input->get('filter_type');

		if ($filter_type == 'daily' && $this->input->get('date')) {
			$filters['date'] = $this->input->get('date');
		} elseif ($filter_type == 'monthly' && $this->input->get('month')) {
			$year_month = explode('-', $this->input->get('month'));
			$filters['year'] = $year_month[0];
			$filters['month'] = $year_month[1];
		}

		// Call the single model function
		$result = $this->Reservation_model->get_admin_dashboard_special($filters);

		$data['stats'] = $result['stats'];
		$data['all_data'] = $result['bookings'];



		// --- ADDED: Calculate Total Refunds ---
		// This pulls the sum of all successful refunds from your cancellation_records table
		$refund_sum = $this->db->select_sum('refund_amount')
			->get('cancellation_records')
			->row()
			->refund_amount;

		// Add it to the stats array so the view can find "total_refunds"
		$data['stats']['total_refunds'] = $refund_sum ? $refund_sum : 0.00;

		$this->load->view('includes/header');
		$this->load->view('manager_dashboard_view', $data);
		$this->load->view('includes/footer');
	}


	public function export_today_users()
	{
		$this->load->dbutil();
		$this->load->helper('download');

		// Fetch users registered today
		$today = date('Y-m-d');
		$this->db->select('full_name, email, phone, role, created_at');
		$this->db->from('users');
		$this->db->like('created_at', $today);
		$query = $this->db->get();

		// Convert to CSV
		$delimiter = ",";
		$newline = "\r\n";
		$enclosure = '"';

		$csv_data = $this->dbutil->csv_from_result($query, $delimiter, $newline, $enclosure);

		// Download the file
		$filename = "Today_Registrations_" . date('d-m-Y') . ".csv";
		force_download($filename, $csv_data);
	}

	public function export_today_checkins()
	{
		$this->load->dbutil();
		$this->load->helper('download');

		// Selecting specific fields for a clean report
		$this->db->select('u.full_name, u.phone, r.room_number, b.arrival, b.departure, b.total_amount, b.status');
		$this->db->from('bookings_multi b');

		// Join 1: Get Guest Info from users
		$this->db->join('users u', 'u.user_id = b.user_id', 'left');

		// Join 2: Bridge to booking_items to find the room_id
		// We match the 'id' of bookings_multi to the 'booking_id' in items
		$this->db->join('booking_items bi', 'bi.booking_id = b.id', 'left');

		// Join 3: Get Room Number from rooms
		$this->db->join('rooms r', 'r.room_id = bi.room_id', 'left');

		// Filter for today's arrivals
		$this->db->where('DATE(b.arrival)', date('Y-m-d'));

		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			$csv_data = $this->dbutil->csv_from_result($query);
			$filename = "CheckIn_Report_" . date('d-m-Y') . ".csv";
			force_download($filename, $csv_data);
		} else {
			$this->session->set_flashdata('error', 'No check-ins found for today.');
			redirect($_SERVER['HTTP_REFERER']);
		}
	}

	public function cancel($booking_ref)
	{
		$this->load->model('Reservation_model');
		$booking = $this->Reservation_model->get_booking_by_ref($booking_ref);

		if (!$booking) {
			$this->session->set_flashdata('error', 'Booking record not found.');
			redirect('Reservation/dashboard');
		}

		// 1. DATE LOGIC: Force to Midnight for clean day calculation
		$today = new DateTime(date('Y-m-d')); 
		$checkin = new DateTime(date('Y-m-d', strtotime($booking['arrival'])));
		
		// Get the difference
		$diff_obj = $today->diff($checkin);
		$days_diff = ($diff_obj->invert == 1) ? -1 : $diff_obj->days;

		// 2. SAFETY CHECK: Block if < 2 days or past date
		if ($days_diff <= 2) {
			$this->session->set_flashdata('error', 'Cancellations are not allowed within 48 hours of check-in.');
			redirect('Reservation/dashboard');
		}

		// 3. APPLY 30/60 POLICY
		$total = $booking['total_amount'];
		if ($days_diff >= 5) {
			$deduction_percent = 30; // Hotel keeps 30%
		} else {
			$deduction_percent = 60; // Hotel keeps 60%
		}

		$deduction_amount = ($total * $deduction_percent) / 100;
		$refund_amount = $total - $deduction_amount;

		// 4. DATABASE UPDATES
		if ($this->Reservation_model->update_status($booking_ref, 'cancelled')) {

			// Release the rooms from the booking_items table
			$this->Reservation_model->release_rooms($booking['id']);

			// 5. LOG DETAILS
			$cancel_log = array(
				'booking_ref'         => $booking_ref,
				'user_id'             => $this->session->userdata('user_id'),
				'original_amount'     => $total,
				'deduction_percent'   => $deduction_percent,
				'deduction_amount'    => $deduction_amount,
				'refund_amount'       => $refund_amount,
				'cancellation_reason' => 'User cancelled via dashboard',
				'cancelled_at'        => date('Y-m-d H:i:s')
			);

			$this->Reservation_model->log_cancellation($cancel_log);

			// 6. TRIGGER SUCCESS SWEETALERT
			// This flashdata will be picked up by the Swal.fire script in your view
			$this->session->set_flashdata('success', "Booking $booking_ref successfully cancelled. Refund of ₹" . number_format($refund_amount, 2) . " (after $deduction_percent% fee) has been initiated.");

		} else {
			$this->session->set_flashdata('error', 'Database update failed. Please contact support.');
		}

		redirect('Reservation/dashboard');
	}
	// public function cancel_slip($booking_ref)
	// {
	// 	if (!$this->session->userdata('user_id')) {
	// 		$this->session->set_flashdata('error', 'Please login to view this receipt.');
	// 		redirect('');
	// 	}

	// 	$this->load->model('Reservation_model');

	// 	// 1. Get the original booking info
	// 	$data['row'] = $this->Reservation_model->get_booking_by_ref($booking_ref);

	// 	// 2. NEW: Get the saved cancellation record
	// 	// This contains the FIXED refund/deduction amounts saved during the cancel() process
	// 	$cancel_record = $this->db->get_where('cancellation_records', ['booking_ref' => $booking_ref])->row_array();

	// 	if (!$data['row'] || !$cancel_record) {
	// 		// If no cancel record exists, it might not be fully cancelled yet
	// 		$this->session->set_flashdata('error', 'Cancellation record not found.');
	// 		redirect('Reservation/dashboard');
	// 	}

	// 	// 3. Use the FIXED data from the database record
	// 	$data['deduction_percent'] = $cancel_record['deduction_percent'];
	// 	$data['deduction_amount']  = $cancel_record['deduction_amount'];
	// 	$data['refund_amount']     = $cancel_record['refund_amount'];
	// 	$data['cancelled_at']      = $cancel_record['cancelled_at'];

	// 	$this->load->view('includes/header');
	// 	$this->load->view('reservation/cancel_slip_print', $data);
	// 	$this->load->view('includes/footer');
	// }

	public function cancel_slip($booking_ref)
{
    if (!$this->session->userdata('user_id')) {
        $this->session->set_flashdata('error', 'Please login to view this receipt.');
        redirect('');
    }

    // 1. Get booking info JOINED with user info to get full_name
    $this->db->select('bm.*, u.full_name, u.email as user_email');
    $this->db->from('bookings_multi bm');
    $this->db->join('users u', 'u.user_id = bm.user_id', 'left');
    $this->db->where('bm.booking_ref', $booking_ref);
    $data['row'] = $this->db->get()->row_array();

    // 2. Get the saved cancellation record
    $cancel_record = $this->db->get_where('cancellation_records', ['booking_ref' => $booking_ref])->row_array();

    if (!$data['row'] || !$cancel_record) {
        $this->session->set_flashdata('error', 'Cancellation record not found.');
        redirect('Reservation/dashboard');
    }

    // 3. Pass data to view
    $data['deduction_percent'] = $cancel_record['deduction_percent'];
    $data['deduction_amount']  = $cancel_record['deduction_amount'];
    $data['refund_amount']     = $cancel_record['refund_amount'];
    $data['cancelled_at']      = $cancel_record['cancelled_at'];

    $this->load->view('includes/header');
    $this->load->view('reservation/cancel_slip_print', $data);
    $this->load->view('includes/footer');
}

	public function execute_refund($booking_ref)
	{
		// 1. Fetch Local Data
		$this->db->select('bm.*, p.payment_id as rzp_id, u.email, u.full_name'); // Ensure u.email is here
		$this->db->from('bookings_multi bm');
		$this->db->join('payments p', 'p.booking_reference = bm.booking_ref', 'left');
		$this->db->join('users u', 'u.user_id = bm.user_id', 'left'); // This JOIN is required
		$this->db->where('bm.booking_ref', $booking_ref);
		$booking = $this->db->get()->row_array();

		if (!$booking || $booking['status'] === 'cancelled') {
			$this->session->set_flashdata('warning', 'Booking already cancelled or not found.');
			redirect('Reservation/dashboard');
		}

		$key_id = "rzp_test_SBaA2lUs9xslhi";
		$key_secret = "TdKTttfnzwO45MWN9f6OxBGP";

		// 2. FETCH RAZORPAY STATE
		$ch_fetch = curl_init('https://api.razorpay.com/v1/payments/' . $booking['rzp_id']);
		curl_setopt($ch_fetch, CURLOPT_USERPWD, $key_id . ':' . $key_secret);
		curl_setopt($ch_fetch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch_fetch, CURLOPT_SSL_VERIFYPEER, false);
		$rzp_payment = json_decode(curl_exec($ch_fetch), true);
		curl_close($ch_fetch);

		// --- NEW: CAPTURE LOGIC ---
		// If status is 'authorized', we MUST capture before we can refund
		if (isset($rzp_payment['status']) && $rzp_payment['status'] === 'authorized') {
			$ch_cap = curl_init('https://api.razorpay.com/v1/payments/' . $booking['rzp_id'] . '/capture');
			curl_setopt($ch_cap, CURLOPT_USERPWD, $key_id . ':' . $key_secret);
			curl_setopt($ch_cap, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch_cap, CURLOPT_POST, true);
			curl_setopt($ch_cap, CURLOPT_POSTFIELDS, json_encode([
				'amount' => $rzp_payment['amount'], // Full amount in paise
				'currency' => 'INR'
			]));
			curl_setopt($ch_cap, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
			curl_setopt($ch_cap, CURLOPT_SSL_VERIFYPEER, false);
			curl_exec($ch_cap);
			curl_close($ch_cap);
		}
		// --------------------------

		// 3. POLICY & MATH
		$today = new DateTime(date('Y-m-d')); 
		$checkin = new DateTime(date('Y-m-d', strtotime($booking['arrival'])));
		$diff = $today->diff($checkin);
		$days_diff = ($diff->invert == 1) ? -1 : $diff->days;

		if ($days_diff >= 5) {
			$refund_percent = 0.70; 
			$actual_deduction_percent = 30;
		} elseif ($days_diff >= 2) {
			$refund_percent = 0.40; 
			$actual_deduction_percent = 60;
		} else {
			$refund_percent = 0; 
			$actual_deduction_percent = 100;
		}

		$total_paid_paise = (int)$rzp_payment['amount'];
		$available_to_refund = $total_paid_paise - (int)$rzp_payment['amount_refunded'];

		$target_refund_paise = (int)floor($total_paid_paise * $refund_percent);
		$final_refund_paise = min($target_refund_paise, $available_to_refund);

		if ($final_refund_paise > 0) {
			// 4. EXECUTE REFUND
			$ch_ref = curl_init('https://api.razorpay.com/v1/payments/' . $booking['rzp_id'] . '/refund');
			curl_setopt($ch_ref, CURLOPT_USERPWD, $key_id . ':' . $key_secret);
			curl_setopt($ch_ref, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch_ref, CURLOPT_POST, true);
			curl_setopt($ch_ref, CURLOPT_POSTFIELDS, json_encode([
				'amount' => $final_refund_paise,
				'speed'  => 'optimum'
			]));
			curl_setopt($ch_ref, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
			curl_setopt($ch_ref, CURLOPT_SSL_VERIFYPEER, false);
			
			$result = json_decode(curl_exec($ch_ref), true);
			$http_code = curl_getinfo($ch_ref, CURLINFO_HTTP_CODE);
			curl_close($ch_ref);

			if ($http_code == 200) {
				$this->finalize_cancellation($booking, ($final_refund_paise / 100), $actual_deduction_percent, $result['id']);
				$this->session->set_flashdata('success', 'Refund of ₹' . number_format($final_refund_paise/100, 2) . ' initiated.');
			} else {
				$this->session->set_flashdata('error', 'Razorpay: ' . ($result['error']['description'] ?? 'Refund Failed'));
			}
		} else {
			$this->finalize_cancellation($booking, 0, 100, 'NONE');
			$this->session->set_flashdata('warning', 'Booking cancelled. No refund applicable.');
		}

		redirect('Reservation/dashboard');
	}

	private function finalize_cancellation($booking, $refund_amt, $percent, $refund_id)
	{
		$ref = $booking['booking_ref'];
		$original_amt = $booking['total_amount'];
		$deduction_amt = $original_amt - $refund_amt;

		// 1. Update Booking Status
		$this->db->where('booking_ref', $ref)->update('bookings_multi', [
			'status' => 'cancelled'
		]);

		// 2. Update your 'payments' table (since it has a status column)
		$this->db->where('booking_reference', $ref)->update('payments', ['status' => 'refunded']);

		// 2. Release Rooms (Delete from booking_items)
		$this->db->where('booking_id', $booking['id'])->delete('booking_items');

		// 3. Log in cancellation_records
		$this->db->insert('cancellation_records', [
			'booking_ref'        => $ref,
			'user_id'            => $booking['user_id'],
			'original_amount'    => $original_amt,
			'deduction_percent'  => $percent, // Use $percent directly (e.g., 30 or 60)
			'deduction_amount'   => $deduction_amt,
			'refund_amount'      => $refund_amt,
			'razorpay_refund_id' => $refund_id,
			'cancelled_at'       => date('Y-m-d H:i:s')
		]);

		// 4. Send Email
		try {
			$this->send_cancellation_email($booking, $refund_amt, $deduction_amt, $refund_id);
		} catch (Exception $e) {
			log_message('error', 'Cancellation Email failed for ' . $ref);
		}
	}

	public function initiate_cancel($ref)
	{
		$data['booking_ref'] = $ref;
		$this->load->view('reservation/processing_refund', $data);
	}

	private function send_cancellation_email($booking, $refund_amt, $deduction_amt, $refund_id)
	{
		if (empty($booking['email'])) {
			return false;
		}

		$this->load->library('email_service');

		$to = $booking['email'];
		$name = $booking['full_name']; // Updated to match your table
		$subject = "Refund Initiated - Ref: " . $booking['booking_ref'];

		$message = "
		<div style='font-family: Arial, sans-serif; color: #333; max-width: 600px; border: 1px solid #eee; padding: 20px;'>
			<div style='text-align: center; border-bottom: 2px solid #ffbb33; padding-bottom: 10px;'>
				<h2 style='color: #ffbb33; margin: 0;'>HOTEL TARA</h2>
				<p style='font-size: 14px; color: #777;'>Booking Cancellation & Refund Notice</p>
			</div>

			<p>Dear <strong>" . $name . "</strong>,</p>
			<p>Your refund for booking <strong>" . $booking['booking_ref'] . "</strong> has been initiated successfully.</p>

			<div style='background: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0;'>
				<table width='100%' style='font-size: 14px;'>
					<tr><td><strong>Original Amount:</strong></td><td align='right'>₹ " . number_format($booking['total_amount'], 2) . "</td></tr>
					<tr><td><strong>Deduction:</strong></td><td align='right'>- ₹ " . number_format($deduction_amt, 2) . "</td></tr>
					<tr style='border-top: 1px solid #ddd;'>
						<td style='padding-top: 10px;'><strong>Refund Amount:</strong></td>
						<td align='right' style='padding-top: 10px; font-size: 18px; color: #28a745;'><strong>₹ " . number_format($refund_amt, 2) . "</strong></td>
					</tr>
				</table>
			</div>

			<p><strong>Refund ID:</strong> " . $refund_id . "<br>
			<small style='color: #666;'>The amount should reflect in your bank account within 5-7 business days.</small></p>

			<p>Best Regards,<br>Management, Hotel Tara</p>
		</div>";

		return $this->email_service->send_mail($to, $subject, $message);
	}


	public function cancellation_details($ref)
	{
		// Fetch cancellation data
		$this->db->select('cr.*, bm.arrival, bm.total_amount as original_price');
		$this->db->from('cancellation_records cr');
		$this->db->join('bookings_multi bm', 'bm.booking_ref = cr.booking_ref');
		$this->db->where('cr.booking_ref', $ref);
		$data['details'] = $this->db->get()->row_array();

		if (!$data['details']) {
			$this->session->set_flashdata('error', 'Details not found.');
			redirect('Reservation/dashboard');
		}

		$this->load->view('includes/header');
		$this->load->view('reservation/cancel_details_view', $data);
		$this->load->view('includes/footer');
	}

	// Use this for the Admin Card link - No arguments required!
	public function cancellation_history()
	{
		$role = $this->session->userdata('role');
		if ($role !== 'admin' && $role !== 'manager') {
			redirect(base_url());
		}

		// Joining with bookings_multi to get stay dates
		$this->db->select('cr.*, bm.arrival, bm.departure, u.full_name, u.email, u.phone');
		$this->db->from('cancellation_records cr');
		$this->db->join('bookings_multi bm', 'bm.booking_ref = cr.booking_ref', 'left');
		$this->db->join('users u', 'u.user_id = cr.user_id', 'left');
		$this->db->order_by('cr.cancelled_at', 'DESC');
		$data['refunds'] = $this->db->get()->result_array();

		$this->load->view('includes/header');
		$this->load->view('reservation/cancel_details_view', $data);
		$this->load->view('includes/footer');
	}
}
