<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_setup_model extends CI_Model {
	
	public function __construct(){
		parent :: __construct();
	}

	public function get_customer(){
		$this->db->select('*');
		$this->db->from('setup_customer');
		$this->db->where('status','ACTIVE');
		$result =  $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $result->num_rows();
		}
	}

	public function customer_save($arg){
		$insert = array(
					'customer_name' => $arg['customer_name'],
					'address' => $arg['address'],
					'contact_no' => $arg['contact_no'],
					'contact_email' => $arg['contact_email'],
					'contact_person' => $arg['contact_person'],
					'vat' => $arg['vat'],
					'branch_agent' => $arg['branch_agent'],
					'tin_number' => $arg['tin_no'],
					'remarks' => $arg['remarks']
			);
		$this->db->insert('setup_customer',$insert);

		$id = $this->db->insert_id();

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $arg['customer_name'],
				'3' => date('Y-m-d'),
				'4' => 'CUSTOMER SETUP',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function get_customer_address($id){
		$this->db->select('*');
		$this->db->from('setup_customer');
		$this->db->where('id',$id);
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function customer_delete($arg){
		$update = array(
					'status' => 'INACTIVE'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_customer',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'CUSTOMER SETUP',
				'5' => 'DELETE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function get_customer_id($id){
		$this->db->select('*');
		$this->db->from('setup_customer');
		$this->db->where('id',$id);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function customer_update($arg){
		$update = array(
					'customer_name' => $arg['customer_name'],
					'address' => $arg['address'],
					'contact_no' => $arg['contact_no'],
					'contact_email' => $arg['contact_email'],
					'contact_person' => $arg['contact_person'],
					'vat' => $arg['vat'],
					'branch_agent' => $arg['branch_agent'],
					'tin_number' => $arg['tin_no'],
					'remarks' => $arg['remarks']
			);
		$this->db->where('id',$arg['customer_id']);
		$this->db->update('setup_customer',$update);

		//event logs
		$arg = array(
				'1' => $arg['customer_id'],
				'2' => $arg['customer_name'],
				'3' => date('Y-m-d'),
				'4' => 'CUSTOMER SETUP',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}
}