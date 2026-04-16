<?php
ini_set('memory_limit', '1G');
ini_set('max_allowed_packet','9999999999');
ini_set('max_execution_time','9999999999');   
defined('BASEPATH') OR exit('No direct script access allowed');

class Withdraw_model extends CI_Model {
	
	public function __construct(){
		parent :: __construct();
	}

	public function get_last_so_no(){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT trans_no 'maxso'
				FROM withdraw
				WHERE branch_id = '{$branch_id}'
				ORDER BY id DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_main($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];
		$type = $arg['type'];
		$branch_id = $this->session->userdata('branch_id');

		$where = "";
		if($type != ''){
			$where = "AND terms = '{$type}'";
		}

		$sql = "SELECT
					*
				FROM withdraw
				WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND branch_id = '{$branch_id}'
				{$where}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function get_branch_address($id){
		$this->db->select('address');
		$this->db->from('setup_branches');
		$this->db->where('id',$id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				return $row['address'];
			}
		}
	}

	public function get_item_enter($where){
		$branch_id = $this->session->userdata('branch_id');

		/*$sql = "SELECT
					*
					#(SELECT po_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price'
					#(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '{$branch_id}') AS 'inv_qty'
				FROM inventory_stock_card
				LEFT JOIN setup_items
				ON (inventory_stock_card.item_id = setup_items.id)
				WHERE setup_items.status = 'ACTIVE'
		        {$where}
		        GROUP BY inventory_stock_card.item_id,inventory_stock_card.bin_location
		        #AND ((SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '{$branch_id}' AND setup_items.misc_item = 'NO') > 0
		    	#OR setup_items.misc_item = 'YES')";*/
		$sql = "SELECT 
					z.id,
					z.item_description,
					z.unit_measure,
					z.selling_price,
					z.misc_item,
					z.item_code,
					z.model,
					z.bin_location,
					z.branch_id,
					z.mode,
					z.inv_qty
				FROM 
					(SELECT
						setup_items.id,
						setup_items.item_description,
						setup_items.unit_measure,
						setup_items.selling_price,
						setup_items.misc_item,
						setup_items.item_code,
						setup_items.model,
						inventory_stock_card.bin_location,
						inventory_stock_card.branch_id,
						inventory_stock_card.mode,
						(SUM(inventory_stock_card.in_qty) - SUM(inventory_stock_card.out_qty)) AS 'inv_qty'
					FROM inventory_stock_card
					LEFT JOIN setup_items
					ON (inventory_stock_card.item_id = setup_items.id)
					WHERE setup_items.status = 'ACTIVE'
					AND inventory_stock_card.branch_id = '{$branch_id}'
					{$where}
					GROUP BY inventory_stock_card.item_id,inventory_stock_card.bin_location) z";
		$query = $this->db->query($sql);

		/*echo '<pre>';
		print_r($sql);
		echo '</pre>';*/

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_item_enter_pos($where){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT
					*
					#(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '{$branch_id}') 'qty'
				FROM setup_items
				WHERE status = 'ACTIVE'
				#AND (SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '{$branch_id}') > '0'
		        {$where}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function withdraw_save($arg){
		$branch_id = $arg['branch_id'];

		$last_so_no = $this->get_last_so_no();

		$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_so_no[0]['maxso']."',7,LENGTH('".$last_so_no[0]['maxso']."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'so_no'";
		$query = $this->db->query($sql);

		$lastsono = "";
		foreach($query->result_array() as $row){
			$lastsono = 'WD-'.date('m').'-'.$row['so_no'].'-'.date('Y').'-'.$branch_id;
		}

		$insert = array(
					'branch_id' => $branch_id,
					'reference_no' => $arg['reference_no'],
					'remarks' => $arg['remarks'],
					'total_amount' => $arg['total_amount'],
					'prepared_by' => $this->session->userdata('userid'),
					'trans_date' => $arg['trans_date'],
					'status' => 'PENDING',
					'balance' => $arg['total_amount'],
					'requested_by' => $arg['requested_by'],
					'terms' => $arg['terms'],
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'product_code' => $arg['product_code'],
					'project_foreman' => $arg['project_foreman'],
			);
		$this->db->insert('withdraw',$insert);

		$id = $this->db->insert_id();

		$trans_date = $arg['trans_date'];
		$data = $arg['data'];

		foreach($data as $row_data){
			$qty = str_replace(',', '', $row_data['qty']);
			$item_id = $row_data['item_id'];

			/*$this->db->select('*');
			$this->db->from('withdraw_details');
			$this->db->where('item_id',$item_id);
			$this->db->where('trans_id',$id);
			$query = $this->db->get();

			if($query->num_rows() == 0){*/
				$insert = array(
							'trans_id' => $id,
							'item_id' => $row_data['item_id'],
							'price' => str_replace(',','',$row_data['price']),
							'qty' => str_replace(',', '', $row_data['qty']),
							'total_price' => str_replace(',','',$row_data['net_total']),
							'date_generated' => $row_data['date_generated'],
							'location_from' => $row_data['location_from'],
							'bin_location' => $row_data['bin_location']
					);
				$this->db->insert('withdraw_details',$insert);

				$primary_id = $this->db->insert_id();

				/*$sq = "UPDATE inventory SET qty = qty - '{$qty}' WHERE item_id = '{$item_id}' AND branch_id = '{$branch_id}'";
				$this->db->query($sq);*/

				/*$this->db->select('*');
				$this->db->from('inventory_stock_card');
				$this->db->where('item_id',$item_id);
				$this->db->where('trans_id',$id);
				$this->db->where('branch_id',$branch_id);
				$this->db->where('trans_type','WITHDRAW');
				$this->db->where('trans_date',$trans_date);
				$query = $this->db->get();

				if($query->num_rows() == 0){*/
					$insert = array(
								'item_id' => $item_id,
								'trans_type' => 'WITHDRAW',
								'trans_id' => $id,
								'out_qty' => $qty,
								'branch_id' => $branch_id,
								'trans_date' => $trans_date,
								'year' => date('Y'),
								'bin_location' => $row_data['bin_location'],
								'mode' => $row_data['mode'],
								'reference_id' => $primary_id
						);
					$this->db->insert('inventory_stock_card',$insert);
				/*}*/
			/*}*/
		}

		$update = array(
					'trans_no' => $lastsono
			);
		$this->db->where('id',$id);
		$this->db->where('branch_id',$branch_id);
		$this->db->update('withdraw',$update);

		$update = array(
					'trans_no' => $lastsono
			);
		$this->db->where('trans_id',$id);
		$this->db->where('trans_type','WITHDRAW');
		$this->db->where('branch_id',$branch_id);
		$this->db->where('trans_date',$trans_date);
		$this->db->update('inventory_stock_card',$update);

		$this->db->select('*');
		$this->db->from('withdraw_summary');
		$this->db->where('trans_id',$id);
		$this->db->where('branch_id',$branch_id);
		$this->db->where('trans_no',$lastsono);
		$query = $this->db->get();

		if($query->num_rows() == 0){
			$ins = array(
					'trans_id' => $id,
					'trans_no' => $lastsono,
					'trans_date' => $trans_date,
					'branch_id' => $branch_id,
					'total_amount' => $arg['total_amount'],
					'status' => 'PENDING',
					'balance' => $arg['total_amount'],
					'remarks' => $arg['reference_no']
				);
			$this->db->insert('withdraw_summary',$ins);
		}

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $lastsono,
				'3' => date('Y-m-d'),
				'4' => 'WITHDRAW',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function approve($id){
		$update = array(
					'status' => 'APPROVED',
					'approved_by' => $this->session->userdata('userid')
			);
		$this->db->where('id',$id);
		$this->db->update('withdraw',$update);

		$update = array('status' => 'DISPATCHED');
		$this->db->where('trans_id',$id);
		$this->db->update('withdraw_summary',$update);

		//event logs
		$arg = array(
				'1' => $id,
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'WITHDRAW',
				'5' => 'APPROVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function get_main_id($id){
		$this->db->select("*,(SELECT customer_name FROM setup_customer WHERE id = customer_id) 'customer_name'");
		$this->db->from('withdraw');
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
					*,
					(SELECT item_description FROM setup_items WHERE setup_items.id = withdraw_details.item_id) AS 'item_description',
					(SELECT unit_measure FROM setup_items WHERE setup_items.id = withdraw_details.item_id) AS 'unit_measure',
					(SELECT item_code FROM setup_items WHERE setup_items.id = withdraw_details.item_id) AS 'item_code'
				FROM withdraw_details
				WHERE trans_id = '{$id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function cancel($arg){
		$id = $arg['id'];

		$sql = "UPDATE withdraw SET status = 'CANCELLED' WHERE id = '{$id}'";
		$this->db->query($sql);

		$this->db->select('branch_id');
		$this->db->from('withdraw');
		$this->db->where('id',$id);
		$query = $this->db->get();

		$branch_id = 0;
		foreach($query->result_array() as $row){
			$branch_id = $row['branch_id'];
		}

		$this->db->select('*');
		$this->db->from('withdraw_details');
		$this->db->where('trans_id',$id);
		$query = $this->db->get();

		foreach($query->result_array() as $row){
			$qty = $row['qty'];
			$item_no = $row['item_id'];

			/*$sq = "UPDATE inventory SET qty = qty + '{$qty}' WHERE item_id = '{$item_no}' AND branch_id = '{$branch_id}'";
			$this->db->query($sq);*/

			$sq = "UPDATE inventory_stock_card SET out_qty = '0' WHERE item_id = '{$item_no}' AND trans_type = 'WITHDRAW' AND trans_id = '{$id}' AND branch_id = '{$branch_id}'";
			$this->db->query($sq);
		}

		$update = array('status','CANCELLED');
		$this->db->where('trans_id',$id);
		$this->db->update('withdraw_summary',$update);

		//event logs
		$arg = array(
				'1' => $id,
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'WITHDRAW',
				'5' => 'CANCEL',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function withdraw_update($arg){
		$withdraw_id = $arg['withdraw_id'];
		$trans_date = $arg['trans_date'];
		$data = $arg['data'];

		$this->db->select('*');
		$this->db->from('withdraw');
		$this->db->where('id',$withdraw_id);
		$query = $this->db->get();

		$branch_id = "";
		$trans_no = "";
		foreach($query->result_array() as $row){
			$branch_id = $row['branch_id'];
			$trans_no = $row['trans_no'];
		}

		$update = array(
					'branch_id' => $branch_id,
					'reference_no' => $arg['reference_no'],
					'total_amount' => $arg['total_amount'],
					'modified_by' => $this->session->userdata('userid'),
					'trans_date' => $arg['trans_date'],
					'balance' => $arg['total_amount'],
					'terms' => $arg['terms'],
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'product_code' => $arg['product_code'],
					'project_foreman' => $arg['project_foreman']
			);
		$this->db->where('id',$withdraw_id);
		$this->db->update('withdraw',$update);

		$this->db->select('*');
		$this->db->from('withdraw_details');
		$this->db->where('trans_id',$withdraw_id);
		$query = $this->db->get();

		foreach($query->result_array() as $row){
			$qty = $row['qty'];
			$item_id = $row['item_id'];

			$sq = "UPDATE inventory_stock_card SET out_qty = out_qty - '{$qty}',trans_date = '{$trans_date}' WHERE item_id = '{$item_id}' AND branch_id = '{$branch_id}' AND trans_id = '{$withdraw_id}' AND trans_type = 'WITHDRAW'";
			$this->db->query($sq);
		}

		$this->db->where('trans_id',$withdraw_id);
		$this->db->delete('withdraw_details');

		foreach($data as $row_data){
			$qty = $row_data['qty'];
			$item_id = $row_data['item_id'];

			$this->db->select('*');
			$this->db->from('withdraw_details');
			$this->db->where('item_id',$item_id);
			$this->db->where('trans_id',$withdraw_id);
			$query = $this->db->get();

			if($query->num_rows() == 0){				
				$insert = array(
							'trans_id' => $withdraw_id,
							'item_id' => $row_data['item_id'],
							'price' => str_replace(',','',$row_data['price']),
							'qty' => $row_data['qty'],
							'total_price' => str_replace(',','',$row_data['net_total'])
					);
				$this->db->insert('withdraw_details',$insert);

				

				$this->db->select('*');
				$this->db->from('inventory_stock_card');
				$this->db->where('item_id',$item_id);
				$this->db->where('trans_id',$withdraw_id);
				$this->db->where('branch_id',$branch_id);
				$this->db->where('trans_type','WITHDRAW');
				$this->db->where('trans_date',$trans_date);
				$query = $this->db->get();

				if($query->num_rows() == 0){
					$insert = array(
								'item_id' => $item_id,
								'trans_type' => 'WITHDRAW',
								'trans_id' => $withdraw_id,
								'out_qty' => $qty,
								'branch_id' => $branch_id,
								'trans_date' => $trans_date,
								'year' => date('Y')
						);
					$this->db->insert('inventory_stock_card',$insert);
				}else{
					$update = array(
								'out_qty' => $qty,
								'trans_date' => $trans_date
						);
					$this->db->where('item_id',$item_id);
					$this->db->where('trans_id',$withdraw_id);
					$this->db->where('branch_id',$branch_id);
					$this->db->where('trans_type','WITHDRAW');
					$this->db->update('inventory_stock_card',$update);
				}
			}
		}

		$update = array(
					'trans_no' => $trans_no
			);
		$this->db->where('trans_id',$withdraw_id);
		$this->db->where('trans_type','WITHDRAW');
		$this->db->where('branch_id',$branch_id);
		$this->db->where('trans_date',$trans_date);
		$this->db->update('inventory_stock_card',$update);

		$update = array(
				'trans_no' => $trans_no,
				'branch_id' => $branch_id,
				'total_amount' => $arg['total_amount'],
				'balance' => $arg['total_amount'],
				'remarks' => $arg['reference_no']
			);
		$this->db->where('trans_id',$withdraw_id);
		$this->db->update('withdraw_summary',$update);

		//event logs
		$arg = array(
				'1' => $withdraw_id,
				'2' => $trans_no,
				'3' => date('Y-m-d'),
				'4' => 'WITHDRAW',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function get_withdraw_type(){
		$this->db->select('*');
		$this->db->from('setup_withdraw_type');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function type_save($arg){
		$insert = array(
				'withdraw_type' => $arg['withdraw_type']
		);
		$this->db->insert('setup_withdraw_type',$insert);

		return true;
	}

	public function type_delete($arg){
		$update = array(
					'status' => 'INACTIVE'
		);

		$this->db->where('id',$arg['id']);
		$this->db->update('setup_withdraw_type',$update);

		return true;
	}

	public function type_update($arg){
		$update = array(
				'withdraw_type' => $arg['withdraw_type']
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_withdraw_type',$update);

		return true;
	}

	public function get_inventory_qty($item_id,$mode,$bin){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT (SUM(in_qty) - SUM(out_qty)) 'inv' FROM inventory_stock_card WHERE item_id = '{$item_id}' AND mode = '{$mode}' AND bin_location = '{$bin}'";
		/*$sql = "SELECT
					z.inv
				FROM (SELECT (SUM(in_qty) - SUM(out_qty)) 'inv' FROM inventory_stock_card WHERE item_id = '{$item_id}' AND mode = '{$mode}' AND bin_location = '{$bin}') z
				WHERE z.inv > '0'"*/
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function save_pos($arg){
		$total_amount = $arg['total_price'];		

		$last_so_no = $this->get_last_so_no();

		$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_so_no[0]['maxso']."',7,LENGTH('".$last_so_no[0]['maxso']."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'so_no'";
		$query = $this->db->query($sql);

		$lastsono = "";
		foreach($query->result_array() as $row){
			$lastsono = 'WD-'.date('m').'-'.$row['so_no'].'-'.date('Y').'-'.$this->session->userdata('branch_id');
		}

		$insert = array(
					'branch_id' => $this->session->userdata('branch_id'),
					'reference_no' => '',
					'remarks' => $arg['remarks'],
					'total_amount' => $total_amount,
					'prepared_by' => $this->session->userdata('userid'),
					'trans_date' => date('Y-m-d'),
					'status' => 'PENDING',
					'balance' => $total_amount,
					'requested_by' => $this->session->userdata('userid'),
					'terms' => '',
					'customer_id' => '1',
					'customer_name' => '',
					'product_code' => '',
					'project_foreman' => ''
			);
		$this->db->insert('withdraw',$insert);

		$id = $this->db->insert_id();

		$update = array(
					'trans_no' => $lastsono
			);
		$this->db->where('id',$id);
		$this->db->where('branch_id',$this->session->userdata('branch_id'));
		$this->db->update('withdraw',$update);

		$insert = array(
					'trans_id' => $id,
					'item_id' => $arg['item_id'],
					'price' => $arg['price'],
					'qty' => $arg['qty'],
					'total_price' => $arg['total_price'],
					'date_generated' => $arg['date_generated'],
					'location_from' => $arg['location_id'],
					'bin_location' => $arg['bin_location']
			);
		$this->db->insert('withdraw_details',$insert);

		$insert = array(
					'item_id' => $arg['item_id'],
					'trans_type' => 'WITHDRAW',
					'trans_id' => $id,
					'out_qty' => $arg['qty'],
					'branch_id' => $this->session->userdata('branch_id'),
					'trans_date' => date('Y-m-d'),
					'year' => date('Y'),
					'bin_location' => $arg['bin_location'],
					'customer_id' => '1',
					'mode' => $arg['mode']
			);
		$this->db->insert('inventory_stock_card',$insert);


		return true;
	}

	public function get_all_withdraw_pos($date_from,$date_to,$show_all){
		$today = date('Y-m-d');
		$branch_id = $this->session->userdata('branch_id');

		$where = "";
		if($show_all == 'false'){
			$where = "AND returned = '0'";
		}

		$sql = "SELECT
					*,
					(SELECT item_description FROM setup_items WHERE setup_items.id = withdraw_details.item_id) 'item_description',
					(SELECT inventory_stock_card.mode FROM inventory_stock_card WHERE inventory_stock_card.trans_type = 'WITHDRAW' AND inventory_stock_card.trans_id = withdraw_details.trans_id AND inventory_stock_card.item_id = withdraw_details.item_id GROUP BY inventory_stock_card.item_id,inventory_stock_card.bin_location,inventory_stock_card.mode LIMIT 1) 'mode'
				FROM withdraw
				LEFT JOIN withdraw_details
				ON (withdraw.id = withdraw_details.trans_id)
				WHERE trans_date BETWEEN '{$date_from}' AND '{$date_to}'
				AND branch_id = '{$branch_id}'
				{$where}
				ORDER BY withdraw.id DESC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_last_id($date_from,$date_to){
		/*$this->db->select('trans_no');
		$this->db->from('withdraw');
		$this->db->where('trans_date',date('Y-m-d'));
		$this->db->order_by('id','DESC');
		$this->db->limit(1);
		$result = $this->db->get();*/

		$sql = "SELECT trans_no FROM withdraw WHERE trans_date BETWEEN '{$date_from}' AND '{$date_to}' ORDER BY id DESC LIMIT 1";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['trans_no'];
			}
		}
	}

	public function get_bin_location($branch_id,$item_id){
		$this->db->select('*');
		$this->db->from('inventory_stock_card');
		$this->db->where('item_id',$item_id);
		$this->db->where('branch_id',$branch_id);
		$this->db->where('trans_type','RECEIVING');
		$this->db->group_by('bin_location');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function update_remarks($trans_id,$remarks){
		$update = array(
			'remarks' => $remarks
		);
		$this->db->where('id',$trans_id);
		$this->db->update('withdraw',$update);

		return true;
	}

	public function return_item($arg){
		$insert = array(
					'item_id' => $arg['item_id'],
					'trans_type' => 'RETURN',
					'trans_id' => '0',
					'trans_no' => $arg['trans_no'],
					'in_qty' => $arg['qty'],
					'out_qty' => '0',
					'branch_id' => $arg['branch_id'],
					'trans_date' => date('Y-m-d'),
					'year' => date('Y'),
					'bin_location' => $arg['bin_location'],
					'customer_id' => '1',
					'mode' => $arg['mode'],
					'trans_by' => $arg['return_by'],
					'mode' => $arg['mode']
			);
		$this->db->insert('inventory_stock_card',$insert);

		$update = array(
			'returned' => '1'
		);
		$this->db->where('trans_id',$arg['trans_id']);
		$this->db->where('item_id',$arg['item_id']);
		$this->db->update('withdraw_details',$update);

		return true;
	}

	public function get_return($arg){
		$branch_id = $this->session->userdata('branch_id');
		$mode = $this->session->userdata('mode');
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];

		$sql = "SELECT
					*,
					(SELECT item_description FROM setup_items WHERE id = item_id AND status = 'ACTIVE') 'item_description'
				FROM inventory_stock_card
				WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND branch_id = '{$branch_id}'
				AND mode = '{$mode}'
				AND trans_type = 'RETURN'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

}