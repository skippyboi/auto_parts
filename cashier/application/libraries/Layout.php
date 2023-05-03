<?php defined('BASEPATH') OR exit('No direct script access allowed.');

class Layout {
	var $CI;
	var $templates_folder = 'templates';
	var $layout = 'default';
	var $site_name = 'Inventory System';
	var $pagename;
	
	var $site_js = array();

	public function __construct() {
		$this->CI =& get_instance();
	}
	
	public function set_layout($layout) { 
		$this->layout = $layout;
	}
	
	public function set_layout_folder($layouts_folder) { 
		$this->layouts_folder = $layouts_folder;
	}
	
	public function render($page, $data = null) { 
		/* if ( ! file_exists('application/views/'.$page.'.php') ) {
			show_404();
		} */
		
		$this->CI->load->view($this->templates_folder . '/header_view', $data);
		$this->CI->load->view($this->templates_folder . '/sidebar-navigation', $data);
		$this->CI->load->view($this->templates_folder . '/top-navigation', $data);
		$this->CI->load->view($page, $data);
		$this->CI->load->view($this->templates_folder . '/footer_view', $data);
	}
	
	public function render_login($page, $data = null) { 
		$this->CI->load->view($this->templates_folder . '/header_login_view', $data);
		$this->CI->load->view($page, $data);
		$this->CI->load->view($this->templates_folder . '/footer_login_view', $data);
	}
	
}
