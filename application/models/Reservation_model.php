<?php
class Reservation_model extends CI_Model
{

	public function get_master_mis_data()
	{
		$this->db->select('
            bookings_multi.*, 
            users.full_name as guest_name, 
            users.email as guest_email,
            users.phone as guest_phone,
            COUNT(booking_items.id) as total_rooms,
            GROUP_CONCAT(booking_items.room_type SEPARATOR ", ") as room_types
        ');
		$this->db->from('bookings_multi');

		// Join with Users to get Guest details
		$this->db->join('users', 'users.user_id = bookings_multi.user_id', 'left');

		// Join with Booking Items to get Room details
		$this->db->join('booking_items', 'bookings_multi.id = booking_items.booking_id', 'left');

		// Group by the main booking ID to avoid duplicate rows
		$this->db->group_by('bookings_multi.id');

		// Order by the most recent date
		$this->db->order_by('bookings_multi.created_at', 'DESC');

		return $this->db->get()->result_array();
	}


	public function get_admin_dashboard_special()
	{
		// 1. Calculate Stats
		$stats = [
			'today' => $this->db->where('DATE(created_at)', date('Y-m-d'))->count_all_results('bookings_multi'),
			'week'  => $this->db->where('created_at >=', date('Y-m-d', strtotime('-7 days')))->count_all_results('bookings_multi'),
			'month' => $this->db->where('MONTH(created_at)', date('m'))->where('YEAR(created_at)', date('Y'))->count_all_results('bookings_multi'),
			'revenue' => $this->db->select_sum('total_amount')->get('bookings_multi')->row()->total_amount ?? 0
		];

		// 2. Fetch All Bookings with Guest names and Room counts
		$this->db->select('bookings_multi.*, users.full_name as guest_name,users.phone as guest_phone,users.role as user_role, COUNT(booking_items.id) as total_rooms');
		$this->db->from('bookings_multi');
		$this->db->join('users', 'users.user_id = bookings_multi.user_id', 'left');
		$this->db->join('booking_items', 'bookings_multi.id = booking_items.booking_id', 'left');
		$this->db->group_by('bookings_multi.id');
		$this->db->order_by('bookings_multi.created_at', 'DESC');

		return [
			'stats' => $stats,
			'bookings' => $this->db->get()->result_array()
		];
	}

	public function update_status($ref, $status)
	{
		$this->db->set('status', $status);
		$this->db->where('booking_ref', $ref);
		return $this->db->update('bookings_multi'); // Replace 'bookings' with your table name
	}

	public function get_booking_by_ref($booking_ref)
	{
		$this->db->where('booking_ref', $booking_ref);
		// Replace 'bookings' with your actual table name if it's different
		$query = $this->db->get('bookings_multi');

		if ($query->num_rows() > 0) {
			return $query->row_array(); // Returns the single booking as an array
		}
		return false;
	}

	public function log_cancellation($data)
	{
		return $this->db->insert('cancellation_records', $data);
	}

	public function release_rooms($booking_id)
	{
		$this->db->where('booking_id', $booking_id);
		// IMPORTANT: Replace 'booking_rooms' with your actual table name from the screenshot
		return $this->db->delete('booking_items');
	}

	public function get_user_bookings($user_id)
	{
		// We use 'bm' and 'cr' as aliases to make the query cleaner
		$this->db->select('bm.*, cr.cancelled_at');
		$this->db->from('bookings_multi AS bm');

		// LEFT JOIN ensures we see the booking even if it hasn't been logged in cancellation_records yet
		$this->db->join('cancellation_records AS cr', 'cr.booking_ref = bm.booking_ref', 'left');

		$this->db->where('bm.user_id', $user_id);
		$this->db->order_by('bm.id', 'DESC');

		$query = $this->db->get();
		return $query->result_array();
	}
}
