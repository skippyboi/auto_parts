<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {

	public function __construct() 	{
		parent::__construct();
	}
	
	public function index() {
		
	}
	
	public function process_saveuser() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		// print_r($this->input->post());

		$firstname = trim($this->input->post('firstname'));
		$lastname = trim($this->input->post('lastname'));
		$middlename = trim($this->input->post('middlename'));
		$email = trim($this->input->post('email'));
		$contact_no = trim($this->input->post('contact_no'));
		$username = trim($this->input->post('username'));
		$password = trim($this->input->post('password'));
		$confirm_password = trim($this->input->post('confirm_password'));
		$user_type = trim($this->input->post('user_type'));
		$branch = trim($this->input->post('branch'));
		$mode = trim($this->input->post('mode'));
		$allow_login = trim($this->input->post('allow_login'));
		
		$ctr = false;
		$msg = '';
		$errors = array();
		
		// FORM VALIDATIONS:
		if ( $firstname == '' ) { array_push($errors, 'Please enter firstname.'); }
		if ( $lastname == '' ) { array_push($errors, 'Please enter lastname.'); }
		
		if ( $username == '' ) { array_push($errors, 'Please enter username.'); }
		if ( $username != '' && $this->users_m->is_username_exist($username) ) { 
			array_push($errors, 'Username is already taken.');
		}
		
		if ( $password == '' ) { array_push($errors, 'Please enter password.'); }
		if ( $confirm_password == '' ) { array_push($errors, 'Please enter confirm password.'); }
		if ( $password != $confirm_password ) { array_push($errors, 'Password does not matched.'); }
		
		if ( $user_type == '' ) { array_push($errors, 'Please select user type.'); }
		if ( $branch == '' ) { array_push($errors, 'Please select branch.'); }
		
		if ( count($errors) ) { 
			foreach ( $errors AS $error ) { 
				$msg .= "\n$error";
			}
		}
		else { 
			$insert_data = array( 
				'username' => $username, 
				'password' => $password, 
				'branch_id' => $branch, 
				'user_type' => $user_type, 
				'firstname' => $firstname, 
				'lastname' => $lastname, 
				'middlename' => $middlename, 
				'email' => $email, 
				'contact_no' => $contact_no, 
				'status' => 'ACTIVE', 
				'date_added' => date('Y-m-d H:i:s'),
				'mode' => $mode,
				'allow_login' => $allow_login
			);
			$user_id = $this->site_m->insert('setup_users', $insert_data);
			if ( $user_id ) { 
				$ctr = true;
				$msg = 'User has been successfully created.';
			}
		}
		
		$response = array( 
			'ctr' => $ctr, 
			'msg' => $msg
		);
		
		echo json_encode($response);
	}
	
	public function process_changepassword($userid) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$new_password = trim($this->input->post('new_password'));
		$confirm_password = trim($this->input->post('confirm_password'));
		
		$ctr = false;
		$msg = '';
		$errors = array();
		
		// VALIDATIONS
		if ( $new_password == '' ) { array_push($errors, 'Please enter password.'); }
		if ( $confirm_password == '' ) { array_push($errors, 'Please enter confirm password.'); }
		if ( $new_password != $confirm_password ) { array_push($errors, 'Password does not matched.'); }
		
		if ( count($errors) ) { 
			foreach ( $errors AS $error ) { 
				$msg .= "\n$error";
			}
		}
		else { 
			$update_data = array( 
				'password' => $new_password, 
				'date_updated' => date('Y-m-d H:i:s')
			);
			$where = array( 
				'id' => $userid
			);
			$this->site_m->update('setup_users', $update_data, $where);
			$ctr = true;
			$msg = 'Password successfully changed.';
		}
		
		$response = array( 
			'ctr' => $ctr, 
			'msg' => $msg
		);
		
		echo json_encode($response);
	}
	
	public function process_updateuser($userid) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$firstname = trim($this->input->post('firstname'));
		$lastname = trim($this->input->post('lastname'));
		$middlename = trim($this->input->post('middlename'));
		$email = trim($this->input->post('email'));
		$contact_no = trim($this->input->post('contact_no'));
		$user_type = trim($this->input->post('user_type'));
		$branch = trim($this->input->post('branch'));
		$status = trim($this->input->post('status'));
		$mode = trim($this->input->post('mode'));
		$allow_login = trim($this->input->post('allow_login'));
		
		$ctr = false;
		$msg = '';
		$errors = array();
		
		// FORM VALIDATIONS:
		if ( $firstname == '' ) { array_push($errors, 'Please enter firstname.'); }
		if ( $lastname == '' ) { array_push($errors, 'Please enter lastname.'); }
		if ( $user_type == '' ) { array_push($errors, 'Please select user type.'); }
		if ( $branch == '' ) { array_push($errors, 'Please select branch.'); }
		if ( $status == '' ) { array_push($errors, 'Please select status.'); }
		
		if ( count($errors) ) { 
			foreach ( $errors AS $error ) { 
				$msg .= "\n$error";
			}
		}
		else { 
			$update_data = array( 
				'branch_id' => $branch, 
				'user_type' => $user_type, 
				'firstname' => $firstname, 
				'lastname' => $lastname, 
				'middlename' => $middlename, 
				'email' => $email, 
				'contact_no' => $contact_no, 
				'status' => $status, 
				'date_updated' => date('Y-m-d H:i:s'),
				'mode' => $mode,
				'allow_login' => $allow_login
			);
			$this->site_m->update('setup_users', $update_data, array('id' => $userid));
			$ctr = true;
			$msg = 'User has been successfully updated.';
		}
		
		$response = array( 
			'ctr' => $ctr, 
			'msg' => $msg
		);
		
		echo json_encode($response);
	}

	public function popup_changepass($userid){
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$data['user'] = $this->site_m->get_row('setup_users', array('id' => $userid));

		$this->load->view('popup_changepass',$data);
	}
	
	public function popup_changepassword($userid) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$user = $this->site_m->get_row('setup_users', array('id' => $userid));
		?>
		<div style="width: 500px; height: 220px;">
			<form id="frm-changepass">
				<table class="table">
					<tbody>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="username">Username:</label></td>
							<td class="col-md-8"><strong><?php echo $user->username; ?></strong></td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="new_password"><span class="required">*</span> New Password:</label></td>
							<td class="col-md-8"><input type="password" name="new_password" id="new_password" value="" class="form-control" /></td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="confirm_password"><span class="required">*</span> Confirm Password:</label></td>
							<td class="col-md-8"><input type="password" name="confirm_password" id="confirm_password" value="" class="form-control" /></td>
						</tr>
					</tbody>
				</table>
				<div class="form-group" style="margin-top:20px;">
					<label class="col-md-12 col-sm-3 col-xs-12" style="text-align:right;">
						<button type="button" id="btn-updatepass" class="btn btn-round btn-success" data-id="<?php echo $user->id; ?>"> UPDATE PASSWORD </button>
						<button type="button" id="btn-cancel" class="btn btn-round btn-success" onclick="javascript:$.fancybox.close();"> CANCEL </button>
					</label>
				</div>
			</form>
		</div>
<?php 
	}
	
	public function popup_edituser($userid) { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$user = $this->site_m->get_row('setup_users', array('id' => $userid));
		$setup_branches = $this->site_m->get_result('setup_branches', array('type' => 'ST'));
		$setup_level = $this->site_m->get_result('setup_level', array('status' => 'ACTIVE'));
		$mode = $this->site_m->get_result('setup_branches',array('status' => 'ACTIVE'));
		?>
		<div style="width: 500px; height: 510px;">
			<form id="frm-editusers">
				<h2>Edit User</h2>
				<table class="table">
					<tbody>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="firstname"><span class="required">*</span> Firstname:</label></td>
							<td class="col-md-8"><input type="text" name="firstname" id="firstname" value="<?php echo $user->firstname; ?>" class="form-control" /></td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="lastname"><span class="required">*</span> Lastname:</label></td>
							<td class="col-md-8"><input type="text" name="lastname" id="lastname" value="<?php echo $user->lastname; ?>" class="form-control" /></td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="middlename">Middlename:</label></td>
							<td class="col-md-8"><input type="text" name="middlename" id="middlename" value="<?php echo $user->middlename; ?>" class="form-control" /></td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="firstname">Contact Email:</label></td>
							<td class="col-md-8"><input type="text" name="email" id="email" value="<?php echo $user->email; ?>" class="form-control" /></td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="contact_no">Contact No:</label></td>
							<td class="col-md-8"><input type="text" name="contact_no" id="contact_no" value="<?php echo $user->contact_no; ?>" class="form-control" /></td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="user_type"><span class="required">*</span> User Type:</label></td>
							<td class="col-md-8">
								<select name="user_type" id="user_type" class="form-control">
									<option value=""> - Select Type - </option>
									<?php 
										foreach ( $setup_level AS $level ) { 
									?>
											<option value="<?php echo $level->id; ?>" <?php echo ( $user->user_type == $level->id ) ? 'selected="selected"' : ''; ?>><?php echo $level->level_name; ?></option>
									<?php 
										} 
									?>
								</select>
							</td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="branch"><span class="required">*</span> Branch:</label></td>
							<td class="col-md-8">
								<select name="branch" id="branch" class="form-control">
									<option value=""> - Select Branch - </option>
									<?php 
										foreach ( $setup_branches AS $branch ) { ?>
											<option value="<?php echo $branch->id; ?>" <?php echo ( $user->branch_id == $branch->id ) ? 'selected="selected"' : ''; ?>><?php echo $branch->branch_name; ?></option>
									<?php 
										} ?>
								</select>
							</td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="mode"><span class="required">*</span> Mode:</label></td>
							<td class="col-md-8">
								<select name="mode" id="mode" class="form-control">
									<option value="0"> - OPEN - </option>
									<?php 
										foreach ( $mode AS $row ) { ?>
											<option value="<?php echo $row->branch_code; ?>" <?php echo ( $user->mode == $row->branch_code ) ? 'selected="selected"' : ''; ?>><?php echo $row->branch_code; ?></option>
									<?php 
										} ?>
								</select>
							</td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="allow_login"><span class="required">*</span> Allow Login:</label></td>
							<td class="col-md-8">
								<select name="allow_login" id="allow_login" class="form-control">
									<option value="LIMITED" <?php echo ( $user->allow_login == 'LIMITED' ) ? 'selected="selected"' : ''; ?>>LIMITED</option>
									<option value="UNLIMITED" <?php echo ( $user->allow_login == 'UNLIMITED' ) ? 'selected="selected"' : ''; ?>>UNLIMITED</option>
								</select>
							</td>
						</tr>
						<tr>
							<td class="col-md-4 text-right"><label class="control-label" for="status"><span class="required">*</span> Status:</label></td>
							<td class="col-md-8">
								<select name="status" id="status" class="form-control">
									<option value=""> - Select Status - </option>
									<option value="ACTIVE" <?php echo ( $user->status == 'ACTIVE' ) ? 'selected="selected"' : ''; ?>>ACTIVE</option>
									<option value="INACTIVE" <?php echo ( $user->status == 'INACTIVE' ) ? 'selected="selected"' : ''; ?>>INACTIVE</option>
								</select>
							</td>
						</tr>
					</tbody>
				</table>
				<div class="form-group" style="margin-top:20px;">
					<label class="col-md-12 col-sm-3 col-xs-12" style="text-align:right;">
						<button type="button" id="btn-updateuser" class="btn btn-round btn-success" data-id="<?php echo $user->id; ?>"> UPDATE </button>
						<button type="button" id="btn-cancel" class="btn btn-round btn-success" onclick="javascript:$.fancybox.close();"> CANCEL </button>
					</label>
				</div>
			</form>
		</div>
<?php 
	}
	
	public function ajax_users_table() { 
		if ( !$this->input->is_ajax_request() ) { exit('Invalid Access!...'); }
		
		$users_setup = $this->users_m->get_users();
		?>
		<table id="tbl-users" class="table table-striped table-bordered datatable">
			<thead>
				<tr>
					<th>Username</th>
					<th>Full Name</th>
					<th>User Type</th>
					<th>Branch</th>
					<!-- <th>Status</th> -->
					<th class="text-center">Action</th>
				</tr>
			</thead>
			<tbody>
			   <?php foreach ( $users_setup AS $user ) { ?>
					<tr>
						<td><?php echo $user->username; ?></td>
						<td><?php echo $user->lastname . ', ' . $user->firstname; ?></td>
						<td><?php echo $user->level; ?></td>
						<td><?php echo $user->branch_name; ?></td>
						<!-- <td><?php echo $user->status; ?></td> -->
						<td class="text-center">
							<?php if($user->status == 'ACTIVE'){ ?>
							<a class="btn-edituser pointer" title="Edit" data-id="<?php echo $user->id; ?>"><i class="fa fa-pencil"></i></a>
							<a class="btn-changepass pointer" title="Change Password" data-id="<?php echo $user->id; ?>"><i class="fa fa-lock"></i></a>
							<?php } ?>
						</td>
					</tr>
			   <?php } ?>
			</tbody>
		</table>
<?php 
	}

	public function set_access_time(){
		$data['time'] = $this->site_m->get_by('access_time',"WHERE id = '1'"); 

		$this->load->view('set_access_time_view',$data);
	}

	public function update_access_time(){
		$update_data = array(
			'time_from' => $this->input->post('time_from'),
			'time_end' => $this->input->post('time_end')
		);
		echo $this->site_m->update('access_time', $update_data, array('id' => $this->input->post('id')));
	}
	
}
