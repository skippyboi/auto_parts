<?php
ini_set('max_execution_time', 0);
ini_set("memory_limit", "1G"); 
defined('BASEPATH') OR exit('No direct script access allowed.');

class Site_model extends CI_Model {
	
	public function insert($table, $data) { 
		$this->db->insert($table, $data);
		return $this->db->insert_id();
	}
	
	public function insert_batch($table, $data) { 
		$this->db->insert_batch($table, $data);
	}
	
	public function update($table, $data, $where) { 
		$this->db->update($table, $data, $where);
		
		return $this->db->affected_rows();
	}
	
	public function delete($table, $where) { 
		$this->db->delete($table, $where);
		
		return $this->db->affected_rows();
	}
	
	public function get_row($table, $where) { 
		$this->db->where($where);
		return $this->db->get($table)->row(0);
	}
	
	public function get_result( $table, $where = array() ) { 
		if ( !empty($where) ) $this->db->where($where); 
		return $this->db->get($table)->result();
	}

	public function get_result_custom($table,$where){
		$sql = "SELECT * FROM {$table} WHERE {$where}";
		$result = $this->db->query($sql);
		return $result->result();
	}

	public function get_header(){
		$this->db->select("*");
		$this->db->from('setup_print');
		$this->db->order_by('id','ASC');
		$this->db->limit(1);
		$result = $this->db->get();

		$header = array();

		foreach($result->result_array() as $row){
			$header['logo']     = "";
			$header['title']    = $row['full_name'];
			$header['address']  = $row['address'];
			$header['contact']  = "";
		}

		return $header;
	}

	public function get_header_branch_to($branch_id){
		$header['logo']     = "";
		$header['title']    = "PYEZA PARTS DEPOT";
		$header['address']  = "LOPEZ JAENA ST. SUBANGDAKU MANDAUE CITY";
		$header['contact']  = "";

		return $header;
	}

	public function create_event_logs($arg){
		$insert = array(
					'trans_id' => $arg['1'],
					'trans_no' => $arg['2'],
					'trans_date' => $arg['3'],
					'module' => $arg['4'],
					'action' => $arg['5'],
					'full_name' => $arg['6'],
					'user_id' => $arg['7']
			);
		$this->db->insert('event_logs',$insert);
	}

	public function update_bundled(){
		$date = date('Y-m-d');

		$sql = "UPDATE setup_items SET status = 'INACTIVE' WHERE item_expiry = '{$date}' AND status = 'ACTIVE' AND bundled = 'YES'";
		$this->db->query($sql);

		return true;
	}

	public function get_by($table,$where){
		$sql = "SELECT * FROM {$table} {$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function str_pad2($num){
		 return str_pad($num, 4, '0', STR_PAD_LEFT);
	}

	public function remove_dash($arg){
		$category_id = $arg['category_id'];

		$sql = "TRUNCATE TABLE imported_temp";
		$this->db->query($sql);

		$sql = "SELECT * FROM setup_items WHERE status = 'ACTIVE' AND item_description LIKE '%-%' AND category_id = '{$category_id}'";
		$result = $this->db->query($sql);

		$insert = array();
		foreach($result->result_array() as $row){
			$str = preg_replace("/-/",'',$row['item_description'],3);

			$str = str_replace("'",'-',$str);

			$str2 = str_replace('-','',$row['item_code']);
		
			/*echo '<pre>';
			echo $row['item_description'].' => <strong>'.$str.'</strong>';
			echo '</pre>';*/
			
			/*$id = $row['id'];
			$sq = "UPDATE setup_items SET item_code='{$str2}', item_description = '{$str}' WHERE status = 'ACTIVE' AND item_description LIKE '%-%' AND category_id = '{$category_id}' AND id = '{$id}'"; 
			$this->db->query($sq);*/

			$insert[] = array(
				'id' => $row['id'],
				'item_code' => $str2,
				'item_description' => $str
			);
		}
		$this->db->insert_batch('imported_temp',$insert);

		$sql = "UPDATE setup_items 
				SET item_code = (SELECT item_code FROM imported_temp WHERE imported_temp.id = setup_items.id),
				item_description = (SELECT item_description FROM imported_temp WHERE imported_temp.id = setup_items.id)
				WHERE setup_items.id = (SELECT id FROM imported_temp WHERE imported_temp.id = setup_items.id)";
		$this->db->query($sql);


		return true;
	}
	
}