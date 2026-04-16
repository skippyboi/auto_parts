<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Cashier_model extends CI_Model {
	
	public function get_cashier_list($branch_id,$datefrom,$dateto) { 
		$sql = "SELECT 
					*,
					(SELECT trans_no FROM order_main WHERE order_main.id = cashier_main.order_id) 'order_no',
					(SELECT payment_status FROM order_main WHERE order_main.id = cashier_main.order_id) 'payment_status' 
				FROM cashier_main 
				WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND status = 'ACTIVE'
				AND type = 'ORDER'
				AND branch_id = '{$branch_id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_transactions($where){
		$sql = "SELECT
					id
				FROM order_main
				WHERE status = 'ACTIVE'
				AND payment_status = 'UNPAID'
		        {$where}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				return $row['id'];
			}
		}
	}

	public function get_order_list($payment_status,$mode){
		$branch_id = $this->session->userdata('branch_id');
		$sql = "SELECT 
					*,
					(SELECT branch_name FROM setup_branches WHERE setup_branches.id = order_main.branch_id) 'branch_name',
					(SELECT CONCAT(lastname,', ',firstname) FROM setup_users WHERE setup_users.id = order_main.prepared_by) 'prepared_by_name' 
				FROM order_main 
				WHERE payment_status = '{$payment_status}'
				AND mode = '{$mode}'
				AND branch_id = '{$branch_id}'
				AND status = 'ACTIVE'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_po_list(){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT 
					*,
					(SELECT supplier_name FROM setup_suppliers WHERE setup_suppliers.id = purchases.supplier_id) 'supplier_name',
					(SELECT branch_name FROM setup_branches WHERE setup_branches.id = purchases.branch_id_to) 'branch_name',
					(SELECT CONCAT(lastname,', ',firstname) FROM setup_users WHERE setup_users.id = purchases.prepared_by) 'prepared_by_name' 
				FROM purchases 
				WHERE payment_status IN ('UNPAID','PARTIAL')
				AND branch_id_to = '{$branch_id}'
				AND status = 'APPROVED'
				AND receiving_status <> 'PENDING'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}
	
	public function cashier_save($arg){
		$order_id = $arg['order_id'];
		$or_no = $arg['or_no'];
		$data = $arg['data'];
		$customer_id = $arg['customer_id'];
		$customer_name = $arg['customer_name'];
		$total_amount = $arg['total_amount'];
		$branch_id = $this->session->userdata('branch_id');
		$discount = $arg['discount'];
		$due = $arg['due'];
		$amount_paid = $arg['amount_paid'];
		$change = $arg['change'];
		$mode = 0;
		$branch_code = "";
		$prepared_by = $this->session->userdata('userid');
		$payment_method = $arg['payment_method'];
		$check_no = $arg['check_no'];

		$this->db->select('mode,branch_code');
		$this->db->from('setup_branches');
		$this->db->where('id',$branch_id);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			$mode = $row['mode'];
			$branch_code = $row['branch_code'];
		}

		$a = array();
		foreach($data as $row){
			$stock = $this->check_inventory($row['item_id']);

			if($row['qty'] > $stock){
				array_push($a,$row['desc']);
			}
		}

		if(count($a) == 0){
			$main = array(
				'order_id' => $order_id,
				'or_no' => $or_no,
				'branch_id' => $branch_id,
				'trans_date' => date('Y-m-d'),
				'customer_id' => $customer_id,
				'customer_name' => $customer_name,
				'total' => $total_amount,
				'discount' => $discount,
				'due' => $due,
				'amount_paid' => $amount_paid,
				'change' => $change,
				'payment_method' => $payment_method,
				'check_no' => $check_no,
				'type' => 'ORDER'
			);
			$this->db->insert('cashier_main',$main);

			$id = $this->db->insert_id();

			$trans_no = 'CSHR'.str_pad($id,6,'0',STR_PAD_LEFT);

			$update = array(
				'trans_no' => $trans_no
			);
			$this->db->where('id',$id);
			$this->db->update('cashier_main',$update);

			if(!empty($data)){
				foreach($data as $row){
					$item_id = $row['item_id'];
					$qty = str_replace(',','',$row['qty']);
					$desc = $row['desc'];
					$price = str_replace(',','',$row['price']);
					$amount = str_replace(',','',$row['amount']);

					$details = array(
						'cashier_id' => $id,
						'order_id' => $order_id,
						'item_id' => $item_id,
						'qty' => $qty,
						'price' => $price,
						'amount' => $amount
					);
					$this->db->insert('cashier_details',$details);

					$bin = "";
					$this->db->select('bin_location');
					$this->db->from('order_details');
					$this->db->where('order_id',$order_id);
					$this->db->where('item_id',$item_id);
					$res = $this->db->get();

					foreach($res->result_array() as $rw){
						$bin = $rw['bin_location'];
					}
					
					$stock_card = array(
						'item_id' => $item_id,
						'trans_no' => $trans_no,
						'trans_type' => 'CASHIER',
						'trans_id' => $id,
						'trans_by' => $prepared_by,
						'reference_id' => $order_id,
						'in_qty' => '0',
						'out_qty' => $qty,
						'branch_id' => $mode,
						'customer_id' => $customer_id,
						'customer_name' => $customer_name,
						'trans_date' => date('Y-m-d'),
						'year' => date('Y'),
						'bin_location' => $bin,
						'mode' => $branch_code
					);
					$this->db->insert('inventory_stock_card',$stock_card);
				}
			}

			$ledger = array(
				'trans_id' => $id,
				'trans_no' => $trans_no,
				'trans_date' => date('Y-m-d'),
				'trans_type' => 'CASHIER',
				'customer_id' => $customer_id,
				'customer_name' => $customer_name,
				'branch_id' => $branch_id,
				'debit' => '0',
				'credit' => $amount_paid,
				'balance' => '0'
			);
			$this->db->insert('customer_ledger',$ledger);

			$sql = "UPDATE customer_ledger SET balance = ROUND(balance - '{$amount_paid}',2) WHERE trans_id = '{$order_id}' AND trans_type = 'ORDER'";
			$this->db->query($sql);

			$this->db->select("total");
			$this->db->from("order_main");
			$this->db->where("id",$order_id);
			$result = $this->db->get();

			$tot = 0;
			foreach($result->result_array() as $row){
				$tot = $row['total'];
			}

			$payment_status = "UNPAID";
			if($tot == $amount_paid){
				$payment_status = "PAID";
			}elseif($amount_paid > $tot){
				$payment_status = 'PAID';
			}elseif($amount_paid < $tot){
				$payment_status = 'PARTIAL';
			}elseif($amount_paid == '0' || $amount_paid == '0.00'){
				$payment_status = "UNPAID";
			}

			$sql = "UPDATE order_main SET payment_status = '{$payment_status}' WHERE id = '{$order_id}'";
			$this->db->query($sql);

			return $id;
		}else{
			$a = implode(',',$a);
			return $a;
		}
	}

	public function get_order_main_id($id){
		$this->db->select("*,(SELECT CONCAT(lastname,', ',firstname) FROM setup_users WHERE setup_users.id = order_main.prepared_by) 'prepared',DATE_FORMAT(trans_date,'%m/%d/%Y') 'order_date'");
		$this->db->from('order_main');
		$this->db->where('id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_order_detail_id($id){
		$this->db->select("*,(SELECT item_description FROM setup_items WHERE setup_items.id = order_details.item_id) 'item_name'");
		$this->db->from('order_details');
		$this->db->where('order_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function check_inventory($item_id){
		$branch_id = $this->session->userdata('branch_id');
		$sql = "SELECT (SUM(in_qty)-SUM(out_qty)) 'stock' FROM inventory_stock_card WHERE inventory_stock_card.item_id = '{$item_id}' AND inventory_stock_card.branch_id = '{$branch_id}' GROUP BY inventory_stock_card.item_id";
		$result =  $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['stock'];
			}
		}
	}

	public function get_main_id($id){
		$this->db->select("*,(SELECT trans_no FROM order_main WHERE order_main.id = cashier_main.order_id) 'order_no',(SELECT payment_status FROM order_main WHERE order_main.id = cashier_main.order_id) 'payment_status'");
		$this->db->from('cashier_main');
		$this->db->where('id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_detail_id($id){
		$this->db->select("*,(SELECT item_description FROM setup_items WHERE setup_items.id = cashier_details.item_id) 'item_name'");
		$this->db->from('cashier_details');
		$this->db->where('cashier_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function cancel($arg){
		$id = $arg['id'];
		$prepared_by = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$main = array(
			'status' => 'INACTIVE'
		);
		$this->db->where('id',$id);
		$this->db->update('cashier_main',$main);

		$this->db->select("*");
		$this->db->from('cashier_main');
		$this->db->where('id',$id);
		$result = $this->db->get();

		$trans_no = "";
		$trans_date = date('Y-m-d');
		$customer_id = 0;
		$customer_name = "";
		$due = 0;
		$order_id = 0;
		$total = 0;
		foreach($result->result_array() as $row){
			$trans_no = $row['trans_no'];
			$customer_id = $row['customer_id'];
			$customer_name = $row['customer_name'];
			$trans_date = $row['trans_date'];
			$due = $row['due'];
			$order_id = $row['order_id'];
			$total = $row['total'];
		}

		$this->db->select('mode');
		$this->db->from('setup_branches');
		$this->db->where('id',$branch_id);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			$mode = $row['mode'];
			$branch_code = $row['branch_code'];
		}

		$this->db->select('*');
		$this->db->from('cashier_details');
		$this->db->where('id',$id);
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			$item_id = $row['item_id'];
			$qty = $row['qty'];

			$this->db->select('bin_location');
			$this->db->from('order_details');
			$this->db->where('order_id',$order_id);
			$this->db->where('item_id',$item_id);
			$res = $this->db->get();

			$bin = "";
			foreach($res->result_array() as $rw){
				$bin = $rw['bin_location'];
			}

			$stock_card = array(
				'item_id' => $item_id,
				'trans_no' => $trans_no,
				'trans_type' => 'RECEIVING',
				'trans_id' => $id,
				'trans_by' => $prepared_by,
				'reference_id' => $order_id,
				'in_qty' => $qty,
				'out_qty' => '0',
				'branc_id' => $mode,
				'customer_id' => $customer_id,
				'customer_name' => $customer_name,
				'trans_date' => $trans_date,
				'year' => date('Y'),
				'bin_location' => $bin,
				'mode' => $branch_code
			);
			$this->db->insert('inventory_stock_card',$stock_card);
		}


		$ledger = array(
			'trans_id' => $id,
			'trans_no' => $trans_no,
			'trans_date' => $trans_date,
			'trans_type' => 'RECEIVING',
			'customer_id' => $customer_id,
			'customer_name' => $customer_name,
			'branch_id' => $branch_id,
			'debit' => $total,
			'credit' => '0'
		);
		$this->db->insert('customer_ledger',$ledger);

		$sql = "UPDATE order_main SET payment_status = 'UNPAID' WHERE id = '{$order_id}'";
		$this->db->query($sql);

		return true;
	}

	public function get_category_list($datefrom,$dateto){
		$branch_id = $this->session->userdata('branch_id');
		$sql = "SELECT
					setup_category.category_name,
					SUM(cashier_details.amount) 'total_sales'
				FROM cashier_details
				LEFT JOIN cashier_main
				ON (cashier_main.id = cashier_details.cashier_id)
				LEFT JOIN setup_items
				ON (setup_items.id = cashier_details.item_id)
				LEFT JOIN setup_category
				ON (setup_category.id = setup_items.category_id)
				WHERE cashier_main.status = 'ACTIVE'
				AND cashier_main.trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND cashier_main.branch_id = '{$branch_id}'
				GROUP BY setup_items.category_id";
		$result = $this->db->query($sql);
		
		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_salesman_list($datefrom,$dateto){
		$branch_id = $this->session->userdata('branch_id');
		$sql = "SELECT
					CONCAT(setup_users.lastname,', ',setup_users.firstname) 'name',
					SUM(cashier_details.amount) 'total_sales'
				FROM cashier_details
				LEFT JOIN cashier_main
				ON (cashier_main.id = cashier_details.cashier_id)
				LEFT JOIN order_main
				ON (order_main.id = cashier_main.order_id)
				LEFT JOIN setup_users
				ON (setup_users.id = order_main.prepared_by)
				WHERE cashier_main.status = 'ACTIVE'
				AND cashier_main.trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND cashier_main.branch_id = '{$branch_id}'
				GROUP BY setup_users.id";
		$result = $this->db->query($sql);
		
		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}
	
	public function close_transactions(){
		$branch_id = $this->session->userdata('branch_id');
		$z_reading = array(
			'z_reading_date' => date('Y-m-d'),
			'branch_id' => $branch_id,
			'status' => 'CLOSED'
		);
		$this->db->insert('z_reading',$z_reading);
		
		return true;
	}

	public function get_customer_transaction($customer_id){
		$branch_id = $this->session->userdata('branch_id');
		$sql = "SELECT * FROM order_main WHERE customer_id = '{$customer_id}' AND status = 'ACTIVE' AND mode = 'CREDIT' AND branch_id = '{$branch_id}' ORDER BY trans_date ASC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_customer_balance($customer_id){
		$branch_id = $this->session->userdata('branch_id');
		$sql = "SELECT (SUM(debit) - SUM(credit)) 'balance' FROM customer_ledger WHERE customer_id = '{$customer_id}' AND branch_id = '{$branch_id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['balance'];
			}
		}
	}

	public function get_customer_transaction_unpaid($customer_id){
		$branch_id = $this->session->userdata('branch_id');
		$sql = "SELECT * FROM order_main WHERE customer_id = '{$customer_id}' AND status = 'ACTIVE' AND payment_status = 'UNPAID' AND mode = 'CREDIT' AND branch_id = '{$branch_id}' ORDER BY trans_date ASC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_total_sales($branch_id,$datefrom,$dateto){
		$sql = "SELECT SUM(due) 'total_sales' FROM cashier_main WHERE status = 'ACTIVE' AND trans_date BETWEEN '{$datefrom}' AND '{$dateto}' AND branch_id = '{$branch_id}' AND type = 'ORDER'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['total_sales'];
			}
		}
	}

	public function get_total_unpaid($branch_id,$datefrom,$dateto){
		$sql = "SELECT SUM(total) 'total_unpaid' FROM order_main WHERE status = 'ACTIVE' AND trans_date BETWEEN '{$datefrom}' AND '{$dateto}' AND branch_id = '{$branch_id}' AND payment_status = 'UNPAID'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['total_unpaid'];
			}
		}
	}

	public function get_total_ordered($branch_id,$datefrom,$dateto){
		$sql = "SELECT SUM(total) 'total_ordered' FROM order_main WHERE status = 'ACTIVE' AND trans_date BETWEEN '{$datefrom}' AND '{$dateto}' AND branch_id = '{$branch_id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['total_ordered'];
			}
		}
	}

	public function get_customer_ledger($id){
		$this->db->select("*");
		$this->db->from('customer_ledger');
		$this->db->where('customer_id',$id);
		$this->db->where('branch_id',$this->session->userdata('branch_id'));
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_po_main_id($id){
		$this->db->select("*,(SELECT CONCAT(lastname,', ',firstname) FROM setup_users WHERE setup_users.id = purchases.prepared_by) 'prepared',DATE_FORMAT(trans_date,'%m/%d/%Y') 'po_date',(SELECT supplier_name FROM setup_suppliers WHERE setup_suppliers.id = purchases.supplier_id) 'supplier_name'");
		$this->db->from('purchases');
		$this->db->where('id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_po_detail_id($id){
		$this->db->select("*,(SELECT item_description FROM setup_items WHERE setup_items.id = purchase_details.item_id) 'item_name'");
		$this->db->from('purchase_details');
		$this->db->where('purchase_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function cashier_po_save($arg){
		$po_id = $arg['po_id'];
		$or_no = $arg['or_no'];
		$data = $arg['data'];
		$supplier_id = $arg['supplier_id'];
		$supplier_name = $arg['supplier_name'];
		$total_amount = $arg['total_amount'];
		$branch_id = $this->session->userdata('branch_id');
		$discount = $arg['discount'];
		$due = $arg['due'];
		$amount_paid = $arg['amount_paid'];
		$change = $arg['change'];
		$mode = 0;
		$branch_code = "";
		$prepared_by = $this->session->userdata('userid');
		$payment_method = $arg['payment_method'];
		$check_no = $arg['check_no'];

		$this->db->select('mode,branch_code');
		$this->db->from('setup_branches');
		$this->db->where('id',$branch_id);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			$mode = $row['mode'];
			$branch_code = $row['branch_code'];
		}

		$main = array(
			'po_id' => $po_id,
			'or_no' => $or_no,
			'branch_id' => $branch_id,
			'trans_date' => date('Y-m-d'),
			'supplier_id' => $supplier_id,
			'customer_name' => $customer_name,
			'total' => $total_amount,
			'discount' => $discount,
			'due' => $due,
			'amount_paid' => $amount_paid,
			'change' => $change,
			'payment_method' => $payment_method,
			'check_no' => $check_no,
			'type' => 'PO'
		);
		$this->db->insert('cashier_main',$main);

		$id = $this->db->insert_id();

		$trans_no = 'CSHR'.str_pad($id,6,'0',STR_PAD_LEFT);

		$update = array(
			'trans_no' => $trans_no
		);
		$this->db->where('id',$id);
		$this->db->update('cashier_main',$update);

		if(!empty($data)){
			foreach($data as $row){
				$item_id = $row['item_id'];
				$qty = str_replace(',','',$row['qty']);
				$desc = $row['desc'];
				$price = str_replace(',','',$row['price']);
				$amount = str_replace(',','',$row['amount']);

				$details = array(
					'cashier_id' => $id,
					'order_id' => $order_id,
					'item_id' => $item_id,
					'qty' => $qty,
					'price' => $price,
					'amount' => $amount
				);
				$this->db->insert('cashier_details',$details);
			}
		}

		$ledger = array(
			'trans_id' => $id,
			'trans_no' => $trans_no,
			'trans_date' => date('Y-m-d'),
			'trans_type' => 'CASHIER',
			'supplier_id' => $supplier_id,
			'supplier_name' => $supplier_name,
			'branch_id' => $branch_id,
			'debit' => '0',
			'credit' => $amount_paid,
			'balance' => '0'
		);
		$this->db->insert('supplier_ledger',$ledger);

		$sql = "UPDATE supplier_ledger SET balance = ROUND(balance - '{$amount_paid}',2) WHERE trans_id = '{$po_id}' AND trans_type = 'PURCHASE'";
		$this->db->query($sql);

		$this->db->select("total_amount");
		$this->db->from("purchases");
		$this->db->where("id",$po_id);
		$result = $this->db->get();

		$tot = 0;
		foreach($result->result_array() as $row){
			$tot = $row['total_amount'];
		}

		$payment_status = "UNPAID";
		if($tot == $amount_paid){
			$payment_status = "PAID";
		}elseif($amount_paid > $tot){
			$payment_status = 'PAID';
		}elseif($amount_paid < $tot){
			$payment_status = 'PARTIAL';
		}elseif($amount_paid == '0' || $amount_paid == '0.00'){
			$payment_status = "UNPAID";
		}

		$sql = "UPDATE purchases SET payment_status = '{$payment_status}' WHERE id = '{$po_id}'";
		$this->db->query($sql);

		return $id;
	}

	public function get_cashier_list_po($branch_id,$datefrom,$dateto) { 
		$sql = "SELECT 
					*,
					(SELECT trans_no FROM purchases WHERE purchases.id = cashier_main.po_id) 'po_no',
					(SELECT payment_status FROM purchases WHERE purchases.id = cashier_main.po_id) 'payment_status' 
				FROM cashier_main 
				WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND status = 'ACTIVE'
				AND type = 'PO'
				AND branch_id = '{$branch_id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_total_purchased($branch_id,$datefrom,$dateto){
		$sql = "SELECT SUM(due) 'total_sales' FROM cashier_main WHERE status = 'ACTIVE' AND trans_date BETWEEN '{$datefrom}' AND '{$dateto}' AND branch_id = '{$branch_id}' AND type = 'PO'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['total_sales'];
			}
		}
	}

	public function get_total_punpaid($branch_id,$datefrom,$dateto){
		$sql = "SELECT SUM(total_amount) 'total_unpaid' FROM purchases WHERE status = 'APPROVED' AND trans_date BETWEEN '{$datefrom}' AND '{$dateto}' AND branch_id_to = '{$branch_id}' AND payment_status = 'UNPAID'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['total_unpaid'];
			}
		}
	}

	public function get_total_disbursed($branch_id,$datefrom,$dateto){
		$sql = "SELECT SUM(total_amount) 'total_ordered' FROM purchases WHERE status = 'APPROVED' AND trans_date BETWEEN '{$datefrom}' AND '{$dateto}' AND branch_id_to = '{$branch_id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['total_ordered'];
			}
		}
	}

	public function get_supplier_ledger($id){
		$this->db->select("*");
		$this->db->from('supplier_ledger');
		$this->db->where('supplier_id',$id);
		$this->db->where('branch_id',$this->session->userdata('branch_id'));
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_supplier_balance($supplier_id){
		$branch_id = $this->session->userdata('branch_id');
		$sql = "SELECT (SUM(debit) - SUM(credit)) 'balance' FROM supplier_ledger WHERE supplier_id = '{$supplier_id}' AND branch_id = '{$branch_id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['balance'];
			}
		}
	}
}