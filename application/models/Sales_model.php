<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_model extends CI_Model {
	
	public function __construct(){
		parent :: __construct();
	}

	public function get_last_so_no(){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT sales_order_no 'maxso'
				FROM sales
				WHERE branch_id = '{$branch_id}'
				ORDER BY id DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_last_qa_no(){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT sales_order_no 'maxso'
				FROM quotation
				WHERE branch_id = '{$branch_id}'
				ORDER BY id DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_item_enter($where){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT
					*
					#(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '{$branch_id}') AS 'inv_qty',
					#(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '1') AS 'main_qty',
					#(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '2') AS 'warehouse_qty',
					#(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '3') AS 'branch_qty'
				FROM setup_items
				WHERE status = 'ACTIVE'
		        {$where}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function sales_save($arg){
		$branch_id = $this->session->userdata('branch_id');

		$last_so_no = $this->get_last_so_no();

		$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_so_no[0]['maxso']."',7,LENGTH('".$last_so_no[0]['maxso']."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'so_no'";
		$query = $this->db->query($sql);

		$lastsono = "";
		foreach($query->result_array() as $row){
			$lastsono = 'SO-'.date('m').'-'.$row['so_no'].'-'.date('Y').'-'.$this->session->userdata('branch_id');
		}

		$insert = array(
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'reference_no' => $arg['reference_no'],
					'address' => $arg['address'],
					'total_amount' => $arg['total_amount'],
					'prepared_by' => $this->session->userdata('userid'),
					'branch_id' => $branch_id,
					'sales_order_date' => $arg['trans_date'],
					'status' => 'PENDING',
					'terms' => $arg['terms'],
					'due_date' => $arg['due_date'],
					'balance' => $arg['total_amount'],
					'total_vat_sales' => $arg['total_vat_sales'],
					'total_vat' => $arg['total_vat'],
					'remarks' => $arg['remarks'],
					'sales_agent_id' => $arg['sales_agent'],
					'customer_po_no' => $arg['po_no'],
					'type' => $arg['type'],
					'commission' => $arg['commission'],
					'trans_branch' => $arg['trans_branch']
			);
		$this->db->insert('sales',$insert);

		$id = $this->db->insert_id();

		$trans_date = $arg['trans_date'];
		$data = $arg['data'];

		foreach($data as $row_data){

			$qty = $row_data['qty'];
			$item_id = $row_data['item_id'];
			$bundled = $row_data['bundled'];
			$misc = $row_data['misc'];
			$desc = "";

			if($misc == 'YES'){
				$desc = $row_data['desc'];
			}

			if($bundled == 'YES'){
				$insert = array(
							'sales_id' => $id,
							'item_id' => $row_data['item_id'],
							'unit_price' => str_replace(',','',$row_data['price']),
							'qty' => $row_data['qty'],
							'discount_percentage' => str_replace(',','',$row_data['discount_percentage']),
							'discount_amount' => str_replace(',','',$row_data['discount_amount']),
							'total_price' => str_replace(',','',$row_data['net_total']),
							'vat_sales' => str_replace(',','',$row_data['vat_sales']),
							'vat' => str_replace(',','',$row_data['vat']),
							'is_bundled' => $row_data['bundled'],
							'notes' => $desc,
							'date_generated' => $row_data['date_generated']
					);
				$this->db->insert('sales_details',$insert);
			}

			if($bundled == 'OTHERS'){
				$item_id_bundled = $row_data['item_id'];
				$item_name_bundled = trim($row_data['desc']);

				$ins = array(
							'sales_id' => $id,
							'item_id' => $row_data['refid'],
							'item_id_bundled' => $item_id_bundled,
							'item_name_bundled' => $item_name_bundled
					);
				$this->db->insert('sales_details_bundled',$ins);

				

				/*if($misc == 'NO'){
					$this->db->select('*');
					$this->db->from('inventory_stock_card');
					$this->db->where('item_id',$item_id_bundled);
					$this->db->where('trans_id',$id);
					$this->db->where('branch_id',$branch_id);
					$this->db->where('trans_type','SALES');
					$this->db->where('trans_date',$trans_date);
					$query = $this->db->get();

					if($query->num_rows() == 0){
						$insert = array(
									'item_id' => $item_id_bundled,
									'trans_type' => 'SALES',
									'trans_id' => $id,
									'out_qty' => $qty,
									'branch_id' => $branch_id,
									'trans_date' => $trans_date,
									'customer_id' => $arg['customer_id'],
									'customer_name' => $arg['customer_name'],
									'year' => date('Y')
							);
						$this->db->insert('inventory_stock_card',$insert);
					}
				}*/
			}

			if($bundled == 'NO'){
				$insert = array(
							'sales_id' => $id,
							'item_id' => $row_data['item_id'],
							'unit_price' => str_replace(',','',$row_data['price']),
							'qty' => $row_data['qty'],
							'discount_percentage' => str_replace(',','',$row_data['discount_percentage']),
							'discount_amount' => str_replace(',','',$row_data['discount_amount']),
							'total_price' => str_replace(',','',$row_data['net_total']),
							'vat_sales' => str_replace(',','',$row_data['vat_sales']),
							'vat' => str_replace(',','',$row_data['vat']),
							'is_bundled' => $row_data['bundled'],
							'notes' => $desc,
							'date_generated' => $row_data['date_generated']
					);


				$this->db->insert('sales_details',$insert);

			

				/*if($misc == 'NO'){
					$this->db->select('*');
					$this->db->from('inventory_stock_card');
					$this->db->where('item_id',$item_id);
					$this->db->where('trans_id',$id);
					$this->db->where('branch_id',$branch_id);
					$this->db->where('trans_type','SALES');
					$this->db->where('trans_date',$trans_date);
					$query = $this->db->get();

					if($query->num_rows() == 0){
						$insert = array(
									'item_id' => $item_id,
									'trans_type' => 'SALES',
									'trans_id' => $id,
									'out_qty' => $qty,
									'branch_id' => $branch_id,
									'trans_date' => $trans_date,
									'customer_id' => $arg['customer_id'],
									'customer_name' => $arg['customer_name'],
									'year' => date('Y')
							);
						$this->db->insert('inventory_stock_card',$insert);
					}
				}*/
			}
 		}

		$update = array(
					'sales_order_no' => $lastsono
			);
		$this->db->where('id',$id);
		$this->db->where('branch_id',$branch_id);
		$this->db->update('sales',$update);

		/*$update = array(
					'trans_no' => $lastsono
			);
		$this->db->where('trans_id',$id);
		$this->db->where('trans_type','SALES');
		$this->db->where('branch_id',$branch_id);
		$this->db->where('trans_date',$trans_date);
		$this->db->update('inventory_stock_card',$update);*/

		$branch = $this->site_m->get_row('setup_branches',array('id' => $branch_id));

		$this->db->select('*');
		$this->db->from('sales_summary');
		$this->db->where('trans_id',$id);
		$this->db->where('branch_from_id',$branch_id);
		$this->db->where('trans_no',$lastsono);
		$query = $this->db->get();

		if($query->num_rows() == 0){
			$ins = array(
					'trans_id' => $id,
					'trans_no' => $lastsono,
					'trans_date' => $trans_date,
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'branch_from_id' => $branch_id,
					'branch_from_name' => $branch->branch_name,
					'branch_to_id' => $branch_id,
					'branch_to_name' => $branch->branch_name,
					'total_amount' => $arg['total_amount'],
					'total_vat' => $arg['total_vat'],
					'total_vat_sales' => $arg['total_vat_sales'],
					'status' => 'PENDING',
					'remarks' => $arg['remarks'],
					'balance' => $arg['total_amount'],
					'terms' => $arg['terms'],
					'due_date' => $arg['due_date'],
					'sales_agent_id' => $arg['sales_agent'],
					'type' => $arg['type']
				);
			$this->db->insert('sales_summary',$ins);
		}

		/*$this->db->select('*');
		$this->db->from('customer_ledger');
		$this->db->where('customer_id',$arg['customer_id']);
		$this->db->where('branch_id',$branch_id);
		$this->db->order_by('id','DESC');
		$this->db->limit(1);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				$balance = $row['balance'] + $arg['total_amount'];

				$insert = array(
							'trans_id' => $id,
							'trans_no' => $lastsono,
							'trans_date' => $trans_date,
							'trans_type' => 'SALES',
							'customer_id' => $arg['customer_id'],
							'branch_id' => $branch_id,
							'debit' => $arg['total_amount'],
							'credit' => '0',
							'balance' => $balance
					);
				$this->db->insert('customer_ledger',$insert);
			}
		}else{
			$insert = array(
						'trans_id' => $id,
						'trans_no' => $lastsono,
						'trans_date' => $trans_date,
						'trans_type' => 'SALES',
						'customer_id' => $arg['customer_id'],
						'branch_id' => $branch_id,
						'debit' => $arg['total_amount'],
						'credit' => '0',
						'balance' => $arg['total_amount']
				);
			$this->db->insert('customer_ledger',$insert);
		}*/

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $lastsono,
				'3' => date('Y-m-d'),
				'4' => 'SALES',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function get_main($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT
					*,
					(SELECT branch_name FROM setup_branches WHERE id = trans_branch) AS 'trans_branch'
				FROM sales
				WHERE sales_order_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND branch_id = '{$branch_id}'
				ORDER BY sales_order_date DESC";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function count_get_main($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT
					*
				FROM sales
				WHERE sales_order_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND branch_id = '{$branch_id}'
				ORDER BY sales_order_date DESC";
		$query = $this->db->query($sql);

		return $query->num_rows();
	}

	public function get_main_id($id){
		$this->db->select("*,(SELECT CONCAT(lastname,', ',firstname,' ',middlename) FROM setup_users WHERE setup_users.id = sales.sales_agent_id) 'sales_agent',(SELECT branch_code FROM setup_branches WHERE id = trans_branch) AS 'trans_branch',trans_branch AS 'trans_branch_id'");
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
					(SELECT selling_price FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'selling_price',
					(SELECT cash_si_price FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'cash_si_price',
					(SELECT particulars FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'particulars',
					(SELECT misc_item FROM setup_items WHERE setup_items.id = sales_details.item_id) AS 'misc_item'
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

	public function approve($id){
		$update = array(
					'status' => 'APPROVED',
					'approved_by' => $this->session->userdata('userid')
			);
		$this->db->where('id',$id);
		$this->db->update('sales',$update);

		$update = array('status' => 'DISPATCHED');
		$this->db->where('trans_id',$id);
		$this->db->update('sales_summary',$update);

		$this->db->select('*');
		$this->db->from('sales');
		$this->db->where('id',$id);
		$result = $this->db->get();

		$so_no = "";
		$branch_id = "";
		$trans_date = "";
		$customer_id = "";
		$customer_name = "";
		$total_amount = "0";
		foreach($result->result_array() as $row){
			$so_no = $row['sales_order_no'];
			$branch_id = $row['branch_id'];
			$trans_date = $row['sales_order_date'];
			$customer_id = $row['customer_id'];
			$customer_name = $row['customer_name'];
			$total_amount = $row['total_amount'];
		}

		$this->db->select("*,(SELECT misc_item FROM setup_items WHERE sales_details.item_id = setup_items.id) 'misc'");
		$this->db->from('sales_details');
		$this->db->where('sales_id',$id);
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			$misc = $row['misc'];
			$item_id = $row['item_id'];
			$qty = $row['qty'];

			if($misc == 'NO'){
				$this->db->select('*');
				$this->db->from('inventory_stock_card');
				$this->db->where('item_id',$item_id);
				$this->db->where('trans_id',$id);
				$this->db->where('branch_id',$branch_id);
				$this->db->where('trans_type','SALES');
				$this->db->where('trans_date',$trans_date);
				$query = $this->db->get();

				if($query->num_rows() == 0){
					$insert = array(
								'item_id' => $item_id,
								'trans_no' => $so_no,
								'trans_type' => 'SALES',
								'trans_id' => $id,
								'out_qty' => $qty,
								'branch_id' => $branch_id,
								'trans_date' => $trans_date,
								'customer_id' => $customer_id,
								'customer_name' => $customer_name,
								'year' => date('Y')
						);
					$this->db->insert('inventory_stock_card',$insert);
				}
			}
		}

		$this->db->select('*');
		$this->db->from('customer_ledger');
		$this->db->where('customer_id',$customer_id);
		$this->db->where('branch_id',$branch_id);
		$this->db->order_by('id','DESC');
		$this->db->limit(1);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				$balance = $row['balance'] + $total_amount;

				$insert = array(
							'trans_id' => $id,
							'trans_no' => $so_no,
							'trans_date' => $trans_date,
							'trans_type' => 'SALES',
							'customer_id' => $customer_id,
							'branch_id' => $branch_id,
							'debit' => $total_amount,
							'credit' => '0',
							'balance' => $balance
					);
				$this->db->insert('customer_ledger',$insert);
			}
		}else{
			$insert = array(
						'trans_id' => $id,
						'trans_no' => $so_no,
						'trans_date' => $trans_date,
						'trans_type' => 'SALES',
						'customer_id' => $customer_id,
						'branch_id' => $branch_id,
						'debit' => $total_amount,
						'credit' => '0',
						'balance' => $total_amount
				);
			$this->db->insert('customer_ledger',$insert);
		}

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $so_no,
				'3' => date('Y-m-d'),
				'4' => 'SALES',
				'5' => 'APPROVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function cancel($arg){
		$id = $arg['id'];


		$this->db->select('branch_id,status');
		$this->db->from('sales');
		$this->db->where('id',$id);
		$query = $this->db->get();

		$branch_id = 0;
		$is_approved = "";
		foreach($query->result_array() as $row){
			$branch_id = $row['branch_id'];
			$is_approved = $row['status'];
		}

		$sql = "UPDATE sales SET status = 'CANCELLED',remarks = CONCAT(remarks,'  CANCELLED'),total_amount = '0',balance = '0', total_vat_sales = '0', total_vat = '0' WHERE id = '{$id}'";
		$this->db->query($sql);

		$this->db->select('*');
		$this->db->from('sales_details');
		$this->db->where('sales_id',$id);
		$query = $this->db->get();

		foreach($query->result_array() as $row){
			$qty = $row['qty'];
			$item_no = $row['item_id'];

			/*$sq = "UPDATE inventory SET qty = qty + '{$qty}' WHERE item_id = '{$item_no}' AND branch_id = '{$branch_id}'";
			$this->db->query($sq);*/

			if($is_approved == 'APPROVED'){
				$sq = "UPDATE inventory_stock_card SET out_qty = '0' WHERE item_id = '{$item_no}' AND trans_type = 'SALES' AND trans_id = '{$id}' AND branch_id = '{$branch_id}'";
				$this->db->query($sq);
			}
		}

		$update = array(
			'status' => 'CANCELLED',
			'remarks' => 'CANCELLED',
			'total_amount' => '0',
			'total_vat' => '0',
			'total_vat_sales' => '0',
			'balance' => '0'
		);
		$this->db->where('trans_id',$id);
		$this->db->update('sales_summary',$update);

		$this->db->select('*');
		$this->db->from('sales');
		$this->db->where('id',$id);
		$this->db->where('branch_id',$branch_id);
		$query = $this->db->get();

		$customer_id = "";
		$trans_no = "";
		$trans_date = '';
		$total_amount = "";
		foreach($query->result_array() as $row){
			$customer_id = $row['customer_id'];
			$trans_no = $row['sales_order_no'];
			$trans_date = $row['sales_order_date'];
			$total_amount = $row['total_amount'];
		}

		if($is_approved == 'APPROVED'){
			$this->db->select('*');
			$this->db->from('customer_ledger');
			$this->db->where('customer_id',$customer_id);
			$this->db->where('branch_id',$branch_id);
			$this->db->order_by('id','DESC');
			$this->db->limit(1);
			$query = $this->db->get();

			if($query->num_rows() > 0){
				foreach($query->result_array() as $row){
					$balance = $row['balance'] - $total_amount;

					$insert = array(
								'trans_id' => $id,
								'trans_no' => $trans_no,
								'trans_date' => $trans_date,
								'trans_type' => 'SALES',
								'customer_id' => $customer_id,
								'branch_id' => $branch_id,
								'debit' => '0',
								'credit' => $total_amount,
								'balance' => $balance
						);
					$this->db->insert('customer_ledger',$insert);
				}
			}else{
				$insert = array(
							'trans_id' => $id,
							'trans_no' => $trans_no,
							'trans_date' => $trans_date,
							'trans_type' => 'SALES',
							'customer_id' => $customer_id,
							'branch_id' => $branch_id,
							'debit' => '0',
							'credit' => $total_amount,
							'balance' => $total_amount
					);
				$this->db->insert('customer_ledger',$insert);
			}
		}

		//event logs
		$arg = array(
				'1' => $id,
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'SALES',
				'5' => 'CANCEL',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function get_quotation_main($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];

		$sql = "SELECT
					*,
					(SELECT branch_name FROM setup_branches WHERE id = trans_branch) AS 'trans_branch'
				FROM quotation
				WHERE sales_order_date BETWEEN '{$datefrom}' AND '{$dateto}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_quotation_main_id($id){
		$this->db->select("*,(SELECT branch_name FROM setup_branches WHERE id = trans_branch) AS 'trans_branch'");
		$this->db->from('quotation');
		$this->db->where('id',$id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->row_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_quotation_detail_id($id){
		$sql = "SELECT
					*,
					(SELECT item_name FROM setup_items WHERE setup_items.id = quotation_details.item_id) AS 'item_name',
					(SELECT unit_measure FROM setup_items WHERE setup_items.id = quotation_details.item_id) AS 'unit_measure',
					(SELECT item_code FROM setup_items WHERE setup_items.id = quotation_details.item_id) AS 'item_code',
					(SELECT selling_price from setup_items where setup_items.id = quotation_details.item_id) AS regular_price,
					(SELECT cash_si_price from setup_items where setup_items.id = quotation_details.item_id) AS cash_price,
					(SELECT misc_item FROM setup_items WHERE setup_items.id = quotation_details.item_id) AS 'misc_item'
				FROM quotation_details
				WHERE sales_id = '{$id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_quotation_bundled_id($id){
		$sql = "SELECT
					*
				FROM quotation_details_bundled
				WHERE sales_id = '{$id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function quotation_cancel($arg){
		$id = $arg['id'];

		$sql = "UPDATE quotation SET status = 'CANCELLED' WHERE id = '{$id}'";
		$this->db->query($sql);

		return true;
	}

	public function quotation_save($arg){
		$branch_id = $this->session->userdata('branch_id');
		
		$last_so_no = $this->get_last_qa_no();

		$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_so_no[0]['maxso']."',8,LENGTH('".$last_so_no[0]['maxso']."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'so_no'";
		$query = $this->db->query($sql);

		$lastsono = "";
		foreach($query->result_array() as $row){
			$lastsono = 'QTA-'.date('m').'-'.$row['so_no'].'-'.date('Y').'-'.$this->session->userdata('branch_id');
		}

		$insert = array(
					'sales_order_no' => $lastsono,
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'reference_no' => $arg['reference_no'],
					'address' => $arg['address'],
					'total_amount' => $arg['total_amount'],
					'prepared_by' => $this->session->userdata('userid'),
					'branch_id' => $branch_id,
					'sales_order_date' => $arg['trans_date'],
					'status' => 'ACTIVE',
					'terms' => $arg['terms'],
					'due_date' => $arg['due_date'],
					'balance' => $arg['total_amount'],
					'total_vat_sales' => $arg['total_vat_sales'],
					'total_vat' => $arg['total_vat'],
					'remarks' => $arg['remarks'],
					'lead_time' => $arg['lead_time'],
					'trans_branch' => $arg['trans_branch']
			);
		$this->db->insert('quotation',$insert);

		$id = $this->db->insert_id();

		$trans_date = $arg['trans_date'];
		$data = $arg['data'];

		foreach($data as $row_data){
			$qty = $row_data['qty'];
			$item_id = $row_data['item_id'];
			$bundled = $row_data['bundled'];

			if($bundled == 'YES'){
				$insert = array(
							'sales_id' => $id,
							'item_id' => $row_data['item_id'],
							'unit_price' => str_replace(',','',$row_data['price']),
							'qty' => $row_data['qty'],
							'discount_percentage' => str_replace(',','',$row_data['discount_percentage']),
							'discount_amount' => str_replace(',','',$row_data['discount_amount']),
							'total_price' => str_replace(',','',$row_data['net_total']),
							'vat_sales' => str_replace(',','',$row_data['vat_sales']),
							'vat' => str_replace(',','',$row_data['vat']),
							'is_bundled' => $row_data['bundled']
					);
				$this->db->insert('quotation_details',$insert);
			}

			if($bundled == 'OTHERS'){
				$item_id_bundled = $row_data['item_id'];
				$item_name_bundled = trim($row_data['desc']);

				$ins = array(
							'sales_id' => $id,
							'item_id' => $row_data['refid'],
							'item_id_bundled' => $item_id_bundled,
							'item_name_bundled' => $item_name_bundled
					);
				$this->db->insert('quotation_details_bundled',$ins);
			}

			if($bundled == 'NO'){
				$insert = array(
							'sales_id' => $id,
							'item_id' => $row_data['item_id'],
							'unit_price' => str_replace(',','',$row_data['price']),
							'qty' => $row_data['qty'],
							'discount_percentage' => str_replace(',','',$row_data['discount_percentage']),
							'discount_amount' => str_replace(',','',$row_data['discount_amount']),
							'total_price' => str_replace(',','',$row_data['net_total']),
							'vat_sales' => str_replace(',','',$row_data['vat_sales']),
							'vat' => str_replace(',','',$row_data['vat']),
							'is_bundled' => $row_data['bundled']
					);
				$this->db->insert('quotation_details',$insert);
			}
 		}

 		//event logs
		$arg = array(
				'1' => $id,
				'2' => $lastsono,
				'3' => date('Y-m-d'),
				'4' => 'QUOTATION',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function sales_update($arg){
		$sales_id = $arg['sales_id'];
		$trans_date = $arg['trans_date'];
		$data = $arg['data'];

		$this->db->select('*');
		$this->db->from('sales');
		$this->db->where('id',$sales_id);
		$query = $this->db->get();

		$branch_id = "";
		$trans_no = "";
		foreach($query->result_array() as $row){
			$branch_id = $row['branch_id'];
			$trans_no = $row['sales_order_no'];
		}

		$update = array(
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'reference_no' => $arg['reference_no'],
					'modified_by' => $this->session->userdata('userid'),
					'terms' => $arg['terms'],
					'due_date' => $arg['due_date'],
					'remarks' => $arg['remarks'],
					'customer_po_no' => $arg['po_no'],
					'type' => $arg['type'],
					'commission' => $arg['commission'],
					'sales_agent_id' => $arg['sales_agent'],
					'total_amount' => $arg['total_amount'],
					'balance' => $arg['total_amount'],
					'address' => $arg['address'],
					'total_vat_sales' => $arg['total_vat_sales'],
					'total_vat' => $arg['total_vat'],
					'trans_branch' => $arg['trans_branch']
			);
		$this->db->where('id',$sales_id);
		$this->db->update('sales',$update);

		$update = array(
				'customer_id' => $arg['customer_id'],
				'customer_name' => $arg['customer_name'],
				'total_amount' => $arg['total_amount'],
				'total_vat' => $arg['total_vat'],
				'total_vat_sales' => $arg['total_vat_sales'],
				'remarks' => $arg['remarks'],
				'balance' => $arg['total_amount'],
				'terms' => $arg['terms'],
				'due_date' => $arg['due_date'],
				'sales_agent_id' => $arg['sales_agent'],
				'type' => $arg['type']
			);
		$this->db->where('trans_id',$sales_id);
		$this->db->update('sales_summary',$update);

		$this->db->where('sales_id',$sales_id);
		$this->db->delete('sales_details');

		foreach($data as $row_data){

			$qty = $row_data['qty'];
			$item_id = $row_data['item_id'];
			$bundled = $row_data['bundled'];
			$misc = $row_data['misc'];
			$desc = "";

			if($misc == 'YES'){
				$desc = $row_data['desc'];
			}

			if($bundled == 'YES'){
				$insert = array(
							'sales_id' => $sales_id,
							'item_id' => $row_data['item_id'],
							'unit_price' => str_replace(',','',$row_data['price']),
							'qty' => $row_data['qty'],
							'discount_percentage' => str_replace(',','',$row_data['discount_percentage']),
							'discount_amount' => str_replace(',','',$row_data['discount_amount']),
							'total_price' => str_replace(',','',$row_data['net_total']),
							'vat_sales' => str_replace(',','',$row_data['vat_sales']),
							'vat' => str_replace(',','',$row_data['vat']),
							'is_bundled' => $row_data['bundled'],
							'notes' => $desc,
							'date_generated' => $row_data['date_generated']
					);
				$this->db->insert('sales_details',$insert);
			}

			if($bundled == 'OTHERS'){
				$item_id_bundled = $row_data['item_id'];
				$item_name_bundled = trim($row_data['desc']);

				$ins = array(
							'sales_id' => $sales_id,
							'item_id' => $row_data['refid'],
							'item_id_bundled' => $item_id_bundled,
							'item_name_bundled' => $item_name_bundled
					);
				$this->db->insert('sales_details_bundled',$ins);				
			}

			if($bundled == 'NO'){
				$insert = array(
							'sales_id' => $sales_id,
							'item_id' => $row_data['item_id'],
							'unit_price' => str_replace(',','',$row_data['price']),
							'qty' => $row_data['qty'],
							'discount_percentage' => str_replace(',','',$row_data['discount_percentage']),
							'discount_amount' => str_replace(',','',$row_data['discount_amount']),
							'total_price' => str_replace(',','',$row_data['net_total']),
							'vat_sales' => str_replace(',','',$row_data['vat_sales']),
							'vat' => str_replace(',','',$row_data['vat']),
							'is_bundled' => $row_data['bundled'],
							'notes' => $desc,
							'date_generated' => $row_data['date_generated']
					);


				$this->db->insert('sales_details',$insert);
			}
 		}

		/*$this->db->select('*');
		$this->db->from('sales_details');
		$this->db->where('sales_id',$sales_id);
		$query = $this->db->get();

		foreach($query->result_array() as $row){
			$qty = $row['qty'];
			$item_id = $row['item_id'];
			$bundled = $row['is_bundled'];

			if($bundled == 'NO'){
				$sq = "UPDATE inventory_stock_card SET out_qty = out_qty - '{$qty}',trans_date = '{$trans_date}' WHERE item_id = '{$item_id}' AND branch_id = '{$branch_id}' AND trans_id = '{$sales_id}' AND trans_type = 'SALES'";
				$this->db->query($sq);
			}elseif($bundled == 'YES'){
				$this->db->select('*');
				$this->db->from('sales_details_bundled');
				$this->db->where('sales_id',$sales_id);
				$this->db->where('item_id',$item_id);
				$res = $this->db->get();

				foreach($res->result_array() as $rw){
					$item_id = $rw['item_id'];

					$sq = "UPDATE inventory_stock_card SET out_qty = out_qty - '{$qty}',trans_date = '{$trans_date}' WHERE item_id = '{$item_id}' AND branch_id = '{$branch_id}' AND trans_id = '{$sales_id}' AND trans_type = 'SALES'";
					$this->db->query($sq);
				}
			}
		}

		$this->db->where('sales_id',$sales_id);
		$this->db->delete('sales_details_bundled');

		$this->db->where('sales_id',$sales_id);
		$this->db->delete('sales_details');

		foreach($data as $row_data){
			$qty = $row_data['qty'];
			$item_id = $row_data['item_id'];
			$bundled = $row_data['bundled'];

			if($bundled == 'YES'){
				$insert = array(
							'sales_id' => $id,
							'item_id' => $row_data['item_id'],
							'unit_price' => str_replace(',','',$row_data['price']),
							'qty' => $row_data['qty'],
							'discount_percentage' => str_replace(',','',$row_data['discount_percentage']),
							'discount_amount' => str_replace(',','',$row_data['discount_amount']),
							'total_price' => str_replace(',','',$row_data['net_total']),
							'vat_sales' => str_replace(',','',$row_data['vat_sales']),
							'vat' => str_replace(',','',$row_data['vat']),
							'is_bundled' => $row_data['bundled']
					);
				$this->db->insert('sales_details',$insert);
			}

			if($bundled == 'OTHERS'){
				$item_id_bundled = $row_data['item_id'];
				$item_name_bundled = trim($row_data['desc']);

				$ins = array(
							'sales_id' => $id,
							'item_id' => $row_data['refid'],
							'item_id_bundled' => $item_id_bundled,
							'item_name_bundled' => $item_name_bundled
					);
				$this->db->insert('sales_details_bundled',$ins);

				$this->db->select('*');
				$this->db->from('inventory_stock_card');
				$this->db->where('item_id',$item_id_bundled);
				$this->db->where('trans_id',$id);
				$this->db->where('branch_id',$branch_id);
				$this->db->where('trans_type','SALES');
				$this->db->where('trans_date',$trans_date);
				$query = $this->db->get();

				if($query->num_rows() == 0){
					$insert = array(
								'item_id' => $item_id_bundled,
								'trans_type' => 'SALES',
								'trans_id' => $id,
								'out_qty' => $qty,
								'branch_id' => $branch_id,
								'trans_date' => $trans_date,
								'customer_id' => $arg['customer_id'],
								'customer_name' => $arg['customer_name']
						);
					$this->db->insert('inventory_stock_card',$insert);
				}
			}

			if($bundled == 'NO'){
				$insert = array(
							'sales_id' => $id,
							'item_id' => $row_data['item_id'],
							'unit_price' => str_replace(',','',$row_data['price']),
							'qty' => $row_data['qty'],
							'discount_percentage' => str_replace(',','',$row_data['discount_percentage']),
							'discount_amount' => str_replace(',','',$row_data['discount_amount']),
							'total_price' => str_replace(',','',$row_data['net_total']),
							'vat_sales' => str_replace(',','',$row_data['vat_sales']),
							'vat' => str_replace(',','',$row_data['vat']),
							'is_bundled' => $row_data['bundled']
					);
				$this->db->insert('sales_details',$insert);

				$this->db->select('*');
				$this->db->from('inventory_stock_card');
				$this->db->where('item_id',$item_id);
				$this->db->where('trans_id',$id);
				$this->db->where('branch_id',$branch_id);
				$this->db->where('trans_type','SALES');
				$this->db->where('trans_date',$trans_date);
				$query = $this->db->get();

				if($query->num_rows() == 0){
					$insert = array(
								'item_id' => $item_id,
								'trans_type' => 'SALES',
								'trans_id' => $id,
								'out_qty' => $qty,
								'branch_id' => $branch_id,
								'trans_date' => $trans_date,
								'customer_id' => $arg['customer_id'],
								'customer_name' => $arg['customer_name']
						);
					$this->db->insert('inventory_stock_card',$insert);
				}
			}
 		}
 		
		$update = array(
					'trans_no' => $trans_no
			);
		$this->db->where('trans_id',$sales_id);
		$this->db->where('trans_type','SALES');
		$this->db->where('branch_id',$branch_id);
		$this->db->where('trans_date',$trans_date);
		$this->db->update('inventory_stock_card',$update);*/

		$branch = $this->site_m->get_row('setup_branches',array('id' => $branch_id));

		$update = array(
				'remarks' => $arg['remarks'],
				'terms' => $arg['terms'],
				'due_date' => $arg['due_date'],
				'type' => $arg['type']
			);
		$this->db->where('trans_id',$sales_id);
		$this->db->update('sales_summary',$update);


		/*$update = array(
					'branch_id' => $branch_id,
					'debit' => $arg['total_amount'],
					'credit' => '0',
					'balance' => $balance
			);
		$this->db->where('trans_id',$id);
		$this->db->where('branch_id',$branch_id);*/


		//event logs
		$arg = array(
				'1' => $sales_id,
				'2' => $trans_no,
				'3' => date('Y-m-d'),
				'4' => 'SALES',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function sales_updatem($arg){
		$sales_id = $arg['sales_id'];
		$trans_date = $arg['trans_date'];
		$data = $arg['data'];

		$this->db->select('*');
		$this->db->from('sales');
		$this->db->where('id',$sales_id);
		$query = $this->db->get();

		$branch_id = "";
		$trans_no = "";
		foreach($query->result_array() as $row){
			$branch_id = $row['branch_id'];
			$trans_no = $row['sales_order_no'];
		}

		$update = array(
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'reference_no' => $arg['reference_no'],
					'modified_by' => $this->session->userdata('userid'),
					'terms' => $arg['terms'],
					'due_date' => $arg['due_date'],
					'remarks' => $arg['remarks'],
					'customer_po_no' => $arg['po_no'],
					'type' => $arg['type'],
					'commission' => $arg['commission'],
					'sales_agent_id' => $arg['sales_agent'],
					'balance' => $arg['total_amount'],
					'address' => $arg['address'],
					'trans_branch' => $arg['trans_branch']
			);
		$this->db->where('id',$sales_id);
		$this->db->update('sales',$update);

		$update = array(
				'customer_id' => $arg['customer_id'],
				'customer_name' => $arg['customer_name'],
				'remarks' => $arg['remarks'],
				'terms' => $arg['terms'],
				'due_date' => $arg['due_date'],
				'sales_agent_id' => $arg['sales_agent'],
				'type' => $arg['type']
			);
		$this->db->where('trans_id',$sales_id);
		$this->db->update('sales_summary',$update);


		$branch = $this->site_m->get_row('setup_branches',array('id' => $branch_id));

		$update = array(
				'remarks' => $arg['remarks'],
				'terms' => $arg['terms'],
				'due_date' => $arg['due_date'],
				'type' => $arg['type']
			);
		$this->db->where('trans_id',$sales_id);
		$this->db->update('sales_summary',$update);


		//event logs
		$arg = array(
				'1' => $sales_id,
				'2' => $trans_no,
				'3' => date('Y-m-d'),
				'4' => 'SALES',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function get_item_bundled($item_no){
		$this->db->select('*');
		$this->db->from('setup_items_bundled');
		$this->db->where('item_id',$item_no);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function pickup($arg){
		$update = array(
				'mode_status' => 'PICKUP'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('sales',$update);

		return true;
	}

	public function delivery($arg){
		$update = array(
				'mode_status' => 'DELIVERY'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('sales',$update);

		return true;
	}

	public function get_qty($item_no){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT (SUM(in_qty) - SUM(out_qty)) 'qty' FROM inventory_stock_card WHERE inventory_stock_card.item_id = '{$item_no}' AND inventory_stock_card.branch_id = '{$branch_id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['qty'];
			}
		}
	}

}