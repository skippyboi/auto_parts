<?php
ini_set('memory_limit', '1G'); 
defined('BASEPATH') OR exit('No direct script access allowed');

class Item_setup_model extends CI_Model {
	
	public function __construct(){
		parent :: __construct();
	}

	public function get_all_data(){
		$sql = "SELECT
					*,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category',
					(SELECT po_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price',
					(SELECT selling_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'selling_price',
					(SELECT cash_si_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_si_price',
					(SELECT cash_dr_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_dr_price',
					(SELECT bundled_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'bundled_price'
				FROM setup_items";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $result->num_rows();
		}
	}

	public function get_item_enter($where){		
		$sql = "SELECT
					*,
					(SELECT bundled_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'bundled_price'
				FROM setup_items
				WHERE status = 'ACTIVE'
				AND (SELECT bundled_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) > '0'
		        {$where}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_item_enter_new($where){		
		$sql = "SELECT
					*
					#(SELECT bundled_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'bundled_price'
				FROM setup_items
				WHERE status = 'ACTIVE'
		        {$where}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_items($id){
		$this->db->select('*');
		$this->db->from('setup_items');
		$this->db->where('id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_items_price($id){
		$this->db->select('*');
		$this->db->from('setup_items_price');
		$this->db->where('item_id',$id);
		$this->db->order_by('date_added','DESC');
		$this->db->limit(1);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_item_bundle($id){
		$this->db->select('*');
		$this->db->from('setup_items_bundled');
		$this->db->where('item_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function save_item($arg){
		$bundled = 'NO';	
		$misc = 'NO';
		if($arg['is_bundled'] == 'true'){
			$bundled = 'YES';
		}elseif($arg['is_bundled'] == 'false'){
			$bundled = 'NO';
		}
		if($arg['is_misc'] == 'true')
		{
			$misc = 'YES';
		}
		elseif($arg['is_misc']=='false')
		{
			$misc = 'NO';
		}

		/*$item_id = 0;

		$this->db->select('*');
		$this->db->from('setup_items');
		$this->db->where('item_code',$arg['item_code']);
		$this->db->where('item_name',$arg['item_name']);
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() == 0){*/			
			/*$item_desc = $arg['item_code'].' '.$arg['oem_no'].' '.$arg['brand'].' '.$arg['item_name'].' '.$arg['model'].' '.$arg['year'].' '.$arg['position'].' '.$arg['size'];*/
			
			$item_code = !empty($arg['item_code']) ? $arg['item_code']." ": '';
			$oem_no = $arg['oem_no'] !== '' ? $arg['oem_no']." ": '';
			$item_name = $arg['item_name'] !== '' ? $arg['item_name']." ": '';
			$model = $arg['model'] !== '' ? $arg['model']." ": '';
			$year = $arg['year'] !== '' ? $arg['year']." ": '';
			$position = $arg['position'] !== '' ? $arg['position']." ": '';
			$size = $arg['size'] !== '' ? $arg['size']." ": '';
			$brand = $arg['brand'] !== '' ? $arg['brand']." ": '';

			$item_desc = rtrim($item_code.$oem_no.$item_name.$model.$year.$position.$size.$brand);

			$insert = array(
					'item_code' => $arg['item_code'],
					'item_name' => $arg['item_name'],
					'item_description' => ltrim($item_desc),
					'unit_measure' => $arg['unit_measure'],				
					'unit_price' => $arg['po_price'], 
					'reorder_level' => $arg['reorder_level'],
					'bundled' => $bundled,
					'item_expiry' => $arg['item_expiry'],
					'misc_item' => $misc,
					'category_id' => $arg['category_id'],
					'category_name' => $arg['category_name'],
					'unit_price' => $arg['price'],
					'po_price' => $arg['po_price'],
					'cost_goods' => $arg['cost_goods'],
					'supplier' => $arg['supplier'],
					'selling_price' => $arg['selling_price'],
					'cash_si_price' => $arg['cash_si_price'],
					'cash_dr_price' => $arg['cash_dr_price'],
					'bundled_price' => $arg['bundled_price'],
					'model' => $arg['model'],
					'year' => $arg['year'],
					'brand' => $arg['brand'],
					'oem_no' => $arg['oem_no'],
					'position' => $arg['position'],
					'size' => $arg['size'],
					'batch_no' => $arg['batch_no']
				);
			$this->db->insert('setup_items',$insert);

			$item_id = $this->db->insert_id();

			/*$temp = explode(".", $arg['image_location']);
			$filename = $item_id.'.'.$temp[1];
			$image_location = 'images/items/';

			$update = array(
					'image_location' => $image_location.$filename
			);
			$this->db->where('id',$item_id);
			$this->db->update('setup_items',$update);*/

			$insert = array(
						'item_id' => $item_id,
						'po_price' => $arg['po_price'],
						'selling_price' => $arg['selling_price'],
						'cash_si_price' => $arg['cash_si_price'],
						'cash_dr_price' => $arg['cash_dr_price'],
						'bundled_price' => $arg['bundled_price']
				);
			$this->db->insert('setup_items_price',$insert);

			$data = $arg['data'];

			if(!empty($data)){
				foreach($data as $row){
					$price = str_replace(',','',$row['price']);

					$insert = array(
								'item_id' => $item_id,
								'item_id_bundled' => $row['item_id'],
								'item_name_bundled' => $row['desc'],
						);
					$this->db->insert('setup_items_bundled',$insert);
				}
			}
		/*}*/

		//event logs
		$arg = array(
				'1' => $item_id,
				'2' => $arg['item_name'],
				'3' => date('Y-m-d'),
				'4' => 'ITEM SETUP',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
		
	}

	public function delete_item($arg){
		$update = array(
				'status' => 'INACTIVE'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_items',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'ITEM SETUP',
				'5' => 'DELETE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function update_item($arg){
		$bundled = 'NO';
		$misc = 'NO';
		if($arg['is_bundled'] == 'true'){
			$bundled = 'YES';
		}elseif($arg['is_bundled'] == 'false'){
			$bundled = 'NO';
		}
		if($arg['is_misc'] == 'true')
		{
			$misc = 'YES';
		}
		elseif($arg['is_misc']=='false')
		{
			$misc = 'NO';
		}

		$item_desc = $arg['item_code'].' '.$arg['oem_no'].' '.$arg['brand'].' '.$arg['item_name'].' '.$arg['model'].' '.$arg['year'].' '.$arg['position'].' '.$arg['size'];

		$update = array(
				'item_code' => $arg['item_code'],
				'item_name' => $arg['item_name'],
				'item_description' => $arg['item_description'],
				'unit_measure' => $arg['unit_measure'],				
				'po_price' => $arg['po_price'],
				'reorder_level' => $arg['reorder_level'],
				'bundled' => $bundled,
				'item_expiry' => $arg['item_expiry'],
				'status' => 'ACTIVE',
				'category_id' => $arg['category_id'],
				'category_name' => $arg['category_name'],
				'unit_price' => $arg['price'],
				'cost_goods' => $arg['cost_goods'],
				'supplier' => $arg['supplier'],
				'po_price' => $arg['po_price'],
				'selling_price' => $arg['selling_price'],
				'cash_si_price' => $arg['cash_si_price'],
				'cash_dr_price' => $arg['cash_dr_price'],
				'bundled_price' => $arg['bundled_price'],
				'model' => $arg['model'],
				'year' => $arg['year'],
				'brand' => $arg['brand'],
				'oem_no' => $arg['oem_no'],
				'position' => $arg['position'],
				'size' => $arg['size'],
				'batch_no' => $arg['batch_no']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_items',$update);

		$insert = array(
				'item_id' => $arg['id'],
				'po_price' => $arg['po_price'],
				'selling_price' => $arg['selling_price'], 
				'cash_si_price' => $arg['cash_si_price'],
				'cash_dr_price' => $arg['cash_dr_price'],
				'bundled_price' => $arg['bundled_price'],
				'user_id' => $this->session->userdata('userid')
			);
		$this->db->insert('setup_items_price',$insert);

		$data = $arg['data'];

		if(!empty($data)){
			$this->db->where('item_id',$arg['id']);
			$this->db->delete('setup_items_bundled');

			foreach($data as $row){
				$price = str_replace(',','',$row['price']);

				$insert = array(
							'item_id' => $arg['id'],
							'item_id_bundled' => $row['item_id'],
							'item_name_bundled' => $row['desc'],
					);
				$this->db->insert('setup_items_bundled',$insert);
			}
		}

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => $arg['item_name'],
				'3' => date('Y-m-d'),
				'4' => 'ITEM SETUP',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);


		return true;

	}


	public function get_category_data(){
		$sql = "SELECT
					*
				FROM setup_category
				WHERE status = 'ACTIVE'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_setup_item_price(){
		$sql = "SELECT * FROM setup_items_price order by date_added DESC";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0)
		{
			return $query->result_array();
		}
	}

	public function save_category($arg){
		$insert = array(
					'category_name' => $arg['category_name']
			);
		$this->db->insert('setup_category',$insert);

		$id = $this->db->insert_id();

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $arg['category_name'],
				'3' => date('Y-m-d'),
				'4' => 'CATEGORY SETUP',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);	

		return true;	
	}

	public function delete_category($arg){
		$update = array(
				'status' => 'INACTIVE'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_category',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'CATEGORY SETUP',
				'5' => 'DELETE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function get_category($id){
		$this->db->select('*');
		$this->db->from('setup_category');
		$this->db->where('id',$id);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function update_category($arg){
		$update = array(
				'category_name' => $arg['category_name']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_category',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => $arg['category_name'],
				'3' => date('Y-m-d'),
				'4' => 'CATEGORY SETUP',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;

	}

	public function get_items_category($category_id){
		$sql = "SELECT
					*,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category',
					(SELECT po_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price',
					(SELECT selling_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'selling_price',
					(SELECT cash_si_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_si_price',
					(SELECT cash_dr_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_dr_price',
					(SELECT bundled_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'bundled_price'
				FROM setup_items
				WHERE status = 'ACTIVE'
				AND category_id = '{$category_id}'
				AND bundled = 'NO'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_item_prices($id){
		$this->db->select("*,(SELECT item_name FROM setup_items WHERE item_id = id) 'item_name',(SELECT CONCAT(lastname,', ',firstname) FROM setup_users WHERE user_id = id) 'user'");
		$this->db->from('setup_items_price');
		$this->db->where('item_id',$id);
		$this->db->order_by('date_added','DESC');
		$this->db->limit(3);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $result->num_rows();
		}
	}

	public function get_sale_detail($arg){
		$id = $arg['item_id'];
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];

		$this->db->select("*, (SELECT item_name FROM setup_items WHERE item_id = id) 'item_name',
							  SUM(qty) as qty");
		$this->db->from("sales_details");
		$this->db->join('sales','sales.id = sales_details.sales_id','left');
		$this->db->where('sales_details.item_id', $id);
		$this->db->where('sales.sales_order_date >=',$datefrom);
		$this->db->where('sales.sales_order_date <=',$dateto);
		$this->db->limit(1);

		$result = $this->db->get();

		if($result->num_rows() > 0)
		{
			return $result->result_array();
		}
		else
		{
			return $result->num_rows();
		}
	}

	public function get_item_by_category($id){
		$sql = "SELECT
					setup_items.id,
					setup_items.item_code,
					setup_items.item_name,
					setup_items.item_description,
					setup_items.unit_measure,
					setup_items.brand,
					setup_items.position,
					setup_items.model,
					setup_items.year,
					setup_items.oem_no,
					setup_items.size,
					setup_items.reorder_level,
					setup_items.status,
					setup_items.unit_price,
					setup_items.cost_goods,
					setup_items.supplier,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category'
				FROM setup_items
				WHERE status = 'ACTIVE'
				AND category_id = '{$id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_item_by_keyword_setup($keyword){
		$year = date('Y');

		$sql = "SELECT
					setup_items.id,
					setup_items.item_code,
					setup_items.item_name,
					setup_items.item_description,
					setup_items.unit_measure,
					setup_items.brand,
					setup_items.position,
					setup_items.model,
					setup_items.year,
					setup_items.oem_no,
					setup_items.size,
					setup_items.reorder_level,
					setup_items.status,
					setup_items.unit_price,
					setup_items.cost_goods,
					setup_items.supplier,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category'
				FROM setup_items
				WHERE setup_items.status = 'ACTIVE'
				AND setup_items.item_code LIKE '%{$keyword}%'";
		/*$sql = "SELECT
					*,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category'
				FROM setup_items
				WHERE item_code like '%{$keyword}%'
				AND status = 'ACTIVE'";*/
		$result = $this->db->query($sql);

		if($result->num_rows() > 0)
		{
			return $result->result_array();
		}
	}

	public function get_item_by_keyword($keyword){
		$year = date('Y');

		$sql = "SELECT 
					id,
					item_code,
					item_name,
					item_description,
					unit_measure,
					brand,
					position,
					model,
					year,
					oem_no,
					size,
					reorder_level,
					qty,
					bin_location,
					mode,
					unit_price,
					category
				FROM (
					SELECT
						z.id,
						z.item_code,
						z.item_name,
						z.item_description,
						z.unit_measure,
						z.brand,
						z.position,
						z.model,
						z.year,
						z.oem_no,
						z.size,
						z.reorder_level,
						z.qty,
						z.bin_location,
						z.mode,
						z.unit_price,
						z.category
					FROM (
						SELECT
							id,
							item_code,
							item_name,
							item_description,
							unit_measure,
							brand,
							position,
							model,
							YEAR,
							oem_no,
							size,
							reorder_level,
							'' AS 'qty',
							'' AS 'bin_location',
							'' AS 'mode',
							unit_price,
							(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) AS 'category'
						FROM setup_items
						WHERE setup_items.status = 'ACTIVE'
						AND setup_items.item_code LIKE '%{$keyword}%'
						AND (SELECT (SUM(in_qty)-SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id GROUP BY inventory_stock_card.item_id) IS NULL )z
						
					UNION
					
					SELECT
						id,
						item_code,
						item_name,
						item_description,
						unit_measure,
						brand,
						position,
						model,
						year,
						oem_no,
						size,
						reorder_level,
						qty,
						bin_location,
						mode,
						unit_price,
						category
					FROM (
						SELECT
							z.id,
							z.item_code,
							z.item_name,
							z.item_description,
							z.unit_measure,
							z.brand,
							z.position,
							z.model,
							z.year,
							z.oem_no,
							z.size,
							z.reorder_level,
							z.qty,
							z.bin_location,
							z.mode,
							z.unit_price,
							z.category
						FROM (
							SELECT
								setup_items.id,
								setup_items.item_code,
								setup_items.item_name,
								setup_items.item_description,
								setup_items.unit_measure,
								setup_items.brand,
								setup_items.position,
								setup_items.model,
								setup_items.year,
								setup_items.oem_no,
								setup_items.size,
								setup_items.reorder_level,
								(SUM(inventory_stock_card.in_qty) - SUM(inventory_stock_card.out_qty)) 'qty',
								inventory_stock_card.bin_location,
								inventory_stock_card.mode ,
								unit_price,
								(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) AS 'category'
							FROM inventory_stock_card
							LEFT JOIN setup_items
							ON (inventory_stock_card.item_id = setup_items.id)
							WHERE setup_items.status = 'ACTIVE'
							AND setup_items.item_code LIKE '%{$keyword}%'
							GROUP BY inventory_stock_card.item_id,inventory_stock_card.bin_location)z
					)m
				)a";
		/*$sql = "SELECT
					setup_items.id,
					setup_items.item_code,
					setup_items.item_name,
					setup_items.item_description,
					setup_items.unit_measure,
					setup_items.brand,
					setup_items.position,
					setup_items.model,
					setup_items.year,
					setup_items.oem_no,
					setup_items.size,
					setup_items.reorder_level,
					setup_items.status,
					(SELECT (SUM(inventory_stock_card.in_qty) - SUM(inventory_stock_card.out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id GROUP BY inventory_stock_card.mode) 'qty',
					(SELECT bin_location FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id GROUP BY inventory_stock_card.mode) 'bin_location',
					(SELECT mode FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id GROUP BY inventory_stock_card.mode) 'mode',
					setup_items.unit_price,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category'
				FROM setup_items
				WHERE setup_items.item_code LIKE '%{$keyword}%'
				AND setup_items.status = 'ACTIVE'";*/
		/*$sql = "SELECT
					*,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category'
				FROM setup_items
				WHERE item_code like '%{$keyword}%'
				AND status = 'ACTIVE'";*/
		$result = $this->db->query($sql);

		if($result->num_rows() > 0)
		{
			return $result->result_array();
		}
	}

	public function get_item_by_desc_setup($keyword){
		$year = date('Y');

		$sql = "SELECT
					setup_items.id,
					setup_items.item_code,
					setup_items.item_name,
					setup_items.item_description,
					setup_items.unit_measure,
					setup_items.brand,
					setup_items.position,
					setup_items.model,
					setup_items.year,
					setup_items.oem_no,
					setup_items.size,
					setup_items.reorder_level,
					setup_items.status,
					setup_items.unit_price,
					setup_items.cost_goods,
					setup_items.supplier,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category'
				FROM setup_items
				WHERE setup_items.status = 'ACTIVE'
				AND setup_items.item_description LIKE '%{$keyword}%'";

		/*$sql = "SELECT
					*,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category'
				FROM setup_items
				WHERE item_description LIKE '%{$keyword}%'
				AND status = 'ACTIVE'";*/
		$result = $this->db->query($sql);

		/*print_r($sql);*/

		if($result->num_rows() > 0)
		{
			return $result->result_array();
		}
	}

	public function get_item_by_desc($keyword){
		$year = date('Y');

		$sql = "SELECT 
					id,
					item_code,
					item_name,
					item_description,
					unit_measure,
					brand,
					position,
					model,
					year,
					oem_no,
					size,
					reorder_level,
					qty,
					bin_location,
					mode,
					unit_price,
					category
				FROM (
					SELECT
						z.id,
						z.item_code,
						z.item_name,
						z.item_description,
						z.unit_measure,
						z.brand,
						z.position,
						z.model,
						z.year,
						z.oem_no,
						z.size,
						z.reorder_level,
						z.qty,
						z.bin_location,
						z.mode,
						z.unit_price,
						z.category
					FROM (
						SELECT
							id,
							item_code,
							item_name,
							item_description,
							unit_measure,
							brand,
							position,
							model,
							YEAR,
							oem_no,
							size,
							reorder_level,
							'' AS 'qty',
							'' AS 'bin_location',
							'' AS 'mode',
							unit_price,
							(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) AS 'category'
						FROM setup_items
						WHERE setup_items.status = 'ACTIVE'
						AND setup_items.item_description LIKE '%{$keyword}%'
						AND (SELECT (SUM(in_qty)-SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id GROUP BY inventory_stock_card.item_id) IS NULL )z
						
					UNION
					
					SELECT
						id,
						item_code,
						item_name,
						item_description,
						unit_measure,
						brand,
						position,
						model,
						year,
						oem_no,
						size,
						reorder_level,
						qty,
						bin_location,
						mode,
						unit_price,
						category
					FROM (
						SELECT
							z.id,
							z.item_code,
							z.item_name,
							z.item_description,
							z.unit_measure,
							z.brand,
							z.position,
							z.model,
							z.year,
							z.oem_no,
							z.size,
							z.reorder_level,
							z.qty,
							z.bin_location,
							z.mode,
							z.unit_price,
							z.category
						FROM (
							SELECT
								setup_items.id,
								setup_items.item_code,
								setup_items.item_name,
								setup_items.item_description,
								setup_items.unit_measure,
								setup_items.brand,
								setup_items.position,
								setup_items.model,
								setup_items.year,
								setup_items.oem_no,
								setup_items.size,
								setup_items.reorder_level,
								(SUM(inventory_stock_card.in_qty) - SUM(inventory_stock_card.out_qty)) 'qty',
								inventory_stock_card.bin_location,
								inventory_stock_card.mode ,
								unit_price,
								(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) AS 'category'
							FROM inventory_stock_card
							LEFT JOIN setup_items
							ON (inventory_stock_card.item_id = setup_items.id)
							WHERE setup_items.status = 'ACTIVE'
							AND setup_items.item_description LIKE '%{$keyword}%'
							GROUP BY inventory_stock_card.item_id,inventory_stock_card.bin_location)z
					)m
				)a";
		/*$sql = "SELECT
					setup_items.id,
					setup_items.item_code,
					setup_items.item_name,
					setup_items.item_description,
					setup_items.unit_measure,
					setup_items.brand,
					setup_items.position,
					setup_items.model,
					setup_items.year,
					setup_items.oem_no,
					setup_items.size,
					setup_items.reorder_level,
					setup_items.status,
					(SELECT (SUM(inventory_stock_card.in_qty) - SUM(inventory_stock_card.out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id GROUP BY inventory_stock_card.mode) 'qty',
					(SELECT bin_location FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id GROUP BY inventory_stock_card.mode) 'bin_location',
					(SELECT mode FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id GROUP BY inventory_stock_card.mode) 'mode',
					setup_items.unit_price,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category'
				FROM setup_items
				WHERE setup_items.item_description LIKE '%{$keyword}%'
				AND setup_items.status = 'ACTIVE'";*/

		/*$sql = "SELECT
					*,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category'
				FROM setup_items
				WHERE item_description LIKE '%{$keyword}%'
				AND status = 'ACTIVE'";*/
		$result = $this->db->query($sql);

		/*print_r($sql);*/

		if($result->num_rows() > 0)
		{
			return $result->result_array();
		}
	}

	public function get_specific_item($id){
		$year = date('Y');

		/*$sql = "SELECT
					*,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '1' AND inventory_stock_card.year = '{$year}') AS 'main_qty',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '2' AND inventory_stock_card.year = '{$year}') AS 'warehouse_qty',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '3' AND inventory_stock_card.year = '{$year}') AS 'branch_qty',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '4' AND inventory_stock_card.year = '{$year}') AS 'branch_qty2',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '5' AND inventory_stock_card.year = '{$year}') AS 'branch_qty3',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '6' AND inventory_stock_card.year = '{$year}') AS 'branch_qty4',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '7' AND inventory_stock_card.year = '{$year}') AS 'branch_qty5',
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '8' AND inventory_stock_card.year = '{$year}') AS 'branch_qty6'
					#(SELECT po_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price',
					#(SELECT selling_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'selling_price',
					#(SELECT cash_si_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_si_price',
					#(SELECT cash_dr_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'cash_dr_price',
					#(SELECT bundled_price FROM setup_items_price WHERE setup_items_price.item_id = setup_items.id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'bundled_price'
				FROM setup_items
				WHERE id = '{$id}'";*/
		$sql = "SELECT
					inventory_stock_card.item_id,
					(SELECT item_description FROM setup_items WHERE setup_items.id = inventory_stock_card.item_id) 'item_description',
					(SUM(in_qty) - SUM(out_qty)) 'qty',
					inventory_stock_card.mode
				FROM inventory_stock_card
				WHERE inventory_stock_card.item_id = '{$id}'
				GROUP BY inventory_stock_card.item_id,inventory_stock_card.mode";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_specific_item_desc($item_desc){
		$year = date('Y');

		$sql = "SELECT
					setup_items.id 'item_id',
					setup_items.item_description,
					(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id GROUP BY inventory_stock_card.mode) 'qty',
					(SELECT mode FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id GROUP BY inventory_stock_card.mode) 'mode'
				FROM setup_items
				WHERE setup_items.item_description LIKE '%{$item_desc}%'
				AND setup_items.status = 'ACTIVE'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_stock_card($arg){
		$id = $arg['id'];
		$branch_id = $arg['branch_id'];
		$year = date('Y');

		$this->db->select("
							*,
							(IF(trans_type = 'RECEIVING',(SELECT price FROM receiving_details WHERE receiving_id = trans_id AND receiving_details.item_id = inventory_stock_card.item_id ORDER BY receiving_details.receiving_id DESC LIMIT 1),'0.00')) AS 'cost_price',
							(IF(trans_type = 'SALES',(SELECT unit_price FROM sales_details WHERE sales_id = trans_id AND sales_details.item_id = inventory_stock_card.item_id),'0.00')) AS 'selling_price',
							(IF(trans_type = 'SALES',(SELECT sales.reference_no FROM sales_details LEFT JOIN sales ON (sales.id = sales_details.sales_id) WHERE sales_id = trans_id AND sales_details.item_id = inventory_stock_card.item_id),'')) AS 'reference_no',
							(SELECT bundled_price FROM setup_items_price WHERE inventory_stock_card.item_id = setup_items_price.item_id ORDER BY date_added DESC LIMIT 1) 'bundled_price',
							(SELECT price FROM receiving_details WHERE receiving_details.item_id = inventory_stock_card.item_id AND receiving_details.price > '0' ORDER BY receiving_details.receiving_id DESC LIMIT 1) 'price'
							");
		$this->db->from('inventory_stock_card');
		$this->db->where('branch_id',$branch_id);
		$this->db->where('item_id',$id);
		$this->db->where('year',$year);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_main_id($id){
		$this->db->select("*,(SELECT CONCAT(lastname,', ',firstname,' ',middlename) FROM setup_users WHERE setup_users.id = sales.sales_agent_id) 'sales_agent',(SELECT branch_name FROM setup_branches WHERE id = trans_branch) AS 'trans_branch'");
		$this->db->from('sales');
		$this->db->where('id',$id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->row_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_detail_id($id){
		$sql = "SELECT
					*,sales.reference_no,
					(SELECT item_code FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'item_code',
					(SELECT item_name FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'item_name',
					(SELECT unit_measure FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'unit_measure',
					(SELECT price FROM receiving_details WHERE receiving_details.item_id = sales_details.item_id AND receiving_details.price > '0' ORDER BY receiving_details.receiving_id DESC LIMIT 1) 'price',
					(SELECT selling_price FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'selling_price',
					(SELECT cash_si_price FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'cash_si_price',
					(SELECT particulars FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'particulars'
				FROM sales_details
				LEFT JOIN sales
				ON (sales_details.sales_id = sales.id)
				WHERE sales_id = '{$id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_bundled_id($id){
		$sql = "SELECT
					*
				FROM sales_details_bundled
				WHERE sales_id = '{$id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_reference_no($ref_no){
		$this->db->select("id");
		$this->db->from('sales');
		$this->db->where('status <>','CANCELLED');
		$this->db->where('reference_no',$ref_no);
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			if(!empty($row['id'])){
				return $row['id'];
			}else{
				return 0;
			}
		}
	}

	public function get_item_brands(){
		$this->db->select('*');
		$this->db->from('setup_items');
		$this->db->where('status','ACTIVE');
		$this->db->group_by('brand');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_item_brand($brand){
		$this->db->select("*,(SELECT category_name FROM setup_category WHERE id = category_id) 'category'");
		$this->db->from('setup_items');
		$this->db->where('status','ACTIVE');
		$this->db->where('brand',$brand);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function merge_save($arg){
		$item_id = $arg['item_id'];
		$data = $arg['data'];
		$branch_id = $arg['branch_id'];

		foreach($data as $row){
			$update = array(
				'status' => 'INACTIVE'
			);
			$this->db->where('id',$row['item_id']);
			$this->db->update('setup_items',$update);

			$update = array(
				'item_id' => $item_id
			);
			$this->db->where('item_id',$row['item_id']);
			//$this->db->where('branch_id',$branch_id);
			$this->db->update('inventory_stock_card',$update);
		}

		return true;
	}

	public function get_rack_keyword($arg){
		$branch = $arg['branch'].'-';
		$branch2 = $arg['branch'].' ';
		$bin_location = $arg['bin_location'];

		$keyword = $branch.$bin_location.'%';
		$keyword2 = $branch2.$bin_location.'%';

		$sql = "SELECT
					z.item_id,
					z.item_code,
					z.item_name,
					z.item_description,
					z.unit_measure,
					z.brand,
					z.position,
					z.model,
					z.year,
					z.oem_no,
					z.size,
					z.reorder_level,
					z.qty,
					z.bin_location,
					z.mode,
					z.unit_price,
					z.category
				FROM (
					SELECT
						inventory_stock_card.item_id,
						setup_items.item_code,
						setup_items.item_name,
						setup_items.item_description,
						setup_items.unit_measure,
						setup_items.brand,
						setup_items.position,
						setup_items.model,
						setup_items.year,
						setup_items.oem_no,
						setup_items.size,
						setup_items.reorder_level,
						(SUM(inventory_stock_card.in_qty) - SUM(inventory_stock_card.out_qty)) 'qty',
						inventory_stock_card.bin_location,
						inventory_stock_card.mode ,
						unit_price,
						(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) AS 'category'
					FROM inventory_stock_card
					LEFT JOIN setup_items
					ON (inventory_stock_card.item_id = setup_items.id)
					WHERE setup_items.status = 'ACTIVE'
					AND (inventory_stock_card.bin_location LIKE '%{$keyword}%' OR inventory_stock_card.bin_location LIKE '{$keyword2}')
					GROUP BY inventory_stock_card.item_id,inventory_stock_card.bin_location) z";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function save_level($arg){
		$insert = array(
					'level_name' => $arg['level_name']
			);
		$this->db->insert('setup_level',$insert);

		$id = $this->db->insert_id();

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $arg['level_name'],
				'3' => date('Y-m-d'),
				'4' => 'LEVEL SETUP',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);	

		return true;	
	}

	public function get_level_data(){
		$sql = "SELECT
					*
				FROM setup_level
				WHERE status = 'ACTIVE'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function delete_level($arg){
		$update = array(
				'status' => 'INACTIVE'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_level',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'LEVEL SETUP',
				'5' => 'DELETE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function get_level($id){
		$this->db->select('*');
		$this->db->from('setup_level');
		$this->db->where('id',$id);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function update_level($arg){
		$update = array(
				'level_name' => $arg['level_name']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_level',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => $arg['level_name'],
				'3' => date('Y-m-d'),
				'4' => 'LEVEL SETUP',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;

	}

	public function update_bin($arg){
		$item_id = $arg['item_id'];
		$old_bin = $arg['old_bin'];
		$mode = $arg['mode'];
		$new_bin = $arg['new_bin'];

		$sql = "SELECT trans_id,trans_type FROM inventory_stock_card WHERE item_id = '{$item_id}' AND mode = '{$mode}' AND bin_location = '{$old_bin}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				if($row['trans_type'] == 'RECEIVING'){
					$up = array(
						'bin_location' => $new_bin
					);
					$this->db->where('receiving_id',$row['trans_id']);
					$this->db->where('item_id',$item_id);
					$this->db->update('receiving_details',$up);
				}elseif($row['trans_type'] == 'WITHDRAW'){
					$up = array(
						'bin_location' => $new_bin
					);
					$this->db->where('trans_id',$row['trans_id']);
					$this->db->where('item_id',$item_id);
					$this->db->update('withdraw_details',$up);
				}
			}
		}

		$update = array(
			'bin_location' => $new_bin
		);
		$this->db->where('item_id',$item_id);
		$this->db->where('mode',$mode);
		$this->db->where('bin_location',$old_bin);
		$this->db->update('inventory_stock_card',$update);

		return true;
	}

	public function get_floor($id){
		$sql = "SELECT * FROM setup_floor WHERE status = 'ACTIVE' AND id = '{$id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function save_floor($arg){
		$insert = array(
					'branch_code' => $arg['branch_code'],
					'floor_name' => $arg['floor_name']
			);
		$this->db->insert('setup_floor',$insert);

		$id = $this->db->insert_id();

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $arg['floor_name'],
				'3' => date('Y-m-d'),
				'4' => 'FLOOR SETUP',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);	

		return true;	
	}
	
	public function delete_floor($arg){
		$update = array(
				'status' => 'INACTIVE'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_floor',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'FLOOR SETUP',
				'5' => 'DELETE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function update_floor($arg){
		$update = array(
				'branch_code' => $arg['branch_code'],
				'floor_name' => $arg['floor_name']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_floor',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => $arg['floor_name'],
				'3' => date('Y-m-d'),
				'4' => 'FLOOR SETUP',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;

	}

	public function get_rack($id){
		$sql = "SELECT * FROM setup_rack WHERE status = 'ACTIVE' AND id = '{$id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function save_rack($arg){
		$insert = array(
					'floor_id' => $arg['floor_id'],
					'branch_code' => $arg['branch_code'],
					'floor_no' => $arg['floor_no'],
					'rack_no' => $arg['rack_no'],
					'bin' => $arg['bin']
			);
		$this->db->insert('setup_rack',$insert);

		$id = $this->db->insert_id();

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $arg['rack_no'],
				'3' => date('Y-m-d'),
				'4' => 'RACK SETUP',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);	

		return true;	
	}
	
	public function delete_rack($arg){
		$update = array(
				'status' => 'INACTIVE'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_rack',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'RACK SETUP',
				'5' => 'DELETE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function update_rack($arg){
		$update = array(
				'floor_id' => $arg['floor_id'],
				'branch_code' => $arg['branch_code'],
				'floor_no' => $arg['floor_no'],
				'rack_no' => $arg['rack_no'],
				'bin' => $arg['bin']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_rack',$update);

		//event logs
		$arg = array(
				'1' => $arg['id'],
				'2' => $arg['floor_id'].'-'.$arg['branch_code'].'-'.$arg['floor_no'].'-'.$arg['rack_no'].'-'.$arg['bin'],
				'3' => date('Y-m-d'),
				'4' => 'RACK SETUP',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;

	}

	public function get_item_by_category_customize($category,$brand){
		$where = "";
		if(!empty($brand)){
			$where = "AND brand = '{$brand}'";
		}
		
		$sql = "SELECT
					setup_items.id,
					setup_items.item_code,
					setup_items.item_name,
					setup_items.item_description,
					setup_items.unit_measure,
					setup_items.brand,
					setup_items.position,
					setup_items.model,
					setup_items.year,
					setup_items.oem_no,
					setup_items.size,
					setup_items.reorder_level,
					setup_items.status,
					setup_items.unit_price,
					(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) 'category'
				FROM setup_items
				WHERE status = 'ACTIVE'
				AND category_id = '{$category}'
				{$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_upload_item(){
		$sql = "SELECT * FROM upload_item_temp WHERE item_id <> '0'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function update_upload($arg){
		$data = $arg['data'];

		foreach($data as $row){
			$update = array(
				'item_code' => $row['item_code'],
				'item_description' => $row['item_description'],
				'unit_price' => str_replace(',','',$row['price']),
				'unit_measure' => $row['unit_measure'],
				'model' => $row['model'],
				'year' => $row['year'],
				'brand' => $row['brand'],
				'oem_no' => $row['oem_no'],
				'position' => $row['position'],
				'size' => $row['size'],
				'cost_goods' => str_replace(',','',$row['cost_goods']),
				'supplier' => $row['supplier']
			);
			$this->db->where('id',$row['item_id']);
			$this->db->update('setup_items',$update);
		}

		$this->db->where('item_id >','0');
		$this->db->delete('upload_item_temp');

		return true;
	}

	public function save_upload($arg){
		$data = $arg['data'];

		foreach($data as $row){
			$item_code = !empty($row['item_code']) ? str_replace('-','-',$row['item_code'])." ": '';
			$oem_no = $row['oem_no'] !== '' ? str_replace('-','',$row['oem_no'])." ": '';
			$item_name = $row['item_description'] !== '' ? $row['item_description']." ": '';
			$model = $row['model'] !== '' ? $row['model']." ": '';
			$year = $row['year'] !== '' ? $row['year']." ": '';
			$position = $row['position'] !== '' ? $row['position']." ": '';
			$size = $row['size'] !== '' ? $row['size']." ": '';
			$brand = $row['brand'] !== '' ? $row['brand']." ": '';

			$item_desc = rtrim($item_code.$oem_no.$item_name.$model.$year.$position.$size.$brand);

			$insert = array(
				'item_code' => $item_code,
				'item_name' => $item_name,
				'item_description' => $item_desc,
				'unit_price' => str_replace(',','',$row['price']),
				'unit_measure' => $row['unit_measure'],
				'model' => $model,
				'year' => $year,
				'brand' => $brand,
				'oem_no' => $oem_no,
				'position' => $position,
				'size' => $size,
				'cost_goods' => str_replace(',','',$row['cost_goods']),
				'supplier' => $row['supplier']
			);
			$this->db->insert('setup_items',$insert);
		}

		$this->db->where('item_id','0');
		$this->db->delete('upload_item_temp');

		return true;
	}

	public function update_item_price($arg){
		$item_id = $arg['item_id'];
		$price = str_replace(',','',$arg['price']);

		$update = array(
			'unit_price' => $price
		);
		$this->db->where('id',$item_id);
		$this->db->update('setup_items',$update);

		return true;
	}

	public function get_cost_goods(){
		$sql = "SELECT * FROM cost_goods_temp WHERE item_id <> '0'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function save_cost_goods($arg){
		$data = $arg['data'];

		foreach($data as $row){
			$item_id = $row['item_id'];

			$update = array(
				'cost_goods' => str_replace(',','',$row['cost_goods']),
				'supplier' => $row['supplier']
			);
			$this->db->where('id',$item_id);
			$this->db->update('setup_items',$update);
			
		}

		$sql = "TRUNCATE TABLE cost_goods_temp;";
		$this->db->query($sql);

		return true;
	}
}