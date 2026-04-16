<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Order_model extends CI_Model {
	
	public function get_order_list($branch_id,$datefrom,$dateto,$mode) { 
		$sql = "SELECT 
					*,
					(SELECT branch_name FROM setup_branches WHERE setup_branches.id = order_main.branch_id) 'branch_name' 
				FROM order_main 
				WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND branch_id = '{$branch_id}'
				AND mode = '{$mode}'
				AND status = 'ACTIVE'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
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
					category,
					branch_id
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
						z.category,
						z.branch_id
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
							(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) AS 'category',
							'' AS 'branch_id'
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
						category,
						branch_id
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
							z.category,
							z.branch_id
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
								(SELECT category_name FROM setup_category WHERE setup_items.category_id = setup_category.id) AS 'category',
								inventory_stock_card.branch_id
							FROM inventory_stock_card
							LEFT JOIN setup_items
							ON (inventory_stock_card.item_id = setup_items.id)
							WHERE setup_items.status = 'ACTIVE'
							AND setup_items.item_description LIKE '%{$keyword}%'
							GROUP BY inventory_stock_card.item_id,inventory_stock_card.bin_location)z
					)m
				)a";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0)
		{
			return $result->result_array();
		}
	}
	
	public function order_save_cash($arg){
		$data = $arg['data'];
		$customer_id = $arg['customer_id'];
		$customer_name = $arg['customer_name'];
		$total_amount = $arg['total_amount'];
		$branch_id = $this->session->userdata('branch_id');
		$prepared_by = $this->session->userdata('userid');

		$main = array(
			'trans_date' => date('Y-m-d'),
			'branch_id' => $branch_id,
			'customer_id' => $customer_id,
			'customer_name' => $customer_name,
			'total' => $total_amount,
			'mode' => "CASH",
			'payment_status' => 'UNPAID',
			'prepared_by' => $prepared_by
		);
		$this->db->insert('order_main',$main);

		$id = $this->db->insert_id();

		$trans_no = 'OSCS'.str_pad($id,6,'0',STR_PAD_LEFT);

		$update = array(
			'trans_no' => $trans_no
		);
		$this->db->where('id',$id);
		$this->db->update('order_main',$update);

		if(!empty($data)){
			foreach($data as $row){
				$item_id = $row['item_id'];
				$qty = str_replace(',','',$row['qty']);
				$desc = $row['desc'];
				$price = str_replace(',','',$row['price']);
				$amount = str_replace(',','',$row['amount']);
				$bin = $row['bin'];

				$details = array(
					'order_id' => $id,
					'item_id' => $item_id,
					'qty' => $qty,
					'price' => $price,
					'amount' => $amount,
					'bin_location' => $bin
				);
				$this->db->insert('order_details',$details);	
			}
		}

		$ledger = array(
			'trans_id' => $id,
			'trans_no' => $trans_no,
			'trans_date' => date('Y-m-d'),
			'trans_type' => 'ORDER',
			'customer_id' => '0',
			'customer_name' => $customer_name,
			'branch_id' => $branch_id,
			'debit' => $total_amount,
			'credit' => '0',
			'balance' => $total_amount
		);
		$this->db->insert('customer_ledger',$ledger);

		return $id;
	}

	public function get_main_id($id){
		$this->db->select("*,(SELECT CONCAT(lastname,', ',firstname) FROM setup_users WHERE setup_users.id = order_main.prepared_by) 'prepared'");
		$this->db->from('order_main');
		$this->db->where('id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_detail_id($id){
		$this->db->select("*,(SELECT item_description FROM setup_items WHERE setup_items.id = order_details.item_id) 'item_name'");
		$this->db->from('order_details');
		$this->db->where('order_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function order_save_credit($arg){
		$data = $arg['data'];
		$customer_id = $arg['customer_id'];
		$customer_name = $arg['customer_name'];
		$total_amount = $arg['total_amount'];
		$branch_id = $this->session->userdata('branch_id');
		$prepared_by = $this->session->userdata('userid');

		$main = array(
			'trans_date' => date('Y-m-d'),
			'branch_id' => $branch_id,
			'customer_id' => $customer_id,
			'customer_name' => $customer_name,
			'total' => $total_amount,
			'mode' => "CREDIT",
			'payment_status' => 'UNPAID',
			'prepared_by' => $prepared_by
		);
		$this->db->insert('order_main',$main);

		$id = $this->db->insert_id();

		$trans_no = 'OSCR'.str_pad($id,6,'0',STR_PAD_LEFT);

		$update = array(
			'trans_no' => $trans_no
		);
		$this->db->where('id',$id);
		$this->db->update('order_main',$update);

		if(!empty($data)){
			foreach($data as $row){
				$item_id = $row['item_id'];
				$qty = str_replace(',','',$row['qty']);
				$desc = $row['desc'];
				$price = str_replace(',','',$row['price']);
				$amount = str_replace(',','',$row['amount']);
				$bin = $row['bin'];

				$details = array(
					'order_id' => $id,
					'item_id' => $item_id,
					'qty' => $qty,
					'price' => $price,
					'amount' => $amount,
					'bin_location' => $bin
				);
				$this->db->insert('order_details',$details);	
			}
		}

		$ledger = array(
			'trans_id' => $id,
			'trans_no' => $trans_no,
			'trans_date' => date('Y-m-d'),
			'trans_type' => 'ORDER',
			'customer_id' => $customer_id,
			'customer_name' => $customer_name,
			'branch_id' => $branch_id,
			'debit' => $total_amount,
			'credit' => '0',
			'balance' => $total_amount
		);
		$this->db->insert('customer_ledger',$ledger);

		return $id;
	}

	public function cancel($arg){
		$update = array(
			'status' => 'INACTIVE'
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('order_main',$update);

		$update = array(
			'status' => 'INACTIVE'
		);
		$this->db->where('order_id',$arg['id']);
		$this->db->update('order_details',$update);

		$update = array(
			'status' => 'INACTIVE'
		);
		$this->db->where('trans_id',$arg['id']);
		$this->db->where('trans_type','ORDER SLIP');
		$this->db->update('customer_ledger',$update);

		return true;
	}

	public function order_update_cash($arg){
		$trans_id = $arg['trans_id'];
		$data = $arg['data'];
		$customer_id = $arg['customer_id'];
		$customer_name = $arg['customer_name'];
		$total_amount = $arg['total_amount'];
		$branch_id = $this->session->userdata('branch_id');
		$prepared_by = $this->session->userdata('userid');

		$main = array(
			'customer_id' => $customer_id,
			'customer_name' => $customer_name,
			'total' => $total_amount,
			'prepared_by' => $prepared_by
		);
		$this->db->where('id',$trans_id);
		$this->db->update('order_main',$main);

		$this->db->where('order_id',$trans_id);
		$this->db->delete('order_details');

		if(!empty($data)){
			foreach($data as $row){
				$item_id = $row['item_id'];
				$qty = str_replace(',','',$row['qty']);
				$desc = $row['desc'];
				$price = str_replace(',','',$row['price']);
				$amount = str_replace(',','',$row['amount']);
				$bin = $row['bin'];

				$details = array(
					'order_id' => $trans_id,
					'item_id' => $item_id,
					'qty' => $qty,
					'price' => $price,
					'amount' => $amount,
					'bin_location' => $bin
				);
				$this->db->insert('order_details',$details);	
			}
		}

		$ledger = array(
			'customer_id' => '0',
			'customer_name' => $customer_name,
			'debit' => $total_amount,
			'credit' => '0'
		);
		$this->db->where('trans_id',$trans_id);
		$this->db->where('trans_type','ORDER SLIP');
		$this->db->update('customer_ledger',$ledger);

		return $trans_id;
	}

	public function order_update_credit($arg){
		$trans_id = $arg['trans_id'];
		$data = $arg['data'];
		$customer_id = $arg['customer_id'];
		$customer_name = $arg['customer_name'];
		$total_amount = $arg['total_amount'];
		$branch_id = $this->session->userdata('branch_id');
		$prepared_by = $this->session->userdata('userid');

		$main = array(
			'customer_id' => $customer_id,
			'customer_name' => $customer_name,
			'total' => $total_amount,
			'prepared_by' => $prepared_by
		);
		$this->db->where('id',$trans_id);
		$this->db->update('order_main',$main);

		$this->db->where('order_id',$trans_id);
		$this->db->delete('order_details');

		if(!empty($data)){
			foreach($data as $row){
				$item_id = $row['item_id'];
				$qty = str_replace(',','',$row['qty']);
				$desc = $row['desc'];
				$price = str_replace(',','',$row['price']);
				$amount = str_replace(',','',$row['amount']);
				$bin = $row['bin'];

				$details = array(
					'order_id' => $trans_id,
					'item_id' => $item_id,
					'qty' => $qty,
					'price' => $price,
					'amount' => $amount,
					'bin_location' => $bin
				);
				$this->db->insert('order_details',$details);	
			}
		}

		$ledger = array(
			'customer_id' => $customer_id,
			'customer_name' => $customer_name,
			'debit' => $total_amount,
			'credit' => '0'
		);
		$this->db->where('trans_id',$trans_id);
		$this->db->where('trans_type','ORDER SLIP');
		$this->db->update('customer_ledger',$ledger);

		return $trans_id;
	}
}