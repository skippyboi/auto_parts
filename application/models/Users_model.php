<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_model extends CI_Model {
	
	public function get_userinfo( $user_id ) { 
		$this->db->where('id', $user_id);
		$this->db->from('setup_users');
		return $this->db->get()->row(0);
	}
	
	public function get_users() { 
		$this->db->select("users.*, branches.branch_name,(SELECT level_name FROM setup_level WHERE id = user_type) 'level'");
		$this->db->from('setup_users AS users');
		$this->db->join('setup_branches AS branches', 'branches.id = users.branch_id', 'LEFT');
		return $this->db->get()->result();
	}
	
	public function is_username_exist($username) { 
		$this->db->where('username', $username);
		$result = $this->db->get('setup_users')->result();
		
		$ctr = false;
		if ( !empty($result) ) { 
			$ctr = true;
		}
		
		return $ctr;
	}
	
}