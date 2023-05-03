<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Restriction_setup_model extends CI_Model {
	
	public function __construct(){
		parent :: __construct();
	}

	public function get_all_restriction_active(){
		$sql = "SELECT
					*,
					(SELECT CONCAT(firstname,' ',lastname) AS name FROM setup_users WHERE setup_users.id = user_id AND setup_users.status = 'ACTIVE') AS 'fullname',
					(SELECT username FROM setup_users WHERE setup_users.id = user_id AND setup_users.status = 'ACTIVE') AS 'username'
				FROM setup_restriction";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_all_data(){
		$sql = "SELECT
					*,
					(SELECT CONCAT(firstname,' ',lastname) AS name FROM setup_users WHERE setup_users.id = user_id AND setup_users.status = 'ACTIVE') AS 'fullname',
					(SELECT username FROM setup_users WHERE setup_users.id = user_id AND setup_users.status = 'ACTIVE') AS 'username'
				FROM setup_restriction";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function save_restriction($arg){
		$insert = array(
				'user_id' => $arg['user_id'],
				'module' => $arg['module']
			);
		$this->db->insert('setup_restriction',$insert);

		$id = $this->db->insert_id();

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $arg['module'],
				'3' => date('Y-m-d'),
				'4' => 'RESTRICTION SETUP',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function delete_restriction($arg){
		$this->db->where('id',$arg['id']);
		$this->db->delete('setup_restriction');

		//event logs
		$arg = array(
				'1' => $id,
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'RESTRICTION SETUP',
				'5' => 'DELETE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);
		
	    return true;
		
	}
	
}