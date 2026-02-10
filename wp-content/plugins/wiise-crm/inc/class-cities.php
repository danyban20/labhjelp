<?php 

class vvCities{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == 'delete-city' && GET_Request('id') > 0){
			$this->delete_city(GET_Request('id'));
		}
	}

	public function post_actions($action = ''){
		if($action == 'vv_save_city'){
			$this->save_city();
		}
	}

	public function save_city(){
		global $wpdb;
		$names = POST_Request('name');

		if(is_array($names)){
			foreach($names as $i => $v){
				if($i > 0){
					$wpdb->update('vv_cities',['name' => $v,'datemodified' => time()],['city_id' => $i]);
				}else{
					if(trim($v) != ''){
						$wpdb->insert('vv_cities',['name' => $v, 'dateadded' => time(), 'datemodified' => time()]);
					}
				}
			}
			setSuccessMsg('Facilities Saved');
		}else{
			setErrorMsg('Invalid Data');
		}
		wp_redirect(vv_admin_url('cities'));
		die();

	}

	public function get_cities($filter = array()){
		global $wpdb;

		$where = " 1 ";
		foreach($filter as $index => $value){
			$where .= " AND ".$index." = '".$value."' ";
		}
		
		$cities = $wpdb->get_results("SELECT * FROM vv_cities WHERE ".$where." ORDER BY name",ARRAY_A);
		for($i = 0; $i < count($cities); $i++){
			$cities[$i]['name'] = stripslashes($cities[$i]['name']);
		}



		return $cities;
	}

	public function get_city($id = 0){
		global $wpdb;

		$city = $wpdb->get_row("SELECT * FROM vv_cities WHERE city_id = ".intval($id), ARRAY_A);
		$city['name'] = stripslashes($city['name']);

		return $city;
	}



	public function delete_city($id = 0){
		global $wpdb;

		$wpdb->delete('vv_cities',['city_id' => $id]);

		setSuccessMsg('City Deleted Successfully');
		wp_redirect(vv_admin_url('cities'));
		die();
	}

}