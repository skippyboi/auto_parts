<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Reports_model extends CI_Model {
	
	public function items_reorder_level($branch_id) { 
		$this->db->where('inventory.branch_id', $branch_id);
		$this->db->select('
							inventory.*,
							items.item_description, 
							items.reorder_level, 
							items.unit_measure,
							(SELECT po_price FROM setup_items_price WHERE item_id = inventory.item_id ORDER BY id DESC LIMIT 1) AS po_price, 
							(SELECT selling_price FROM setup_items_price WHERE item_id = inventory.item_id ORDER BY id DESC LIMIT 1) AS selling_price, 
							(SELECT cash_si_price FROM setup_items_price WHERE item_id = inventory.item_id ORDER BY id DESC LIMIT 1) AS retail_price,
							(SELECT cash_dr_price FROM setup_items_price WHERE item_id = inventory.item_id ORDER BY id DESC LIMIT 1) AS cash_dr_price,
							(SELECT bundled_price FROM setup_items_price WHERE item_id = inventory.item_id ORDER BY id DESC LIMIT 1) AS bundled_price
						');
		$this->db->from('setup_items AS items');
		$this->db->join('inventory', 'items.id = inventory.item_id', 'LEFT');
		
		return $this->db->get()->result();
	}
	
	public function get_purchase_summary($args = array()) { 
		$branch_id = $args['branch_id'];
		$date_from = $args['date_from'];
		$date_to = $args['date_to'];

		$sql = "SELECT
					*,
					(SELECT branch_name FROM setup_branches WHERE id = branch_id_from) 'branch_from',
					(SELECT branch_name FROM setup_branches WHERE id = branch_id_to) 'branch_to'
				FROM purchase_summary
				WHERE rr_status <> 'REJECTED'
				AND rr_date BETWEEN '{$date_from}' AND '{$date_to}'
				AND supplier_id <> '0'
				ORDER BY rr_date ASC, id ASC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result();
		}else{
			return $result->num_rows();
		}
	}
	
	public function get_purchase_summary_data($purchase_id) { 
		$this->db->where('purchases.id', $purchase_id);
		$this->db->select(' 
			purchases.*, 
			suppliers.supplier_name, 
			branch_from.branch_name AS branch_name_from, 
			branch_to.branch_name AS branch_name_to, 
			prepared_by.username AS prepared_by_username, 
			approved_by.username AS approved_by_username
		');
		$this->db->from('purchases');
		$this->db->join('setup_suppliers AS suppliers', 'suppliers.id = purchases.supplier_id', 'LEFT');
		$this->db->join('setup_branches AS branch_from', 'branch_from.id = purchases.branch_id_from', 'LEFT');
		$this->db->join('setup_branches AS branch_to', 'branch_to.id = purchases.branch_id_to', 'LEFT');
		$this->db->join('setup_users AS prepared_by', 'prepared_by.id = purchases.prepared_by', 'LEFT');
		$this->db->join('setup_users AS approved_by', 'approved_by.id = purchases.approved_by', 'LEFT');
		return $this->db->get()->row(0);
	}
	
	public function get_purchase_details($purchase_id) { 
		$this->db->where('purchase_details.purchase_id', $purchase_id);
		$this->db->select('
			purchase_details.*, 
			items.item_name
		');
		$this->db->from('purchase_details');
		$this->db->join('setup_items AS items', 'items.id = purchase_details.item_id', 'LEFT');
		return $this->db->get()->result();
	}
	
	public function get_sales_summary($args = array()) {
		$branch_id = $args['branch_id'];
		$date_from = $args['date_from'];
		$date_to = $args['date_to'];
		$sales_agent = $args['sales_agent'];
		$customer = $args['customer'];
		$remarks = $args['remarks'];
		$where = '';
		$where1 = '';
		$where2 = '';

		if($sales_agent <> 'all'){
			$where = "AND sales_agent_id = '{$sales_agent}'";
		}

		if($customer <> 'all'){
			$where1 = "AND customer_id = '{$customer}'";
		}

		if($remarks <> ''){
			$where2 = "AND remarks LIKE '%{$remarks}%'";
		}

		$sql = "SELECT
					*,
					(SELECT payment_status FROM sales WHERE sales_summary.trans_id = sales.id) 'payment_status'
				FROM sales_summary
				WHERE status <> 'CANCELLED'
				AND branch_from_id = '{$branch_id}'
				AND (trans_date BETWEEN '{$date_from}' AND '{$date_to}')
				{$where}
				{$where1}
				{$where2}
				ORDER BY trans_date ASC, id ASC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result();
		}else{
			return $result->num_rows();
		}
	}

	public function get_customer_ledger($args = array()) {
		$branch_id = $args['branch_id'];
		$date_from = $args['date_from'];
		$date_to = $args['date_to'];
		$customer = $args['customer'];
		$where = '';

		if($customer <> 'all'){
			$where = "AND customer_id = '{$customer}'";
		}

		$sql = "SELECT
					*,
					(SELECT customer_name FROM setup_customer WHERE id = customer_id AND status = 'ACTIVE') 'customer_name',
					IF(trans_type = 'SALES',(SELECT due_date FROM sales WHERE id = trans_id),'') 'due_date',
					IF(trans_type = 'SALES',(SELECT payment_status FROM sales WHERE id = trans_id),'') 'payment_status'
				FROM customer_ledger
				WHERE branch_id = '{$branch_id}'
				AND (trans_date BETWEEN '{$date_from}' AND '{$date_to}')
				{$where}
				ORDER BY trans_date DESC, id DESC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result();
		}else{
			return $result->num_rows();
		}
	}

	public function get_transfer_summary($args = array()) {
		$branch_id = $args['branch_id'];
		$date_from = $args['date_from'];
		$date_to = $args['date_to'];

		$sql = "SELECT
					*
				FROM transfer_summary
				WHERE status <> 'CANCELLED'
				AND branch_from_id = '{$branch_id}'
				AND trans_date BETWEEN '{$date_from}' AND '{$date_to}'
				ORDER BY trans_date ASC, id ASC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result();
		}else{
			return $result->num_rows();
		}
	}

	public function get_withdraw_summary($args = array()) {
		$branch_id = $args['branch_id'];
		$date_from = $args['date_from'];
		$date_to = $args['date_to'];

		$sql = "SELECT
					*
				FROM withdraw_summary
				WHERE status <> 'CANCELLED'
				AND branch_id = '{$branch_id}'
				AND trans_date BETWEEN '{$date_from}' AND '{$date_to}'
				ORDER BY trans_date ASC, id ASC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result();
		}else{
			return $result->num_rows();
		}
	}

	public function get_commission_summary($args){
		if($args['sales_agent'] != '0'){
			$this->db->where('sales_agent_id',$args['sales_agent']);
		}

		$this->db->select("*,(SELECT CONCAT(lastname,', ',firstname) FROM setup_users WHERE sales.sales_agent_id = setup_users.id) 'sales_agent'");
		$this->db->from('sales');
		$this->db->where('sales_order_date >=',$args['date_from']);
		$this->db->where('sales_order_date <=',$args['date_to']);
		$this->db->where('status','APPROVED');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_item_ranking_report($args){
		$branch_id = $args['branch_id'];
		$category_id = $args['category_id'];
		$date_from = $args['date_from'];
		$date_to = $args['date_to'];

		$branch_where = "";
		$category_where = "";

		if($branch_id != 'all'){
			$branch_where = " AND sales.branch_id = '{$branch_id}'";
		}

		if($category_id != 'all'){
			$category_where = " AND setup_items.category_id";
		}

		$sql = "SELECT
					item_code,
					item_name,
					unit_measure,
					(SELECT category_name FROM setup_category WHERE setup_category.id = setup_items.category_id) 'category_name',
					(SELECT COUNT(*) FROM sales_details LEFT JOIN sales ON (sales.id = sales_details.sales_id) WHERE sales_details.item_id = setup_items.id AND sales.status = 'APPROVED' {$branch_where} AND sales.sales_order_date BETWEEN '{$date_from}' AND '{$date_to}') 'total_sales',
					(SELECT SUM(total_price) FROM sales_details LEFT JOIN sales ON (sales.id = sales_details.sales_id) WHERE sales_details.item_id = setup_items.id AND sales.status = 'APPROVED' {$branch_where} AND sales.sales_order_date BETWEEN '{$date_from}' AND '{$date_to}') 'total_sales_amount'
				FROM setup_items
				WHERE setup_items.status = 'ACTIVE'
				{$category_where}
				AND (SELECT SUM(total_price) FROM sales_details LEFT JOIN sales ON (sales.id = sales_details.sales_id) WHERE sales_details.item_id = setup_items.id AND sales.status = 'APPROVED' {$branch_where} AND sales.sales_order_date BETWEEN '{$date_from}' AND '{$date_to}') > '0'
				ORDER BY (SELECT SUM(total_price) FROM sales_details LEFT JOIN sales ON (sales.id = sales_details.sales_id) WHERE sales_details.item_id = setup_items.id AND sales.status = 'APPROVED' {$branch_where} AND sales.sales_order_date BETWEEN '{$date_from}' AND '{$date_to}') DESC
				LIMIT 100";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_customer_ranking_report($args){
		$branch_id = $args['branch_id'];
		$date_from = $args['date_from'];
		$date_to = $args['date_to'];

		$branch_where = "";

		if($branch_id != 'all'){
			$branch_where = " AND sales.branch_id = '{$branch_id}'";
		}

		$sql = "SELECT 
					customer_name,
					(SELECT COUNT(*) FROM sales WHERE sales.customer_id = setup_customer.id AND sales.status = 'APPROVED' {$branch_where} AND sales.sales_order_date BETWEEN '{$date_from}' AND '{$date_to}') 'total_sales',
					(SELECT SUM(total_amount) FROM sales WHERE sales.customer_id = setup_customer.id AND sales.status = 'APPROVED' {$branch_where} AND sales.sales_order_date BETWEEN '{$date_from}' AND '{$date_to}') 'total_sales_amount'
				FROM setup_customer
				WHERE setup_customer.status = 'Active'
				AND (SELECT SUM(total_amount) FROM sales WHERE sales.customer_id = setup_customer.id AND sales.status = 'APPROVED' {$branch_where} AND sales.sales_order_date BETWEEN '{$date_from}' AND '{$date_to}') > '0'
				ORDER BY (SELECT SUM(total_amount) FROM sales WHERE sales.customer_id = setup_customer.id AND sales.status = 'APPROVED' {$branch_where} AND sales.sales_order_date BETWEEN '{$date_from}' AND '{$date_to}') DESC
				LIMIT 100";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_ar_aging($branch_id){
		$monthly = date('Y-m-d');

		$sql = "SELECT 
					(SELECT customer_name FROM setup_customer WHERE setup_customer.id = customer_ledger.customer_id) 'customer_name',
					ROUND(SUM(balance),2) 'total_receivables',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) <= 15,balance, 0)), 2) 'current',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) > 15,balance, 0)), 2) 'total_arrears',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 16 AND 30,balance, 0)), 2) '16-30',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 31 AND 60,balance, 0)), 2) '31-60',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 61 AND 90,balance, 0)), 2) '61-90',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 91 AND 120,balance, 0)), 2) '91-120',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) > 120,balance, 0)), 2) 'over_120'
				FROM customer_ledger
				WHERE customer_ledger.balance > '0'
				AND customer_ledger.customer_id > '0'
				AND customer_ledger.trans_type = 'ORDER'
				AND customer_ledger.branch_id = '{$branch_id}' 
				GROUP BY customer_ledger.customer_id";
		$result = $this->db->query($sql);
		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_ap_aging($branch_id){
		$monthly = date('Y-m-d');

		$sql = "SELECT 
					(SELECT supplier_name FROM setup_suppliers WHERE setup_suppliers.id = supplier_ledger.supplier_id) 'supplier_name',
					ROUND(SUM(balance),2) 'total_payables',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) <= 15,balance, 0)), 2) 'current',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) > 15,balance, 0)), 2) 'total_arrears',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 16 AND 30,balance, 0)), 2) '16-30',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 31 AND 60,balance, 0)), 2) '31-60',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 61 AND 90,balance, 0)), 2) '61-90',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 91 AND 120,balance, 0)), 2) '91-120',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) > 120,balance, 0)), 2) 'over_120'
				FROM supplier_ledger
				WHERE supplier_ledger.balance > '0'
				AND supplier_ledger.supplier_id > '0'
				AND supplier_ledger.trans_type = 'PURCHASE' 
				AND supplier_ledger.branch_id = '{$branch_id}'
				GROUP BY supplier_ledger.supplier_id";
		$result = $this->db->query($sql);
		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}
	
}