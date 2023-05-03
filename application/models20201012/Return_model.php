<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Return_model extends CI_Model {
	
	public function __construct(){
		parent :: __construct();
	}

	public function get_last_return_no($branch_id){
		$sql = "SELECT trans_no 'maxrr'
				FROM returns
				WHERE branch_id = '{$branch_id}'
				AND trans_no <> ''
				ORDER BY id DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_returns($arg){
		$branch_id = $arg['branch_id'];
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];
		$type = $arg['type'];

		$where1 = "";
		if($type != ''){
			$where1 = " AND reference_type = '{$type}'";
		}

		$trans_no = "";
		$trans_date = "";
		switch($type){
			case 'RECEIVING':
				$trans_no = "(SELECT receiving_number FROM receiving WHERE receiving.id = returns.reference_id) AS 'reference_no',";
				$trans_date = "(SELECT trans_date FROM receiving WHERE receiving.id = returns.reference_id) AS 'reference_date'";
				break;
			case 'SALES':
				$trans_no = "(SELECT sales_order_no FROM sales WHERE sales.id = returns.reference_id) AS 'reference_no',";
				$trans_date = "(SELECT sales_order_date FROM sales WHERE sales.id = returns.reference_id) AS 'reference_date'";
				break;
		}

		$sql = "SELECT 
					*,
					(SELECT supplier_name FROM setup_suppliers WHERE setup_suppliers.id = returns.supplier_id) AS 'supplier_name',
					(SELECT customer_name FROM setup_customer WHERE setup_customer.id = returns.customer_id) AS 'customer_name',
					{$trans_no}
					{$trans_date}
				FROM returns
				WHERE branch_id = '{$branch_id}'
				AND trans_date BETWEEN '{$date_from}' AND '{$date_to}'
				{$where1}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_main_id($arg){
		$id = $arg['id'];

		$sql = "SELECT
					*,
					(SELECT supplier_name FROM setup_suppliers WHERE setup_suppliers.id = returns.supplier_id) AS 'supplier_name',
					(SELECT customer_name FROM setup_customer WHERE setup_customer.id = returns.customer_id) AS 'customer_name',
					IF(reference_type = 'RECEIVING',(SELECT po_number FROM receiving LEFT JOIN purchases ON (receiving.purchase_id = purchases.id) WHERE receiving.id = returns.reference_id),'') 'po_no'
				FROM returns
				WHERE id = '{$id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->row_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_detail_id($arg){
		$id = $arg['id'];
		$ref_type = $arg['ref_type'];
		$ref_id = $arg['ref_id'];

		$sql = "SELECT 
					*,
					(SELECT item_name FROM setup_items WHERE setup_items.id = return_details.item_id) AS 'item_name',
					(SELECT unit_measure FROM setup_items WHERE setup_items.id = return_details.item_id) AS 'unit_measure',
					(SELECT item_code FROM setup_items WHERE setup_items.id = return_details.item_id) AS 'item_code'
				FROM return_details
				WHERE return_id = '{$id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_trans_main($arg){
		$type = $arg['type'];
		$branch_id = $arg['branch_id'];

		$sql = "";
		switch($type){
			case 'RECEIVING':
				$sql = "SELECT
							*,
							receiving_number AS 'trans_no',
							supplier_id AS 'name_id',
							(SELECT supplier_name FROM setup_suppliers WHERE id = supplier_id) AS 'name',
							si_number
						FROM receiving
						WHERE (status = 'RECEIVED' OR status = 'PARTIAL')
						AND type = 'PO'
						AND branch_id_to = '{$branch_id}'";
				break;
			case 'SALES':
				$sql = "SELECT
							*,
							sales_order_no AS 'trans_no',
							sales_order_date AS 'trans_date',
							customer_id AS 'name_id',
							(SELECT customer_name FROM setup_customer WHERE id = customer_id) AS 'name',
							reference_no AS 'si_number'
						FROM sales
						WHERE status = 'APPROVED'
						";
				break;
		}
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function item_details($arg){
		$type = $arg['type'];
		$reference_id = $arg['reference_id'];
		$branch_id = $arg['branch_id'];

		$sql = "";
		switch($type){
			case 'RECEIVING':
				$sql = "SELECT
							*,
							'0.00' AS 'vat_sales',
							'0.00' AS 'vat',
							(SELECT item_name FROM setup_items WHERE setup_items.id = receiving_details.item_id) AS 'item_name',
							(SELECT unit_measure FROM setup_items WHERE setup_items.id = receiving_details.item_id) AS 'unit_measure',
							(SELECT item_code FROM setup_items WHERE setup_items.id = receiving_details.item_id) AS 'item_code',
							'NO' AS 'is_bundled'
						FROM receiving_details
						WHERE receiving_id = '{$reference_id}'";
				break;
			case 'SALES':
				$sql = "SELECT
							*,
							unit_price AS 'price',
							(SELECT item_name FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'item_name',
							(SELECT unit_measure FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'unit_measure',
							(SELECT item_code FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'item_code',
							is_bundled
						FROM sales_details
						WHERE sales_id = '{$reference_id}'";
				break;
		}
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function sub_details($reference_id){
		$sql = "SELECT
					*
				FROM sales_details_bundled
				WHERE sales_id = '{$reference_id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function return_save($arg){
		$type = $arg['type'];
		$data = $arg['data'];
		$branch_id = $arg['branch_id'];
		$reference_id = $arg['reference_id'];

		$date_purchased = "";
		if(!empty($arg['date_purchased'])){
			$date_purchased = date('Y-m-d',strtotime($arg['date_purchased']));
		}

		$last_rr_no = $this->get_last_return_no($branch_id);

		$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_rr_no[0]['maxrr']."',7,LENGTH('".$last_rr_no[0]['maxrr']."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'rr_no'";
		$query = $this->db->query($sql);

		$lastrrno = "";
		foreach($query->result_array() as $row){
			$lastrrno = 'RX-'.date('m').'-'.$row['rr_no'].'-'.date('Y').'-'.$branch_id;
		}

		$insert = "";
		switch($type){
			case 'RECEIVING':
				$insert = array(
							'trans_date' => $arg['trans_date'],
							'supplier_id' => $arg['name_id'],
							'reference_id' => $reference_id,
							'reference_type' => $type,
							'orig_total_amount' => $arg['total_amount'],
							'branch_id' => $branch_id,
							'remarks' => $arg['remarks'],
							'date_purchased' => $date_purchased
					);
				break;
			case 'SALES':
				$insert = array(
							'trans_date' => $arg['trans_date'],
							'customer_id' => $arg['name_id'],
							'reference_id' => $reference_id,
							'reference_type' => $type,
							'orig_total_amount' => $arg['total_amount'],
							'branch_id' => $branch_id,
							'remarks' => $arg['remarks'],
							'date_purchased' => $date_purchased
					);
				break;
		}
		$this->db->insert('returns',$insert);

		$id = $this->db->insert_id();

		foreach($data as $row){
			if($row['return_qty'] > 0){
				if($row['bundled'] != ""){
					$row['price'] = str_replace(',','',$row['price']);
					$row['discount_amount'] = str_replace(',','',$row['discount_amount']);

					$new_qty = $row['qty'] - $row['return_qty'];
					$new_amount = ($row['price'] - $row['discount_amount']) * $new_qty;

					$insert = array(
									'return_id' => $id,
									'item_id' => $row['item_id'],
									'orig_qty' => $row['qty'],
									'return_qty' => $row['return_qty'],
									'new_qty' => $new_qty,
									'price' => $row['price'],
									'discount_percentage' => $row['discount_percentage'],
									'discount_amount' => $row['discount_amount'],
									'orig_total_amount' => $row['net_total'],
									'new_total_amount' => round($new_amount,2),
									'reason' => $row['reason'],
									'is_bundled' => $row['bundled']
					);
					$this->db->insert('return_details',$insert);
				}elseif($row['bundled'] == ""){
					$insert = array(
									'return_id' => $id,
									'item_id' => $row['itemids'],
									'item_id_bundled' => $row['item_id'],
									'item_name_bundled' => $row['desc']
						);
					$this->db->insert('return_details_bundled',$insert);
				}
			}
		}
		

		$sql = "SELECT
					SUM(new_total_amount) AS 'new_amount'
				FROM return_details
				WHERE return_id = '{$id}'";
		$query = $this->db->query($sql);

		$new_total = 0;
		foreach($query->result_array() as $row){
			$new_total = $row['new_amount'];
		}

		$update = array(
					'trans_no' => $lastrrno,
					'new_total_amount' => $new_total
			);
		$this->db->where('id',$id);
		$this->db->update('returns',$update);

		$name = "";
		switch($type){
			case 'RECEIVING':
				$sql = "UPDATE receiving SET remarks = CONCAT(remarks,'  RET/EX'),has_return = '1' WHERE id = '{$reference_id}'";
				$this->db->query($sql);

				$sql = "UPDATE purchase_summary SET remarks = CONCAT(remarks,'  RET/EX') WHERE rr_id = '{$reference_id}'";
				$this->db->query($sql);

				$name = $this->site_m->get_row('setup_suppliers',array('id' => $arg['name_id']));
				break;
			case 'SALES':
				$sql = "UPDATE sales SET remarks = CONCAT(remarks,'  RET/EX'),has_return = '1' WHERE id = '{$reference_id}'";
				$this->db->query($sql);

				$sql = "UPDATE sales_summary SET remarks = CONCAT(remarks,'  RET/EX') WHERE trans_id = '{$reference_id}'";
				$this->db->query($sql);

				$name = $this->site_m->get_row('setup_customer',array('id' => $arg['name_id']));
				break;
		}

		$branch = $this->site_m->get_row('setup_branches',array('id' => $branch_id));

		foreach($data as $row){
			if($row['return_qty'] > 0){
				$row['price'] = str_replace(',','',$row['price']);
				$item_id = $row['item_id'];
				switch($type){
					case 'RECEIVING':
						$in = array(
											'item_id' => $row['item_id'],
											'trans_no' => $lastrrno,
											'trans_type' => 'RETURN '.$type,
											'trans_id' => $id,
											'out_qty' => $row['return_qty'],
											'branch_id' => $branch_id,
											'supplier_id' => $arg['name_id'],
											'supplier_name' => $name->supplier_name,
											'trans_date' => $arg['trans_date'],
											'year' => date('Y')
							);
						$this->db->insert('inventory_stock_card',$in);
						break;
					case 'SALES':
						if($row['bundled'] == 'NO'){
							$in = array(
												'item_id' => $row['item_id'],
												'trans_no' => $lastrrno,
												'trans_type' => 'RETURN '.$type,
												'trans_id' => $id,
												'in_qty' => $row['return_qty'],
												'branch_id' => $branch_id,
												'customer_id' => $arg['name_id'],
												'customer_name' => $name->customer_name,
												'trans_date' => $arg['trans_date'],
												'year' => date('Y')
								);
							$this->db->insert('inventory_stock_card',$in);
						}elseif($row['bundled'] == 'YES'){
							$sq = "SELECT * FROM sales_details_bundled WHERE sales_id = '{$reference_id}' AND item_id = '{$item_id}'";
							$qr = $this->db->query($sq);

							if($qr->num_rows() > 0){
								foreach($qr->result_array() as $r){
									$in = array(
														'item_id' => $r['item_id_bundled'],
														'trans_no' => $lastrrno,
														'trans_type' => 'RETURN '.$type,
														'trans_id' => $id,
														'in_qty' => $row['return_qty'],
														'branch_id' => $branch_id,
														'customer_id' => $arg['name_id'],
														'customer_name' => $name->customer_name,
														'trans_date' => $arg['trans_date'],
														'year' => date('Y')
										);
									$this->db->insert('inventory_stock_card',$in);
								}
							}
						}
						break;
				} 
			}
		}

		foreach($data as $row){
			$return_qty = $row['return_qty'];
			if($row['return_qty'] > 0){
				$item_id = $row['item_id'];
				switch($type){
					case 'RECEIVING':
						$sq = "UPDATE receiving_details SET return_qty = return_qty + '{$return_qty}' WHERE receiving_id = '{$reference_id}' AND item_id = '{$item_id}'";
						$this->db->query($sq);

						/*$sq = "UPDATE receiving_details SET qty = qty - '{$return_qty}' WHERE receiving_id = '{$reference_id}' AND item_id = '{$item_id}'";
						$this->db->query($sq);

						$sq = "UPDATE receiving_details SET total_price = ((price - discount_amount) * qty) WHERE receiving_id = '{$reference_id}' AND item_id = '{$item_id}'";
						$this->db->query($sq);

						$sq = "UPDATE inventory SET qty = qty - '{$return_qty}' WHERE item_id = '{$item_id}' AND branch_id = '{$branch_id}'";
						$this->db->query($sq);*/
						break;
					case 'SALES':
						$sq = "UPDATE sales_details SET return_qty = return_qty + '{$return_qty}' WHERE sales_id = '{$reference_id}' AND item_id = '{$item_id}'";
						$this->db->query($sq);

						/*$sq = "UPDATE sales_details SET qty = qty - '{$return_qty}' WHERE sales_id = '{$reference_id}' AND item_id = '{$item_id}'";
						$this->db->query($sq);

						$sq = "UPDATE sales_details SET total_price = ((unit_price - discount_amount) * qty) WHERE sales_id = '{$reference_id}' AND item_id = '{$item_id}'";
						$this->db->query($sq);

						$sq = "UPDATE sales_details SET vat_sales = ROUND(((qty * unit_price) / 1.12),2) WHERE sales_id = '{$reference_id}' AND item_id = '{$item_id}'";
						$this->db->query($sq);

						$sq = "UPDATE sales_details SET vat = ((qty * unit_price) - vat_sales) WHERE sales_id = '{$reference_id}' AND item_id = '{$item_id}'";

						if($row['bundled'] == 'NO'){
							$sq = "UPDATE inventory SET qty = qty + '{$return_qty}' WHERE item_id = '{$item_id}' AND branch_id = '{$branch_id}'";
							$this->db->query($sq);
						}elseif($row['bundled'] == 'YES'){
							$sq = "SELECT * FROM sales_details_bundled WHERE sales_id = '{$reference_id}' AND item_id = '{$item_id}'";
							$qr = $this->db->query($sq);

							if($qr->num_rows() > 0){
								foreach($qr->result_array() as $r){
									$itemid = $r['item_id_bundled'];
									$s = "UPDATE inventory SET qty = qty + '{$return_qty}' WHERE item_id = '{$itemid}' AND branch_id = '{$branch_id}'";
									$this->db->query($s);
								}
							}
						}*/
						break;
				}
			}
		}

		/*switch($type){
			case 'RECEIVING':
				$sql = "SELECT
							SUM(total_price) AS 'total_price'
						FROM receiving_details
						WHERE receiving_id = '{$reference_id}'";
				$query = $this->db->query($sql);

				$tot = 0;
				foreach($query->result_array() as $row){
					$tot = $row['total_price'];
				}

				$sql = "UPDATE receiving SET total_amount = '{$tot}' WHERE id = '{$reference_id}'";
				$this->db->query($sql);

				$sql = "UPDATE purchase_summary SET rr_total_amount = '{$tot}' WHERE rr_id = '{$reference_id}'";
				$this->db->query($sql);
				break;
			case 'SALES':
				$sql = "SELECT
							SUM(total_price) AS 'total_price',
							SUM(vat) AS 'total_vat',
							SUM(vat_sales) AS 'total_vat_sales',
							SUM(unit_price * qty) AS 'total_gross',
							SUM(discount_amount * qty) AS 'total_discount',
							SUM((unit_price - discount_amount) * qty) AS 'total_net'
						FROM sales_details
						WHERE sales_id = '{$reference_id}'";
				$query = $this->db->query($sql);

				$total_amount = 0;
				$total_vat = 0;
				$total_vat_sales = 0;
				$total_gross = 0;
				$total_discount = 0;
				foreach($query->result_array() as $row){
					$total_amount = $row['total_price'];
					$total_vat = $row['total_vat'];
					$total_vat_sales = $row['total_vat_sales'];
					$total_gross = $row['total_gross'];
					$total_discount = $row['total_discount']; 
				}

				$update = array(
							'total_vat_sales' => $total_vat_sales,
							'total_vat' => $total_vat,
							'total_amount' => $total_amount,
							'balance' => $total_amount,
							'has_return' => '1'
					);
				$this->db->where('id',$reference_id);
				$this->db->update('sales',$update);

				$update = array(
							'total_vat_sales' => $total_vat_sales,
							'total_vat' => $total_vat,
							'total_gross' => $total_gross,
							'total_discount' => $total_discount,
							'total_amount' => $total_amount,
							'balance' => $total_amount
					);
				$this->db->where('trans_id',$reference_id);
				$this->db->update('sales_summary',$update);
				break;
		}*/

		switch($type){
			case 'SALES':
				$this->db->select('*');
				$this->db->from('sales');
				$this->db->where('branch_id',$branch_id);
				$this->db->where('id',$reference_id);
				$query = $this->db->get();

				$total_amount = "";
				foreach($query->result_array() as $row){
					$total_amount = $row['total_amount'];
				}

				$this->db->select('*');
				$this->db->from('customer_ledger');
				$this->db->where('customer_id',$arg['name_id']);
				$this->db->where('branch_id',$branch_id);
				$this->db->order_by('id','DESC');
				$this->db->limit(1);
				$query = $this->db->get();

				if($query->num_rows() > 0){
					foreach($query->result_array() as $row){
						$balance = $row['balance'] - $total_amount;

						$insert = array(
									'trans_id' => $id,
									'trans_no' => $lastrrno,
									'trans_date' => $arg['trans_date'],
									'trans_type' => 'RETURN',
									'customer_id' => $arg['name_id'],
									'branch_id' => $branch_id,
									'credit' => $total_amount,
									'debit' => '0',
									'balance' => $balance
							);
						$this->db->insert('customer_ledger',$insert);
					}
				}else{
					$insert = array(
								'trans_id' => $id,
								'trans_no' => $lastrrno,
								'trans_date' => $arg['trans_date'],
								'trans_type' => 'RETURN',
								'customer_id' => $arg['name_id'],
								'branch_id' => $branch_id,
								'credit' => $total_amount,
								'debit' => '0',
								'balance' => $total_amount
						);
					$this->db->insert('customer_ledger',$insert);
				}
				break;
		}

		switch($type){
			case 'RECEIVING':
				//event logs
				$arg = array(
						'1' => $id,
						'2' => $lastrrno,
						'3' => date('Y-m-d'),
						'4' => 'RETURN RECEIVING',
						'5' => 'SAVE',
						'6' => $this->session->userdata('fullname'),
						'7' => $this->session->userdata('userid')
					);
				$this->site_m->create_event_logs($arg);
				break;
			case 'SALES':
				//event logs
				$arg = array(
						'1' => $id,
						'2' => $lastrrno,
						'3' => date('Y-m-d'),
						'4' => 'RETURN SALES',
						'5' => 'SAVE',
						'6' => $this->session->userdata('fullname'),
						'7' => $this->session->userdata('userid')
					);
				$this->site_m->create_event_logs($arg);
				break;
		}

		return true;
		
	}

	public function cancel_return($arg){
		$id = $arg['id'];
		$ref_id = $arg['ref_id'];
		$ref_type = $arg['ref_type'];
		$branch_id = $arg['branch_id'];

		$update = array(
					'status' => 'CANCELLED'
			);
		$this->db->where('id',$id);
		$this->db->update('returns',$update);

		$this->db->select('*');
		$this->db->from('return_details');
		$this->db->where('return_id',$id);
		$query = $this->db->get();

		foreach($query->result_array() as $row){
			$item_id = $row['item_id'];
			$return_qty = $row['return_qty'];
			switch($ref_type){
				case 'RECEIVING':
					$sq = "UPDATE receiving_details SET qty = qty + '{$return_qty}', return_qty = return_qty - '{$return_qty}' WHERE receiving_id = '{$ref_id}' AND item_id = '{$item_id}'";
					$this->db->query($sq);

					$sq = "UPDATE receiving_details SET total_price = ((price - discount_amount) * qty) WHERE receiving_id = '{$ref_id}' AND item_id = '{$item_id}'";
					$this->db->query($sq);

					$sq = "UPDATE inventory SET qty = qty + '{$return_qty}' WHERE item_id = '{$item_id}' AND branch_id = '{$branch_id}'";
					$this->db->query($sq);

					$sq = "UPDATE inventory_stock_card SET out_qty = out_qty - '{$return_qty}' WHERE item_id = '{$item_id}' AND branch_id = '{$branch_id}' AND trans_id = '{$ref_id}' AND trans_type = 'RETURN RECEIVING'";
					$this->db->query($sq);
					break;
				case 'SALES':
					$sq = "UPDATE sales_details SET qty = qty + '{$return_qty}', return_qty = return_qty - '{$return_qty}' WHERE sales_id = '{$ref_id}' AND item_id = '{$item_id}'";
					$this->db->query($sq);

					$sq = "UPDATE sales_details SET total_price = ((unit_price - discount_amount) * qty),vat_sales = ROUND(((qty * unit_price) / 1.12),2) WHERE sales_id = '{$ref_id}' AND item_id = '{$item_id}'";
					$this->db-query($sq);

					$sq = "UPDATE sales_details SET vat = ROUND(((qty * price) - vat_sales),2) WHERE sales_id = '{$ref_id}' AND item_id = '{$item_id}'";
					$this->db->query($sq);

					if($row['is_bundled'] == 'NO'){
						$sq = "UPDATE inventory SET qty = qty - '{$return_qty}' WHERE item_id = '{$item_id}' AND branch_id = '{$branch_id}'";
						$this->db->query($sq);

						$sq = "UPDATE inventory_stock_card SET in_qty = in_qty - '{$return_qty}' WHERE item_id = '{$item_id}' AND branch_id = '{$branch_id}' AND trans_id = '{$ref_id}' AND trans_type = 'RETURN SALES'";
						$this->db->query($sq);
					}elseif($row['is_bundled'] == 'YES'){
						$this->db->select('*');
						$this->db->from('return_details_bundled');
						$this->db->where('item_id',$row['item_id']);
						$this->db->where('return_id',$id);
						$qry = $this->db->get();

						if($qry->num_rows() > 0){
							foreach($qry->result_array() as $rw){
								$itemid = $rw['item_id_bundled'];

								$sq = "UPDATE inventory SET qty = qty - '{$return_qty}' WHERE item_id = '{$itemid}' AND branch_id = '{$branch_id}'";
								$this->db->query($sq);

								$sq = "UPDATE inventory_stock_card SET in_qty = in_qty - '{$return_qty}' WHERE item_id = '{$itemid}' AND branch_id = '{$branch_id}' AND trans_id = '{$ref_id}' AND trans_type = 'RETURN SALES'";
								$this->db->query($sq);
							}
						}
					}
					break;
			}
		}

		switch($ref_type){
			case 'RECEIVING':
				$sql = "SELECT
							SUM(total_price) AS 'total_price'
						FROM receiving_details
						WHERE receiving_id = '{$ref_id}'";
				$query = $this->db->query($sql);

				$tot = 0;
				foreach($query->result_array() as $row){
					$tot = $row['total_price'];
				}

				$sql = "UPDATE receiving SET total_amount = '{$tot}' WHERE receiving_id = '{$ref_id}'";
				$this->db->query($sql);

				$sql = "UPDATE purchase_summary SET rr_total_amount = '{$tot}' WHERE rr_id = '{$ref_id}'";
				$this->db->query($sql);
				break;
			case 'SALES':
				$sql = "SELECT
							SUM(total_price) AS 'total_price',
							SUM(vat) AS 'total_vat',
							SUM(vat_sales) AS 'total_vat_sales'
							SUM(unit_price * qty) AS 'total_gross',
							SUM(discount_amount * qty) AS 'total_discount'";
				$query = $this->db->query($sql);

				$total_amount = 0;
				$total_vat = 0;
				$total_vat_sales = 0;
				$total_gross = 0;
				$total_discount = 0;
				foreach($query->result_array() as $row){
					$total_amount = $row['total_price'];
					$total_vat = $row['total_vat'];
					$total_vat_sales = $row['total_vat_sales'];
					$total_gross = $row['total_gross'];
					$total_discount = $row['total_discount']; 
				}

				$update = array(
							'total_vat_sales' => $total_vat_sales,
							'total_vat' => $total_vat,
							'total_gross' => $total_gross,
							'total_discount' => $total_discount,
							'total_amount' => $total_amount,
							'balance' => $total_amount
					);
				$this->db->where('id',$ref_id);
				$this->db->update('sales',$update);

				$update = array(
							'total_vat_sales' => $total_vat_sales,
							'total_vat' => $total_vat,
							'total_gross' => $total_gross,
							'total_discount' => $total_discount,
							'total_amount' => $total_amount,
							'balance' => $total_amount
					);
				$this->db->where('trans_id',$ref_id);
				$this->db->where('trans_type',$ref_type);
				$this->db->update('sales_summary',$update);
				break;
		}

		switch($ref_type){
			case 'RECEIVING':
				//event logs
				$arg = array(
						'1' => $id,
						'2' => 'CANCELLED',
						'3' => date('Y-m-d'),
						'4' => 'RETURN RECEIVING',
						'5' => 'CANCEL',
						'6' => $this->session->userdata('fullname'),
						'7' => $this->session->userdata('userid')
					);
				$this->site_m->create_event_logs($arg);
				break;
			case 'SALES':
				//event logs
				$arg = array(
						'1' => $id,
						'2' => 'CANCELLED',
						'3' => date('Y-m-d'),
						'4' => 'RETURN SALES',
						'5' => 'CANCEL',
						'6' => $this->session->userdata('fullname'),
						'7' => $this->session->userdata('userid')
					);
				$this->site_m->create_event_logs($arg);
				break;
		}

		return true;
	}

}