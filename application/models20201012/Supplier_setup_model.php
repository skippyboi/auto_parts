<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier_setup_model extends CI_Model {
	
	public function __construct(){
		parent :: __construct();
	}

	public function get_supplier(){
		$this->db->select('*');
		$this->db->from('setup_suppliers');
		$this->db->where('status','ACTIVE');
		$result =  $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $result->num_rows();
		}
	}

	public function supplier_save($arg){
		$insert = array(
					'supplier_name' => $arg['supplier_name'],
					'address' => $arg['address'],
					'contact_no' => $arg['contact_no'],
					'contact_email' => $arg['contact_email']
			);
		$this->db->insert('setup_suppliers',$insert);

		$id = $this->db->insert_id();

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $arg['supplier_name'],
				'3' => date('Y-m-d'),
				'4' => 'SUPPLIER SETUP',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function supplier_delete($arg){
		$update = array(
					'status' => 'INACTIVE'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_suppliers',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'SUPPLIER SETUP',
				'5' => 'DELETE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function get_suppliers($id){
		$this->db->select('*');
		$this->db->from('setup_suppliers');
		$this->db->where('id',$id);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function supplier_update($arg){
		$update = array(
					'supplier_name' => $arg['supplier_name'],
					'address' => $arg['address'],
					'contact_no' => $arg['contact_no'],
					'contact_email' => $arg['contact_email']
			);
		$this->db->where('id',$arg['supplier_id']);
		$this->db->update('setup_suppliers',$update);

		//event logs
		$arg = array(
				'1' => $arg['supplier_id'],
				'2' => $arg['supplier_name'],
				'3' => date('Y-m-d'),
				'4' => 'SUPPLIER SETUP',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}
}