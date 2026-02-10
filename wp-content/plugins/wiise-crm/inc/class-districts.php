<?php 

class vvDistricts{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == 'delete-district' && GET_Request('id') > 0){
			$this->delete_district(GET_Request('id'));
		}
	}

	public function post_actions($action = ''){
		if($action == 'vv_save_district'){
			$this->save_district();
		}
	}

	public function save_district(){
		global $wpdb;
		$names = POST_Request('name');
		$cities = POST_Request('city_id');

		if(is_array($names)){
			foreach($names as $i => $v){
				$city_id = intval(gArrayItem($cities,$i));
				if($i > 0){
					$wpdb->update('vv_districts',['name' => $v,'city_id' => $city_id, 'datemodified' => time()],['district_id' => $i]);
				}else{
					if(trim($v) != ''){
						$wpdb->insert('vv_districts',['name' => $v,'city_id' => $city_id, 'dateadded' => time(), 'datemodified' => time()]);
					}
				}
			}
			setSuccessMsg('Districts Saved');
		}else{
			setErrorMsg('Invalid Data');
		}
		wp_redirect(vv_admin_url('districts'));
		die();

	}

	public function get_districts($filter = array()){
		global $wpdb;

		$where = " 1 ";
		foreach($filter as $index => $value){
			$where .= " AND a.".$index." = '".$value."' ";
		}
		
		$districts = $wpdb->get_results("SELECT a.* FROM vv_districts a LEFT JOIN vv_cities b ON a.city_id = b.city_id WHERE  ".$where." ORDER BY b.name, a.name",ARRAY_A);
		for($i = 0; $i < count($districts); $i++){
			$districts[$i]['name'] = stripslashes($districts[$i]['name']);
		}



		return $districts;
	}

	public function get_district($id = 0){
		global $wpdb;

		$district = $wpdb->get_row("SELECT * FROM vv_districts WHERE district_id = ".intval($id), ARRAY_A);
		$district['name'] = stripslashes($district['name']);

		return $district;
	}



	public function delete_district($id = 0){
		global $wpdb;

		$wpdb->delete('vv_districts',['district_id' => $id]);

		setSuccessMsg('District Deleted Successfully');
		wp_redirect(vv_admin_url('districts'));
		die();
	}

}