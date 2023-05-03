<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Item_setup extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Item_setup_model', 'item_setup_model');
		$this->load->model('Inventory_model','inventory_model');
		$this->load->helper('url');

		$this->head = $this->site_m->get_header();
	}

	public function index() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		
		$data['bundle_list'] = '';
		$data['mode'] = 'SAVE';
		$data['id'] = '';
		$data['main'] = '';
		$data['price_list'] = '';
		$data['category'] = $this->item_setup_model->get_category_data();
		$data['brand'] = $this->item_setup_model->get_item_brands();

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'ITEMSETUP'));

		if($this->input->get('mode') == 'EDIT'){
			$data['mode'] = 'EDIT';
			$data['id'] = $this->input->get('id');
			$data['main'] = $this->item_setup_model->get_items($this->input->get('id'));
			$data['price_list'] = $this->item_setup_model->get_items_price($this->input->get('id'));
			$data['bundled_list'] = $this->item_setup_model->get_item_bundle($this->input->get('id'));
		}
		
		$this->layout->pagename = 'Item Setup';
		$this->layout->site_js = array('item_setup.js');


		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('item_setup_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('item_setup_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_all_data(){
		$data['list'] = $this->item_setup_model->get_all_data();

		$this->load->view('item_setup_table_view',$data);
	}

	public function get_item_enter(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+/', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			 $where = "AND item_name LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->item_setup_model->get_item_enter($where);

		echo json_encode($result);
	}

	public function get_item_enter_new(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			$where = "AND item_description LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->item_setup_model->get_item_enter_new($where);

		echo json_encode($result);
	}

	public function get_item_code_enter(){
		$q = $this->input->get('q');
		$category_id = $this->input->get('category_id');		
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";		 

		foreach($query_strings as $row){
			 $where = "AND item_code LIKE '%{$this->db->escape_str($row)}%'";

		}
			
		$result = $this->item_setup_model->get_item_enter_new($where);

		echo json_encode($result);
	}

	public function save_item(){
		$item_expiry = "";
		if($this->input->post('item_expiry') <> ''){
			$item_expiry = date('Y-m-d',strtotime($this->input->post('item_expiry')));
		}

		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'item_code' => $this->input->post('item_code'),
				'item_name' => $this->input->post('item_name'),
				'item_description' => $this->input->post('item_description'),
				'unit_measure' => $this->input->post('unit_measure'),
				'price' => str_replace(',','',$this->input->post('price')),
				'po_price' => str_replace(',','',$this->input->post('po_price')),
				'selling_price' => str_replace(',','',$this->input->post('selling_price')), 
				'cash_si_price' => str_replace(',','',$this->input->post('cash_si_price')),
				'cash_dr_price' => str_replace(',','',$this->input->post('cash_dr_price')),
				'bundled_price' => str_replace(',','',$this->input->post('bundled_price')),
				'reorder_level' => str_replace(',','',$this->input->post('reorder_level')),
				'is_bundled' => $this->input->post('is_bundled'),
				'item_expiry' => $item_expiry,
				'is_misc' => $this->input->post('is_misc'),
				'category_id' => $this->input->post('category_id'),
				'category_name' => $this->input->post('category_name'),
				'model' => $this->input->post('model'),
				'year' => $this->input->post('year'),
				'brand' => $this->input->post('brand'),
				'oem_no' => $this->input->post('oem_no'),
				'position' => $this->input->post('position'),
				'size' => $this->input->post('size'),
				'batch_no' => $this->input->post('batch_no')
			);

		echo $this->item_setup_model->save_item($arg);

		/*$upload_path = 'images/items/';

		$temp1 = explode(".", $_FILES['capture_img1']['name']);
		$temp2 = explode(".", $_FILES['capture_img2']['name']);
		$temp3 = explode(".", $_FILES['capture_img3']['name']);
		$temp4 = explode(".", $_FILES['capture_img4']['name']);
		$filename1 = str_replace('','_',$arg['item_code']).$result.'_1'.'.'.$temp1[1];
		$filename2 = str_replace('','_',$arg['item_code']).$result.'_2'.'.'.$temp2[1];
		$filename3 = str_replace('','_',$arg['item_code']).$result.'_3'.'.'.$temp3[1];
		$filename4 = str_replace('','_',$arg['item_code']).$result.'_4'.'.'.$temp4[1];
		
		move_uploaded_file($_FILES['capture_img1']['tmp_name'], $upload_path.$filename1);
		move_uploaded_file($_FILES['capture_img2']['tmp_name'], $upload_path.$filename2);
		move_uploaded_file($_FILES['capture_img3']['tmp_name'], $upload_path.$filename3);
		move_uploaded_file($_FILES['capture_img4']['tmp_name'], $upload_path.$filename4);

		$insert = array(
				'item_id' => $result,
				'item_code' => $arg['item_code'],
				'image_url' => $arg['image_url'],
				'image_location' => $upload_path,
				'image_filename' => $filename1
		);
		$this->db->insert('setup_items_images',$insert);

		$insert = array(
				'item_id' => $result,
				'item_code' => $arg['item_code'],
				'image_url' => $arg['image_url'],
				'image_location' => $upload_path,
				'image_filename' => $filename2
		);
		$this->db->insert('setup_items_images',$insert);

		$insert = array(
				'item_id' => $result,
				'item_code' => $arg['item_code'],
				'image_url' => $arg['image_url'],
				'image_location' => $upload_path,
				'image_filename' => $filename3
		);
		$this->db->insert('setup_items_images',$insert);

		$insert = array(
				'item_id' => $result,
				'item_code' => $arg['item_code'],
				'image_url' => $arg['image_url'],
				'image_location' => $upload_path,
				'image_filename' => $filename4
		);
		$this->db->insert('setup_items_images',$insert);

		if($result > '0'){
			redirect('index.php/item_setup');
		}*/
	}

	public function delete_item(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->item_setup_model->delete_item($arg);
	}

	public function update_item(){
		$item_expiry = "";
		if($this->input->post('item_expiry') <> ''){
			$item_expiry = date('Y-m-d',strtotime($this->input->post('item_expiry')));
		}

		

		$arg = array(
				'id' => $this->input->post('id'),
				'data' => json_decode($this->input->post('data'),true),
				'item_code' => $this->input->post('item_code'),
				'item_name' => $this->input->post('item_name'),
				'item_description' => $this->input->post('item_description'),
				'unit_measure' => $this->input->post('unit_measure'),
				'price' => str_replace(',','',$this->input->post('price')),
				'po_price' => str_replace(',','',$this->input->post('po_price')),
				'selling_price' => str_replace(',','',$this->input->post('selling_price')), 
				'cash_si_price' => str_replace(',','',$this->input->post('cash_si_price')),
				'cash_dr_price' => str_replace(',','',$this->input->post('cash_dr_price')),
				'bundled_price' => str_replace(',','',$this->input->post('bundled_price')),
				'reorder_level' => str_replace(',','',$this->input->post('reorder_level')),
				'is_bundled' => $this->input->post('is_bundled'),
				'item_expiry' => $item_expiry,
				'is_misc' => $this->input->post('is_misc'),
				'category_id' => $this->input->post('category_id'),
				'category_name' => $this->input->post('category_name'),
				'model' => $this->input->post('model'),
				'year' => $this->input->post('year'),
				'brand' => $this->input->post('brand'),
				'oem_no' => $this->input->post('oem_no'),
				'position' => $this->input->post('position'),
				'size' => $this->input->post('size'),
				'batch_no' => $this->input->post('batch_no')
			);

		echo $this->item_setup_model->update_item($arg);

		/*$upload_path = 'images/items/';

		print_r('<pre>');
		print_r($_FILES);
		print_r('</pre>');
		exit();

		$temp1 = explode(".", $_FILES['capture_img1']['name']);
		$temp2 = explode(".", $_FILES['capture_img2']['name']);
		$temp3 = explode(".", $_FILES['capture_img3']['name']);
		$temp4 = explode(".", $_FILES['capture_img4']['name']);
		$filename1 = str_replace('','_',$this->input->post('item_code')).$this->input->post('item_id').'_1'.'.'.$temp1[1];
		$filename2 = str_replace('','_',$this->input->post('item_code')).$this->input->post('item_id').'_2'.'.'.$temp2[1];
		$filename3 = str_replace('','_',$this->input->post('item_code')).$this->input->post('item_id').'_3'.'.'.$temp3[1];
		$filename4 = str_replace('','_',$this->input->post('item_code')).$this->input->post('item_id').'_4'.'.'.$temp4[1];

		move_uploaded_file($_FILES['capture_img1']['tmp_name'],$upload_path.$filename1);
		move_uploaded_file($_FILES['capture_img2']['tmp_name'],$upload_path.$filename2);
		move_uploaded_file($_FILES['capture_img3']['tmp_name'],$upload_path.$filename3);
		move_uploaded_file($_FILES['capture_img4']['tmp_name'],$upload_path.$filename4);

		$this->db->where('item_id',$arg['id']);
		$this->db->delete('setup_items_images');

		$insert = array(
				'item_id' => $arg['id'],
				'item_code' => $arg['item_code'],
				'image_url' => $arg['image_url'],
				'image_location' => $upload_path,
				'image_filename' => $filename1
		);
		$this->db->insert('setup_items_images',$insert);

		$insert = array(
				'item_id' => $arg['id'],
				'item_code' => $arg['item_code'],
				'image_url' => $arg['image_url'],
				'image_location' => $upload_path,
				'image_filename' => $filename2
		);
		$this->db->insert('setup_items_images',$insert);

		$insert = array(
				'item_id' => $arg['id'],
				'item_code' => $arg['item_code'],
				'image_url' => $arg['image_url'],
				'image_location' => $upload_path,
				'image_filename' => $filename3
		);
		$this->db->insert('setup_items_images',$insert);

		$insert = array(
				'item_id' => $arg['id'],
				'item_code' => $arg['item_code'],
				'image_url' => $arg['image_url'],
				'image_location' => $upload_path,
				'image_filename' => $filename4
		);
		$this->db->insert('setup_items_images',$insert);

		if($result == '1'){
			redirect('index.php/item_setup');
		}*/
	}

	public function category_setup() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		
		$data['mode'] = 'SAVE';
		$data['id'] = '';
		$data['main'] = '';

		if($this->input->get('mode') == 'EDIT'){
			$data['mode'] = 'EDIT';
			$data['id'] = $this->input->get('id');
			$data['main'] = $this->item_setup_model->get_category($this->input->get('id'));
			
		}
		
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'CATEGORYSETUP'));

		$this->layout->pagename = 'Category Setup';
		$this->layout->site_js = array('item_setup.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('category_setup_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('category_setup_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function item_audit_trail(){
		$user_id = $this->session->userdata('userid');
		if(empty($user_id)) redirect('login');

		$data['category'] = $this->item_setup_model->get_category_data();

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'AUDITTRAIL'));

		$this->layout->pagename = 'Item Audit Trail';
		$this->layout->site_js = array('item_audit_trail.js');

		if(count($restrictions) == 0){
			$this->layout->render('item_audit_trail_view', $data);
		}else{
			$this->layout->render('restriction_notice_view');
		}
	}

	public function item_monitoring(){
		$user_id = $this->session->userdata('userid');
		if(empty($user_id)) redirect('login');

		$data['category'] = $this->item_setup_model->get_category_data();

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('userid'),'module' => 'MONITORING'));

		$this->layout->pagename = 'Item Monitoring';
		$this->layout->site_js =array('item_monitoring.js');

		if(count($restrictions) == 0)
		{
			$this->layout->render('item_monitoring_view', $data);
		}
		else{
			$this->layout->render('restriction_notice_view');
		}
	
	}

	public function get_category_data(){
		$data['list'] = $this->item_setup_model->get_category_data();

		$this->load->view('category_setup_table_view',$data);
	}

	public function save_category(){
		$arg = array(
				'category_name' => $this->input->post('category_name')
			);

		echo $this->item_setup_model->save_category($arg);
	}

	public function delete_category(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->item_setup_model->delete_category($arg);
	}

	public function update_category(){
		$arg = array(
				'id' => $this->input->post('id'),
				'category_name' => $this->input->post('category_name')
			);

		echo $this->item_setup_model->update_category($arg);
	}

	public function get_items_category(){
		$category_id = $this->input->get('category_id');

		$result = $this->item_setup_model->get_items_category($category_id);

		echo json_encode($result);
	}

	public function get_item_prices(){
		$data['list'] = $this->item_setup_model->get_item_prices($this->input->post('item_id'));

		$this->load->view('item_audit_table_view',$data);
	}

	public function get_sale_detail(){
		$arg = array(
				'item_id' => ($this->input->post('item_id')),
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list'] = $this->item_setup_model->get_sale_detail($arg);

		$this->load->view('item_monitoring_table_view', $data);
	}

	public function get_item_by_category(){
		$data['list'] = $this->item_setup_model->get_item_by_category($this->input->post('category_id'));

		$this->load->view('item_setup_table_view',$data);
	}

	public function get_item_by_keyword(){
		$data['list'] = $this->item_setup_model->get_item_by_keyword_setup(str_replace('+',' ',$this->input->post('item_code')));
		$data['img_list'] = $this->site_m->get_result('setup_items_images',array());

		$this->load->view('item_setup_table_view',$data);
	}

	public function get_specific_item(){
		$data['list'] = $this->item_setup_model->get_specific_item($this->input->post('item_id'));

		$this->load->view('product_inquiry_table_view',$data);
	}

	public function get_specific_item_desc(){
		$data['list'] = $this->item_setup_model->get_specific_item_desc(str_replace('+',' ',$this->input->post('item_desc')));

		$this->load->view('product_inquiry_table_view',$data);
	}

	public function product_inquiry(){
		$user_id = $this->session->userdata('userid');
		if(empty($user_id)) redirect('login');

		$data['category'] = $this->item_setup_model->get_category_data();

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'INQUIRY'));

		$this->layout->pagename = 'Product Inquiry';
		$this->layout->site_js = array('product_inquiry.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('product_inquiry_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('product_inquiry_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function stock_card(){
		$arg = array(
				'id' => $this->input->post('id'),
				'branch_id' => $this->input->post('location')
			);
		$data['item_id'] = $this->input->post('id');
		$data['qty'] = $this->input->post('qty');
		$data['name'] = $this->input->post('name');
		$data['branch_id'] = $this->input->post('location');
		$data['branch'] = $this->inventory_model->get_branch_name($this->input->post('location'));
		$data['list'] = $this->item_setup_model->get_stock_card($arg);

		$this->load->view('product_stock_card_table_view',$data);
	}

	public function sales_items_details(){
		$data['list_main'] = $this->item_setup_model->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->item_setup_model->get_detail_id($this->input->post('id'));
		$data['list_bundled'] = $this->item_setup_model->get_bundled_id($this->input->post('id'));
		$data['type'] = "SALES";

		$this->load->view('product_sales_list_details_table_view',$data);
	}

	public function get_reference_no(){
		echo $this->item_setup_model->get_reference_no($this->input->post('reference_no'));
	}

	public function generate_qr_code(){
		require_once("phpqrcode/qrlib.php");
		$qrtext = 'NTS-NTSC-0019';	
	    if(isset($qrtext)){
		
	        $SERVERFILEPATH = $_SERVER['DOCUMENT_ROOT'].'/processing_plant/images/';
			$text = $qrtext;
		 	$text1= substr($text, 0,9);	
		 	$folder = $SERVERFILEPATH;
		 	$file_name1 = $qrtext."-Qrcode" . rand(2,200) . ".png";
		 	$file_name = $folder.$file_name1;
		 	QRcode::png($text,$file_name);		
		 	echo"<center><img src=".'http://localhost/processing_plant/images/'.$file_name1."></center";
	    }else{
			echo 'No Text Entered';
	    }
	}

	public function run_export(){
		$data['list'] = $this->item_setup_model->get_item_brand($this->input->get('brand'));
		$data['header'] = $this->head;

		$filename = "item_".$this->input->get('brand');
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

        $this->load->view('export_item_brand_view',$data);
	}

	public function merge_item(){
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');

		//$data['items'] = $this->site_m->get_result('setup_items',array('status' => 'ACTIVE'));
		
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'MERGESETUP'));
		
		$this->layout->pagename = 'Merge Item Setup';
		$this->layout->site_js = array('item_setup.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('merge_item_view');
		}else{
			if(!empty($restrictions)){
				$this->layout->render('merge_item_view');
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function merge_save(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'item_id' => $this->input->post('item_id'),
				'branch_id' => $this->session->userdata('branch_id')
			);

		echo $this->item_setup_model->merge_save($arg);
	}

	public function get_item_by_desc(){
		$data['list'] = $this->item_setup_model->get_item_by_desc_setup(str_replace('+',' ',$this->input->post('item_desc')));
		$data['img_list'] = $this->site_m->get_result('setup_items_images',array());

		$this->load->view('item_setup_table_view',$data);
	}

	public function item_inquiry(){
		$user_id = $this->session->userdata('userid');
		if(empty($user_id)) redirect('login');

		$data['category'] = $this->item_setup_model->get_category_data();

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'INQUIRY'));

		$this->layout->pagename = 'Item Inquiry';
		$this->layout->site_js = array('item_inquiry.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('item_inquiry_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('item_inquiry_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_item_keyword(){
		$data['list'] = $this->item_setup_model->get_item_by_keyword($this->input->post('item_code'));

		$this->load->view('item_inquiry_table_view',$data);
	}

	public function get_item_desc(){
		$data['list'] = $this->item_setup_model->get_item_by_desc($this->input->post('item_desc'));

		$this->load->view('item_inquiry_table_view',$data);
	}

	public function item_add_photo(){
		$data['item'] = $this->site_m->get_row('setup_items',array('id' => $this->input->post('item_id')));

		$this->load->view('item_add_photo_view',$data);
	}

	public function add_photo(){
		$json = array();
		$upload_path = "images/items/";
        $config['upload_path']   = './images/items/';
        //$config['upload_path'] = $_SERVER['DOCUMENT_ROOT'].'/images/items/';

        $temp = explode(".", $_FILES['img']['name']);
    	$filename = str_replace(' ','_',$this->input->post('itemcode')).'_'.$this->input->post('itemid').'_'.$this->RandomString(5).'.'.$temp[1];

        $config['file_name'] = $filename;
        $config['allowed_types'] = "gif|jpg|jpeg|png";

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('img')) {
            $error = array('error' => $this->upload->display_errors());
            echo $this->upload->display_errors();
            $json = 'failed';
        } else {
        	$insert = array(
				'item_code' => $this->input->post('item_code'),
				'item_id' => $this->input->post('item_id'),
				'image_url' => $this->input->post('image_url'),
				'image_location' => $upload_path,
				'image_filename' => $filename
			);
			$this->db->insert('setup_items_images',$insert);
            $json = 'success'; 
        }
        header('Content-Type: application/json');
        echo json_encode($json);
	}

	public function RandomString($length) {
	    $keys = array_merge(range(0,9), range('a', 'z'));

	    $key = "";
	    for($i=0; $i < $length; $i++) {
	        $key .= $keys[mt_rand(0, count($keys) - 1)];
	    }
	    return $key;
	}

	public function rack_inquiry(){
		$user_id = $this->session->userdata('userid');
		if(empty($user_id)) redirect('login');

		$data['branch'] = $this->site_m->get_result('setup_branches',array('status' => 'ACTIVE'));

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'INQUIRY'));

		$this->layout->pagename = 'Rack Inquiry';
		$this->layout->site_js = array('rack_inquiry.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('rack_inquiry_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('rack_inquiry_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_rack_keyword(){
		$arg = array(
			'branch' => $this->input->post('branch'),
			'bin_location' => $this->input->post('bin_location'),
			'trans_type' => $this->input->post('trans_type')
		);

		$data['list'] = $this->item_setup_model->get_rack_keyword($arg);

		$this->load->view('rack_inquiry_table_view',$data);
	}

	public function level_setup() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		
		$data['mode'] = 'SAVE';
		$data['id'] = '';
		$data['main'] = '';

		if($this->input->get('mode') == 'EDIT'){
			$data['mode'] = 'EDIT';
			$data['id'] = $this->input->get('id');
			$data['main'] = $this->item_setup_model->get_level($this->input->get('id'));
		}
		
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'LEVELSETUP'));

		$this->layout->pagename = 'Level Setup';
		$this->layout->site_js = array('item_setup.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('level_setup_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('level_setup_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function save_level(){
		$arg = array(
				'level_name' => $this->input->post('level_name')
			);

		echo $this->item_setup_model->save_level($arg);
	}

	public function get_level_data(){
		$data['list'] = $this->item_setup_model->get_level_data();

		$this->load->view('level_setup_table_view',$data);
	}


	public function delete_level(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->item_setup_model->delete_level($arg);
	}

	public function update_level(){
		$arg = array(
				'id' => $this->input->post('id'),
				'level_name' => $this->input->post('level_name')
			);

		echo $this->item_setup_model->update_level($arg);
	}

	public function update_bin_all(){
		$data['id'] = $this->input->post('id');
		$data['description'] = $this->input->post('description');
		$data['bin'] = $this->input->post('bin');
		$data['mode'] = $this->input->post('mode');

		$this->load->view('update_bin_all_view',$data);
	}

	public function update_bin(){
		$arg = array(
			'item_id' => $this->input->post('item_id'),
			'old_bin' => $this->input->post('old_bin'),
			'mode' => $this->input->post('mode'),
			'new_bin' => $this->input->post('new_bin')
		);

		echo $this->item_setup_model->update_bin($arg);
	}

	public function run_export_item(){
		$data['title'] = "Print Item List";
		
		$data['list'] =  $this->item_setup_model->get_item_by_category($this->input->get('category_id'));
		$data['header'] = $this->head;

		$filename = "item_list_".date('Y-m-d');
		
		header('Content-type: application/vnd.ms-excel');
        	header("Content-Disposition: attachment; filename=$filename.xls");

        	$this->load->view('export_item_list_view',$data);
	}
}