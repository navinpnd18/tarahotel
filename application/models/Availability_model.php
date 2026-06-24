<?php
class Availability_model extends CI_Model
{



	public function check_availability($arrival, $departure)
	{
		$this->db->select('rooms.*, room_types.type_name, room_types.base_price');
		$this->db->from('rooms');
		$this->db->join('room_types', 'rooms.type_id = room_types.type_id');

		// Simplified subquery using your exact column names
		$subquery = "rooms.room_id NOT IN (
        SELECT room_id FROM booking_items 
        JOIN bookings_multi ON bookings_multi.id = booking_items.booking_id
        WHERE bookings_multi.status != 'cancelled' 
        AND bookings_multi.arrival < " . $this->db->escape($departure) . " 
        AND bookings_multi.departure > " . $this->db->escape($arrival) . "
    )";

		$this->db->where($subquery, NULL, FALSE);

		// Comment this out if you aren't sure about the 'active' status
		// $this->db->where('rooms.status', 'active'); 

		return $this->db->get()->result_array();
	}

	public function get_available_rooms_with_details($arrival, $departure)
	{
		$sql = "SELECT r.*, rt.type_name, rt.base_price, rt.max_occupancy 
            FROM rooms r
            JOIN room_types rt ON r.type_id = rt.type_id
            WHERE r.room_id NOT IN (
                SELECT room_id FROM bookings 
                WHERE (arrival_date < ? AND departure_date > ?)
                AND booking_status != 'Cancelled'
            )
            AND r.status = 'available'";

		$query = $this->db->query($sql, array($departure, $arrival));
		return $query->result_array();
	}

	public function get_multiple_rooms($ids)
	{
		$this->db->select('r.*, rt.type_name, rt.base_price');
		$this->db->from('rooms r');
		$this->db->join('room_types rt', 'r.type_id = rt.type_id');
		$this->db->where_in('r.room_id', $ids); // Use WHERE IN for multiple IDs
		return $this->db->get()->result_array();
	}

	public function get_multiple_rooms_details($ids)
	{
		// Ensure $ids is an array
		if (!is_array($ids)) {
			return [];
		}

		$this->db->select('r.room_id, r.room_number, rt.type_name, rt.base_price');
		$this->db->from('rooms r');
		$this->db->join('room_types rt', 'r.type_id = rt.type_id');
		$this->db->where_in('r.room_id', $ids); // Selects all rooms in the checkbox array

		$query = $this->db->get();
		return $query->result_array();
	}


	// public function save_bulk_booking($room_ids, $arrival, $departure, $ref, $uid, $adults, $children, $total) {
	//     $this->db->trans_start();

	//     // Insert Main Booking
	//     $data = [
	//         'booking_ref'  => $ref,
	//         'user_id'      => $uid,
	//         'arrival'      => $arrival,
	//         'departure'    => $departure,
	//         'adults'       => $adults,
	//         'children'     => $children,
	//         'total_amount' => $total
	//     ];
	//     $this->db->insert('bookings_multi', $data);
	//     $insert_id = $this->db->insert_id();

	//     // Insert Each Room
	//     foreach ($room_ids as $id) {
	//         $this->db->insert('booking_items', [
	//             'booking_id' => $insert_id,
	//             'room_id'    => $id
	//         ]);
	//     }

	//     $this->db->trans_complete();
	//     return $this->db->trans_status();
	// }

	public function save_bulk_booking($room_ids, $arrival, $departure, $ref, $user_id, $adults, $children, $amount, $status = 'confirmed')
	{
		$this->db->trans_start();

		// Insert into bookings_multi
		$data = [
			'booking_ref'  => $ref,
			'user_id'      => $user_id,
			'arrival'      => $arrival,
			'departure'    => $departure,
			'adults'       => $adults,
			'children'     => $children,
			'total_amount' => $amount,
			'status'       => $status
		];
		$this->db->insert('bookings_multi', $data);
		$booking_id = $this->db->insert_id();

		// Insert each room into booking_items
		foreach ($room_ids as $room_id) {
			$this->db->insert('booking_items', [
				'booking_id' => $booking_id,
				'room_id'    => $room_id
			]);
		}

		$this->db->trans_complete();
		return ($this->db->trans_status() === FALSE) ? false : $booking_id;
	}

	public function get_booking_by_ref($ref)
	{
		$this->db->select('bookings_multi.*, users.username, users.email'); // Adjust based on your user table
		$this->db->from('bookings_multi');
		$this->db->join('users', 'users.id = bookings_multi.user_id');
		$this->db->where('booking_ref', $ref);
		$query = $this->db->get();

		$booking = $query->row_array();

		if ($booking) {
			// Get associated rooms
			$this->db->select('rooms.*, room_types.type_name'); // Adjust based on your rooms table
			$this->db->from('booking_rooms');
			$this->db->join('rooms', 'rooms.id = booking_rooms.room_id');
			$this->db->join('room_types', 'room_types.id = rooms.type_id');
			$this->db->where('booking_id', $booking['id']);
			$booking['rooms'] = $this->db->get()->result_array();
		}

		return $booking;
	}

	public function get_booking_full_details($ref)
	{
		$this->db->select('
        bookings_multi.*, 
		users.full_name,
        booking_items.room_id, 
        rooms.room_number, 
        room_types.type_name, 
        room_types.base_price
    ');
		$this->db->from('bookings_multi');
		$this->db->join('users', 'users.user_id = bookings_multi.user_id');
		$this->db->join('booking_items', 'bookings_multi.id = booking_items.booking_id');
		$this->db->join('rooms', 'booking_items.room_id = rooms.room_id');
		$this->db->join('room_types', 'rooms.type_id = room_types.type_id');
		$this->db->where('bookings_multi.booking_ref', $ref);

		$query = $this->db->get();
		return $query->result_array();
	}
}
