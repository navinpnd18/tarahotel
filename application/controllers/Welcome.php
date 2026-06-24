<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public function index()
	{
		$this->load->view('includes/header');
		$this->load->view('home');
		$this->load->view('includes/footer');
	}

	public function about() {
		$data['active_page'] = 'about';
		$this->load->view('includes/header');
        $this->load->view('about'); 
		$this->load->view('includes/footer');
    }
	public function accomodation() {
		$data['active_page'] = 'accomodation';
		$this->load->view('includes/header');
        $this->load->view('accomodation'); 
		$this->load->view('includes/footer');
    }
	public function gallery() {
		$data['active_page'] = 'gallery';
		$this->load->view('includes/header');
        $this->load->view('gallery'); 
		$this->load->view('includes/footer');
    }
	public function blog() {
		$data['active_page'] = 'blog';
		$this->load->view('includes/header');
        $this->load->view('blog'); 
		$this->load->view('includes/footer');
    }
	public function blog_details() {
		$data['active_page'] = 'blog';
		$this->load->view('includes/header');
        $this->load->view('blog_details'); 
		$this->load->view('includes/footer');
    }
	public function elements() {
		$data['active_page'] = 'elements';
		$this->load->view('includes/header');
        $this->load->view('elements'); 
		$this->load->view('includes/footer');
    }
	public function contact() {
		$data['active_page'] = 'contact';
		$this->load->view('includes/header');
        $this->load->view('contact'); 
		$this->load->view('includes/footer');
    }
}
