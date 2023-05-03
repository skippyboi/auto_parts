<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Branch_setup_model extends CI_Model {
	
	public function __construct(){
		parent :: __construct();
	}

	public function get_all_branch_active(){
		$this->db->select('*');
		$this->db->from('setup_branches');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_all_data(){
		$this->db->select("*,(SELECT supplier_name FROM setup_suppliers WHERE id = supplier_id) 'supplier_name',(SELECT branch_name FROM setup_branches br WHERE br.id = setup_branches.mode) 'b_mode'");
		$this->db->from('setup_branches');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function save_project($arg){
		$insert = array(
				'branch_code' => $arg['branch_code'],
				'branch_name' => $arg['branch_name'],				
				'address' => $arg['location'],
				'city' => $arg['city'],
				'supplier_id' => $arg['supplier_id'],
				'type' => $arg['type'],
				'mode' => $arg['mode']
			);
		$this->db->insert('setup_branches',$insert);

		$id = $this->db->insert_id();

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $arg['branch_name'],
				'3' => date('Y-m-d'),
				'4' => 'BRANCH SETUP',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function update_project($arg){
		$update = array(
				'branch_code' => $arg['project_code'],
				'branch_name' => $arg['project_name'],				
				'address' => $arg['location'],
				'city' => $arg['city'],
				'supplier_id' => $arg['supplier_id'],
				'type' => $arg['type'],
				'mode' => $arg['mode']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_branches',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => $arg['project_name'],
				'3' => date('Y-m-d'),
				'4' => 'BRANCH SETUP',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);
		
		return true;
		
	}

	public function delete_project($arg){
		$update = array(
					'status' => 'INACTIVE'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_branches',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'BRANCH SETUP',
				'5' => 'DELETE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);
		
	    return true;
		
	}
	
}