<?php 

class vvFacilities{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == 'delete-facility' && GET_Request('id') > 0){
			$this->delete_facility(GET_Request('id'));
		}
	}

	public function post_actions($action = ''){
		if($action == 'vv_save_facility'){
			$this->save_facility();
		}
	}

	public function save_facility(){

		global $wpdb;
		$names = POST_Request('name');

		if(is_array($names)){
			foreach($names as $i => $v){
				if($i > 0){
					$wpdb->update('vv_facilities',['name' => $v,'datemodified' => time()],['facility_id' => $i]);
				}else{
					if(trim($v) != ''){
						$wpdb->insert('vv_facilities',['name' => $v, 'dateadded' => time(), 'datemodified' => time()]);
					}
				}
			}
			setSuccessMsg('Facilities Saved');
		}else{
			setErrorMsg('Invalid Data');
		}
		wp_redirect(vv_admin_url('facilities'));
		die();


	}

	public function get_facilities($filter = array()){
		global $wpdb;

		$where = " 1 ";
		foreach($filter as $index => $value){
			$where .= " AND ".$index." = '".$value."' ";
		}
		
		$facilities = $wpdb->get_results("SELECT * FROM vv_facilities WHERE ".$where." ORDER BY name",ARRAY_A);
		for($i = 0; $i < count($facilities); $i++){
			$facilities[$i]['name'] = stripslashes($facilities[$i]['name']);
		}



		return $facilities;
	}

	public function get_facility($id = 0){
		global $wpdb;

		$facility = $wpdb->get_row("SELECT * FROM vv_facilities WHERE facility_id = ".intval($id), ARRAY_A);
		$facility['name'] = stripslashes($facility['name']);

		return $facility;
	}



	public function delete_facility($id = 0){
		global $wpdb;

		$wpdb->delete('vv_facilities',['facility_id' => $id]);

		setSuccessMsg('Facility Deleted Successfully');
		wp_redirect(vv_admin_url('facilities'));
		die();
	}

}