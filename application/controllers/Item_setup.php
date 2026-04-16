<?php
defined('BASEPATH') OR exit('No direct script access allowed');
include 'classes/PHPExcel/IOFactory.php';

class Item_setup extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Item_setup_model', 'item_setup_model');
		$this->load->model('Inventory_model','inventory_model');
		$this->load->helper('url');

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
				'cost_goods' => str_replace(',','',$this->input->post('cost_goods')),
				'supplier' => $this->input->post('supplier'),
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
				'cost_goods' => str_replace(',','',$this->input->post('cost_goods')),
				'supplier' => $this->input->post('supplier'),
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

		if(!empty($restrictions)){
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

		if(!empty($restrictions))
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

		/*$list = $this->item_setup_model->get_item_by_category($this->uri->segment(3));
		$data = array();
		$no = $_POST['start'];
		foreach($list as $items){
			$no++;
			$row = array();
			$row[] = $items['category'];
			$row[] = $items['item_code'];
			$row[] = $items['item_description'];
			$row[] = $items['item_name'];
			$row[] = $items['unit_measure'];
			$row[] = $items['model'];
			$row[] = $items['year'];
			$row[] = $items['brand'];
			$row[] = $items['oem_no'];
			$row[] = $items['position'];
			$row[] = $items['size'];
			$row[] = $items['unit_price'];
			$row[] = '';//image location
			$row[] = ?><button type="button" id="modify_item" data-id="<?php echo $items['id'];?>" class="btn btn-xs btn-round btn-warning"><i class="fa fa-pencil"></i></button><?php;
			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => count($this->item_setup_model->get_item_by_category($this->uri->segment(3))),
			"recordsFiltered" => count($this->item_setup_model->get_item_by_category($this->uri->segment(3))),
			"data" => $data
		);

		echo json_encode($output);*/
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


		if($this->session->userdata('userid') == '5'){
			$this->load->view('item_setup_price_table_view',$data);
		}else{
			$this->load->view('item_setup_table_view',$data);
		}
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
		$data['list2'] = $this->item_setup_model->get_item_by_desc2($this->input->post('item_desc'));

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
	        $key .= $keys[mt_rand(0, !empty($keys) - 1)];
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

	public function floor_setup() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		
		$data['mode'] = 'SAVE';
		$data['id'] = '';
		$data['main'] = '';

		if($this->input->get('mode') == 'EDIT'){
			$data['mode'] = 'EDIT';
			$data['id'] = $this->input->get('id');
			$data['main'] = $this->item_setup_model->get_floor($this->input->get('id'));
		}

		$data['branch'] = $this->site_m->get_result('setup_branches',array('status' => 'ACTIVE'));
		
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'FLOORSETUP'));

		$this->layout->pagename = 'Floor Setup';
		$this->layout->site_js = array('item_setup.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('floor_setup_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('floor_setup_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_floor_data(){
		$data['list'] = $this->site_m->get_result('setup_floor',array('status' => 'ACTIVE'));

		$this->load->view('floor_setup_table_view',$data);
	}

	public function save_floor(){
		$arg = array(
				'branch_code' => $this->input->post('branch_code'),
				'floor_name' => $this->input->post('floor_name')
			);

		echo $this->item_setup_model->save_floor($arg);
	}
	
	public function delete_floor(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->item_setup_model->delete_floor($arg);
	}

	public function update_floor(){
		$arg = array(
				'id' => $this->input->post('id'),
				'branch_code' => $this->input->post('branch_code'),
				'floor_name' => $this->input->post('floor_name')
			);

		echo $this->item_setup_model->update_floor($arg);
	}

	public function rack_setup() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');
		
		$data['mode'] = 'SAVE';
		$data['id'] = '';
		$data['main'] = '';

		if($this->input->get('mode') == 'EDIT'){
			$data['mode'] = 'EDIT';
			$data['id'] = $this->input->get('id');
			$data['main'] = $this->item_setup_model->get_rack($this->input->get('id'));
		}

		$data['branch'] = $this->site_m->get_result('setup_branches',array('status' => 'ACTIVE'));
		$data['floor'] = $this->site_m->get_result('setup_floor',array('status' => 'ACTIVE'));
		
		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'RACKSETUP'));

		$this->layout->pagename = 'Rack Setup';
		$this->layout->site_js = array('item_setup.js');

		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('rack_setup_view', $data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('rack_setup_view', $data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_rack_data(){
		$branch_code = $this->input->post('branch_code');
		$floor_no = $this->input->post('floor_no');
		$rack_no = $this->input->post('rack_no');

		$data['list'] = $this->site_m->get_result('setup_rack',array('status' => 'ACTIVE','branch_code' => $branch_code,'floor_no' => $floor_no,'rack_no' => $rack_no));

		$this->load->view('rack_setup_table_view',$data);
	}

	public function save_rack(){
		$arg = array(
				'floor_id' => $this->input->post('floor_id'),
				'branch_code' => $this->input->post('branch_code'),
				'floor_no' => $this->input->post('floor_no'),
				'rack_no' => $this->input->post('rack_no'),
				'bin' => $this->input->post('bin')
			);

		echo $this->item_setup_model->save_rack($arg);
	}
	
	public function delete_rack(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->item_setup_model->delete_rack($arg);
	}

	public function update_rack(){
		$arg = array(
				'id' => $this->input->post('id'),
				'floor_id' => $this->input->post('floor_id'),
				'branch_code' => $this->input->post('branch_code'),
				'floor_no' => $this->input->post('floor_no'),
				'rack_no' => $this->input->post('rack_no'),
				'bin' => $this->input->post('bin')
			);

		echo $this->item_setup_model->update_rack($arg);
	}

	public function run_export_item(){
		$data['title'] = "Print Item List";
		
		$data['list'] =  $this->item_setup_model->get_item_by_category($this->input->get('category_id'));
		$data['header'] = $this->head;

		$filename = "item_list_".date('Y-m-d');
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xml");

        $this->load->view('export_item_list_view',$data);
	}

	public function run_export_customize(){
		$data['title'] = "Print Item List";
		
		$data['list'] =  $this->item_setup_model->get_item_by_category($this->input->get('category_id'));
		$data['header'] = $this->head;

		$filename = "item_list";
		
		header('Content-type: application/force-download');
        header("Content-Disposition: attachment; filename=$filename.xls");
		header('Content-Transfer-Encoding: binary');

        $this->load->view('export_itemlist_view',$data);
	}

	public function upload_item() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'ITEMSETUP'));

		
		$this->layout->pagename = 'Upload Item';
		$this->layout->site_js = array('upload_item.js');


		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('upload_item_view');
		}else{
			if(!empty($restrictions)){
				$this->layout->render('upload_item_view');
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function do_upload_item(){
		$upload_path = './uploads/item/';
		$config = array(
            'upload_path'   => $upload_path,
            'allowed_types' => '*'                     
        );
		$this->load->library('upload', $config);

		$current_date = date('Y-m-d');

		$ctr_ufilename = $_FILES['item']['name'];
		$exp_ufilename = explode('.', $ctr_ufilename);
		$file_ext = end($exp_ufilename);
		$uploaded_filename = '';

		$ctr_upload = FALSE;
		
		$filename	 = $ctr_ufilename;
	
		$uploaded_file = $_SERVER['DOCUMENT_ROOT'] . '/auto_parts/uploads/item/' . $filename;
		
		if ( file_exists($uploaded_file) ) { unlink($uploaded_file);}

		$config['file_name'] 	= $filename; 
		
		$this->upload->initialize($config);
		if ( $this->upload->do_upload('item') ) {
			$upload_data = $this->upload->data();
			
			$uploaded_filename = $upload_data['file_name'];
			$ctr_upload = true;
		}else {
			$error_upload = $this->upload->display_errors();
			// print_r($error_upload);
			// exit();
			$this->session->set_flashdata('upload_item_err_msg', $error_upload);
		}
		
		$file_data = $upload_path . $uploaded_filename;

		if ( file_exists($file_data) && ( $uploaded_filename != '' && $ctr_upload ) ) { 
			$inputFileName 	= $file_data; 
			$objPHPExcel 	= PHPExcel_IOFactory::load($inputFileName);
			$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
			$arrayCount 	= !empty($allDataInSheet);  // Here get total count of row in that Excel sheet

			$sql = "TRUNCATE TABLE upload_item_temp;";
			$this->db->query($sql);
			
			for ( $i = 2; $i <= $arrayCount; $i++ ) {
				$item_id = $allDataInSheet[$i]['A'];
				$item_code = $allDataInSheet[$i]['B'];
				$item_description = $allDataInSheet[$i]['C'];
				$unit_measure = $allDataInSheet[$i]['D'];
				$model = $allDataInSheet[$i]['E'];
				$year = $allDataInSheet[$i]['F'];
				$brand = $allDataInSheet[$i]['G'];
				$oem_no = $allDataInSheet[$i]['H'];
				$position = $allDataInSheet[$i]['I'];
				$size = $allDataInSheet[$i]['J'];
				$cost_goods = str_replace(',','',$allDataInSheet[$i]['K']);
				$supplier = $allDataInSheet[$i]['L'];
				$price = str_replace(',','',$allDataInSheet[$i]['M']);

				$insert = array(
					 'item_id' => $item_id,
					 'item_code' => $item_code,
					 'item_description' => $item_description,
					 'unit_measure' => $unit_measure,
					 'model' => $model,
					 'year' => $year,
					 'brand' => $brand,
					 'oem_no' => $oem_no,
					 'position' => $position,
					 'size' => $size,
					 'price' => $price,
					 'cost_goods' => $cost_goods,
					 'supplier' => $supplier 
				);
				$this->db->insert('upload_item_temp',$insert);
			}
		}


		if ( $ctr_upload )	 {
			$this->session->set_flashdata('upload_item_msg', 'Excel Item has been successfully uploaded.');
			unlink($file_data);
		}
		redirect(base_url() . 'index.php/item_setup/upload_item');

	}

	public function get_upload_item(){
		$data['list'] = $this->item_setup_model->get_upload_item();

		$this->load->view('upload_item_table_view',$data);
	}

	public function update_upload_item(){
		$arg = array(
			'data' => json_decode($this->input->post('data'),true),
		);

		echo $this->item_setup_model->update_upload($arg);
	}

	public function upload_new_item() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'ITEMSETUP'));

		
		$this->layout->pagename = 'Upload New Item';
		$this->layout->site_js = array('upload_new_item.js');


		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('upload_new_item_view');
		}else{
			if(!empty($restrictions)){
				$this->layout->render('upload_new_item_view');
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function do_upload_new_item(){
		$upload_path = './uploads/item/';
		$config = array(
            'upload_path'   => $upload_path,
            'allowed_types' => '*'                     
        );
		$this->load->library('upload', $config);

		$current_date = date('Y-m-d');

		$ctr_ufilename = $_FILES['item']['name'];
		$exp_ufilename = explode('.', $ctr_ufilename);
		$file_ext = end($exp_ufilename);
		$uploaded_filename = '';

		$ctr_upload = FALSE;
		
		$filename	 = $ctr_ufilename;
	
		$uploaded_file = $_SERVER['DOCUMENT_ROOT'] . '/auto_parts/uploads/item/' . $filename;
		
		if ( file_exists($uploaded_file) ) { unlink($uploaded_file);}

		$config['file_name'] 	= $filename; 
		
		$this->upload->initialize($config);
		if ( $this->upload->do_upload('item') ) {
			$upload_data = $this->upload->data();
			
			$uploaded_filename = $upload_data['file_name'];
			$ctr_upload = true;
		}else {
			$error_upload = $this->upload->display_errors();
			// print_r($error_upload);
			// exit();
			$this->session->set_flashdata('upload_item_err_msg', $error_upload);
		}
		
		$file_data = $upload_path . $uploaded_filename;

		if ( file_exists($file_data) && ( $uploaded_filename != '' && $ctr_upload ) ) { 
			$inputFileName 	= $file_data; 
			$objPHPExcel 	= PHPExcel_IOFactory::load($inputFileName);
			$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
			$arrayCount 	= !empty($allDataInSheet);  // Here get total count of row in that Excel sheet

			$sql = "TRUNCATE TABLE upload_item_temp;";
			$this->db->query($sql);
			
			for ( $i = 2; $i <= $arrayCount; $i++ ) {
				$item_id = '0';
				$item_code = $allDataInSheet[$i]['B'];
				$item_description = $allDataInSheet[$i]['C'];
				$unit_measure = $allDataInSheet[$i]['D'];
				$model = $allDataInSheet[$i]['E'];
				$year = $allDataInSheet[$i]['F'];
				$brand = $allDataInSheet[$i]['G'];
				$oem_no = $allDataInSheet[$i]['H'];
				$position = $allDataInSheet[$i]['I'];
				$size = $allDataInSheet[$i]['J'];
				$cost_goods = str_replace(',','',$allDataInSheet[$i]['K']);
				$supplier = $allDataInSheet[$i]['L'];
				$price = str_replace(',','',$allDataInSheet[$i]['M']);

				$insert = array(
					 'item_id' => $item_id,
					 'item_code' => $item_code,
					 'item_description' => $item_description,
					 'unit_measure' => $unit_measure,
					 'model' => $model,
					 'year' => $year,
					 'brand' => $brand,
					 'oem_no' => $oem_no,
					 'position' => $position,
					 'size' => $size,
					 'price' => $price,
					 'cost_goods' => $cost_goods,
					 'supplier' => $supplier
				);
				$this->db->insert('upload_item_temp',$insert);
			}
		}


		if ( $ctr_upload )	 {
			$this->session->set_flashdata('upload_item_msg', 'Excel Item has been successfully uploaded.');
			unlink($file_data);
		}
		redirect(base_url() . 'index.php/item_setup/upload_item');

	}

	public function save_upload_item(){
		$arg = array(
			'data' => json_decode($this->input->post('data'),true),
		);

		echo $this->item_setup_model->save_upload($arg);
	}

	public function update_item_price(){
		$arg = array(
			'item_id' => $this->input->post('item_id'),
			'price' => str_replace(',','',$this->input->post('price'))
		);

		echo $this->item_setup_model->update_item_price($arg);
	}

	public function download_file(){
		// $data['header'] = $this->head;

		// $filename = "new_item_upload";
		
		// header('Content-type: application/vnd.ms-excel');
        // header("Content-Disposition: attachment; filename=$filename.xls");

        // $this->load->view('new_item_upload_view',$data);

		$this->load->helper('file'); // Load file helper
        $data = read_file(base_url().'uploads/item/new_item_upload.xls'); // Use file helper to read the file's
        $name = "new_item_upload.xls";

        force_download($name, $data);
	}

	public function cost_goods() {
		$user_id = $this->session->userdata('userid');
		if ( empty($user_id) ) redirect('login');

		$restrictions = $this->site_m->get_result('setup_restriction',array('user_id' => $this->session->userdata('user_type'),'module' => 'ITEMSETUP'));

		$data['category'] = $this->item_setup_model->get_category_data();
		//$data['brand'] = $this->item_setup_model->get_item_brands();
		
		$this->layout->pagename = 'Cost of Goods Update';
		$this->layout->site_js = array('cost_goods.js');


		if($this->session->userdata('user_type') == '1'){
			$this->layout->render('cost_goods_view',$data);
		}else{
			if(!empty($restrictions)){
				$this->layout->render('cost_goods_view',$data);
			}else{
				$this->layout->render('restriction_notice_view');
			}
		}
	}

	public function get_cost_goods(){
		$data['list'] = $this->item_setup_model->get_cost_goods();

		$this->load->view('cost_goods_table_view',$data);
	}

	public function do_upload_cost_goods(){
		ini_set('upload_max_filesize', '100M');

		$upload_path = './uploads/item/';
		$config = array(
            'upload_path'   => $upload_path,
            'allowed_types' => '*'                   
        );
		$this->load->library('upload', $config);

		$current_date = date('Y-m-d');

		$ctr_ufilename = $_FILES['item']['name'];
		$exp_ufilename = explode('.', $ctr_ufilename);
		$file_ext = end($exp_ufilename);
		$uploaded_filename = '';

		$ctr_upload = FALSE;
		
		$filename	 = $ctr_ufilename;
	
		$uploaded_file = $_SERVER['DOCUMENT_ROOT'] . '/auto_parts/uploads/item/' . $filename;
		
		if ( file_exists($uploaded_file) ) { unlink($uploaded_file);}

		$config['file_name'] 	= $filename; 
		
		$this->upload->initialize($config);
		if ( $this->upload->do_upload('item') ) {
			$upload_data = $this->upload->data();
			
			$uploaded_filename = $upload_data['file_name'];
			$ctr_upload = true;
		}else {
			$error_upload = $this->upload->display_errors();
			// print_r($error_upload);
			// exit();
			$this->session->set_flashdata('upload_cost_goods_err_msg', $error_upload);
		}
		
		$file_data = $upload_path . $uploaded_filename;

		if ( file_exists($file_data) && ( $uploaded_filename != '' && $ctr_upload ) ) { 
			$inputFileName 	= $file_data; 
			$objPHPExcel 	= PHPExcel_IOFactory::load($inputFileName);
			$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
			$arrayCount 	= !empty($allDataInSheet);  // Here get total count of row in that Excel sheet

			$sql = "TRUNCATE TABLE cost_goods_temp;";
			$this->db->query($sql);
			
			for ( $i = 2; $i <= $arrayCount; $i++ ) {
				$item_id = $allDataInSheet[$i]['A'];
				$item_code = $allDataInSheet[$i]['B'];
				$item_description = $allDataInSheet[$i]['C'];
				$cost_goods = str_replace(',','',$allDataInSheet[$i]['E']);
				$supplier = $allDataInSheet[$i]['F'];
				$price = str_replace(',','',$allDataInSheet[$i]['D']);

				$insert = array(
					 'item_id' => $item_id,
					 'item_code' => $item_code,
					 'item_description' => $item_description,
					 'price' => $price,
					 'cost_goods' => $cost_goods,
					 'supplier' => $supplier 
				);
				$this->db->insert('cost_goods_temp',$insert);
			}
		}

		if ( $ctr_upload )	 {
			$this->session->set_flashdata('upload_cost_goods_msg', 'Excel Item has been successfully uploaded.');
			unlink($file_data);
		}
		redirect(base_url() . 'index.php/item_setup/cost_goods');
	}

	public function save_cost_goods(){
		$arg = array(
			'data' => json_decode($this->input->post('data'),true),
		);

		echo $this->item_setup_model->save_cost_goods($arg);
	}

	public function run_export_cost_goods(){
		$data['title'] = "Print Item List";
		
		$data['list'] =  $this->item_setup_model->get_item_by_category($this->input->get('category_id'));
		$data['header'] = $this->head;

		$filename = "item_list_".date('Y-m-d');
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xml");

        $this->load->view('export_cost_goods_list_view',$data);
	}
}