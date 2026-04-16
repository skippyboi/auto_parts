<?php
ini_set('memory_limit', '1G');
ini_set('max_allowed_packet','9999999999');
ini_set('max_execution_time','9999999999');  
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory_model extends CI_Model {
	
	public function __construct(){
		parent :: __construct();
	}

	public function get_inventory($branch_id){
		$year = date('Y');

		$sql = "SELECT
					*,
					(SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.branch_id = '{$branch_id}' AND inventory_stock_card.year = '{$year}') AS 'qty',
					(SELECT po_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price',
					(SELECT selling_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'selling_price',
					(SELECT cash_si_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_si_price',
					(SELECT cash_dr_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_dr_price',
					(SELECT bundled_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'bundled_price'
				FROM setup_items
				WHERE status = 'ACTIVE'";
		$query = $this->db->query($sql);


		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_inventory_with_qty($branch_id){
		$year = date('Y');

		$sql = "SELECT
					*,
					(SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.branch_id = '{$branch_id}' AND inventory_stock_card.year = '{$year}') AS 'qty',
					(SELECT po_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price',
					(SELECT selling_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'selling_price',
					(SELECT cash_si_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_si_price',
					(SELECT cash_dr_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_dr_price',
					(SELECT bundled_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'bundled_price'
				FROM setup_items
				WHERE status = 'ACTIVE'
				AND (SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.branch_id = '{$branch_id}' AND inventory_stock_card.year = '{$year}') > '0'";
		$query = $this->db->query($sql);


		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_inventory_with_qty_all($branch_id,$with_qty,$mode){
		$year = date('Y');

		/*$sql = "SELECT
					*,
					(SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.branch_id = '{$branch_id}' AND inventory_stock_card.year = '{$year}') AS 'qty',
					(SELECT po_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price',
					(SELECT selling_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'selling_price',
					(SELECT cash_si_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_si_price',
					(SELECT cash_dr_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_dr_price',
					(SELECT bundled_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'bundled_price'
				FROM setup_items
				WHERE status = 'ACTIVE'
				AND (((SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.branch_id = '{$branch_id}' AND inventory_stock_card.year = '{$year}') > '0') OR ((SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.branch_id = '{$branch_id}' AND inventory_stock_card.year = '{$year}') < '0'))
				ORDER BY setup_items.item_code ASC";*/
		$where1 = "";

		if($with_qty == 'true'){
			$where1 = " AND inventory.qty > '0'";
		}

		$sql = "SELECT
					*,
					#(SELECT qty FROM inventory WHERE setup_items.id = inventory.item_id AND inventory.branch_id = '{$branch_id}' AND inventory.year = '{$year}') AS 'qty',
					(SELECT po_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price'
				FROM setup_items
				LEFT JOIN inventory
				ON (inventory.item_id = setup_items.id)
				WHERE setup_items.status = 'ACTIVE'
				AND inventory.mode = '{$mode}'
				{$where1}
				ORDER BY setup_items.item_code ASC";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_inventory_with_qty_all_export($branch_id,$with_qty,$mode,$category_id){
		$year = date('Y');

		$where1 = "";

		if($with_qty == 'true'){
			$where1 = "WHERE z.qty > '0'";
		}

		/*$group_by = "";

		if($by_bin_location != 'true'){
			$group_by = "GROUP BY z.item_id";
		}*/

		/*$sql = "SELECT
					*,
					#(SELECT qty FROM inventory WHERE setup_items.id = inventory.item_id AND inventory.branch_id = '{$branch_id}' AND inventory.year = '{$year}') AS 'qty',
					(SELECT po_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price'
				FROM setup_items
				LEFT JOIN inventory
				ON (inventory.item_id = setup_items.id)
				WHERE setup_items.status = 'ACTIVE'
				AND inventory.mode = '{$mode}'
				{$where1}
				ORDER BY setup_items.item_code ASC";*/
		$sql = "SELECT
					z.item_id,
					z.branch_id,
					z.branch_name,
					z.item_code,
					z.qty,
					z.item_description,
					z.bin_location,
					z.mode,
					z.unit_price,
					z.brand,
					z.status
				FROM (SELECT
						inventory_stock_card.item_id,
						inventory_stock_card.branch_id,
						(SELECT branch_name FROM setup_branches WHERE status = 'ACTIVE' AND setup_branches.id = inventory_stock_card.branch_id) 'branch_name',
						setup_items.item_code,
						SUM(inventory_stock_card.in_qty) - SUM(inventory_stock_card.out_qty) 'qty',
						setup_items.item_description,
						inventory_stock_card.bin_location,
						inventory_stock_card.mode,
						setup_items.unit_price,
						setup_items.brand,
						setup_items.status
					FROM inventory_stock_card
					LEFT JOIN setup_items
					ON (inventory_stock_card.item_id = setup_items.id)
					WHERE inventory_stock_card.branch_id = '{$branch_id}'
					AND setup_items.category_id = '{$category_id}'
					AND inventory_stock_card.mode = '{$mode}'
					AND setup_items.status = 'ACTIVE'
					GROUP BY inventory_stock_card.item_id) z
				{$where1}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_inventory_with_qty_category($branch_id,$category_id,$with_qty,$mode){
		$year = date('Y');

		/*$sql = "SELECT
					*,
					(SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.branch_id = '{$branch_id}' AND inventory_stock_card.year = '{$year}') AS 'qty',
					(SELECT po_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price',
					(SELECT selling_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'selling_price',
					(SELECT cash_si_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_si_price',
					(SELECT cash_dr_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_dr_price',
					(SELECT bundled_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'bundled_price'
				FROM setup_items
				WHERE status = 'ACTIVE'
				AND category_id = '{$category_id}'
				AND (((SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.branch_id = '{$branch_id}' AND inventory_stock_card.year = '{$year}') > '0') OR ((SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.branch_id = '{$branch_id}' AND inventory_stock_card.year = '{$year}') < '0'))
				ORDER BY setup_items.item_code ASC";*/
		$where1 = '';

		if($with_qty == 'true'){
			$where1 = " AND inventory.qty > '0'";
		}


		$sql = "SELECT
					*,
					#(SELECT qty FROM inventory WHERE setup_items.id = inventory.item_id AND inventory.branch_id = '{$branch_id}' AND inventory.year = '{$year}') AS 'qty',
					(SELECT po_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price'
				FROM setup_items
				LEFT JOIN inventory
				ON (inventory.item_id = setup_items.id)
				WHERE setup_items.status = 'ACTIVE'
				AND setup_items.category_id = '{$category_id}'
				AND inventory.mode = '{$mode}'
				{$where1}
				ORDER BY setup_items.item_code ASC";
		$query = $this->db->query($sql);


		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_branch($branch_id,$category_id){
		$sql = "SELECT
					setup_items.item_code,
					setup_items.id AS 'item_id',
					setup_items.item_name,
					setup_items.unit_measure,
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '1') AS 'main_qty',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '2') AS 'warehouse_qty',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '3') AS 'branch_qty',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '4') AS 'war_qty',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '5') AS 'ren_qty'
				FROM setup_items
				WHERE status = 'ACTIVE'
				AND bundled = 'NO'
				AND category_id = '{$category_id}'";

		/*$sql = "SELECT setup_items.item_name AS item_name,
						inventory_stock_card.item_id AS item_id,
						inventory_stock_card.trans_no AS trans_no,
						setup_items.unit_measure AS unit_measure,
						inventory_stock_card.in_qty AS quantity, 
						setup_branches.branch_name AS branch_name, 
						inventory_stock_card.branch_id FROM setup_items, setup_branches, inventory_stock_card 
						WHERE inventory_stock_card.branch_id = setup_branches.id 
						AND inventory_stock_card.item_id = setup_items.id";*/
		$query= $this->db->query($sql);

		if($query->num_rows() > 0)
		{
			return $query->result_array();
		}
		else
		{
			return $query->num_rows();
		}
	}

	public function get_stock_card($arg){
		$id = $arg['id'];
		$branch_id = $arg['branch_id'];
		$year = date('Y');

		$this->db->select("
							*,
							(IF(trans_type = 'RECEIVING',(SELECT price FROM receiving_details WHERE receiving_id = trans_id AND receiving_details.item_id = inventory_stock_card.item_id ORDER BY receiving_details.receiving_id DESC LIMIT 1),'0.00')) AS 'cost_price',
							(IF(trans_type = 'SALES',(SELECT unit_price FROM sales_details WHERE sales_id = trans_id AND sales_details.item_id = inventory_stock_card.item_id ORDER BY sales_details.id DESC LIMIT 1),'0.00')) AS 'selling_price',
							(SELECT bundled_price FROM setup_items_price WHERE inventory_stock_card.item_id = setup_items_price.item_id ORDER BY date_added DESC LIMIT 1) 'bundled_price',
							(SELECT price FROM receiving_details WHERE receiving_details.item_id = inventory_stock_card.item_id AND receiving_details.price > '0' ORDER BY receiving_details.receiving_id DESC LIMIT 1) 'price',
							(IF(trans_type = 'RECEIVING',(SELECT remarks FROM receiving WHERE receiving.id = inventory_stock_card.trans_id AND inventory_stock_card.trans_type = 'RECEIVING'),(SELECT remarks FROM withdraw WHERE withdraw.id = inventory_stock_card.trans_id AND inventory_stock_card.trans_type = 'WITHDRAW'))) 'remarks',
							(IF(trans_type = 'RECEIVING',(SELECT status FROM receiving WHERE receiving.id = inventory_stock_card.trans_id AND inventory_stock_card.trans_type = 'RECEIVING'),(SELECT status FROM withdraw WHERE withdraw.id = inventory_stock_card.trans_id AND inventory_stock_card.trans_type = 'WITHDRAW'))) 'status'
							");
		$this->db->from('inventory_stock_card');
		$this->db->where('mode',$arg['mode']);
		$this->db->where('item_id',$id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_branch_name($branch_id){
		$this->db->select('*');
		$this->db->from('setup_branches');
		$this->db->where('branch_code',$branch_id);
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function forward($branch_id,$mode){
		$year = date('Y');
		$previous = date('Y') - 1;

		$this->db->select("*,(SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.mode = '{$mode}' AND inventory_stock_card.year = '{$previous}' GROUP BY item_id,mode) AS 'qty'");
		$this->db->from('setup_items');
		$this->db->where('status','ACTIVE');
		$this->db->where('bundled','NO');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){

				$insert = array(
							'item_id' => $row['item_id'],
							'trans_type' => 'FORWARD',
							'trans_id' => '0',
							'in_qty' => $qty,
							'branch_id' => $branch_id,
							'trans_date' => date('Y-m-d'),
							'year' => date('Y'),
							'mode' => $mode
					);
				$this->db->insert('inventory_stock_card',$insert);
			}
		}

		return true;
	}

	public function get_inventory_by_category($branch_id,$category_id,$with_qty,$mode){
		$year = date('Y');

		$sql = "SELECT
					*,
					#(SELECT purchase_details.po_price FROM purchase_details WHERE purchase_details.item_id = setup_items.id ORDER BY purchase_id DESC LIMIT 1) AS cost_price, 
					(SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.mode = '{$mode}' AND inventory_stock_card.year = '{$year}' GROUP BY item_id,mode) AS 'qty',
					(SELECT mode FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.mode = '{$mode}' AND inventory_stock_card.year = '{$year}' GROUP BY item_id,mode) 'mode'
					-- (SELECT po_price FROM purchase_details WHERE setup_items.id = purchase_details.item_id AND )AS 'cost_price'
				FROM setup_items
				WHERE status = 'ACTIVE'
				AND category_id = '{$category_id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function generate($branch_id,$mode){
		$insert = array();

		$year = date('Y');

		$this->db->where('mode',$mode);
		$this->db->where('year',$year);
		$this->db->delete('inventory');

		$sql = "SELECT
					*,
					(SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.mode = '{$mode}' GROUP BY item_id,mode) AS 'qty'
				FROM setup_items
				WHERE status = 'ACTIVE'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			foreach($query->result_array() as $key=>$row){
				$insert[$key] = array(
					'item_id' => $row['id'],
					'branch_id' => $branch_id,
					'qty' => $row['qty'],
					'year' => $year,
					'mode' => $mode
				);
			}
			$this->db->insert_batch('inventory',$insert);
		}

		return true;
	}

	public function get_inventory_by_item($branch_id,$item_no,$with_qty,$mode){
		$year = date('Y');

		$where1 = "";

		if($with_qty == 'true'){
			$where1 = " AND (SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.mode = '{$mode}' AND inventory_stock_card.year = '{$year}' GROUP BY item_id,mode) > '0'";
			/*$where1 = " AND (SUM(in_qty) - SUM(out_qty)) > '0'";*/
		}

		$sql = "SELECT
					*,
					#(SELECT purchase_details.po_price FROM purchase_details WHERE purchase_details.item_id = setup_items.id ORDER BY purchase_id DESC LIMIT 1) AS cost_price, 
					(SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.mode = '{$mode}' GROUP BY item_id,mode) AS 'qty',
					(SELECT mode FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.mode = '{$mode}' GROUP BY item_id,mode) 'mode'
				FROM setup_items
				WHERE status = 'ACTIVE'
				AND id = '{$item_no}'
				{$where1}";
		/*$sql = "SELECT
					inventory_stock_card.item_id,
					setup_items.item_code,
					setup_items.item_description,
					setup_items.unit_measure,
					(SUM(inventory_stock_card.in_qty) - SUM(inventory_stock_card.out_qty)) 'qty'
				FROM inventory_stock_card
				INNER JOIN setup_items
				ON (setup_items.id = inventory_stock_card.item_id)
				WHERE inventory_stock_card.item_id = '{$item_no}'
				AND inventory_stock_card.year = '{$year}'
				AND inventory_stock_card.mode = '{$mode}'
				GROUP BY inventory_stock_card.item_id,inventory_stock_card.mode";*/
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_inventory_by_batch($branch_id,$batch_no,$with_qty,$mode){
		$year = date('Y');

		$where1 = "";
		if($with_qty == 'true'){
			$where1 = " AND (SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.mode = '{$mode}' GROUP BY item_id,mode) > '0'";
		}

		$sql = "SELECT
					*,
					(SELECT purchase_details.po_price FROM purchase_details WHERE purchase_details.item_id = setup_items.id ORDER BY purchase_id DESC LIMIT 1) AS cost_price, 
					(SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE setup_items.id = inventory_stock_card.item_id AND inventory_stock_card.mode = '{$mode}' GROUP BY item_id,mode) AS 'qty'
					-- (SELECT po_price FROM purchase_details WHERE setup_items.id = purchase_details.item_id AND )AS 'cost_price'
				FROM setup_items
				WHERE status = 'ACTIVE'
				AND batch_no = '{$batch_no}'
				{$where1}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_specific_item($id){
		$year = date('Y');
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT
					id,
					item_code,
					item_name,
					item_description,
					unit_measure,
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '{$branch_id}') AS 'qty'
				FROM setup_items
				WHERE id = '{$id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}
}
