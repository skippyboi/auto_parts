<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_model extends CI_Model {
	public function __construct(){
		parent :: __construct();
	}

	public function get_last_py_no(){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT trans_no 'maxso'
				FROM payment
				WHERE branch_id = '{$branch_id}'
				ORDER BY id DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_sales($arg){
		$this->db->select("*,(SELECT branch_name FROM setup_branches WHERE id = branch_id) 'branch',reference_no AS 'ref_no',(SELECT CONCAT(lastname,', ',firstname) FROM setup_users WHERE setup_users.id = sales.sales_agent_id) 'sales_agent'");
		$this->db->from('sales');
		$this->db->where('customer_id',$arg['customer_id']);
		//$this->db->where('branch_id',$arg['branch_id']);
		$this->db->where('balance >','0');
		$this->db->where('status','APPROVED');
		$this->db->order_by('id','ASC');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_sales_other($arg){
		$this->db->select("*,(SELECT branch_name FROM setup_branches WHERE id = branch_id) 'branch',reference_no AS 'ref_no',(SELECT CONCAT(lastname,', ',firstname) FROM setup_users WHERE setup_users.id = sales.sales_agent_id) 'sales_agent'");
		$this->db->from('sales');
		$this->db->where('customer_id <>',$arg['customer_id']);
		$this->db->where('balance >','0');
		$this->db->where('status','APPROVED');
		$this->db->order_by('id','ASC');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_sales_enter($where,$customer_id,$is_multiple){
		$where1 = "";

		if($is_multiple == 'true'){
			$where1 = "AND customer_id <> '{$customer_id}'";
		}else{
			$where1 = "AND customer_id = '{$customer_id}'";
		}

		$sql = "SELECT
					*,
					(SELECT branch_name FROM setup_branches WHERE id = branch_id) 'branch',
					(SELECT CONCAT(lastname,', ',firstname) FROM setup_users WHERE setup_users.id = sales.sales_agent_id) 'sales_agent'
				FROM sales
				WHERE balance > '0'
				AND status = 'APPROVED'
				{$where} {$where1}
				ORDER BY id ASC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function payment_save($arg){
		$has_check = 0;

		$data = $arg['data'];
		$details = $arg['details'];
		$payment_accounts = $arg['payment_accounts'];

		if($arg['payment_type'] == 'CHECK' || $arg['payment_type'] == 'CASH-CHECK'){
			$has_check = 1;
		}

		if($arg['payment_type'] == 'SALES RETURN'){
			$arg['amount'] = $arg['sales_return_amount'];
		}

		$last_so_no = $this->get_last_py_no();

		$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_so_no[0]['maxso']."',8,LENGTH('".$last_so_no[0]['maxso']."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'so_no'";
		$query = $this->db->query($sql);

		$lastsono = "";
		foreach($query->result_array() as $row){
			$lastsono = 'PYT-'.date('m').'-'.$row['so_no'].'-'.date('Y').'-'.$this->session->userdata('branch_id');
		}

		$payment_status = '';
		if($arg['payment_amount'] < $arg['total']){
			$payment_status = 'PARTIAL';
		}else{
			$payment_status = 'FULL';
		}

		$insert = array(
					'trans_date' => $arg['trans_date'],
					'remarks' => $arg['remarks'],
					'payment_amount' => $arg['payment_amount'],
					'total_amount' => $arg['total'],
					'payment_type' => $arg['payment_type'],
					'branch_id' => $this->session->userdata('branch_id'),
					'customer_id' => $arg['customer_id'],
					'has_check' => $has_check,
					'change' => $arg['change'],
					'payment_status' => $payment_status,
					'cash_amount' => $arg['cash_amount'],
					'check_amount' => $arg['check_amount'],
					'reference_no' => $arg['reference_no'],
					'credit_type' => $arg['credit_type'],
					'card_type' => $arg['card_type'],
					'trace_no' => $arg['trace_no'],
					'sales_return_amount' => $arg['sales_return_amount'],
					'amount' => $arg['amount']
			);
		$this->db->insert('payment',$insert);

		$id = $this->db->insert_id();

		$insert = array();

		if(!empty($data)){
			foreach($data as $key=>$row_data){
				$insert[$key] = array(
									'payment_id' => $id,
									'customer_id' => $row_data['customer_id'],
									'customer_name' => $row_data['customer_name'],
									'trans_no' => $row_data['trans_no'],
									'trans_date' => date('Y-m-d',strtotime($row_data['trans_date'])),
									'trans_id' => $row_data['trans_id'],
									'total_price' => str_replace(',','',$row_data['balance']),
									'price_paid' => str_replace(',','',$row_data['amount_paid'])
					);
			}
			$this->db->insert_batch('payment_details',$insert);
		}

		if($arg['payment_type'] == 'CHECK' || $arg['payment_type'] == 'CASH-CHECK' || $arg['payment_type'] == 'BANK-BANK'){
			foreach($details as $row_data){
				$ins = array(
									'payment_id' => $id,
									'bank' => $row_data['bank_name'],
									'check_no' => $row_data['check_no'],
									'check_date' => date('Y-m-d',strtotime($row_data['check_date'])),
									'check_amount' => str_replace(',','',$row_data['check_amount'])
					);
				$this->db->insert('payment_check_details',$ins);
			}
		}

		$update = array(
					'trans_no' => $lastsono
			);
		$this->db->where('id',$id);
		$this->db->update('payment',$update);

		if(!empty($data)){
			foreach($data as $row_data){
				$totalamount = str_replace(',','',$row_data['amount_paid']);
				$trans_id = $row_data['trans_id'];
				$branchid = $this->session->userdata('branch_id');
				$total = str_replace(',','',$row_data['total']);
				$balance = str_replace(',','',$row_data['balance']);

				$paymentstatus = "";
				if($balance == '0'){
					$paymentstatus = 'FULL';
				}elseif($balance == $total){
					$paymentstatus = 'UNPAID';
				}elseif($balance < $total && $balance > '0'){
					$paymentstatus = 'PARTIAL';
				}

				switch($row_data['type']){
					case 'SALES':
						$sq = "UPDATE sales SET balance = balance - '{$totalamount}',payment_status = '{$paymentstatus}' WHERE id = '{$trans_id}' AND branch_id = '{$branchid}'";
						$this->db->query($sq);

						$sq = "UPDATE sales_summary SET balance = balance - '{$totalamount}' WHERE trans_id = '{$trans_id}' AND branch_from_id = '{$branchid}'";
						$this->db->query($sq);

						$this->db->select('*');
						$this->db->from('sales');
						$this->db->where('branch_id',$branchid);
						$this->db->where('id',$trans_id);
						$query = $this->db->get();

						$customer_id = "";
						foreach($query->result_array() as $row){
							$customer_id = $row['customer_id'];
						}

						$this->db->select('*');
						$this->db->from('customer_ledger');
						$this->db->where('customer_id',$customer_id);
						$this->db->where('branch_id',$branchid);
						$this->db->order_by('id','DESC');
						$this->db->limit(1);
						$query = $this->db->get();

						if($query->num_rows() > 0){
							foreach($query->result_array() as $row){
								$balance = $row['balance'] - $totalamount;

								$insert = array(
											'trans_id' => $id,
											'trans_no' => $lastsono,
											'trans_date' => $arg['trans_date'],
											'trans_type' => 'PAYMENT',
											'customer_id' => $customer_id,
											'branch_id' => $branchid,
											'credit' => $totalamount,
											'debit' => '0',
											'balance' => $balance
									);
								$this->db->insert('customer_ledger',$insert);
							}
						}else{
							$insert = array(
										'trans_id' => $id,
										'trans_no' => $lastsono,
										'trans_date' => $arg['trans_date'],
										'trans_type' => 'PAYMENT',
										'customer_id' => $customer_id,
										'branch_id' => $branchid,
										'credit' => $totalamount,
										'debit' => '0',
										'balance' => $totalamount
								);
							$this->db->insert('customer_ledger',$insert);
						}
						break;
				}
			}
		}else{
			$insert = array(
						'trans_id' => $id,
						'trans_no' => $lastsono,
						'trans_date' => $arg['trans_date'],
						'trans_type' => 'PAYMENT',
						'customer_id' => $arg['customer_id'],
						'branch_id' => $this->session->userdata('branch_id'),
						'credit' => $arg['payment_amount'],
						'debit' => '0',
						'balance' => $arg['payment_amount']
				);
			$this->db->insert('customer_ledger',$insert);
		}

		if(!empty($payment_accounts)){
			foreach($payment_accounts as $row_data){
				$insert = array(
					'payment_id' => $id,
					'payment_account_id' => $row_data['payment_account_id'],
					'payment_account' => $row_data['payment_account'],
					'amount' => str_replace(',','',$row_data['amount'])
				);
				$this->db->insert('payment_account_details',$insert);
			}
		}

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $lastsono,
				'3' => date('Y-m-d'),
				'4' => 'PAYMENT',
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
					(SELECT customer_name FROM setup_customer WHERE payment.customer_id = setup_customer.id) AS 'customer_name'
				FROM payment
				WHERE branch_id = '{$branch_id}'
				AND trans_date BETWEEN '{$datefrom}' AND '{$dateto}'";
		
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_main_id($id){
		$this->db->select("*,(SELECT customer_name FROM setup_customer WHERE payment.customer_id = setup_customer.id) AS 'customer_name',(SELECT address FROM setup_customer WHERE payment.customer_id = setup_customer.id) AS 'address'");
		$this->db->from('payment');
		$this->db->where('id',$id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->row_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_detail_id($id){
		$this->db->select("
					*,
					(SELECT branch_name FROM setup_branches WHERE id = (SELECT branch_id FROM sales WHERE id = trans_id)) 'branch',
					(SELECT reference_no FROM sales WHERE id = trans_id) 'ref_no',
					(SELECT remarks FROM sales WHERE id = trans_id) 'remarks',
					(SELECT balance FROM sales WHERE id = trans_id) 'balance',
					(SELECT customer_name FROM sales WHERE id = trans_id) 'customername',
					(SELECT CONCAT(lastname,', ',firstname) FROM sales LEFT JOIN setup_users ON (setup_users.id = sales.sales_agent_id) WHERE sales.id = trans_id) 'sales_agent'");
		$this->db->from('payment_details');
		$this->db->where('payment_id',$id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_check_detail_id($id){
		$this->db->select('*');
		$this->db->from('payment_check_details');
		$this->db->where('payment_id',$id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_payment_account_detail_id($id){
		$this->db->select('*');
		$this->db->from('payment_account_details');
		$this->db->where('payment_id',$id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_payment_accounts(){
		$this->db->select('*');
		$this->db->from('payment_accounts');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function save_payment_account($arg){
		$insert = array(
				'payment_account' => $arg['payment_account'],
				'account_id' => $arg['account_id'],
				'account_code' => $arg['account_code'],
				'amount' => $arg['amount']
		);
		$this->db->insert('payment_accounts',$insert);

		return true;
	}

	public function get_paymentaccounts($id){
		$this->db->select('*');
		$this->db->from('payment_accounts');
		$this->db->where('id',$id);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function update_payment_account($arg){
		$update = array(
				'payment_account' => $arg['payment_account'],
				'account_id' => $arg['account_id'],
				'account_code' => $arg['account_code'],
				'amount' => $arg['amount']
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('payment_accounts',$update);

		return true;
	}

	public function delete_payment_account($id){
		$update = array('status' => 'INACTIVE');
		$this->db->where('id',$id);
		$this->db->update('payment_accounts',$update);

		return true;
	}

	public function payment_update($arg){
		$has_check = 0;

		$data = $arg['data'];
		$details = $arg['details'];
		$payment_accounts = $arg['payment_accounts'];

		if($arg['payment_type'] == 'CHECK' || $arg['payment_type'] == 'CASH-CHECK'){
			$has_check = 1;
		}

		if($arg['payment_type'] == 'SALES RETURN'){
			$arg['amount'] = $arg['sales_return_amount'];
		}

		$id = $arg['payment_id'];

		$this->db->select('trans_no');
		$this->db->from('payment');
		$this->db->where('id',$id);
		$query = $this->db->get();

		$lastsono = '';
		foreach($query->result_array() as $row){
			$lastsono = $row['trans_no'];
		}

		/*if(!empty($data)){
			foreach($data as $row_data){
				$totalamount = str_replace(',','',$row_data['amount_paid']);
				$trans_id = $row_data['trans_id'];
				$branchid = $this->session->userdata('branch_id');
				$total = str_replace(',','',$row_data['total']);
				$balance = str_replace(',','',$row_data['balance']);

				$paymentstatus = "";
				if($balance == '0'){
					$paymentstatus = 'FULL';
				}elseif($balance == $total){
					$paymentstatus = 'UNPAID';
				}elseif($balance < $total && $balance > '0'){
					$paymentstatus = 'PARTIAL';
				}

				switch($row_data['type']){
					case 'SALES':
						$totalamount = $balance - $totalamount;

						$sq = "UPDATE sales SET balance = balance + '{$totalamount}',payment_status = '{$paymentstatus}' WHERE id = '{$trans_id}' AND branch_id = '{$branchid}'";
						$this->db->query($sq);

						$sq = "UPDATE sales_summary SET balance = balance + '{$totalamount}' WHERE trans_id = '{$trans_id}' AND branch_from_id = '{$branchid}'";
						$this->db->query($sq);
						break;
				}

			}
		}*/

		$payment_status = '';
		if($arg['payment_amount'] == $arg['total']){
			$payment_status = 'FULL';
		}else{
			$payment_status = 'PARTIAL';
		}

		$update = array(
					'remarks' => $arg['remarks'],
					'reference_no' => $arg['reference_no'],
					'credit_type' => $arg['credit_type'],
					'card_type' => $arg['card_type'],
					'trace_no' => $arg['trace_no'],
					'cash_amount' => $arg['cash_amount'],
					'check_amount' => $arg['check_amount'],
					'sales_return_amount' => $arg['sales_return_amount'],
					'total_amount' => $arg['total_amount'],
					'payment_amount' => $arg['payment_amount'],
					'amount' => $arg['amount']
			);
		$this->db->where('id',$id);
		$this->db->update('payment',$update);		

		/*if(!empty($data)){
			$this->db->where('payment_id',$id);
			$this->db->delete('payment_details');

			$insert = array();
			foreach($data as $key=>$row_data){
				$insert[$key] = array(
									'payment_id' => $id,
									'customer_id' => $row_data['customer_id'],
									'customer_name' => $row_data['customer_name'],
									'trans_no' => $row_data['trans_no'],
									'trans_date' => date('Y-m-d',strtotime($row_data['trans_date'])),
									'trans_id' => $row_data['trans_id'],
									'total_price' => str_replace(',','',$row_data['balance']),
									'price_paid' => str_replace(',','',$row_data['amount_paid'])
					);
			}
			$this->db->insert_batch('payment_details',$insert);
		}*/

		if(!empty($details)){
			$this->db->where('payment_id',$id);
			$this->db->delete('payment_check_details');

			if($arg['payment_type'] == 'CHECK' || $arg['payment_type'] == 'CASH-CHECK' || $arg['payment_type'] == 'BANK-BANK'){
				foreach($details as $row_data){
					$ins = array(
										'payment_id' => $id,
										'bank' => $row_data['bank_name'],
										'check_no' => $row_data['check_no'],
										'check_date' => date('Y-m-d',strtotime($row_data['check_date'])),
										'check_amount' => str_replace(',','',$row_data['check_amount'])
						);
					$this->db->insert('payment_check_details',$ins);
				}
			}
		}


		/*$this->db->where('trans_id',$id);
		$this->db->where('trans_type','PAYMENT');
		$this->db->delete('customer_ledger');

		if(!empty($data)){
			foreach($data as $row_data){
				$totalamount = str_replace(',','',$row_data['amount_paid']);
				$trans_id = $row_data['trans_id'];
				$branchid = $this->session->userdata('branch_id');
				$total = str_replace(',','',$row_data['total']);
				$balance = str_replace(',','',$row_data['balance']);

				$paymentstatus = "";
				if($balance == '0'){
					$paymentstatus = 'FULL';
				}elseif($balance == $total){
					$paymentstatus = 'UNPAID';
				}elseif($balance < $total && $balance > '0'){
					$paymentstatus = 'PARTIAL';
				}

				switch($row_data['type']){
					case 'SALES':
						$this->db->select('*');
						$this->db->from('sales');
						$this->db->where('branch_id',$branchid);
						$this->db->where('id',$trans_id);
						$query = $this->db->get();

						$customer_id = "";
						foreach($query->result_array() as $row){
							$customer_id = $row['customer_id'];
						}

						$this->db->select('*');
						$this->db->from('customer_ledger');
						$this->db->where('customer_id',$customer_id);
						$this->db->where('branch_id',$branchid);
						$this->db->order_by('id','DESC');
						$this->db->limit(1);
						$query = $this->db->get();

						if($query->num_rows() > 0){
							foreach($query->result_array() as $row){
								$balance = $row['balance'] - $totalamount;

								$insert = array(
											'trans_id' => $id,
											'trans_no' => $lastsono,
											'trans_date' => $arg['trans_date'],
											'trans_type' => 'PAYMENT',
											'customer_id' => $customer_id,
											'branch_id' => $branchid,
											'credit' => $totalamount,
											'debit' => '0',
											'balance' => $balance
									);
								$this->db->insert('customer_ledger',$insert);
							}
						}else{
							$insert = array(
										'trans_id' => $id,
										'trans_no' => $lastsono,
										'trans_date' => $arg['trans_date'],
										'trans_type' => 'PAYMENT',
										'customer_id' => $customer_id,
										'branch_id' => $branchid,
										'credit' => $totalamount,
										'debit' => '0',
										'balance' => $totalamount
								);
							$this->db->insert('customer_ledger',$insert);
						}
						break;
				}
			}
		}else{
			$insert = array(
						'trans_id' => $id,
						'trans_no' => $lastsono,
						'trans_date' => $arg['trans_date'],
						'trans_type' => 'PAYMENT',
						'customer_id' => $arg['customer_id'],
						'branch_id' => $this->session->userdata('branch_id'),
						'credit' => $arg['payment_amount'],
						'debit' => '0',
						'balance' => $arg['payment_amount']
				);
			$this->db->insert('customer_ledger',$insert);
		}*/

		if(!empty($payment_accounts)){
			$this->db->where('payment_id',$id);
			$this->db->delete('payment_account_details');

			foreach($payment_accounts as $row_data){
				$insert = array(
					'payment_id' => $id,
					'payment_account_id' => $row_data['payment_account_id'],
					'payment_account' => $row_data['payment_account'],
					'amount' => str_replace(',','',$row_data['amount'])
				);
				$this->db->insert('payment_account_details',$insert);
			}
		}

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $lastsono,
				'3' => date('Y-m-d'),
				'4' => 'PAYMENT',
				'5' => "UPDATE",
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function cancel($arg){
		$update = array(
			'status' => 'CANCELLED'
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('payment',$update);

		$id = $arg['id'];

		$this->db->select('*');
		$this->db->from('payment_details');
		$this->db->where('payment_id',$id);
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			$sales_id = $row['trans_id'];
			$balance = $row['price_paid'];

			$sql = "UPDATE sales SET balance = balance + '{$balance}' WHERE id = '{$sales_id}'";
			$this->db->query($sql);

			$sql = "UPDATE sales_summary SET balance = balance + '{$balance}' WHERE id = '{$sales_id}'";
			$this->db->query($sql);

			$this->db->where('trans_id',$id);
			$this->db->where('trans_type','PAYMENT');
			$this->db->delete('customer_ledger');
		}

		//event logs
		$arg = array(
				'1' => $id,
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'PAYMENT',
				'5' => "CANCEL",
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}






	/*$dr_count = $arg['dr_count'];

		if($arg['payment_amount'] < $arg['total']){
			if($dr_count > 1){
				$change_balance = 0;
				foreach($data as $row_data){
					$row_data['balance'] = str_replace(',','',$row_data['balance']);

					$arg['payment_amount'] = ($change_balance == 0) ? $arg['payment_amount'] : $change_balance;

					$diff = $arg['payment_amount'] - $row_data['balance'];

					if(($row_data['balance'] - $arg['payment_amount']) > 0){
						if($arg['payment_amount'] > 0){
							$arg['total_amount'] = $row_data['balance'] - $arg['payment_amount'];
						}else{
							$arg['total_amount'] = $row_data['balance'];
						}
					}else{
						$arg['total_amount'] = '0';
					}

					if($diff > 0){
						$row_data['balance'] = $row_data['balance'];
					}else{
						if($arg['payment_amount'] < 0){
							$row_data['balance'] = '0';
						}else{
							$row_data['balance'] = $arg['payment_amount'];
						}
					}

					$change = 0;
					if($row_data['balance'] > $arg['payment_amount']){
						if($arg['payment_amount'] < 0){
							$change = '0';
						}else{
							$change = $diff;
						}
					}else{
						$change = '0';
					}

					$totalamount = $arg['total_amount'];
					$trans_id = $row_data['trans_id'];
					$branchid = $this->session->userdata('branch_id');

					if($row_data['type'] == 'SALES'){
						$sq = "UPDATE sales SET balance = balance - '{$totalamount}',payment_status = 'PAID' WHERE id = '{$trans_id}'";
						$this->db->query($sq);

						$update = array(
									'price_paid' => $row_data['balance']
							);
						$this->db->where('trans_id',$row_data['trans_id']);
						$this->db->where('payment_id',$id);
						$this->db->where('customer_type','SALES');
						$this->db->update('payment_details',$update);

						$sq = "UPDATE sales_summary SET balance = balance - '{$totalamount}' WHERE trans_id = '{$trans_id}' AND trans_type = 'SALES' AND branch_from_id = '{$branch_id}'";
						$this->db->query($sq);
					}else{
						$sq = "UPDATE transfer SET balance = balance - '{$totalamount}',payment_status = 'PAID' WHERE id = '{$trans_id}'";
						$this->db->query($sq);

						$update = array(
									'price_paid' => $row_data['balance']
							);
						$this->db->where('trans_id',$row_data['trans_id']);
						$this->db->where('payment_id',$id);
						$this->db->where('customer_type','TRANSFER');
						$this->db->update('payment_details',$update);

						$sq = "UPDATE sales_summary SET balance = balance - '{$totalamount}' WHERE trans_id = '{$trans_id}' AND trans_type = 'TRANSFER' AND branch_from_id = '{$branch_id}'";
						$this->db->query($sq);
					}

					$change_balance = $diff;
				}
			}else{
				foreach($data as $row_data){
					$totalamount = $arg['payment_amount'];
					$trans_id = $row_data['trans_id'];
					$branchid = $this->session->userdata('branch_id');

					if($row_data['type'] == 'SALES'){
						$sq = "UPDATE sales SET balance = balance - '{$totalamount}',payment_status = 'PAID' WHERE id = '{$trans_id}'";
						$this->db->query($sq);

						$update = array(
									'price_paid' => $row_data['balance']
							);
						$this->db->where('trans_id',$row_data['trans_id']);
						$this->db->where('payment_id',$id);
						$this->db->where('customer_type','SALES');
						$this->db->update('payment_details',$update);

						$sq = "UPDATE sales_summary SET balance = balance - '{$totalamount}' WHERE trans_id = '{$trans_id}' AND trans_type = 'SALES' AND branch_from_id = '{$branchid}'";
						$this->db->query($sq);
					}else{
						$sq = "UPDATE transfer SET balance = balance - '{$totalamount}',payment_status = 'PAID' WHERE id = '{$trans_id}'";
						$this->db->query($sq);

						$update = array(
									'price_paid' => $row_data['balance']
							);
						$this->db->where('trans_id',$row_data['trans_id']);
						$this->db->where('payment_id',$id);
						$this->db->where('customer_type','TRANSFER');
						$this->db->update('payment_details',$update);

						$sq = "UPDATE sales_summary SET balance = balance - '{$totalamount}' WHERE trans_id = '{$trans_id}' AND trans_type = 'TRANSFER' AND branch_from_id = '{$branchid}'";
						$this->db->query($sq);
					}
				}
			}
		}elseif($arg['payment_amount'] >= $arg['total']){
			if($dr_count > 1){
				$change_balance = 0;
				$plus_pay = 0;
				$cnt = 0;

				foreach($data as $row_data){
					$row_data['balance'] = str_replace(',','',$row_data['balance']);

					$arg['payment_amount'] = ($change_balance == 0) ? $arg['payment_amount'] : $change_balance;

					$diff = $arg['payment_amount'] - $row_data['balance'];

					$arg['total_amount'] = (($row_data['balance'] - $arg['payment_amount']) > 0) ? $row_data['balance'] - $arg['payment_amount'] : 0;

					$change = 0;

					if($arg['payment_amount'] > $row_data['balance']){
						$plus_pay = $row_data['balance'];
						if($dr_count == $cnt && $diff > 0){
							$change = $diff;
						}
					}else{
						$plus_pay == $arg['payment_amount'];
						if($dr_count == $cnt && $diff > 0){
							$change = $diff;
						}
					}

					$row_data['balance'] = ($diff > 0) ? $row_data['balance'] : $arg['payment_amount'];

					$totalamount = $arg['total_amount'];
					$trans_id = $row_data['trans_id'];
					$branchid = $this->session->userdata('branch_id');

					if($row_data['type'] == 'SALES'){
						$sq = "UPDATE sales SET balance = '{$totalamount}',payment_status = 'PAID' WHERE id = '{$trans_id}'";
						$this->db->query($sq);

						$update = array(
									'price_paid' => $row_data['balance']
							);
						$this->db->where('trans_id',$row_data['trans_id']);
						$this->db->where('payment_id',$id);
						$this->db->where('customer_type','SALES');
						$this->db->update('payment_details',$update);

						$sq = "UPDATE sales_summary SET balance = '{$totalamount}' WHERE trans_id = '{$trans_id}' AND trans_type = 'SALES' AND branch_from_id = '{$branchid}'";
						$this->db->query($sq);
					}else{
						$sq = "UPDATE transfer SET balance = '{$totalamount}',payment_status = 'PAID' WHERE id = '{$trans_id}'";
						$this->db->query($sq);
						
						$update = array(
									'price_paid' => $row_data['balance']
							);
						$this->db->where('trans_id',$row_data['trans_id']);
						$this->db->where('payment_id',$id);
						$this->db->where('customer_type','TRANSFER');
						$this->db->update('payment_details',$update);

						$sq = "UPDATE sales_summary SET balance = '{$totalamount}' WHERE trans_id = '{$trans_id}' AND trans_type = 'TRANSFER' AND branch_from_id = '{$branchid}'";
						$this->db->query($sq);
					}

					$change_balance = $diff;
					$cnt++;
				}
			}else{
				foreach($data as $row_data){
					$totalamount = $arg['total'];
					$trans_id = $row_data['trans_id'];
					$branchid = $this->session->userdata('branch_id');
					$row_data['balance'] = str_replace(',','',$row_data['balance']);

					if($row_data['type'] == 'SALES'){
						$sq = "UPDATE sales SET balance = balance - '{$totalamount}', payment_status = 'PAID' WHERE id = '{$trans_id}'";
						$this->db->query($sq);
						
						$update = array(
									'price_paid' => $row_data['balance']
							);
						$this->db->where('trans_id',$row_data['trans_id']);
						$this->db->where('payment_id',$id);
						$this->db->where('customer_type','SALES');
						$this->db->update('payment_details',$update);

						$sq = "UPDATE sales_summary SET balance = balance - '{$totalamount}' WHERE trans_id = '{$trans_id}' AND trans_type = 'SALES' AND branch_from_id = '{$branchid}'";
						$this->db->query($sq);
					}else{
						$sq = "UPDATE transfer SET balance = balance - '{$totalamount}', payment_status = 'PAID' WHERE id = '{$trans_id}'";
						$this->db->query($sq);

						$update = array(
									'price_paid' => $row_data['balance']
							);
						$this->db->where('trans_id',$row_data['trans_id']);
						$this->db->where('payment_id',$id);
						$this->db->where('customer_type','TRANSFER');
						$this->db->update('payment_details',$update);

						$sq = "UPDATE sales_summary SET balance = balance - '{$totalamount}' WHERE trans_id = '{$trans_id}' AND trans_type = 'TRANSFER' AND branch_from_id = '{$branchid}'";
						$this->db->query($sq);
					}
				}
			}
		}

		$ch = $arg['change'];
		$customer_id = $arg['customer_id'];

		$sql = "UPDATE setup_customer SET setup_customer.change = setup_customer.change + {$ch} WHERE id = '{$customer_id}'";
		$this->db->query($sql);*/
}

