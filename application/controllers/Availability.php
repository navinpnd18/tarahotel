<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Availability extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('Availability_model');
		$this->load->helper('url');
		$this->load->helper('form');
	}


	public function check()
	{
		// 1. Capture POST data
		$arrival    = $this->input->post('arrival_date', TRUE);
		$departure  = $this->input->post('departure_date', TRUE);
		$rooms      = $this->input->post('rooms', TRUE);
		$adults     = $this->input->post('adults', TRUE);
		$children   = $this->input->post('children', TRUE);

		// 2. Validation
		if (empty($arrival) || empty($departure)) {
			redirect(base_url());
			return;
		}

		// 3. STORE DATA IN SESSION (This is the secret sauce)
		$search_data = array(
			'arrival'   => $arrival,
			'departure' => $departure,
			'rooms'     => $rooms,
			'adults'    => $adults,
			'children'  => $children
		);
		$this->session->set_userdata('hotel_search', $search_data);

		// 4. REDIRECT (This clears the POST state so refresh works)
		redirect('availability/show_results');
	}

	public function show_results()
	{
		$search = $this->session->userdata('hotel_search');

		if (!$search) {
			redirect(base_url());
			return;
		}

		// Fetch rooms that are actually free
		$available_rooms = $this->Availability_model->check_availability(
			$search['arrival'],
			$search['departure'],
			$search['rooms']
		);
		$data = array(
			'arrival'         => $search['arrival'],
			'departure'       => $search['departure'],
			'adults'          => $search['adults'],
			'children'        => $search['children'],
			'rooms_requested' => $search['rooms'],
			'available_rooms' => $available_rooms,
			// Check if the number of free rooms meets the user's request
			'is_available'    => (count($available_rooms) >= (int)$search['rooms'])
		);

		$this->load->view('includes/header', $data);
		$this->load->view('availability', $data);
		$this->load->view('includes/footer');
	}

	public function select_room()
	{
		$room_id = $this->input->post('room_id');
	}
}
