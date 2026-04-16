<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchases extends CI_Controller {

	public function __construct() 	{
		parent::__construct();
		$this->load->model('Purchases_model', 'purchases_m');
		
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');

		$this->head = $this->site_m->get_header();
	}
	
	public function index() {
		
	}
	
	public function print_po($purchase_id) { 
		$data['po_data'] = $this->purchases_m->get_purchase_data( $purchase_id );
		$data['po_details'] = $this->purchases_m->get_po_details($purchase_id);
		$data['header'] = $this->site_m->get_header_branch_to($data['po_data']->branch_id_to);

		$data['prepared'] = $this->site_m->get_row('setup_users',array('id' => $data['po_data']->prepared_by));
		
		$this->load->view('print_templates/print_po_view', $data);
	}
	
	public function create_po() { 
		$data['setup_suppliers'] = $this->site_m->get_result('setup_suppliers', array('status' => 'ACTIVE'));
		$data['setup_branches'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));
		$data['session_supplier'] = $this->site_m->get_row('setup_branches',array('id' => $this->session->userdata('branch_id')));
		$data['mode_type'] = "Purchase Order";
		
		$this->layout->pagename = 'Purchase Order';
		$this->layout->site_js = array('purchase-order-js.js');
		$this->layout->render('purchase_order_view', $data);
	}
	
	public function edit_po($po_id) { 
		$data['setup_suppliers'] = $this->site_m->get_result('setup_suppliers', array('status' => 'ACTIVE'));
		$data['setup_branches'] = $this->site_m->get_result('setup_branches', array('status' => 'ACTIVE'));
		
		$data['po_data'] = $this->site_m->get_row('purchases', array('id' => $po_id));
		$data['po_details'] = $this->purchases_m->get_po_details($po_id);
		
		$this->layout->pagename = 'Edit Purchase Order';
		$this->layout->site_js = array('edit-purchase-order-js.js');
		$this->layout->render('edit_purchase_order_view', $data);
	}
	
	public function get_item_enter(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			 $where = "AND setup_items.item_description LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->purchases_m->get_item_enter($where);

		echo json_encode($result);
	}

	public function get_item_code_enter(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			 $where = "AND item_code LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->purchases_m->get_item_enter($where);

		echo json_encode($result);
	}

	public function get_item_code_pos_enter(){
		$temp = explode('_',$this->input->get('temp'));
		$item_code = $temp[0];

		$where = "AND id = '{$item_code}'";
					
		$result = $this->purchases_m->get_item_enter_pos($where);

		echo json_encode($result);
	}

	public function check_status(){
		$item_code = $this->input->get('item_id');

		$where = "WHERE id = '{$item_code}'";
					
		$result = $this->purchases_m->check_status($where);

		echo json_encode($result);
	}
	
	public function process_po_approval() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$po_id = trim($this->input->post('poid'));
		
		$po_main = $this->site_m->get_row('purchases', array('id' => $po_id));
		$po_details = $this->site_m->get_result('purchase_details', array('purchase_id' => $po_id));
		
		if ( count($po_main) && count($po_details) ) { 
			// Update PO table.
			$update_po = array( 
				'receiving_status' => 'PENDING', 
				'status' => 'APPROVED', 
				'approved_by' => $this->session->userdata('userid'), 
				'date_updated' => date('Y-m-d H:i:s')
			);
			$where_po = array(
				'id' => $po_id
			);
			$this->site_m->update('purchases', $update_po, $where_po);

			//event logs
			$arg = array(
					'1' => $po_id,
					'2' => '',
					'3' => date('Y-m-d'),
					'4' => 'PURCHASE',
					'5' => 'APPROVE',
					'6' => $this->session->userdata('fullname'),
					'7' => $this->session->userdata('userid')
				);
			$this->site_m->create_event_logs($arg);
		}
	}
	
	public function process_cancel_approval() {
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$po_id = trim($this->input->post('poid'));
		$po_main = $this->site_m->get_row('purchases', array('id' => $po_id));
		
		if ( count($po_main) ) { 
			// Update PO table.
			$update_po = array( 
				'status' => 'CANCELLED',
				'receiving_status' => 'CANCELLED', 
				'approved_by' => $this->session->userdata('userid'), 
				'date_updated' => date('Y-m-d H:i:s')
			);
			$where_po = array(
				'id' => $po_id
			);
			$this->site_m->update('purchases', $update_po, $where_po);

			$this->db->where('trans_id',$po_id);
			$this->db->where('trans_type','PURCHASE');
			$this->db->delete('supplier_ledger');

			//event logs
			$arg = array(
					'1' => $po_id,
					'2' => '',
					'3' => date('Y-m-d'),
					'4' => 'PURCHASE',
					'5' => 'CANCEL APPROVAL',
					'6' => $this->session->userdata('fullname'),
					'7' => $this->session->userdata('userid')
				);
			$this->site_m->create_event_logs($arg);
		}
	}
	
	public function process_savepo() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		/* print_r($this->input->post()); */
		
		$user_id = $this->session->userdata('userid');
		$logged_userinfo = $this->users_m->get_userinfo($user_id);
		
		$supplier_id = trim($this->input->post('supplier'));
		$branch_id_to = trim($this->input->post('branch_to'));
		$trans_type = trim($this->input->post('mode'));
		$remarks = trim($this->input->post('remarks'));
		$requested_by = trim($this->input->post('requested_by'));
		/*$delivery_date = trim($this->input->post('delivery_date'));
		$delivery_date = ( $delivery_date != '' ) ? date('Y-m-d', strtotime($delivery_date)) : '';*/

		
		$sess_poitems_list = ( !is_null($this->input->post('data')) ) ? json_decode($this->input->post('data'),true) : array();

		$this->db->select("*");
		$this->db->from("setup_suppliers");
		$this->db->where('id',$supplier_id);
		$result = $this->db->get();

		$supplier_name = "";
		foreach($result->result_array() as $row){
			$supplier_name = $row['supplier_name'];
		}
		
		$ctr = false;
		$msg = '';
		$errors = array();
		
		// ===== FORM VALIDATIONS =====
		if ( $supplier_id == '' ) { array_push($errors, 'Please specify supplier.'); }
		if ( $branch_id_to == '' ) { array_push($errors, 'Please specify branch.'); }
		/*if ( $delivery_date == '' ) { array_push($errors, 'Please specify delivery date.'); } 
		else if ( strtotime($delivery_date) < strtotime(date('Y-m-d')) ) { array_push($errors, 'Delivery date is invalid.'); }*/
		if ( !count($sess_poitems_list) ) { array_push($errors, 'There are no PO items.'); }
		
		if ( count($errors) ) { 
			foreach ( $errors AS $error ) { 
				$msg .= "\n$error";
			}
		}
		else { 
			$insert_data = array( 
				'supplier_id' => $supplier_id, 
				'branch_id_to' => $branch_id_to, 
				'branch_id_from' => $logged_userinfo->branch_id, 
				'delivery_date' => date('Y-m-d'), 
				'trans_type' => $trans_type,
				'remarks' => $remarks,
				'requested_by' => $requested_by, 
				'prepared_by' => $logged_userinfo->id, 
				'receiving_status' => 'PENDING', 
				'trans_date' => date('Y-m-d'), 
				'status' => 'ACTIVE'
			);
			$po_id = $this->site_m->insert('purchases', $insert_data);
			
			if ( (int)$po_id ) { 
				/*$po_number = 'PO-' . date('m') . date('d') . '-' . date('Y') . '-' . $po_id;*/
				$total_amount = $total_price = 0;
				
				$po_details = array();
				foreach ( $sess_poitems_list AS $po_item ) { 
					$total_price = doubleval(str_replace(',','',$po_item['price'])) * doubleval($po_item['qty']);
					$ctr_po_details = array( 
						'purchase_id' => $po_id, 
						'item_id' => $po_item['item_id'], 
						'qty' => $po_item['qty'], 
						'po_price' => str_replace(',','',$po_item['price']), 
						'total_price' => $total_price, 
						'date_added' => date('Y-m-d H:i:s')
					);
					
					$total_amount += $total_price;
					array_push($po_details, $ctr_po_details);
				}
				
				$this->site_m->insert_batch('purchase_details', $po_details);

				$last_pono = $this->purchases_m->get_last_po_no();

				$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_pono[0]['maxpo']."',7,LENGTH('".$last_pono[0]['maxpo']."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'po_no'";
				$query = $this->db->query($sql);

				$po_number = "";
				foreach($query->result_array() as $row){
					$po_number = 'PO-'.date('m').'-'.$row['po_no'].'-'.date('Y').'-'.$branch_id_to;
				}

				$update_podata = array( 
					'po_number' => $po_number, 
					'total_amount' => $total_amount
				);
				$update_where = array( 
					'id' => $po_id
				);
				$this->site_m->update('purchases', $update_podata, $update_where);
				
				//$this->session->unset_userdata('po_items');

				$ledger = array(
					'trans_id' => $po_id,
					'trans_no' => $po_number,
					'trans_date' => date('Y-m-d'),
					'trans_type' => 'PURCHASE',
					'supplier_id' => $supplier_id,
					'supplier_name' => $supplier_name,
					'branch_id' => $branch_id_to,
					'debit' => $total_amount,
					'credit' => '0',
					'balance' => $total_amount
				);
				$this->db->insert('supplier_ledger',$ledger);

				//event logs
				$arg = array(
						'1' => $po_id,
						'2' => $po_number,
						'3' => date('Y-m-d'),
						'4' => 'PURCHASE',
						'5' => 'SAVE',
						'6' => $this->session->userdata('fullname'),
						'7' => $this->session->userdata('userid')
					);
				$this->site_m->create_event_logs($arg);
			}
			
			$ctr = true;
			$msg = 'Purchase Order has been successfully created.';
		}
		
		/*$response = array( 
			'ctr' => $ctr, 
			'msg' => $msg
		);
		
		echo json_encode($response);*/

		echo $ctr;
	}
	
	public function process_updatepo() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }

		$po_id = $this->input->post('po_id');
		
		$user_id = $this->session->userdata('userid');
		$logged_userinfo = $this->users_m->get_userinfo($user_id);
		
		$supplier_id = $this->input->post('supplier');
		$supplier_name = $this->input->post('supplier_name');
		$branch_id_to = $this->input->post('branch_to');
		$total_amount = str_replace(',','',$this->input->post('total_amount'));
		

		$sess_poitems_list = ( !is_null($this->input->post('data')) ) ? json_decode($this->input->post('data'),true) : array();
		
		$ctr = false;
		$msg = '';
		$errors = array();
		
		// ===== FORM VALIDATIONS =====
		if ( $supplier_id == '' ) { array_push($errors, 'Please specify supplier.'); }
		if ( $branch_id_to == '' ) { array_push($errors, 'Please specify branch.'); }
		
		if ( count($errors) ) { 
			foreach ( $errors AS $error ) { 
				$msg .= "\n$error";
			}
		}
		else { 
			$update_data = array( 
				'supplier_id' => $supplier_id, 
				'branch_id_to' => $branch_id_to,  
				'modified_by' => $logged_userinfo->id, 
				'date_updated' => date('Y-m-d H:i:s'),
				'total_amount' => $total_amount
			);
			$this->site_m->update('purchases', $update_data, array('id' => $po_id));

			$this->db->where('purchase_id',$po_id);
			$this->db->delete('purchase_details');
				
			$po_details = array();
			foreach ( $sess_poitems_list AS $po_item ) { 
				$total_price = doubleval(str_replace(',','',$po_item['price'])) * doubleval($po_item['qty']);
				$ctr_po_details = array( 
					'purchase_id' => $po_id, 
					'item_id' => $po_item['item_id'], 
					'qty' => $po_item['qty'], 
					'po_price' => str_replace(',','',$po_item['price']), 
					'total_price' => $total_price, 
					'date_added' => date('Y-m-d H:i:s')
				);
				array_push($po_details, $ctr_po_details);
			}
			
			$this->site_m->insert_batch('purchase_details', $po_details);

			$ledger = array(
				'supplier_id' => $supplier_id,
				'supplier_name' => $supplier_name,
				'branch_id' => $branch_id_to,
				'debit' => $total_amount,
				'credit' => '0',
				'balance' => $total_amount
			);
			$this->db->where('trans_id',$po_id);
			$this->db->where('trans_type','PURCHASE');
			$this->db->update('supplier_ledger',$ledger);			

			//event logs
			$arg = array(
					'1' => $po_id,
					'2' => '',
					'3' => date('Y-m-d'),
					'4' => 'PURCHASE',
					'5' => 'MODIFY',
					'6' => $this->session->userdata('fullname'),
					'7' => $this->session->userdata('userid')
				);
			$this->site_m->create_event_logs($arg);
			
			$msg = 'This PO has been successfully updated.';
			$ctr = true;
		}
		
		/*$response = array( 
			'ctr' => $ctr, 
			'msg' => $msg
		);
		
		echo json_encode($response);*/

		echo $ctr;
	}
	
	public function process_delete_poitem($type='') { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$index = $this->input->post('index');
		
		$ctr = false;
		$msg = '';
		$errors = array();
		
		if ( $type == 'edit_po' ) { 
			$po_details_data = $this->site_m->get_row('purchase_details', array('id' => $index));
			$po_data = $this->site_m->get_row('purchases', array('id' => $po_details_data->purchase_id));
			
			$po_status = $po_data->status;
			
			if ( ( $po_status != '' ) && (strtoupper($po_status) == 'APPROVED') ) { 
				array_push($errors, "It seems this PO has already been APPROVED\nYou can't modify approved purchases."); 
			}
			else { 
				$this->site_m->delete('purchase_details', array('id' => $index));
				$ctr = true;
			}
		}
		else { 
			$sess_poitems_list = ( !is_null($this->session->userdata('po_items')) ) ? $this->session->userdata('po_items') : array();
			
			$ctr_poitems = array();
			foreach ( $sess_poitems_list AS $i => $poitem ) { 
				if ( $index != $i ) { 
					array_push($ctr_poitems, $poitem);
				}
			}
			$this->session->unset_userdata('po_items');
			$this->session->set_userdata('po_items', $ctr_poitems);
			$ctr = true;
		}
		
		if ( count($errors) ) { 
			foreach ( $errors AS $error ) { 
				$msg .= "\n$error";
			}
		}
		
		$response = array( 
			'ctr' => $ctr, 
			'msg' => $msg
		);
		
		echo json_encode($response);
	}
	
	public function process_add_poitem($item_id, $type='', $po_id='') { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$item_data = $this->purchases_m->get_item_data($item_id);
			
		$item_id = $item_data->id;
		$item_code = $item_data->item_code;
		$misc_item = $item_data->misc_item;
		$misc_name = $this->input->post('misc_name');
		if($misc_item == 'YES'){
			$item_name = $item_data->item_name.'/'.$misc_name;
		}else{
			$item_name = $item_data->item_name;
		}
		$po_price = str_replace(',','',$this->input->post('unit_price'));
		
		$qty = ( doubleval($this->input->post('qty')) ) ? doubleval($this->input->post('qty')) : 0;
		$total_price = $po_price * $qty;
		
		$ctr = false;
		$msg = '';
		$errors = array();
		
		$po_status = '';
		$po_receiving_status = '';
		if ( $type == 'edit_po' ) { 
			$po_data = $this->site_m->get_row('purchases', array('id' => $po_id));
			$po_detail = $this->purchases_m->get_item_data($item_id);
			$po_details = $this->purchases_m->get_po_details($po_id);
			$po_status = $po_data->status;
			$po_receiving_status = $po_data->receiving_status;
			
			$poitems_list = array();
			foreach ( $po_details AS $pdetail ) { 
				$poitems_list[$pdetail->id] = array( 
					'index' => $pdetail->id, 
					'item_id' => $pdetail->item_id, 
					'item_code' => $pdetail->item_code, 
					'item_name' => $pdetail->item_name, 
					'po_price' => $pdetail->po_price, 
					'qty' => $pdetail->qty, 
					'total_price' => $pdetail->total_price
				);
			}
		}
		else { 
			$poitems_list = ( !is_null($this->session->userdata('po_items')) ) ? $this->session->userdata('po_items') : array();
		}	
			
		// Form Validations
		if ( !$qty ) { array_push($errors, 'Please enter valid quantity.'); }
		
		/*$is_item_exist = false;
		foreach ( $poitems_list AS $sess_item ) { 
			if ( $sess_item['item_id'] == $item_id && !$is_item_exist ) { 
				$is_item_exist = true;
			}
		}*/
		//if ( $is_item_exist ) { array_push($errors, "Item is already in the item list.\nYou can edit the item list if you wish."); }
		if ( ( $po_receiving_status != '' ) && (strtoupper($po_receiving_status) == 'FULL' || strtoupper($po_status) == 'PARTIAL') ) { array_push($errors, "It seems this PO has FULLY OR PARTIALLY received. You cant modify this purchases."); }
		
		if ( count($errors) ) { 
			foreach ( $errors AS $error ) { 
				$msg .= "\n$error";
			}
		}
		else {
			if ( $type == 'edit_po' ) { 
				
				$ctr_poitems = array( 
					'purchase_id' => $po_id, 
					'item_id' => $item_id, 
					'qty' => $qty, 
					'po_price' => $po_price, 
					'total_price' => $total_price, 
					'date_added' => date('Y-m-d H:i:s')
				);
				$this->site_m->insert('purchase_details', $ctr_poitems);
			}
			else { 
				$ctr_poitems = array( 
					'item_id' => $item_id, 
					'item_code' => $item_code, 
					'item_name' => $item_name, 
					'po_price' => $po_price, 
					'qty' => $qty, 
					'total_price' => $total_price,
					'misc_item' => $misc_item
				);
				array_push($poitems_list, $ctr_poitems);
				$this->session->unset_userdata('po_items');
				$this->session->set_userdata('po_items', $poitems_list);
			}
			
			$ctr = true;
			$msg = '';
		}
		
		$response = array( 
			'ctr' => $ctr, 
			'msg' => $msg
		);
		
		echo json_encode($response);
	}
	
	public function process_update_poitem($index, $type='') { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		$qty = ( doubleval($this->input->post('qty')) ) ? doubleval($this->input->post('qty')) : 0;
		
		$ctr = false;
		$msg = '';
		$errors = array();

		print_r($type);
		
		if ( $type == 'edit_po' ) { 
			$po_item_data = $this->purchases_m->get_po_detail_data($index);
			$total_price = doubleval($po_item_data->po_price) * $qty;
			
			if ( !empty($po_item_data) ) { 
				
				$po_details_data = $this->site_m->get_row('purchase_details', array('id' => $index));
				$po_data = $this->site_m->get_row('purchases', array('id' => $po_details_data->purchase_id));
				
				$po_status = $po_data->receiving_status;

				
				if ( ( $po_status != '' ) && ((strtoupper($po_status) == 'FULL') || (strtoupper($po_status) == 'PARTIAL')) ) { 
					array_push($errors, "It seems this PO has FULLY OR PARTIALLY received.\nYou can't modify this purchases."); 
					$msg = $errors;
				}
				else { 
					$item_data = array( 
						'qty' => $qty, 
						'total_price' => $total_price
					);
					$this->site_m->update('purchase_details', $item_data, array('id' => $index));
					$ctr = true;
					$msg = "Item successfully updated.";
				}
			}
		}
		else { 
			$sess_poitems_list = ( !is_null($this->session->userdata('po_items')) ) ? $this->session->userdata('po_items') : array();
			$item_id = $sess_poitems_list[$index]['item_id'];
			
			$item_data = $this->purchases_m->get_item_data($item_id);
			
			$item_id = $item_data->id;
			$item_code = $item_data->item_code;
			$item_name = $item_data->item_name;
			$po_price = str_replace(',','',$this->input->post('unit_price'));
			
			$total_price = $po_price * $qty;
			
			$ctr_poitems = array( 
				'item_id' => $item_id, 
				'item_code' => $item_code, 
				'item_name' => $item_name, 
				'po_price' => $po_price, 
				'qty' => $qty, 
				'total_price' => $total_price
			);
			$sess_poitems_list[$index] = $ctr_poitems;
			$this->session->unset_userdata('po_items');
			$this->session->set_userdata('po_items', $sess_poitems_list);
			
			$ctr = true;
		}
		
		$response = array( 
			'ctr' => $ctr, 
			'msg' => $msg
		);
		
		echo json_encode($response);
	}
	
	public function popup_additem($item_id, $type='', $po_id='') { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		if ( $type == 'edit_po' ) { 
			$po_details = $this->purchases_m->get_po_details($po_id);
			
			$poitems_list = array();
			foreach ( $po_details AS $pdetail ) { 
				$poitems_list[$pdetail->id] = array( 
					'index' => $pdetail->id, 
					'item_id' => $pdetail->item_id, 
					'item_code' => $pdetail->item_code, 
					'item_name' => $pdetail->item_name, 
					'po_price' => $pdetail->po_price, 
					'qty' => $pdetail->qty, 
					'total_price' => $pdetail->total_price
				);
			}
		}
		else { 
			$poitems_list = ( !is_null($this->session->userdata('po_items')) ) ? $this->session->userdata('po_items') : array();
		}
		
		/*$is_item_exist = false;
		foreach ( $poitems_list AS $po_item ) { 
			if ( $po_item['item_id'] == $item_id && !$is_item_exist ) { 
				$is_item_exist = true;
			}
		}
		if ( $is_item_exist ) {
			exit('<h4>Item is already in the item list.<br/>You can edit the item list if you wish.</h4>');
		}*/
		
		$item_data = $this->purchases_m->get_item_data($item_id);
		
		$data['item_data'] = $item_data;
		$data['item_history'] = $this->purchases_m->get_item_history($item_id);
		$data['type'] = $type;
		$data['po_id'] = $po_id;
		$this->load->view('ajax_request_pages/ajax_po_add_items_view', $data);
	}
	
	public function popup_editpoitem($index, $type='') { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$item_data = array();
		if ( $type == 'edit_po' ) { 
			$po_item_data = $this->purchases_m->get_po_detail_data($index);
			if ( !empty($po_item_data) ) { 
				$item_data = array( 
					'index' => $po_item_data->id, 
					'item_id' => $po_item_data->item_id, 
					'item_code' => $po_item_data->item_code, 
					'item_name' => $po_item_data->item_name, 
					'po_price' => $po_item_data->po_price, 
					'qty' => $po_item_data->qty, 
					'total_price' => $po_item_data->total_price
				);
			}
		}
		else { 
			$sess_poitems_list = ( !is_null($this->session->userdata('po_items')) ) ? $this->session->userdata('po_items') : array();
			
			if ( !count($sess_poitems_list) ) {
				exit('<h4>Item not found!</h4>');
			}
			
			$item_data = $sess_poitems_list[$index];
		}
		
		$data['index'] = $index;
		$data['item_data'] = $item_data;
		$this->load->view('ajax_request_pages/ajax_po_edit_items_view', $data);
	}
	
	public function poitems_list($type='', $po_id='') { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		if ( $type == 'edit_po' ) { 
			$po_details = $this->purchases_m->get_po_details($po_id);
			
			$poitems_list = array();
			foreach ( $po_details AS $pdetail ) { 
				$poitems_list[$pdetail->id] = array( 
					'index' => $pdetail->id, 
					'item_id' => $pdetail->item_id, 
					'item_code' => $pdetail->item_code, 
					'item_name' => $pdetail->item_description, 
					'po_price' => $pdetail->po_price, 
					'qty' => $pdetail->qty, 
					'total_price' => $pdetail->total_price
				);
			}
		}
		else { 
			$poitems_list = ( !is_null($this->session->userdata('po_items')) ) ? $this->session->userdata('po_items') : array(); 
		}
		
		$data['mode_type'] = $this->input->get('mode_type');
		$data['poitems_list'] = $poitems_list;

		$this->load->view('ajax_request_pages/ajax_po_items_view', $data);
	}
	
	public function popup_po_details($po_id='', $action='') { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['po_id'] = $po_id;
		$data['action'] = $action;
		$data['po_details'] = $this->purchases_m->get_po_details($po_id);
		$data['po_data'] = $this->site_m->get_row('purchases', array('id' => $po_id));
		
		$this->load->view('ajax_request_pages/popup_po_details_view', $data);
	}
	
	public function ajax_purchases_summary() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['total_completed_amount'] = $this->purchases_m->get_purchase_overall_total(array('status' => 'APPROVED'));
		$data['total_active_amount'] = $this->purchases_m->get_purchase_overall_total(array('status' => 'ACTIVE'));
		$data['total_partial_amount'] = $this->purchases_m->get_purchase_overall_total(array('receiving_status' => 'PARTIAL'));
		$data['total_full_amount'] = $this->purchases_m->get_purchase_overall_total(array('receiving_status' => 'FULL'));
		
		$this->load->view('ajax_request_pages/ajax_purchases_summary_view', $data);
	}
	
	public function purchase_orders_table() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$supplier_id = trim($this->input->post('suppliers'));
		$date_from = trim($this->input->post('date_from'));
		$date_to = trim($this->input->post('date_to'));
		
		$where_all = array();
		$where_approved = array('status' => 'APPROVED');
		$where_active = array('status' => 'ACTIVE');
		$where_cancelled = array('status' => 'CANCELLED');
		
		if ( $supplier_id != '' ) {  
			$where_all['supplier_id'] = $supplier_id;
			$where_approved['supplier_id'] = $supplier_id;
			$where_active['supplier_id'] = $supplier_id;
			$where_cancelled['supplier_id'] = $supplier_id;
		}
		
		if ( $date_from != '' ) {  
			$where_all['date_from'] = $date_from;
			$where_approved['date_from'] = $date_from;
			$where_active['date_from'] = $date_from;
			$where_cancelled['date_from'] = $date_from;
		}
		
		if ( $date_to != '' ) {  
			$where_all['date_to'] = $date_to;
			$where_approved['date_to'] = $date_to;
			$where_active['date_to'] = $date_to;
			$where_cancelled['date_to'] = $date_to;
		}
		
		$data['all_purchases'] = $this->purchases_m->get_purchases($where_all);
		$data['approved_purchases'] = $this->purchases_m->get_purchases($where_approved);
		$data['active_purchases'] = $this->purchases_m->get_purchases($where_active);
		$data['cancelled_purchases'] = $this->purchases_m->get_purchases($where_cancelled);
		
		$this->load->view('ajax_request_pages/purchase_orders_table_view', $data);
	}

	public function purchase_item_history(){
		$user_id = $this->session->userdata('userid');
		if(empty($user_id)) redirect('login');

		$data['purchases'] = $this->purchases_m->get_all_purchases();

		$restrictions = $this->site_m->get_result('setup_restriction', array('user_id' => $this->session->userdata('userid'), 'module' => 'PURCHASEHISTORY'));

		$this->layout->pagename = "Purchase Item History";
		$this->layout->site_js = array('purchase_history.js');

		if(count($restrictions) == 0)
		{
			$this->layout->render('purchase_item_history', $data);
		}
		else
		{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function purchase_history(){
		$data['purchases'] = $this->purchases_m->get_purchases($where_active);

		$this->layout->render('purchase_item_history_table', $data);
	}

	public function popup_modify_purchase($po_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['po_id'] = $po_id;
		$data['po_data'] = $this->purchases_m->get_purchase_data($po_id);
		$data['po_details'] = $this->purchases_m->get_po_details($po_id);
		$data['suppliers'] = $this->site_m->get_result('setup_suppliers', array('status' => 'ACTIVE'));
		
		$this->load->view('ajax_request_pages/popup_modify_purchase_view', $data);
	}

	public function purchase_update(){
    	$arg = array(
    		'data' => json_decode($this->input->post('data'),true),
    		'po_id' => $this->input->post('purchase_id'),
    		'requested_by' => $this->input->post('requested_by'),
    		'trans_type' => $this->input->post('trans_type'),
    		'date_delivery' => date('Y-m-d',strtotime($this->input->post('date_delivery'))),
    		'remarks' => $this->input->post('remarks'),
    		'supplier' => $this->input->post('supplier')
    	);

    	echo $this->purchases_m->purchase_update($arg);
	}
}
