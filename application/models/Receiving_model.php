<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Receiving_model extends CI_Model {

	public function get_last_rr_no(){
		$branch_id = $this->session->userdata('branch_id');

		$sql = "SELECT receiving_number 'maxrr'
				FROM receiving
				ORDER BY id DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		foreach($query->result_array() AS $row){
			return $row['maxrr'];
		}		
	}
	
	public function get_receiving_list($branch_id, $receiving_type = array(), $receiving_status = array(),$datefrom,$dateto) { 
		if ( !empty($receiving_type) ) {
			$this->db->select('transfer.particulars');
			$this->db->join('transfer','transfer.id = receiving.transfer_id','LEFT'); 
			$this->db->where_in('receiving.type', $receiving_type);
		}
		
		if ( !empty($receiving_status) ) { 
			$this->db->where_in('receiving.receiving_status', $receiving_status);
		}
		
	
		$this->db->where('receiving.branch_id_from', $branch_id);
		

		$this->db->where('receiving.trans_date >=',$datefrom);
		$this->db->where('receiving.trans_date <=',$dateto);

		
		$this->db->select('
							receiving.*, 
							receiving.id AS receiving_id ,  
							purchases.po_number, 
							suppliers.supplier_name, 
							branches_from.branch_name AS branch_name_from, 
							branches_to.branch_name AS branch_name_to, 
							received_user.username AS received_by_username
						');
		$this->db->from('receiving');
		$this->db->join('purchases', 'purchases.id = receiving.purchase_id', 'LEFT');
		$this->db->join('setup_suppliers AS suppliers', 'suppliers.id = receiving.supplier_id', 'LEFT');
		$this->db->join('setup_branches AS branches_from', 'branches_from.id = receiving.branch_id_from', 'LEFT');
		$this->db->join('setup_branches AS branches_to', 'branches_to.id = receiving.branch_id_to', 'LEFT');
		$this->db->join('setup_users AS received_user', 'received_user.id = receiving.received_by', 'LEFT');
		
		return $this->db->get()->result();
	}
	
	public function get_receiving_data($receiving_id) { 
		$this->db->where('receiving.id', $receiving_id);
		
		$this->db->select("
							receiving.*,
							receiving.remarks AS 'rem', 
							receiving.id AS receiving_id ,  
							purchases.po_number, 
							transfer.trans_no, 
							suppliers.*,
							branches_from.branch_name AS branch_name_from, 
							branches_to.branch_name AS branch_name_to, 
							received_user.username AS received_by_username
						");
		$this->db->from('receiving');
		$this->db->join('purchases', 'purchases.id = receiving.purchase_id', 'LEFT');
		$this->db->join('transfer', 'transfer.id = receiving.transfer_id', 'LEFT');
		$this->db->join('setup_suppliers AS suppliers', 'suppliers.id = receiving.supplier_id', 'LEFT');
		$this->db->join('setup_branches AS branches_from', 'branches_from.id = receiving.branch_id_from', 'LEFT');
		$this->db->join('setup_branches AS branches_to', 'branches_to.id = receiving.branch_id_to', 'LEFT');
		$this->db->join('setup_users AS received_user', 'received_user.id = receiving.received_by', 'LEFT');
		$result = $this->db->get();
		
		return $result->row(0);
	}
	
	public function get_receiving_details2($receiving_id) { 
		$this->db->where('receiving_details.receiving_id', $receiving_id);
		
		$this->db->select('
							receiving_details.*, 
							items.item_name,
							items.item_description, 
							items.unit_measure,
							items.item_code
						');
		$this->db->from('receiving_details');
		$this->db->join('receiving', 'receiving.id = receiving_details.receiving_id', 'LEFT');
		//$this->db->join('purchase_details', '(purchase_details.purchase_id = receiving.purchase_id) AND (purchase_details.item_id = receiving_details.item_id)', 'LEFT');
		$this->db->join('setup_items AS items', 'items.id = receiving_details.item_id', 'LEFT');
		
		return $this->db->get()->result();
	}
	
	public function get_receiving_bypo($purchase_id) { 
		$this->db->where('receiving.purchase_id', $purchase_id);
		
		$this->db->select('
							receiving.*, 
							purchases.po_number, 
							suppliers.supplier_name, 
							branches_from.branch_name AS branch_name_from, 
							received_user.username AS received_by_username');
		
		$this->db->from('receiving');
		$this->db->join('purchases', 'purchases.id = receiving.purchase_id', 'LEFT');
		$this->db->join('setup_suppliers AS suppliers', 'suppliers.id = receiving.supplier_id', 'LEFT');
		$this->db->join('setup_branches AS branches_from', 'branches_from.id = receiving.branch_id_from', 'LEFT');
		$this->db->join('setup_branches AS branches_to', 'branches_to.id = receiving.branch_id_to', 'LEFT');
		$this->db->join('setup_users AS received_user', 'received_user.id = receiving.received_by', 'LEFT');
		return $this->db->get()->result();
	}
	
	public function get_receiving_bytransfer($transfer_id) { 
		$this->db->where('receiving.transfer_id', $transfer_id);
		
		$this->db->select('
							receiving.*, 
							transfer.trans_no, 
							branches_from.branch_name AS branch_name_from, 
							branches_to.branch_name AS branch_name_to, 
							received_user.username AS received_by_username');
		
		$this->db->from('receiving');
		$this->db->join('transfer', 'transfer.id = receiving.transfer_id', 'LEFT');
		$this->db->join('setup_branches AS branches_from', 'branches_from.id = receiving.branch_id_from', 'LEFT');
		$this->db->join('setup_branches AS branches_to', 'branches_to.id = receiving.branch_id_to', 'LEFT');
		$this->db->join('setup_users AS received_user', 'received_user.id = receiving.received_by', 'LEFT');
		return $this->db->get()->result();
	}
	
	public function get_receiving_polist($branch_id, $where = array()) {
		if ( isset($where['receiving_status']) && ( trim($where['receiving_status']) != '' ) ) { 
			$this->db->where('purchases.receiving_status', $where['receiving_status']);
		}

		if($branch_id != '2'){
			$this->db->where('purchases.branch_id_to', $branch_id);
		}
		
		$this->db->where('purchases.status', 'APPROVED');
		$this->db->select('
							purchases.*, purchases.po_number, 
							suppliers.supplier_name, 
							branches_from.branch_name AS branch_name_from, 
							branches_to.branch_name AS branch_name_to, 
							prepared_user.username AS prepared_by_username
						');
		$this->db->from('purchases');
		$this->db->join('setup_suppliers AS suppliers', 'suppliers.id = purchases.supplier_id', 'LEFT');
		$this->db->join('setup_branches AS branches_from', 'branches_from.id = purchases.branch_id_from', 'LEFT');
		$this->db->join('setup_branches AS branches_to', 'branches_to.id = purchases.branch_id_to', 'LEFT');
		$this->db->join('setup_users AS prepared_user', 'prepared_user.id = purchases.prepared_by', 'LEFT');
		return $this->db->get()->result();
	}
	
	public function get_receiving_details($purchase_id) { 
		$this->db->where('receiving.purchase_id', $purchase_id);
		
		$this->db->select('
							receiving_details.*, 
							receiving.received_date, 
							items.item_name, 
							purchases.po_number
						');
		$this->db->from('receiving_details');
		$this->db->join('receiving', 'receiving.id = receiving_details.receiving_id', 'LEFT');
		$this->db->join('purchases', 'purchases.id = receiving.purchase_id', 'LEFT');
		$this->db->join('setup_items AS items', 'items.id = receiving_details.item_id', 'LEFT');
		return $this->db->get()->result();
	}
	
	public function get_receiving_total_received($trans_po_id, $item_id, $type) {
		
		$total_received = 0;
		switch ( strtoupper($type) ) { 
			case 'TRANSFER':
					$this->db->where('receiving.transfer_id', $trans_po_id);
				break;
			case 'PO': 
					$this->db->where('receiving.purchase_id', $trans_po_id);
				break;
			case 'RECEIVING';
					$this->db->where('receiving.id',$trans_po_id);
				break;
		}
		
		$this->db->where('receiving_details.item_id', $item_id);
		$this->db->where("receiving.status IN ('ACTIVE', 'RECEIVED')", NULL, FALSE);
		$this->db->select('SUM(receiving_details.qty) AS total_qty');
		$this->db->from('receiving_details');
		$this->db->join('receiving', 'receiving.id = receiving_details.receiving_id', 'LEFT');
		$row = $this->db->get()->row(0);
		
		$total_received = ( doubleval($row->total_qty) ) ? $row->total_qty : 0;
		return $total_received;
	}
	
	public function get_item_inventory_data($item_id, $branch_id) { 
		$this->db->where('inventory.item_id', $item_id);
		$this->db->where('inventory.branch_id', $branch_id);
		$this->db->select('inventory.*');
		$this->db->from('inventory');
		return $this->db->get()->row(0);
	}
	
	//////////////////////////////////////// ========================= PO TRANSFERS =================================
	public function get_po_receiving_data($purchase_id) {
		$this->db->where('purchases.id', $purchase_id);
		$this->db->select('
							purchases.*, 
							suppliers.supplier_name, 
							branches_from.branch_name AS branch_name_from, 
							branches_to.branch_name AS branch_name_to
						');
		$this->db->from('purchases');
		$this->db->join('setup_suppliers AS suppliers', 'suppliers.id = purchases.supplier_id', 'LEFT');
		$this->db->join('setup_branches AS branches_from', 'branches_from.id = purchases.branch_id_from', 'LEFT');
		$this->db->join('setup_branches AS branches_to', 'branches_to.id = purchases.branch_id_to', 'LEFT');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row(0);
		}else{
			return $result->num_rows();
		}
	}
	
	public function get_po_receiving_details($purchase_id) {
		$this->db->where('purchase_details.purchase_id', $purchase_id);
		
		$this->db->select('
							purchase_details.*, 
							items.item_name,
							items.item_description, 
							purchases.po_number
						');
		$this->db->from('purchase_details');
		$this->db->join('purchases', 'purchases.id = purchase_details.purchase_id', 'LEFT');
		$this->db->join('setup_items AS items', 'items.id = purchase_details.item_id', 'LEFT');
		return $this->db->get()->result();
	}
	
	public function get_po_total_qty($purchase_id, $item_id = '') { 
		if ( $item_id != '' ) { 
			$this->db->where('purchase_details.item_id', $item_id);
		}
		
		$this->db->where('purchases.id', $purchase_id);
		$this->db->select('SUM(purchase_details.qty) AS total_qty');
		$this->db->from('purchase_details');
		$this->db->join('purchases', 'purchases.id = purchase_details.purchase_id', 'LEFT');
		$row = $this->db->get()->row(0);
		
		$total_received = ( doubleval($row->total_qty) ) ? $row->total_qty : 0;
		return $total_received;
	}
	
	public function is_po_full_recieved($purchase_id) { 
		// purchase_details
		$this->db->where('purchase_details.purchase_id', $purchase_id);
		$po_details = $this->db->get('purchase_details')->result();
		
		$ctr = true;
		foreach ( $po_details AS $p_detail ) { 
			$po_total = doubleval($p_detail->qty);
			$received_total = $this->get_receiving_total_received($purchase_id, $p_detail->item_id, 'PO');
			/* echo $this->db->last_query(); */
			
			if ( $po_total > $received_total ) { 
				$ctr = false;
			}
			/* echo "\n po_total: $po_total; received_total: $received_total\n\n"; */
		}
		
		return $ctr;
	}
	
	//////////////////////////////////////// ========================= RECEIVING TRANSFERS =================================
	public function get_receiving_transfers($branch_id, $has_received = '0') {
		$this->db->where('transfer.has_received', $has_received);
		$this->db->where('transfer.branch_id_to', $branch_id);
		$this->db->where('transfer.status', 'APPROVED');
		$this->db->select('
							transfer.*, 
							branches_from.branch_name AS branch_name_from, 
							branches_to.id AS branch_id_to, 
							branches_to.branch_name AS branch_name_to, 
							prepared_user.username AS prepared_by_username
						');
		$this->db->from('transfer');
		$this->db->join('setup_branches AS branches_from', 'branches_from.id = transfer.branch_id_from', 'LEFT');
		$this->db->join('setup_branches AS branches_to', 'branches_to.id = transfer.branch_id_to', 'LEFT');
		$this->db->join('setup_users AS prepared_user', 'prepared_user.id = transfer.prepared_by', 'LEFT');
		return $this->db->get()->result();
	}
	
	public function get_transfer_receiving_data($transfer_id) {
		$this->db->where('transfer.id', $transfer_id);
		$this->db->select('
							transfer.*, 
							branches_from.branch_name AS branch_name_from, 
							branches_to.branch_name AS branch_name_to
						');
		$this->db->from('transfer');
		$this->db->join('setup_branches AS branches_from', 'branches_from.id = transfer.branch_id_from', 'LEFT');
		$this->db->join('setup_branches AS branches_to', 'branches_to.id = transfer.branch_id_to', 'LEFT');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row(0);
		}else{
			return $result->num_rows();
		}
	}
	
	public function get_transfer_receiving_details($transfer_id) {
		$this->db->where('transfer_details.trans_id', $transfer_id);
		
		$this->db->select('
							transfer_details.*, 
							items.item_name, 
							transfer.trans_no
						');
		$this->db->from('transfer_details');
		$this->db->join('transfer', 'transfer.id = transfer_details.trans_id', 'LEFT');
		$this->db->join('setup_items AS items', 'items.id = transfer_details.item_id', 'LEFT');
		return $this->db->get()->result();
	}
	
	public function is_transfer_full_recieved($transfer_id) { 
		// transfer_details
		$this->db->where('transfer_details.trans_id', $transfer_id);
		$transfer_details = $this->db->get('transfer_details')->result();
		
		$ctr = true;
		foreach ( $transfer_details AS $t_detail ) { 
			$transfer_total = doubleval($t_detail->qty);
			$received_total = $this->get_receiving_total_received($transfer_id, $t_detail->item_id, 'TRANSFER');
			/* echo $this->db->last_query(); */
			
			if ( $transfer_total > $received_total ) { 
				$ctr = false;
			}
		}
		
		return $ctr;
	}

	public function save_receiving_po($arg){
		$po_id = $arg['po_id'];
		$remarks = $arg['remarks'];
		$total_amount = $arg['total_amount'];
		$mode = $arg['mode'];

		$this->db->select("*");
		$this->db->from('purchases');
		$this->db->where('id',$po_id);
		$result = $this->db->get();

		$supplier_id = 0;
		$branch_from = 0;
		$branch_to = 0;
		foreach($result->result_array() as $row){
			$supplier_id = $row['supplier_id'];
			$branch_from = $row['branch_id_from'];
			$branch_to = $row['branch_id_to'];
		}

		$this->db->select('*');
		$this->db->from('setup_suppliers');
		$this->db->where('id',$supplier_id);
		$query = $this->db->get();

		$supplier_name = "";
		foreach($query->result_array() as $row){
			$supplier_name = $row['supplier_name'];
		}

		$insert = array(
					'purchase_id' => $po_id,
					'supplier_id' => $supplier_id,
					'branch_id_from' => $branch_from,
					'branch_id_to' => $branch_to,
					'remarks' => $remarks,
					'prepared_by' => $this->session->userdata('userid'),
					'received_by' => $this->session->userdata('userid'),
					'received_date' => date('Y-m-d'),
					'approved_by' => $this->session->userdata('userid'),
					'trans_date' => date('Y-m-d'),
					'status' => 'RECEIVED',
					'receiving_status' => 'FULL',
					'type' => 'PO',
					'mode' => $mode
			);
		$this->db->insert('receiving',$insert);

		$id = $this->db->insert_id();

		$receiving_number = 'RR-'.date('m').'-'.str_pad($id,3,'0',STR_PAD_LEFT).'-'. date('Y').'-'.$branch_to;

		$update = array(
				'receiving_number' => $receiving_number
			);
		$this->db->where('id',$id);
		$this->db->update('receiving',$update);

		foreach($data as $row){
			$item_id = $row['item_id'];
			$qty = str_replace(',','',$row['qty']);

			$bin_location = "";
			if(!empty($row['box_no'])){
				$bin_location = $mode.'-'.$row['floor'].'-'.$row['rack'].'-'.$row['bin'].'-'.$row['box_no'];
			}else{
				$bin_location = $mode.'-'.$row['floor'].'-'.$row['rack'].'-'.$row['bin'];
			}

			$insert = array(
					'receiving_id' => $id,
					'item_id' => $row['item_id'],
					'qty' => str_replace(',','',$row['qty']),
					'price' => str_replace(',','',$row['price']),
					'total_price' => str_replace(',','',$row['total_price']),
					'location_from' => $branch_from,
					'location_to' => $branch_to,
					'date_generated' => "",
					'bin_location' => $bin_location
				);
			$this->db->insert('receiving_details',$insert);

			$primary_id = $this->db->insert_id();

			$insert = array(
					'item_id' => $item_id,
					'trans_no' => $receiving_number,
					'trans_type' => 'RECEIVING',
					'trans_id' => $id,
					'in_qty' => $qty,
					'out_qty' => '0',
					'prev_qty' => '0',
					'new_qty' => '0',
					'branch_id' => $branch_to,
					'supplier_id' => $supplier_id,
					'supplier_name' => $supplier_name,
					'branch_from_id' => $branch_from,
					'branch_from_name' => '',
					'branch_to_id' => $branch_to,
					'branch_to_name' => '',
					'trans_date' => date('Y-m-d'),
					'year' => date('Y'),
					'bin_location' => $bin_location,
					'mode' => $mode,
					'reference_id' => $primary_id
				);
			$this->db->insert('inventory_stock_card',$insert);
		}

		$sql = "SELECT SUM(qty) 't_qty' FROM purchase_details WHERE purchase_id = '{$po_id}' GROUP BY purchase_id";
		$result = $this->db->query($sql);

		$t_pqty = 0;
		foreach($result->result_array() as $row){
			$t_pqty = $row['t_qty'];
		}

		$sql = "SELECT SUM(qty) 't_qty' FROM receiving_details LEFT JOIN receiving ON (receiving_details.receiving_id = receiving.id) WHERE type = 'PO' AND status = 'RECEIVED' AND purchase_id = '{$po_id}' GROUP BY purchase_id";
		$result = $this->db->query($sql);

		$t_rqty = 0;
		foreach($result->result_array() as $row){
			$t_rqty = $row['t_qty'];
		}

		$received_status = "PENDING";
		if($t_pqty == $t_rqty){
			$received_status = "FULL";
		}elseif($t_pqty != $t_rqty){
			$received_status = "PARTIAL";
		}

		$sql = "UPDATE purchases SET received_status = '{$received_status}' WHERE id = '{$po_id}'";
		$this->db->query($sql);

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $receiving_number,
				'3' => date('Y-m-d'),
				'4' => 'RECEIVING',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function save_receiving($arg){
		$supplier = $arg['supplier'];
		$supplier_name = $arg['supplier_name'];
		$branch_to = $arg['branch_to'];
		$remarks = $arg['remarks'];
		$requested_by = $arg['requested_by'];
		$data = $arg['data'];
		$total_amount = $arg['total_amount'];

		$this->db->select('*');
		$this->db->from('setup_branches');
		$this->db->where('id',$this->session->userdata('branch_id'));
		$query = $this->db->get();

		$branch_name = "";
		foreach($query->result_array() as $row){
			$branch_name = $row['branch_name'];
		}

		$insert = array(
					'supplier_id' => $supplier,
					'branch_id_from' => $this->session->userdata('branch_id'),
					'branch_id_to' => $this->session->userdata('branch_id'),
					'requested_by' => $requested_by,
					'remarks' => $remarks,
					'prepared_by' => $this->session->userdata('userid'),
					'received_by' => $this->session->userdata('userid'),
					'received_date' => date('Y-m-d'),
					'total_amount' => $total_amount,
					'approved_by' => $this->session->userdata('userid'),
					'trans_date' => date('Y-m-d'),
					'status' => 'RECEIVED',
					'receiving_status' => 'FULL',
					'type' => 'DIRECT',
					'si_number' => $arg['si_number'],
					'dr_number' => $arg['dr_number'],
					'mode' => $arg['mode']
			);
		$this->db->insert('receiving',$insert);

		$id = $this->db->insert_id();

		//update receiving_main with receiving_number

		/*$last_rrno = $this->get_last_rr_no();

		$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_rrno[0]['maxrr']."',7,LENGTH('".$last_rrno[0]['maxrr']."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'rr_no'";
		$query = $this->db->query($sql);

		$receiving_number = "";
		foreach($query->result_array() as $row){
			$receiving_number = 'RR-'.date('m').'-'.$row['rr_no'].'-'.date('Y').'-'.$this->session->userdata('branch_id');
		}*/

		$receiving_number = 'RR-'.date('m').'-'.str_pad($id,3,'0',STR_PAD_LEFT).'-'. date('Y').'-'.$this->session->userdata('branch_id');

		$update = array(
				'receiving_number' => $receiving_number
			);
		$this->db->where('id',$id);
		$this->db->update('receiving',$update);

		//update inventory qty
		/*foreach($data as $row){
			$item_id = $row['item_id'];
			$qty = $row['qty'];

			$this->db->select('*');
			$this->db->from('inventory');
			$this->db->where('item_id',$item_id);
			$this->db->where('branch_id',$branch_to);
			$qry = $this->db->get();

			if($qry->num_rows() > 0){
				$sql = "UPDATE inventory SET qty = qty + {$qty} WHERE item_id = '{$item_id}' AND branch_id = '{$branch_to}'"; 
				$this->db->query($sql);
			}else{
				$insert = array(
						'item_id' => $item_id,
						'branch_id' => $branch_to,
						'qty' => $qty
					);
				$this->db->insert('inventory',$insert);
			}
		}*/

		/*$insert = array(
					'rr_id' => $id,
					'rr_no' => $receiving_number,
					'rr_date' => date('Y-m-d'),
					'supplier_id' => $supplier,
					'supplier_name' => $supplier_name,
					'po_status' => 'APPROVED',
					'rr_status' => 'RECEIVED',
					'rr_total_amount' => $total_amount,
					'remarks' => $remarks,
					'branch_id_from' => $this->session->userdata('branch_id'),
					'branch_id_to' => $this->session->userdata('branch_id')
			);
		$this->db->insert('purchase_summary',$insert);*/

		foreach($data as $row){
			$item_id = $row['item_id'];
			$qty = str_replace(',','',$row['qty']);

			$insert = array(
					'receiving_id' => $id,
					'item_id' => $row['item_id'],
					'qty' => str_replace(',','',$row['qty']),
					'price' => str_replace(',','',$row['price']),
					'total_price' => str_replace(',','',$row['total_price']),
					'location_from' => $row['location_from'],
					'location_to' => $this->session->userdata('branch_id'),
					'date_generated' => $row['date_generated'],
					'bin_location' => $row['bin_location']
				);
			$this->db->insert('receiving_details',$insert);

			$primary_id = $this->db->insert_id();

			$insert = array(
					'item_id' => $item_id,
					'trans_no' => $receiving_number,
					'trans_type' => 'RECEIVING',
					'trans_id' => $id,
					'in_qty' => $qty,
					'out_qty' => '0',
					'prev_qty' => '0',
					'new_qty' => '0',
					'branch_id' => $this->session->userdata('branch_id'),
					'supplier_id' => $supplier,
					'supplier_name' => $supplier_name,
					'branch_from_id' => '0',
					'branch_from_name' => '',
					'branch_to_id' => $this->session->userdata('branch_id'),
					'branch_to_name' => '',
					'trans_date' => date('Y-m-d'),
					'year' => date('Y'),
					'bin_location' => $row['bin_location'],
					'mode' => $arg['mode'],
					'reference_id' => $primary_id
				);
			$this->db->insert('inventory_stock_card',$insert);
		}
		
		

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $receiving_number,
				'3' => date('Y-m-d'),
				'4' => 'DIRECT RECEIVING',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function receiving_update($arg){
		$update = array(
			'si_number' => $arg['si_number'],
			'dr_number' => $arg['dr_number'],
			'remarks' => $arg['remarks'],
			'received_date' => $arg['date_receive'],
			'received_by' => $arg['checked_by'],
			'approved_by' => $arg['approved_by'],
			'requested_by' => $arg['requested_by'],
			'trans_type' => $arg['trans_type'],
			'si_date' => $arg['si_date'],
			'freight_cost' => $arg['freight_cost'],
			'date_updated' => date('Y-m-d h:i:s')
		);
		$this->db->where('id',$arg['receiving_id']);
		$this->db->update('receiving',$update);

		$this->db->select("*,(SELECT supplier_name FROM setup_suppliers WHERE id = supplier_id) 'supplier_name'");
		$this->db->from('receiving');
		$this->db->where('id',$arg['receiving_id']);
		$result = $this->db->get();

		$receiving_number = "";
		$supplier = "";
		$supplier_name = "";
		$branch_id = "";
		$branch_from = "";
		foreach($result->result_array() as $row){
			$receiving_number = $row['receiving_number'];
			$supplier = $row['supplier_id'];
			$supplier_name = $row['supplier_name'];
			$branch_id = $row['branch_id_to'];
			$branch_from = $row['branch_id_from'];
		}

		$insert = array();

		$this->db->select('*');
		$this->db->from('receiving_details');
		$this->db->where('receiving_id',$arg['receiving_id']);
		$result = $this->db->get();

		foreach($result->result_array() as $key=>$row){
			$item_id = $row['item_id'];
			$qty = $row['qty'];

			$insert[$key] = array(
					'item_id' => $item_id,
					'trans_no' => $receiving_number,
					'trans_type' => 'RETURN RECEIVING',
					'trans_id' => $arg['receiving_id'],
					'in_qty' => '0',
					'out_qty' => $qty,
					'prev_qty' => '0',
					'new_qty' => '0',
					'branch_id' => $branch_id,
					'supplier_id' => $supplier,
					'supplier_name' => $supplier_name,
					'branch_from_id' => $this->session->userdata('branch_id'),
					'branch_from_name' => '',
					'branch_to_id' => $branch_id,
					'branch_to_name' => '',
					'trans_date' => date('Y-m-d'),
					'year' => date('Y')
				);
		}
		$this->db->insert_batch('inventory_stock_card',$insert);

		$this->db->where('receiving_id',$arg['receiving_id']);
		$this->db->delete('receiving_details');

		$data = $arg['data'];

		foreach($data as $key=>$row){
			$insert[$key] = array(
					'receiving_id' => $arg['receiving_id'],
					'item_id' => $row['item_id'],
					'qty' => $row['qty'],
					'price' => str_replace(',','',$row['price']),
					'total_price' => str_replace(',','',$row['amount'])
				);
		}
		$this->db->insert_batch('receiving_details',$insert);

		foreach($data as $key=>$row){
			$item_id = $row['item_id'];
			$qty = $row['qty'];

			$insert[$key] = array(
					'item_id' => $item_id,
					'trans_no' => $receiving_number,
					'trans_type' => 'RECEIVING',
					'trans_id' => $arg['receiving_id'],
					'in_qty' => $qty,
					'out_qty' => '0',
					'prev_qty' => '0',
					'new_qty' => '0',
					'branch_id' => $branch_id,
					'supplier_id' => $supplier,
					'supplier_name' => $supplier_name,
					'branch_from_id' => $branch_from,
					'branch_from_name' => '',
					'branch_to_id' => $branch_id,
					'branch_to_name' => '',
					'trans_date' => date('Y-m-d'),
					'year' => date('Y')
				);
		}
		$this->db->insert_batch('inventory_stock_card',$insert);


		//event logs
		$arg = array(
				'1' => $arg['receiving_id'],
				'2' => $receiving_number,
				'3' => date('Y-m-d'),
				'4' => 'RECEIVING',
				'5' => 'UPDATE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}
	
	public function direct_receiving_update($arg){
		$update = array(
			'remarks' => $arg['remarks'],
			'date_updated' => date('Y-m-d h:i:s')
		);
		$this->db->where('id',$arg['receiving_id']);
		$this->db->update('receiving',$update);

		$this->db->select('*');
		$this->db->from('receiving');
		$this->db->where('id',$arg['receiving_id']);
		$result = $this->db->get();

		$receiving_number = "";
		foreach($result->result_array() as $row){
			$receiving_number = $row['receiving_number'];
		}

		$data = $arg['data'];

		foreach($data as $row){
			$update = array(
					'bin_location' => $row['bin_location']
				);
			$this->db->where('item_id',$row['item_id']);
			$this->db->where('id',$row['primary_id']);
			$this->db->where('receiving_id',$arg['receiving_id']);
			$this->db->update('receiving_details',$update);
		}

		foreach($data as $row){
			$item_id = $row['item_id'];
			$qty = $row['qty'];

			$update = array(
					'bin_location' => $row['bin_location']
				);
			$this->db->where('trans_id',$arg['receiving_id']);
			$this->db->where('trans_type','RECEIVING');
			$this->db->where('item_id',$item_id);
			$this->db->where('reference_id',$row['primary_id']);
			$this->db->update('inventory_stock_card',$update);
		}

		//event logs
		$arg = array(
				'1' => $arg['receiving_id'],
				'2' => $receiving_number,
				'3' => date('Y-m-d'),
				'4' => 'RECEIVING',
				'5' => 'UPDATE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	public function check($id){
		$update = array('status_checked' => 'CHECKED');
		$this->db->where('id',$id);
		$this->db->update('receiving',$update);

		return true;
	}

	public function get_main_id($id){
		$this->db->select("*,(SELECT supplier_name FROM setup_suppliers WHERE id = supplier_id) 'customer_name'");
		$this->db->from('receiving');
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
					(SELECT item_description FROM setup_items WHERE setup_items.id = receiving_details.item_id) AS 'item_description',
					(SELECT unit_measure FROM setup_items WHERE setup_items.id = receiving_details.item_id) AS 'unit_measure',
					(SELECT item_code FROM setup_items WHERE setup_items.id = receiving_details.item_id) AS 'item_code'
				FROM receiving_details
				WHERE receiving_id = '{$id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}else{
			return $query->num_rows();
		}
	}

	public function save_pos($arg){
		$total_amount = $arg['total_price'];		

		$insert = array(
					'supplier_id' => '1',
					'branch_id_from' => $this->session->userdata('branch_id'),
					'branch_id_to' => $this->session->userdata('branch_id'),
					'requested_by' => $this->session->userdata('userid'),
					'remarks' => $arg['remarks'],
					'prepared_by' => $this->session->userdata('userid'),
					'received_by' => $this->session->userdata('userid'),
					'received_date' => date('Y-m-d'),
					'total_amount' => $total_amount,
					'approved_by' => $this->session->userdata('userid'),
					'trans_date' => date('Y-m-d'),
					'status' => 'RECEIVED',
					'receiving_status' => 'FULL',
					'type' => 'DIRECT',
					'si_number' => '',
					'dr_number' => ''
			);
		$this->db->insert('receiving',$insert);

		$id = $this->db->insert_id();

		$receiving_number = 'RR-'.date('m').'-'.str_pad($id,3,'0',STR_PAD_LEFT).'-'. date('Y').'-'.$this->session->userdata('branch_id');

		$update = array(
			'receiving_number' => $receiving_number
		);
		$this->db->where('id',$id);
		$this->db->update('receiving',$update);

		$insert = array(
			'receiving_id' => $id,
			'item_id' => $arg['item_id'],
			'qty' => $arg['qty'],
			'price' => $arg['price'],
			'total_price' => $arg['total_price'],
			'location_from' => $arg['location_id'],
			'location_to' => $this->session->userdata('branch_id'),
			'date_generated' => $arg['date_generated'],
			'bin_location' => $arg['bin_location']
		);
		$this->db->insert('receiving_details',$insert);

		$insert = array(
			'item_id' => $arg['item_id'],
			'trans_no' => $receiving_number,
			'trans_type' => 'RECEIVING',
			'trans_id' => $id,
			'in_qty' => $arg['qty'],
			'out_qty' => '0',
			'prev_qty' => '0',
			'new_qty' => '0',
			'branch_id' => $this->session->userdata('branch_id'),
			'supplier_id' => '1',
			'supplier_name' => '',
			'branch_from_id' => '0',
			'branch_from_name' => '',
			'branch_to_id' => $this->session->userdata('branch_id'),
			'branch_to_name' => '',
			'trans_date' => date('Y-m-d'),
			'year' => date('Y'),
			'bin_location' => $arg['bin_location'],
			'mode' => $arg['mode']
		);
		$this->db->insert('inventory_stock_card',$insert);


		return true;
	}

	public function get_all_receiving_pos($date_from,$date_to){
		$today = date('Y-m-d');

		$sql = "SELECT
					*,
					(SELECT item_description FROM setup_items WHERE setup_items.id = receiving_details.item_id) 'item_description'
				FROM receiving
				LEFT JOIN receiving_details
				ON (receiving.id = receiving_details.receiving_id)
				WHERE trans_date BETWEEN '{$date_from}' AND '{$date_to}'
				ORDER BY receiving.id DESC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_last_id($date_from,$date_to){
		/*$this->db->select('receiving_number');
		$this->db->from('receiving');
		$this->db->where('trans_date',date('Y-m-d'));
		$this->db->order_by('id','DESC');
		$this->db->limit(1);
		$result = $this->db->get();*/
		$sql = "SELECT receiving_number FROM receiving WHERE trans_date BETWEEN '{$date_from}' AND '{$date_to}' ORDER BY id DESC LIMIT 1";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return $row['receiving_number'];
			}
		}
	}

	public function get_location($mode){
		$this->db->select('*');
		$this->db->from('setup_floor');
		$this->db->where('branch_code',$mode);
		$this->db->where('status','ACTIVE');
		$this->db->group_by('floor_name');
		$this->db->order_by('floor_name','ASC');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_rack($branch_code,$floor_no){
		$this->db->select("floor_name");
		$this->db->from('setup_floor');
		$this->db->where('id',$floor_no);
		$result = $this->db->get();

		$flr = "";
		foreach($result->result_array() as $row){
			$flr = $row['floor_name'];
		}


		$this->db->select('*');
		$this->db->from('setup_rack');
		$this->db->where('branch_code',$branch_code);
		$this->db->where('floor_no',$flr);
		$this->db->where('status','ACTIVE');
		$this->db->group_by('rack_no');
		$this->db->order_by('rack_no','ASC');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_bin($branch_code,$floor_no,$rack_no){
		$this->db->select("floor_name");
		$this->db->from('setup_floor');
		$this->db->where('id',$floor_no);
		$result = $this->db->get();

		$flr = "";
		foreach($result->result_array() as $row){
			$flr = $row['floor_name'];
		}


		$this->db->select('*');
		$this->db->from('setup_rack');
		$this->db->where('branch_code',$branch_code);
		$this->db->where('floor_no',$flr);
		$this->db->where('rack_no',$rack_no);
		$this->db->group_by('bin');
		$this->db->order_by('bin','ASC');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}
	
}