<?php
ini_set('memory_limit', '1G');
ini_set('max_allowed_packet','9999999999');
ini_set('max_execution_time','9999999999');  
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchases_model extends CI_Model {

	public function get_last_po_no(){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT po_number 'maxpo'
				FROM purchases
				WHERE branch_id_from = '{$branch_id}'
				AND po_number <> ''
				ORDER BY id DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}
	
	public function get_purchase_data( $purchase_id ) { 
		$this->db->where('purchases.id', $purchase_id);
		
		$this->db->select('
							purchases.*, 
							suppliers.supplier_name, suppliers.address AS supplier_address, 
							branches_to.branch_name AS branch_name_to
						');
		
		$this->db->from('purchases');
		$this->db->join('setup_suppliers AS suppliers', 'suppliers.id = purchases.supplier_id', 'LEFT');
		$this->db->join('setup_branches AS branches_to', 'branches_to.id = purchases.branch_id_to', 'LEFT');
		
		return $this->db->get()->row();
	}
	
	public function get_purchase_overall_total($where = array()) { 
		if ( isset($where['status']) && ( trim($where['status']) != '' ) ) { 
			$this->db->where('purchases.status', $where['status']);
		}
		if ( isset($where['receiving_status']) && ( trim($where['receiving_status']) != '' ) ) { 
			$this->db->where('purchases.receiving_status', $where['receiving_status']);
		}
		
		$this->db->select('SUM(purchases.total_amount) AS total_amount');
		$this->db->from('purchases');
		$row = $this->db->get()->row(0);
		
		return $row->total_amount;
	}
	
	public function get_purchases($where = array()) {
		if ( isset($where['status']) && ( trim($where['status']) != '' ) ) { 
			$this->db->where('purchases.status', $where['status']);
		}
		if ( isset($where['supplier_id']) && ( trim($where['supplier_id']) != '' ) ) { 
			$this->db->where('purchases.supplier_id', $where['supplier_id']);
		}
		if ( isset($where['date_from']) && ( trim($where['date_from']) != '' ) ) { 
			$this->db->where('purchases.trans_date >=', $where['date_from']);
		}
		if ( isset($where['date_to']) && ( trim($where['date_to']) != '' ) ) { 
			$this->db->where('purchases.trans_date <=', $where['date_to']);
		}
		
		$this->db->select('
							purchases.*, 
							suppliers.supplier_name, 
							branches_from.branch_name AS branch_name_from, 
							branches_to.branch_name AS branch_name_to, 
							users.username AS prepared_by_username
						');
		$this->db->from('purchases');
		$this->db->join('setup_suppliers AS suppliers', 'suppliers.id = purchases.supplier_id', 'LEFT');
		$this->db->join('setup_branches AS branches_from', 'branches_from.id = purchases.branch_id_from', 'LEFT');
		$this->db->join('setup_branches AS branches_to', 'branches_to.id = purchases.branch_id_to', 'LEFT');
		$this->db->join('setup_users AS users', 'users.id = purchases.prepared_by', 'LEFT');
		return $this->db->get()->result();
	}
	
	public function get_item_enter($where){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT
					*
				FROM setup_items
				WHERE status = 'ACTIVE'
		        {$where}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_item_enter_pos($where){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT
					*
				FROM setup_items
				WHERE status = 'ACTIVE'
		        {$where}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function check_status($where){
		$sql = "SELECT
					*
				FROM setup_items
				{$where}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function get_po_details($po_id) { 
		$this->db->where('po_details.purchase_id', $po_id);
		$this->db->select('po_details.*, items.item_name, items.item_code,items.unit_measure,items.item_description');
		$this->db->from('purchase_details AS po_details');
		$this->db->join('setup_items AS items', 'items.id = po_details.item_id', 'LEFT');
		return $this->db->get()->result();
	}
	
	public function get_po_detail_data($pdetail_id) { 
		$this->db->where('po_details.id', $pdetail_id);
		$this->db->select('po_details.*, items.item_code, items.item_name');
		$this->db->from('purchase_details AS po_details');
		$this->db->join('setup_items AS items', 'items.id = po_details.item_id', 'LEFT');
		return $this->db->get()->row(0);
	}
	
	public function get_items() { 
		$this->db->where('items.status', 'ACTIVE');
		$this->db->select('items.*, (SELECT po_price FROM setup_items_price WHERE item_id = items.id ORDER BY id DESC LIMIT 1) AS po_price');
		$this->db->from('setup_items AS items');
		return $this->db->get()->result();
	}
	
	public function get_item_data($item_id) { 
		$this->db->where('items.id', $item_id);
		$this->db->where('items.status', 'ACTIVE');
		$this->db->select('*');
		$this->db->from('setup_items AS items');
		return $this->db->get()->row(0);
	}

	public function get_item_history($item_id){
		$sql = "SELECT
					(SELECT trans_date FROM purchases WHERE purchase_details.purchase_id = purchases.id) 'trans_date',
					(SELECT po_number FROM purchases WHERE purchase_details.purchase_id = purchases.id) 'po_no',
					(SELECT supplier_name FROM purchases LEFT JOIN setup_suppliers ON (purchases.supplier_id = setup_suppliers.id) WHERE purchase_details.purchase_id = purchases.id) 'supplier',
					(SELECT item_name FROM setup_items WHERE purchase_details.item_id = setup_items.id) 'item_name',
					po_price
				FROM purchase_details
				WHERE item_id = '{$item_id}'
				ORDER BY (SELECT trans_date FROM purchases WHERE purchase_details.purchase_id = purchases.id) DESC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $result->num_rows();
		}
	}

	public function get_all_purchases(){
		/*$sql = "SELECT setup_suppliers.`supplier_name`, setup_items.`item_name`, purchase_summary.`po_no`, purchase_summary.`rr_no`,
					purchase_summary.po_status, purchase_summary.rr_status,purchase_summary.rr_date , purchase_summary.po_total_amount, purchase_summary.`rr_total_amount`,
					setup_branches.`branch_name` 
					FROM purchase_summary, purchase_details, setup_items, setup_suppliers, setup_branches
					WHERE purchase_summary.po_id = purchase_details.id 
					AND purchase_details.`item_id` = setup_items.`id` 
					AND purchase_summary.`branch_id_from` = setup_branches.id
					AND purchase_summary.`branch_id_to` = setup_branches.id";
*/
		$sql = "SELECT
					(SELECT supplier_name FROM setup_suppliers WHERE id = purchases.supplier_id) AS 'supplier_name',
					setup_items.item_name,
					purchases.po_number AS 'po_no',
					purchases.trans_date AS 'rr_date',
					purchase_details.qty,
					purchase_details.po_price AS 'po_price',
					purchase_details.total_price AS 'po_total_amount'
				FROM purchase_details
				INNER JOIN purchases
				ON (purchase_details.purchase_id = purchases.id)
				INNER JOIN setup_items
				ON (setup_items.id = purchase_details.item_id)
				WHERE purchases.status = 'APPROVED'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0)
		{
			return $result->result_array();
		}
		else{
			return $result->num_rows();
		}
	}

	public function purchase_update($arg){
		$update = array(
			'supplier_id' => $arg['supplier'],
			'delivery_date' => $arg['date_delivery'],
			'remarks' => $arg['remarks'],
			'requested_by' => $arg['requested_by'],
			'trans_type' => $arg['trans_type']
		);
		$this->db->where('id',$arg['po_id']);
		$this->db->update('purchases',$update);

		$this->db->where('purchase_id',$arg['po_id']);
		$this->db->delete('purchase_details');

		$insert = array();

		$data = $arg['data'];

		foreach($data as $key=>$row){
			$misc = "";

			if($row['misc'] == 'YES'){
				$misc = $row['item_name'];
			}

			$insert[$key] = array(
				'purchase_id' => $arg['po_id'],
				'item_id' => $row['item_id'],
				'qty' => $row['qty'],
				'po_price' => str_replace(',','',$row['price']),
				'total_price' => str_replace(',','',$row['amount']),
				'remarks' => $misc
			);
		}
		$this->db->insert_batch('purchase_details',$insert);

		$po_id = $arg['po_id'];

		$sql = "SELECT SUM(total_price) 'total' FROM purchase_details WHERE purchase_id = '{$po_id}'";
		$result = $this->db->query($sql);

		$total = "0.00";
		foreach($result->result_array() as $row){
			$total = $row['total'];
		}

		$update = array(
			'total_amount' => str_replace(',','',$total)
		);
		$this->db->where('id',$po_id);
		$this->db->update('purchases',$update);

		$update = array(
			'po_total_amount' => str_replace(',','',$total)
		);
		$this->db->where('po_id',$po_id);
		$this->db->update('purchase_summary',$update);

		return true;
	}
	
}