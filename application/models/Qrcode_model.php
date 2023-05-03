<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Qrcode_model extends CI_Model {
	
	public function __construct(){
		parent :: __construct();
	}

	public function qrcode_save($arg){
		$insert = array(
			'title' => $arg['title'],
			'remarks' => $arg['remarks'],
			'location_id' => $arg['location']
		);
		$this->db->insert('qrcode_main',$insert);

		$id = $this->db->insert_id();

		$data = $arg['data'];
		$insert = array();

		foreach($data as $key=>$row){
			$insert[$key] = array(
				'qrcode_id' => $id,
				'item_id' => $row['item_id'],
				'location_id' => $arg['location'],
				'date_generated' => $row['date_generated'],
				'qty' => $row['qty'],
				'item_name' => $row['desc']
			);
		}
		$this->db->insert_batch('qrcode_details',$insert);

		return true;
	}

	public function get_qrcode_list(){
		$this->db->select("*,(SELECT branch_name FROM setup_branches WHERE id = location_id) 'location_name'");
		$this->db->from('qrcode_main');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_main_id($id){
		$this->db->select("*,(SELECT branch_name FROM setup_branches WHERE id = location_id) 'location_name'");
		$this->db->from('qrcode_main');
		$this->db->where('status','ACTIVE');
		$this->db->where('id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_detail_id($id){
		$this->db->select("*,(SELECT item_code FROM setup_items WHERE id = item_id) 'item_code',(SELECT unit_measure FROM setup_items WHERE id = item_id) 'unit_measure'");
		$this->db->from('qrcode_details');
		$this->db->where('qrcode_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function cancel($arg){
		$update = array(
			'status' => 'INACTIVE'
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('qrcode_main',$update);

		return true;
	}
}