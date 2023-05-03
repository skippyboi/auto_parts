<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Transfer_model extends CI_Model {
	
	public function __construct(){
		parent :: __construct();
	}

	public function get_last_so_no(){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT trans_no 'maxso'
				FROM transfer
				WHERE branch_id_from = '{$branch_id}'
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
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT
					*
				FROM transfer
				WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND branch_id_from = '{$branch_id}'
				ORDER BY trans_date DESC";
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

		$sql = "SELECT
					*,
					(SELECT po_price FROM setup_items_price WHERE setup_items.id = setup_items_price.item_id ORDER BY setup_items_price.date_added DESC LIMIT 1) AS 'po_price'
					#(SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '{$branch_id}') AS 'inv_qty'
				FROM setup_items
				WHERE status = 'ACTIVE'
		        {$where}
		        #AND (SELECT (SUM(in_qty) - SUM(out_qty)) FROM inventory_stock_card WHERE inventory_stock_card.item_id = setup_items.id AND inventory_stock_card.branch_id = '{$branch_id}') > 0";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function transfer_save($arg){
		$branch_from = $arg['branch_from'];
		$branch_to = $arg['branch_to'];

		$last_so_no = $this->get_last_so_no();

		$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_so_no[0]['maxso']."',7,LENGTH('".$last_so_no[0]['maxso']."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'so_no'";
		$query = $this->db->query($sql);

		$lastsono = "";
		foreach($query->result_array() as $row){
			$lastsono = 'TR-'.date('m').'-'.$row['so_no'].'-'.date('Y').'-'.$branch_from;
		}

		$insert = array(
					'branch_id_from' => $arg['branch_from'],
					'branch_name_from' => $arg['branch_name_from'],
					'branch_address_from' => $arg['branch_address_from'],
					'branch_id_to' => $arg['branch_to'],
					'branch_name_to' => $arg['branch_name_to'],
					'branch_address_to' => $arg['branch_address_to'],
					'reference_no' => $arg['reference_no'],
					'total_amount' => $arg['total_amount'],
					'prepared_by' => $this->session->userdata('userid'),
					'trans_date' => $arg['trans_date'],
					'status' => 'PENDING',
					'balance' => $arg['total_amount'],
					'requested_by' => $arg['requested_by'],
					'particulars' => $arg['particulars']
			);
		$this->db->insert('transfer',$insert);

		$id = $this->db->insert_id();

		$trans_date = $arg['trans_date'];
		$data = $arg['data'];

		foreach($data as $row_data){
			$qty = $row_data['qty'];
			$item_id = $row_data['item_id'];

			$this->db->select('*');
			$this->db->from('transfer_details');
			$this->db->where('item_id',$item_id);
			$this->db->where('trans_id',$id);
			$query = $this->db->get();

			if($query->num_rows() == 0){
				$insert = array(
							'trans_id' => $id,
							'item_id' => $row_data['item_id'],
							'price' => str_replace(',','',$row_data['price']),
							'qty' => $row_data['qty'],
							'discount_percentage' => str_replace(',','',$row_data['discount_percentage']),
							'discount_amount' => str_replace(',','',$row_data['discount_amount']),
							'total_price' => str_replace(',','',$row_data['net_total'])
					);
				$this->db->insert('transfer_details',$insert);

				/*$sq = "UPDATE inventory SET qty = qty - '{$qty}' WHERE item_id = '{$item_id}' AND branch_id = '{$branch_from}'";
				$this->db->query($sq);*/

				$this->db->select('*');
				$this->db->from('inventory_stock_card');
				$this->db->where('item_id',$item_id);
				$this->db->where('trans_id',$id);
				$this->db->where('branch_id',$branch_from);
				$this->db->where('trans_type','TRANSFER');
				$this->db->where('trans_date',$trans_date);
				$query = $this->db->get();

				if($query->num_rows() == 0){
					$insert = array(
								'item_id' => $item_id,
								'trans_type' => 'TRANSFER',
								'trans_id' => $id,
								'out_qty' => $qty,
								'branch_id' => $branch_from,
								'trans_date' => $trans_date,
								'branch_from_id' => $arg['branch_from'],
								'branch_from_name' => $arg['branch_name_from'],
								'branch_to_id' => $arg['branch_to'],
								'branch_to_name' => $arg['branch_name_to'],
								'year' => date('Y')
						);
					$this->db->insert('inventory_stock_card',$insert);
				}
			}
		}

		$update = array(
					'trans_no' => $lastsono
			);
		$this->db->where('id',$id);
		$this->db->where('branch_id_from',$branch_from);
		$this->db->update('transfer',$update);

		$update = array(
					'trans_no' => $lastsono
			);
		$this->db->where('trans_id',$id);
		$this->db->where('trans_type','TRANSFER');
		$this->db->where('branch_id',$branch_from);
		$this->db->where('trans_date',$trans_date);
		$this->db->update('inventory_stock_card',$update);

		$this->db->select('*');
		$this->db->from('transfer_summary');
		$this->db->where('trans_id',$id);
		$this->db->where('branch_from_id',$branch_from);
		$this->db->where('trans_no',$lastsono);
		$query = $this->db->get();

		if($query->num_rows() == 0){
			$ins = array(
					'trans_id' => $id,
					'trans_no' => $lastsono,
					'trans_date' => $trans_date,
					'branch_from_id' => $branch_from,
					'branch_from_name' => $arg['branch_name_from'],
					'branch_to_id' => $branch_to,
					'branch_to_name' => $arg['branch_name_to'],
					'total_amount' => $arg['total_amount'],
					'status' => 'PENDING',
					'balance' => $arg['total_amount']
				);
			$this->db->insert('transfer_summary',$ins);
		}

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $lastsono,
				'3' => date('Y-m-d'),
				'4' => 'TRANSFER',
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
		$this->db->update('transfer',$update);

		$update = array('status' => 'DISPATCHED');
		$this->db->where('trans_id',$id);
		$this->db->update('transfer_summary',$update);

		//event logs
		$arg = array(
				'1' => $id,
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'TRANSFER',
				'5' => 'APPROVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function get_main_id($id){
		$this->db->select('*');
		$this->db->from('transfer');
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
					(SELECT item_name FROM setup_items WHERE setup_items.id = transfer_details.item_id) AS 'item_name',
					(SELECT unit_measure FROM setup_items WHERE setup_items.id = transfer_details.item_id) AS 'unit_measure',
					(SELECT item_code FROM setup_items WHERE setup_items.id = transfer_details.item_id) AS 'item_code'
				FROM transfer_details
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

		$sql = "UPDATE transfer SET status = 'CANCELLED' WHERE id = '{$id}'";
		$this->db->query($sql);

		$this->db->select('branch_id_from');
		$this->db->from('transfer');
		$this->db->where('id',$id);
		$query = $this->db->get();

		$branch_id = 0;
		foreach($query->result_array() as $row){
			$branch_id = $row['branch_id_from'];
		}

		$this->db->select('*');
		$this->db->from('transfer_details');
		$this->db->where('trans_id',$id);
		$query = $this->db->get();

		foreach($query->result_array() as $row){
			$qty = $row['qty'];
			$item_no = $row['item_id'];

			/*$sq = "UPDATE inventory SET qty = qty + '{$qty}' WHERE item_id = '{$item_no}' AND branch_id = '{$branch_id}'";
			$this->db->query($sq);*/

			$sq = "UPDATE inventory_stock_card SET out_qty = '0' WHERE item_id = '{$item_no}' AND trans_type = 'TRANSFER' AND trans_id = '{$id}' AND branch_id = '{$branch_id}'";
			$this->db->query($sq);
		}

		$update = array('status' => 'CANCELLED');
		$this->db->where('trans_id',$id);
		$this->db->update('transfer_summary',$update);

		//event logs
		$arg = array(
				'1' => $id,
				'2' => '',
				'3' => date('Y-m-d'),
				'4' => 'TRANSFER',
				'5' => 'CANCEL',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function transfer_update($arg){
		$transfer_id = $arg['transfer_id'];
		$trans_date = $arg['trans_date'];
		$data = $arg['data'];

		$this->db->select('*');
		$this->db->from('transfer');
		$this->db->where('id',$transfer_id);
		$query = $this->db->get();

		$branch_id = "";
		$trans_no = "";
		foreach($query->result_array() as $row){
			$branch_id = $row['branch_id_from'];
			$trans_no = $row['trans_no'];
		}

		$update = array(
					'reference_no' => $arg['reference_no'],
					'modified_by' => $this->session->userdata('userid'),
					'requested_by' => $arg['requested_by'],
					'particulars' => $arg['particulars']
			);
		$this->db->where('id',$transfer_id);
		$this->db->update('transfer',$update);

		$update = array(
				'remarks' => $arg['particulars']
			);
		$this->db->where('trans_id',$transfer_id);
		$this->db->update('transfer_summary',$update);

		//event logs
		$arg = array(
				'1' => $transfer_id,
				'2' => $trans_no,
				'3' => date('Y-m-d'),
				'4' => 'TRANSFER',
				'5' => 'MODIFY',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

}