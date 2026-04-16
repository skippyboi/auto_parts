<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Receiving extends CI_Controller {

	public function __construct() 	{
		parent::__construct();
		$this->load->model('Receiving_model', 'receiving_m');
		
		$time = date('H:i');
		$bool = 'NO';
		$time_from = $this->session->userdata('time_from');
		$time_end = $this->session->userdata('time_end');
		$allow_login = $this->session->userdata('allow_login');

		if ($time >= $time_from && $time <= $time_end){
			$bool = 'YES';
		}
		
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ){
			redirect('index.php/login');
		}else if($bool == 'NO'){
			if($allow_login == 'LIMITED'){
				redirect('index.php/login');
			}
		}

		$this->head = $this->site_m->get_header();
	}
	
	public function index() {
		
	}
	
	public function process_receiving_po($po_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		/* print_r($this->input->post()); */
		
		// receiving
		$si_number = trim($this->input->post('si_number'));
		$si_date = date('Y-m-d',strtotime($this->input->post('si_date')));
		$remarks = trim($this->input->post('remarks'));
		/*$trans_type = trim($this->input->post('trans_type'));*/
		$mode = $this->input->post('mode');
		$date_added = date('Y-m-d h:i:s');
		$approved_by = trim($this->input->post('approved_by'));
		$checked_by = trim($this->input->post('checked_by'));
		$freight_cost = str_replace(',','',$this->input->post('freight_cost'));
		
		// receiving_details
		$item_prices = $this->input->post('price');
		$received_qtys = $this->input->post('received_qty');
		$received_date = date('Y-m-d',strtotime($this->input->post('date_receive'))); // trim($this->input->post('received_date'));
		
		$ctr = false;
		$errors = array();
		$msg = '';
		
		// VALIDATIONS
		$ctr_qty = false;
		foreach ( $received_qtys AS $index => $r_qty ) { 
			if ( doubleval($r_qty) ) { 
				$ctr_qty = true;
			}
		}
		if ( !$ctr_qty ) { array_push($errors, 'Please specify quantity.'); }
		
		if ( count($errors) ) { 
			foreach( $errors AS $error ) { 
				$msg .= "\n$error";
			}
		}
		else { 
			// 1st: INSERT
			// Insert data to db table: receiving
			// Check Inventory: If not existing, then INSERT otherwise UPDATE.
			// Insert data to inventory_stock_card.
			
			// 2nd: CHECK AND UPDATE
			// Update receiving.receiving_status to "PARTIAL OR FULL". 
			// Update receiving.status to "ACTIVE OR RECEIVED".

			/*$last_rrno = $this->receiving_m->get_last_rr_no();

			$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_rrno."',7,LENGTH('".$last_rrno."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'rr_no'";
			$query = $this->db->query($sql);

			foreach($query->result_array() as $row){
				$receiving_number = 'RR-'.date('m').'-'.$row['rr_no'].'-'.date('Y').'-'.$this->session->userdata('branch_id');
			}*/
			
			$purchase_data = $this->receiving_m->get_po_receiving_data($po_id);
			if ( $purchase_data ) {
				$receiving_total_amount = 0;
				$insert_receiving_data = array( 
					'purchase_id' => $purchase_data->id, 
					'supplier_id' => $purchase_data->supplier_id, 
					'branch_id_from' => $purchase_data->branch_id_from, 
					'branch_id_to' => $this->session->userdata('branch_id'),
					'prepared_by' => $this->session->userdata('userid'), 
					'received_by' => $checked_by,
					'approved_by' => $approved_by, 
					'received_date' => $received_date, 
					'si_number' => $si_number, 
					'remarks' => $remarks, 
					'status' => 'ACTIVE', 
					'type' => 'PO', 
					'trans_date' => date('Y-m-d'),
					'trans_type' => "",
					'date_added' => $date_added,
					'si_date' => $si_date,
					'freight_cost' => $freight_cost,
					'mode' => $mode
				);
				
				// Insert data to db table: receiving
				$receiving_id = $this->site_m->insert('receiving', $insert_receiving_data);
				
				if ( (int)$receiving_id ) {
					$po_details = $this->site_m->get_result('purchase_details', array('purchase_id' => $po_id));
					
					$data_receiving_details = array();
					foreach ( $po_details AS $p_detail ) { 
						$po_detail_id = $p_detail->id;
						$item_price = ( isset($item_prices[$po_detail_id]) ) ? doubleval($item_prices[$po_detail_id]) : 0;
						$received_qty = ( isset($received_qtys[$po_detail_id]) ) ? doubleval($received_qtys[$po_detail_id]) : 0;
						$total_price = $item_price * $received_qty;
						
						if ( $received_qty > 0 ) {
							$ctr_rdata = array( 
								'receiving_id' => $receiving_id, 
								'item_id' => $p_detail->item_id, 
								'qty' => $received_qty, 
								'price' => $item_price, 
								'total_price' => $total_price,
								'notes' => $p_detail->remarks
							);
							array_push($data_receiving_details, $ctr_rdata);
							
							$receiving_total_amount += $total_price;
						}
					}
					
					if ( count($data_receiving_details) ) { 
						
						$this->site_m->insert_batch('receiving_details', $data_receiving_details);
						
						if ( $this->db->insert_id() ) { 
						
							$stock_card_data = array();
						
							foreach ( $data_receiving_details AS $rdetails ) { 
								$item_id = $rdetails['item_id'];
								$branch_id = $purchase_data->branch_id_to;
								$new_qty = doubleval($rdetails['qty']);
								$prev_qty = 0;
								
								/*$item_inventory_data = $this->receiving_m->get_item_inventory_data($item_id, $branch_id);
								
								// Check Inventory: If not existing, then INSERT otherwise UPDATE.
								if ( count($item_inventory_data) ) { // Existing: UPDATE
									
									$inventory_id = $item_inventory_data->id;
									$prev_qty = doubleval($item_inventory_data->qty);
									$new_qty = $prev_qty + $new_qty;
									
									$update_data = array( 
										'qty' => $new_qty, 
										'date_updated' => date('Y-m-d H:i:s')
									);
									$this->site_m->update('inventory', $update_data, array('id' => $inventory_id));
								}
								else { // NOT Existing: INSERT
									
									$insert_data = array( 
										'item_id' => $item_id, 
										'branch_id' => $branch_id, 
										'qty' => $new_qty
									);
									
									$this->site_m->insert('inventory', $insert_data);
								}
								*/
								// Now, prepare inventory_stock_card data for batch insert
								if(empty($rdetails['notes'])){
									$ctr_stock_card_data = array( 
										'item_id' => $rdetails['item_id'], 
										'trans_no' => $purchase_data->po_number, 
										'trans_type' => 'RECEIVING', 
										'trans_id' => $purchase_data->id, 
										'in_qty' => $rdetails['qty'], 
										'prev_qty' => $prev_qty,  
										'new_qty' => $new_qty, 
										'branch_id' => $this->session->userdata('branch_id'), 
										'supplier_id' => $purchase_data->supplier_id,
										'supplier_name' => $purchase_data->supplier_name,
										'trans_date' => date('Y-m-d'),
										'year' => date('Y')
									);
									array_push($stock_card_data, $ctr_stock_card_data);
								}
							}
						
							// Insert data to inventory_stock_card.
							// Now, BATCH INSERT inventory_stock_card.
							if ( count($stock_card_data) ) { 
								$this->site_m->insert_batch('inventory_stock_card', $stock_card_data);
							}
						
							// 2nd: CHECK AND UPDATE
							// Update purchases and receiving.receiving_status to "PARTIAL OR FULL". 
							// Update purchases and receiving.status to "ACTIVE OR RECEIVED".
							$receiving_status = 'PENDING';
							if ( $this->receiving_m->is_po_full_recieved($purchase_data->id) ) { 
								$receiving_status = 'FULL';
								$r_status = 'RECEIVED';
							}
							else { 
								$receiving_status = 'PARTIAL';
								$r_status = 'ACTIVE';
							}
							
							// db: receiving
							$receiving_number = 'RR-'.date('m').'-'.str_pad($receiving_id,3,'0',STR_PAD_LEFT).'-'. date('Y').'-'.$this->session->userdata('branch_id');

							$update_receiving_data = array(
								'receiving_number' => $receiving_number, 
								'total_amount' => $receiving_total_amount, 
								'receiving_status' => $receiving_status, 
								'status' => $r_status, 
								'date_updated' => date('Y-m-d H:i:s')
							);
							$this->site_m->update('receiving', $update_receiving_data, array('id' => $receiving_id));
							
							// db: purchases
							$update_purchases_data = array( 
								'receiving_status' => $receiving_status, 
								'date_updated' => date('Y-m-d H:i:s') 
							);
							$this->site_m->update('purchases', $update_purchases_data, array('id' => $purchase_data->id));

							//db: purchase_summary
							$insert_summary_data = array( 
								'po_id' => $purchase_data->id,
								'po_no' => $purchase_data->po_number,
								'po_date' => $purchase_data->trans_date,
								'rr_id' => $receiving_id,
								'rr_no' => $receiving_number,
								'rr_date' => date('Y-m-d'),
								'supplier_id' => $purchase_data->supplier_id,
								'supplier_name' => $purchase_data->supplier_name,
								'po_total_amount' => $purchase_data->total_amount,
								'rr_total_amount' => $receiving_total_amount,
								'po_status' => $purchase_data->status,
								'rr_status' => $r_status,
								'remarks' => $remarks,
								'branch_id_from' => $purchase_data->branch_id_from,
								'branch_id_to' => $this->session->userdata('branch_id')
							);
							
							// Insert data to db table: purchase summary
							$this->site_m->insert('purchase_summary', $insert_summary_data);

							//event logs
							$arg = array(
									'1' => $receiving_id,
									'2' => $receiving_number,
									'3' => date('Y-m-d'),
									'4' => 'RECEIVING',
									'5' => 'SAVE',
									'6' => $this->session->userdata('fullname'),
									'7' => $this->session->userdata('userid')
								);
							$this->site_m->create_event_logs($arg);
						}
					}
				}

				//insert journal_entries
				$this->insert_journalentries($receiving_id);
			}
			
			$ctr = true;
			$msg = 'Process receiving completed.';
		}
		
		$response = array( 
			'ctr' => $ctr, 
			'msg' => $msg
		);
		
		echo json_encode($response);
	}
	
	public function process_receiving_transfer($transfer_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid access!...'); }
		
		// receiving
		$si_number = trim($this->input->post('si_number'));
		$remarks = trim($this->input->post('remarks'));
		$approved_by = trim($this->input->post('approved_by'));
		$checked_by = trim($this->input->post('checked_by'));
		
		$item_prices = $this->input->post('price');
		$received_qtys = $this->input->post('received_qty');
		$received_date = date('Y-m-d'); // trim($this->input->post('received_date'));
		
		$ctr = false;
		$errors = array();
		$msg = '';
		
		// VALIDATIONS
		$ctr_qty = false;
		foreach ( $received_qtys AS $index => $r_qty ) { 
			if ( doubleval($r_qty) ) { 
				$ctr_qty = true;
			}
		}
		if ( !$ctr_qty ) { array_push($errors, 'Please specify quantity.'); }
		
		if ( count($errors) ) { 
			foreach( $errors AS $error ) { 
				$msg .= "\n$error";
			}
		}
		else { 
			// 1st: INSERT
			// Insert data to db table: receiving
			// Check Inventory: If not existing, then INSERT otherwise UPDATE.
			// Insert data to inventory_stock_card.
			
			// 2nd: CHECK AND UPDATE
			// Update receiving.receiving_status to "PARTIAL OR FULL". 
			// Update receiving.status to "ACTIVE OR RECEIVED".
			
			$transfer_data = $this->receiving_m->get_transfer_receiving_data($transfer_id);
			/* echo $this->db->last_query(); */
			if ( $transfer_data ) {
				$receiving_total_amount = 0;
				$insert_receiving_data = array( 
					'transfer_id' => $transfer_data->id, 
					'branch_id_from' => $transfer_data->branch_id_from, 
					'branch_id_to' => $transfer_data->branch_id_to,
					'prepared_by' => $this->session->userdata('userid'), 
					'received_by' => $checked_by,
					'approved_by' => $approved_by, 
					'received_date' => $received_date, 
					'si_number' => $si_number, 
					'remarks' => $remarks, 
					'status' => 'ACTIVE', 
					'type' => 'TRANSFER', 
					'trans_date' => date('Y-m-d')
				);
				
				// Insert data to db table: receiving
				$receiving_id = $this->site_m->insert('receiving', $insert_receiving_data);
				
				if ( (int)$receiving_id ) {
					$transfer_details = $this->site_m->get_result('transfer_details', array('trans_id' => $transfer_id));
					
					$data_receiving_details = array();
					foreach ( $transfer_details AS $t_detail ) { 
						$transfer_detail_id = $t_detail->id;
						$item_price = ( isset($item_prices[$transfer_detail_id]) ) ? doubleval($item_prices[$transfer_detail_id]) : 0;
						$received_qty = ( isset($received_qtys[$transfer_detail_id]) ) ? doubleval($received_qtys[$transfer_detail_id]) : 0;
						$total_price = $item_price * $received_qty;
						
						if ( $received_qty > 0 ) { 
							$ctr_rdata = array( 
								'receiving_id' => $receiving_id, 
								'item_id' => $t_detail->item_id, 
								'qty' => $received_qty, 
								'price' => $item_price, 
								'total_price' => $total_price
							);
							array_push($data_receiving_details, $ctr_rdata);
							
							$receiving_total_amount += $total_price;
						}
					}
					
					if ( count($data_receiving_details) ) { 
						
						$this->site_m->insert_batch('receiving_details', $data_receiving_details);
						
						if ( $this->db->insert_id() ) { 
						
							$stock_card_data = array();
						
							foreach ( $data_receiving_details AS $rdetails ) { 
								$item_id = $rdetails['item_id'];
								$branch_id = $transfer_data->branch_id_to;
								$new_qty = doubleval($rdetails['qty']);
								$prev_qty = 0;
								
								/*$item_inventory_data = $this->receiving_m->get_item_inventory_data($item_id, $branch_id);
								
								// Check Inventory: If not existing, then INSERT otherwise UPDATE.
								if ( count($item_inventory_data) ) { // Existing: UPDATE
									
									$inventory_id = $item_inventory_data->id;
									$prev_qty = doubleval($item_inventory_data->qty);
									$new_qty = $prev_qty + $new_qty;
									
									$update_data = array( 
										'qty' => $new_qty, 
										'date_updated' => date('Y-m-d H:i:s')
									);
									$this->site_m->update('inventory', $update_data, array('id' => $inventory_id));
								}
								else { // NOT Existing: INSERT
									
									$insert_data = array( 
										'item_id' => $item_id, 
										'branch_id' => $branch_id, 
										'qty' => $new_qty
									);
									
									$this->site_m->insert('inventory', $insert_data);
								}*/
								
								// Now, prepare inventory_stock_card data for batch insert
								$ctr_stock_card_data = array( 
									'item_id' => $rdetails['item_id'], 
									'trans_no' => $transfer_data->trans_no, 
									'trans_type' => 'RECEIVING', 
									'trans_id' => $transfer_data->id, 
									'in_qty' => $rdetails['qty'], 
									'prev_qty' => $prev_qty,  
									'new_qty' => $new_qty, 
									'branch_id' => $transfer_data->branch_id_to, 
									'branch_to_id' => $transfer_data->branch_id_to, 
									'branch_to_name' => $transfer_data->branch_name_to,
									'trans_date' => date('Y-m-d'),
									'year' => date('Y')
								);
								array_push($stock_card_data, $ctr_stock_card_data);
							}
						
							// Insert data to inventory_stock_card.
							// Now, BATCH INSERT inventory_stock_card.
							if ( count($stock_card_data) ) { 
								$this->site_m->insert_batch('inventory_stock_card', $stock_card_data);
							}
						
							// 2nd: CHECK AND UPDATE
							// Update transfer and receiving.receiving_status to "PARTIAL OR FULL". 
							// Update transfer and receiving.status to "ACTIVE OR RECEIVED".
							$receiving_status = 'PENDING';
							if ( $this->receiving_m->is_transfer_full_recieved($transfer_data->id) ) { 
								$receiving_status = 'FULL';
								$r_status = 'RECEIVED';
							}
							else { 
								$receiving_status = 'PARTIAL';
								$r_status = 'ACTIVE';
							}
							
							// db: receiving
							$receiving_number = 'RR-'.date('m').'-'.str_pad($receiving_id,3,'0',STR_PAD_LEFT).'-'. date('Y').'-'.$this->session->userdata('branch_id');

							/*$last_rrno = $this->receiving_m->get_last_rr_no();

							$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_rrno[0]['maxrr']."',7,LENGTH('".$last_rrno[0]['maxrr']."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'rr_no'";
							$query = $this->db->query($sql);

							foreach($query->result_array() as $row){
								$receiving_number = 'RR-'.date('m').'-'.$row['rr_no'].'-'.date('Y').'-'.$this->session->userdata('branch_id');
							}*/

							$update_receiving_data = array(
								'receiving_number' => $receiving_number, 
								'total_amount' => $receiving_total_amount, 
								'receiving_status' => $receiving_status, 
								'status' => $r_status, 
								'date_updated' => date('Y-m-d H:i:s')
							);
							$this->site_m->update('receiving', $update_receiving_data, array('id' => $receiving_id));
							
							// db: transfer
							/* $update_transfer_data = array( 
								'receiving_status' => $receiving_status, 
								'date_updated' => date('Y-m-d H:i:s') 
							);
							$this->site_m->update('transfer', $update_transfer_data, array('id' => $transfer_data->id)); */
							if ( $receiving_status == 'FULL' ) { 
								$update_transfer_data = array( 
									'has_received' => '1', 
									'date_updated' => date('Y-m-d H:i:s') 
								);
								$this->site_m->update('transfer', $update_transfer_data, array('id' => $transfer_data->id));
							}

							//db: purchase_summary
							/*$insert_summary_data = array( 
								'po_id' => $transfer_data->id,
								'po_no' => $transfer_data->trans_no,
								'po_date' => $transfer_data->trans_date,
								'rr_id' => $receiving_id,
								'rr_no' => $receiving_number,
								'rr_date' => date('Y-m-d'),
								'supplier_id' => '0',
								'supplier_name' => '',
								'po_total_amount' => '0.00',
								'rr_total_amount' => '0.00',
								'po_status' => $transfer_data->status,
								'rr_status' => $r_status,
								'remarks' => $remarks,
								'branch_id_from' => $transfer_data->branch_id_from,
								'branch_id_to' => $transfer_data->branch_id_to
							);*/
							
							// Insert data to db table: purchase summary
							/*$this->site_m->insert('purchase_summary', $insert_summary_data);*/

							//event logs
							$arg = array(
									'1' => $receiving_id,
									'2' => $receiving_number,
									'3' => date('Y-m-d'),
									'4' => 'RECEIVING',
									'5' => 'SAVE',
									'6' => $this->session->userdata('fullname'),
									'7' => $this->session->userdata('userid')
								);
							$this->site_m->create_event_logs($arg);
						}
					}
				}
			}
			
			$ctr = true;
			$msg = 'Process receiving completed.';
		}
		
		$response = array( 
			'ctr' => $ctr, 
			'msg' => $msg
		);
		
		echo json_encode($response);
	}
	
	public function process_reject_receiving($po_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid access!...'); }
		
		// receiving
		$si_number = trim($this->input->post('si_number'));
		$remarks = trim($this->input->post('remarks'));
		
		// receiving_details
		$item_prices = $this->input->post('price');
		$received_qtys = $this->input->post('received_qty');
		$received_date = date('Y-m-d'); // trim($this->input->post('received_date'));
		
		$ctr = false;
		$errors = array();
		$msg = '';
		
		// VALIDATIONS
		$ctr_qty = false;
		foreach ( $received_qtys AS $index => $r_qty ) { 
			if ( doubleval($r_qty) ) { 
				$ctr_qty = true;
			}
		}
		if ( !$ctr_qty ) { array_push($errors, 'Please specify quantity.'); }
		
		if ( count($errors) ) { 
			foreach( $errors AS $error ) { 
				$msg .= "\n$error";
			}
		}
		else { 
			// 1st: INSERT
			// Insert data to db table: receiving and status = "REJECTED"
			// Insert data to receiving details.
			
			$purchase_data = $this->receiving_m->get_po_receiving_data($po_id);
			if ( count($purchase_data) ) {
				$receiving_total_amount = 0;
				$insert_receiving_data = array( 
					'purchase_id' => $purchase_data->id, 
					'supplier_id' => $purchase_data->supplier_id, 
					'branch_id_from' => $purchase_data->branch_id_from, 
					'branch_id_to' => $purchase_data->branch_id_to,
					'prepared_by' => $this->session->userdata('userid'), 
					'received_by' => $this->session->userdata('userid'), 
					'received_date' => $received_date, 
					'si_number' => $si_number, 
					'remarks' => $remarks, 
					'status' => 'REJECTED', 
					'type' => 'PO', 
					'trans_date' => date('Y-m-d')
				);
				
				// Insert data to db table: receiving
				$receiving_id = $this->site_m->insert('receiving', $insert_receiving_data);
				
				if ( (int)$receiving_id ) {
					$po_details = $this->site_m->get_result('purchase_details', array('purchase_id' => $po_id));
					
					$data_receiving_details = array();
					foreach ( $po_details AS $p_detail ) { 
						$po_detail_id = $p_detail->id;
						$item_price = ( isset($item_prices[$po_detail_id]) ) ? doubleval($item_prices[$po_detail_id]) : 0;
						$received_qty = ( isset($received_qtys[$po_detail_id]) ) ? doubleval($received_qtys[$po_detail_id]) : 0;
						$total_price = $item_price * $received_qty;
						
						if ( $received_qty > 0 ) { 
							$ctr_rdata = array( 
								'receiving_id' => $receiving_id, 
								'item_id' => $p_detail->item_id, 
								'qty' => $received_qty, 
								'price' => $item_price, 
								'total_price' => $total_price 
							);
							array_push($data_receiving_details, $ctr_rdata);
							
							$receiving_total_amount += $total_price;
						}
					}
					
					if ( count($data_receiving_details) ) { 
						$this->site_m->insert_batch('receiving_details', $data_receiving_details);
					}
					
					// db: receiving
					/*$receiving_number = 'RR-' . date('m') . date('d') . '-' . date('Y') . '-' . $receiving_id;*/
					$update_receiving_data = array(
						'total_amount' => $receiving_total_amount, 
						'receiving_status' => 'REJECTED', 
						'date_updated' => date('Y-m-d H:i:s')
					);
					$this->site_m->update('receiving', $update_receiving_data, array('id' => $receiving_id));

					$update = array('rr_status','REJECTED');
					$this->db->where('rr_id',$receiving_id);
					$this->db->update('purchase_summary',$update);

					//event logs
					$arg = array(
							'1' => $receiving_id,
							'2' => '',
							'3' => date('Y-m-d'),
							'4' => 'RECEIVING',
							'5' => 'CANCEL',
							'6' => $this->session->userdata('fullname'),
							'7' => $this->session->userdata('userid')
						);
					$this->site_m->create_event_logs($arg);
				}
			}

			
			$ctr = true;
			$msg = 'Process reject receiving completed.';
		}
		
		$response = array( 
			'ctr' => $ctr, 
			'msg' => $msg
		);
		
		echo json_encode($response);
	}
	
	public function print_receiving($receiving_id) {
		$data['receiving_main'] = $this->receiving_m->get_receiving_data($receiving_id);
		$data['receiving_details'] = $this->receiving_m->get_receiving_details2($receiving_id);
		$data['header'] = $this->head;

		$prepared_by = '0';
		if(!empty($data['receiving_main']->prepared_by)){
			$prepared_by = $data['receiving_main']->prepared_by;
		}

		$received_by = '0';
		if(!empty($data['receiving_main']->received_by)){
			$received_by = $data['receiving_main']->received_by;
		}

		$approved_by = '0';
		if(!empty($data['receiving_main']->approved_by)){
			$approved_by = $data['receiving_main']->approved_by;
		}

		$data['prepared'] = $this->site_m->get_row('setup_users',array('id' => $prepared_by));
		$data['received'] = $this->site_m->get_row('setup_users',array('id' => $received_by));
		$data['approved'] = $this->site_m->get_row('setup_users',array('id' => $approved_by));

		$this->load->view('print_templates/print_receiving_po_view', $data);
	}

	public function print_receipt($receiving_id){
		$data['receiving_main'] = $this->receiving_m->get_receiving_data($receiving_id);
		$data['receiving_details'] = $this->receiving_m->get_receiving_details2($receiving_id);
		$data['header'] = $this->head;

		$this->load->view('print_templates/print_receipt_view', $data);
	}
	
	public function popup_print_receiving($purchase_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['po_data'] = $this->receiving_m->get_po_receiving_data($purchase_id);
		$data['receiving'] = $this->receiving_m->get_receiving_bypo($purchase_id);
		foreach($data['receiving'] as $res){
			$receiving_id = $res->id;
		}
		$data['receiving_main'] = $this->receiving_m->get_receiving_data($receiving_id);
		
		$this->load->view('ajax_request_pages/popup_print_receiving_view', $data);
	}

	public function popup_view_details_receiving($purchase_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['po_data'] = $this->receiving_m->get_po_receiving_data($purchase_id);
		$data['receiving'] = $this->receiving_m->get_receiving_bypo($purchase_id);
		foreach($data['receiving'] as $res){
			$receiving_id = $res->id;
		}
		$data['receiving_main'] = $this->receiving_m->get_receiving_data($receiving_id);
		$data['receiving_details'] = $this->receiving_m->get_receiving_details2($receiving_id);		

		$this->load->view('ajax_request_pages/popup_view_details_receiving', $data);
	}
	
	public function popup_print_receiving_transfer($transfer_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['transfer_data'] = $this->site_m->get_row('transfer', array('id' => $transfer_id));
		$data['receiving_transfer'] = $this->receiving_m->get_receiving_bytransfer($transfer_id);
		foreach($data['receiving_transfer'] as $res){
			$receiving_id = $res->id;
		}
		$data['receiving_main'] = $this->receiving_m->get_receiving_data($receiving_id);
		
		$this->load->view('ajax_request_pages/popup_print_receiving_transfer_view', $data);
	}
	
	public function popup_receiving_po($purchase_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['purchase_id'] = $purchase_id;
		$data['po_receiving_data'] = $this->receiving_m->get_po_receiving_data($purchase_id);
		$data['po_receiving_details'] = $this->receiving_m->get_po_receiving_details($purchase_id);
		$data['approved_by'] = $this->site_m->get_result('setup_users', array('status' => 'ACTIVE'));
		
		$this->load->view('ajax_request_pages/popup_receiving_po_view', $data);
	}
	
	public function popup_reject_receiving($purchase_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['purchase_id'] = $purchase_id;
		$data['po_receiving_data'] = $this->receiving_m->get_po_receiving_data($purchase_id);
		$data['po_receiving_details'] = $this->receiving_m->get_po_receiving_details($purchase_id);
		
		$this->load->view('ajax_request_pages/popup_reject_receiving_view', $data);
	}
	
	public function popup_receiving_transfer($transfer_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['transfer_id'] = $transfer_id;
		$data['receiving_transfer_data'] = $this->receiving_m->get_transfer_receiving_data($transfer_id);
		$data['receiving_transfer_details'] = $this->receiving_m->get_transfer_receiving_details($transfer_id);
		$data['approved_by'] = $this->site_m->get_result('setup_users', array('status' => 'ACTIVE'));
		
		$this->load->view('ajax_request_pages/popup_receiving_transfer_view', $data);
	}
	
	public function receiving_po_table() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['user_id'] = $user_id = $this->session->userdata('userid');
		$data['branch_id'] = $branch_id = $this->session->userdata('branch_id');
		
		$data['pending_receiving_polist'] = $this->receiving_m->get_receiving_polist($branch_id, array('receiving_status' => 'PENDING'));
		$data['partial_receiving_polist'] = $this->receiving_m->get_receiving_polist($branch_id, array('receiving_status' => 'PARTIAL'));
		$data['full_receiving_polist'] = $this->receiving_m->get_receiving_polist($branch_id, array('receiving_status' => 'FULL'));
		
		$this->load->view('ajax_request_pages/receiving_po_table_view', $data);
	}

	public function save_receiving(){
		$arg = array(
				'supplier' => $this->input->post('supplier'),
				'supplier_name' => $this->input->post('supplier_name'),
				'branch_to' => $this->input->post('branch_to'),
				'remarks' => $this->input->post('remarks'),
				'data' => json_decode($this->input->post('data'),true),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'requested_by' => $this->input->post('requested_by'),
				'si_number' => $this->input->post('si_number'),
				'dr_number' => $this->input->post('dr_number'),
				'mode' => $this->input->post('mode')
			);

		echo $this->receiving_m->save_receiving($arg);

		$this->session->unset_userdata('po_items');
	}

	public function save_receiving_po(){
		$arg = array(
				'po_id' => $this->input->post('po_id'),
				'remarks' => $this->input->post('remarks'),
				'data' => json_decode($this->input->post('data'),true),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'mode' => $this->input->post('mode')
			);

		echo $this->receiving_m->save_receiving_po($arg);
	}

	public function popup_modify_receiving($receiving_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['receiving_id'] = $receiving_id;
		$data['receiving_data'] = $this->receiving_m->get_receiving_data($receiving_id);
		$data['receiving_details'] = $this->receiving_m->get_receiving_details2($receiving_id);
		$data['approved_by'] = $this->site_m->get_result('setup_users', array('status' => 'ACTIVE'));
		
		$this->load->view('ajax_request_pages/popup_modify_receiving_view', $data);
	}

	public function receiving_update(){
    	$arg = array(
    		'data' => json_decode($this->input->post('data'),true),
    		'receiving_id' => $this->input->post('receiving_id'),
    		'si_number' => $this->input->post('si_number'),
    		'si_date' => (!empty($this->input->post('si_date'))) ? date('Y-m-d',strtotime($this->input->post('si_date'))) : '',
    		'dr_number' => $this->input->post('dr_number'),
    		'freight_cost' => str_replace(',','',$this->input->post('freight_cost')),
    		'requested_by' => $this->input->post('requested_by'),
    		'trans_type' => $this->input->post('trans_type'),
    		'date_receive' => date('Y-m-d',strtotime($this->input->post('date_receive'))),
    		'remarks' => $this->input->post('remarks'),
    		'checked_by' => $this->input->post('checked_by'),
    		'approved_by' => $this->input->post('approved_by')
    	);

    	echo $this->receiving_m->receiving_update($arg);
	}
	
	public function popup_modify_direct_receiving($receiving_id) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['receiving_id'] = $receiving_id;
		$data['receiving_data'] = $this->receiving_m->get_receiving_data($receiving_id);
		$data['receiving_details'] = $this->receiving_m->get_receiving_details2($receiving_id);
		$data['approved_by'] = $this->site_m->get_result('setup_users', array('status' => 'ACTIVE'));
		$data['bin'] = $this->site_m->get_result('setup_rack',array('status' => 'ACTIVE'));
		
		$this->load->view('ajax_request_pages/popup_modify_direct_receiving_view', $data);
	}
	
	public function direct_receiving_update(){
    	$arg = array(
    		'data' => json_decode($this->input->post('data'),true),
    		'receiving_id' => $this->input->post('receiving_id'),
    		'si_number' => $this->input->post('si_number'),
    		'si_date' => (!empty($this->input->post('si_date'))) ? date('Y-m-d',strtotime($this->input->post('si_date'))) : '',
    		'dr_number' => $this->input->post('dr_number'),
    		'date_receive' => date('Y-m-d',strtotime($this->input->post('date_receive'))),
    		'remarks' => $this->input->post('remarks')
    	);

    	echo $this->receiving_m->direct_receiving_update($arg);
	}

	public function run_export(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$datefrom = date('Y-m-d',strtotime($this->input->get('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->get('dateto')));
		
		$data['po_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('PO'), array('PARTIAL', 'FULL'),$datefrom,$dateto);
		$data['transfer_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('TRANSFER'), array('FULL'),$datefrom,$dateto);
		$data['rejected_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('TRANSFER', 'PO'), array('REJECTED'),$datefrom,$dateto);
		$data['direct_receiving_list'] = $this->receiving_m->get_receiving_list($branch_id, array('DIRECT'), array('FULL'),$datefrom,$dateto);
	
		$filename = "receiving_list_".date('Ymd',strtotime($datefrom)).'-'.date('Ymd',strtotime($dateto));

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('receiving_list_export_view',$data);
	}

	public function billno(){
		$sql = "
		SELECT id 
		FROM acctng_series_bills 		
		ORDER BY id DESC LIMIT 1
		";
		$result = $this->db->query($sql);

		foreach($result->result_array() as $row){
			return $row['id'];
		}
	}

	public function insert_journalentries($receiving_id){
		$insert = array(
				'po_id' => $receiving_id,
				'payable_status' => 'CLOSED'
		);
		$this->db->insert('acctng_po_list',$insert);

		$this->db->select('*');
		$this->db->from('receiving');
		$this->db->where('id',$receiving_id);
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			$date = $row['trans_date'];
			$date = explode('-',$date);
			$year = $date[0];
			$month = $date[1];

			$bill_no = $this->billno();

			$sql = "SELECT CAST(SUBSTRING('{$bill_no}',LOCATE('-','{$bill_no}','10')+1,5) AS DECIMAL(25)) + 1 AS 'no'";
			$query = $this->db->query($sql);

			if($query->num_rows() > 0){
				foreach($query->result_array() as $row1){
					$bill_no = "AP-".$year."-".$month."-".$this->site_m->str_pad2($row1['no']);
				}
			}else{
				$bill_no = "AP-".$year."-".$month."-".$this->site_m->str_pad2(1);
			}

			$insert = array(
				'trans_no' => $bill_no,
				'trans_date' => $row['trans_date'],
				'supplier_id' => $row['supplier_id'],
				'notes' => $row['remarks'],
				'terms' => '0',
				'project_id' => $row['branch_id_from'],
				'project_category_id' => '0',
				'total_amount' => $row['total_amount'],
				'total_debit' => $row['total_amount'],
				'total_credit' => $row['total_amount'],
				'reference_no' => $row['receiving_number'],
				'journal_type' => 'BILLS',
				'journal_category' => 'PO',
				'balance' => $row['total_amount'],
				'prepared_by' => '1',
				'trans_type' => $row['trans_type'],
				'si_number' => $row['si_number'],
				'due_date' => $row['trans_date'],
				'si_date' => $row['si_date'],
				'rr_date' => $row['received_date']
 			);
			$this->db->insert('acctng_journalmain',$insert);

			$journal_id = $this->db->insert_id();

			$insert = array(
						'emp_id' => '1' 
				);
			$this->db->insert('acctng_series_bills',$insert);

			$insert = array(
				'journal_id' => $journal_id,
				'po_id' => $receiving_id,
				'journal_amount' => $row['total_amount'],
				'bill_id' => '0'
			);
			$this->db->insert('acctng_journal_item_details',$insert);

			$insert = array(
				'journal_id' => $journal_id,
				'account_code' => '12000',
				'account_id' => '13',
				'account_name' => 'INVENTORY',
				'debit_amount' => $row['total_amount'],
				'credit_amount' => '0',
				'project_id' => $row['branch_id_from'],
				'trans_date' => $row['trans_date'],
				'supplier_id' => $row['supplier_id']
			);
			$this->db->insert('acctng_journaldetails',$insert);

			$insert = array(
				'journal_id' => $journal_id,
				'account_code' => '20000',
				'account_id' => '25',
				'account_name' => 'ACCOUNTS PAYABLE',
				'debit_amount' => '0',
				'credit_amount' => $row['total_amount'],
				'project_id' => $row['branch_id_from'],
				'trans_date' => $row['trans_date'],
				'supplier_id' => $row['supplier_id']
			);
			$this->db->insert('acctng_journaldetails',$insert);
		}
	}

	public function check(){
		echo $this->receiving_m->check($this->input->post('id'));
	}

	public function receiving_items_details(){
		$data['list_main'] = $this->receiving_m->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->receiving_m->get_detail_id($this->input->post('id'));

		$this->load->view('receiving_list_detail_view',$data);
	}

	public function receiving_pos() {
		$data['setup_branches'] = $this->site_m->get_result('setup_branches', array('mode' => $this->session->userdata('branch_id')));

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'RECEIVING'));

		$this->layout->pagename = 'Receiving P.O.S';
		$this->layout->site_js = array('receiving_pos.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('receiving_pos_view',$data);	
		}else{
			if(!empty($restrictions)){
				$this->layout->render('receiving_pos_view',$data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}

		
	}

	public function save_pos(){
	    $arg = array(
	    	'remarks' => $this->input->post('remarks'),
	    	'item_id' => $this->input->post('item_id'),
	    	'price' => $this->input->post('price'),
	    	'qty' => str_replace(',','',$this->input->post('qty')),
	    	'total_price' => str_replace(',','',$this->input->post('total_price')),
	    	'date_generated' => $this->input->post('date_generated'),
	    	'location_id' => $this->input->post('location_id'),
	    	'bin_location' => $this->input->post('bin_location'),
	    	'mode' => $this->input->post('mode')
	    );

	    echo $this->receiving_m->save_pos($arg);
	}

	public function get_all_receiving_pos(){
		$date_from = date('Y-m-d',strtotime($this->input->post('date_from')));
		$date_to = date('Y-m-d',strtotime($this->input->post('date_to')));

		$data['last'] = $this->receiving_m->get_last_id($date_from,$date_to);
		$data['list'] = $this->receiving_m->get_all_receiving_pos($date_from,$date_to);

		$this->load->view('receiving_pos_list_table_view',$data);
	}
	

	public function get_location(){
		echo json_encode($this->receiving_m->get_location($this->input->get('mode')));
	}

	public function get_rack(){
		echo json_encode($this->receiving_m->get_rack($this->input->get('branch_code'),$this->input->get('floor_no')));
	}

	public function get_bin(){
		echo json_encode($this->receiving_m->get_bin($this->input->get('branch_code'),$this->input->get('floor_no'),$this->input->get('rack_no')));
	}
}
