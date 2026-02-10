<?php 

class wcrmForms{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == 'delete-form' && GET_Request('id') > 0){
			$this->delete_form(GET_Request('id'));
		}elseif($action == 'get_form_foods_json'){
			$this->get_form_foods_json();
		}
	}

	public function post_actions($action = ''){
		if($action == 'vv_save_form'){
			$this->save_form();
		}
	}

	public function save_form(){
		global $wpdb;

		$form_id 			= POST_Request('form_id');
		$name 					= POST_Request('name');
		$district 				= POST_Request('district');
		$address 				= POST_Request('address');
		$address_latitude 		= POST_Request('address_latitude');
		$address_longitude 		= POST_Request('address_longitude');
		$description 			= POST_Request('description');
		$about_this 			= POST_Request('about_this');
		$about_this_short 		= POST_Request('about_this_short');
		$rooms 					= POST_Request('rooms');
		$max_guests				= POST_Request('max_guests');
		$num_beds 				= POST_Request('num_beds');
		$user_id 				= POST_Request('user_id');
		$facilities 			= json_encode(POST_Request('facilities'));
		$url_slug 				= strtolower(POST_Request('url_slug'));
		$num_bathrooms 			= POST_Request('num_bathrooms');
		$area_sqm 				= POST_Request('area_sqm');
		$checkin_without_host 	= intval(POST_Request('checkin_without_host'));
		$airport_pickup 		= intval(POST_Request('airport_pickup'));
		$flexible_reservation 	= intval(POST_Request('flexible_reservation'));
		$scooter_rental 		= intval(POST_Request('scooter_rental'));
		$cleaning_fee 			= POST_Request('cleaning_fee');

		$url_slug1 	= $url_slug;
		$ctr 		= 0;
		do{
			$sql = "SELECT COUNT(*) as num_rows FROM vv_forms WHERE url_slug = '".$url_slug."'  AND ID != ".intval($form_id);
			$found = intval(gArrayItem($wpdb->get_row($sql,ARRAY_A),'num_rows'));
			if($found == 1){
				$ctr++;
				$url_slug = $url_slug1.'-'.$ctr;
			}
		}while($found == 1);



		$checklist_id = POST_Request('checklist_id');
		$checklist_name = POST_Request('checklist_name');
		$checklist_qty = POST_Request('checklist_qty');
		$checklist_type = POST_Request('checklist_type');

		if(!is_array($checklist_id)) $checklist_id = array();

		$cleaners_checklists = [];
		for($i = 0; $i < count($checklist_id); $i++){
			array_push($cleaners_checklists, ['checklist_id' => $checklist_id[$i], 'name' => $checklist_name[$i], 'qty' => $checklist_qty[$i], 'type' => $checklist_type[$i]]);
		}



		$pricing 		= POST_Request('pricing');

		if(!is_array($pricing)) $pricing = array();


		$data = ['name' => $name, 
				'district' => $district, 
				'address' => $address,
				'address_latitude' => $address_latitude,
				'address_longitude' => $address_longitude,
				'description' => $description,
				'about_this' => $about_this,
				'about_this_short' => $about_this_short,
				'url_slug' => $url_slug, 
				'rooms' => $rooms, 
				'max_guests' => $max_guests, 
				'num_bathrooms' => $num_bathrooms, 
				'num_beds' => $num_beds,
				'area_sqm' => $area_sqm, 
				'user_id' => $user_id, 
				'pricing' => json_encode($pricing), 
				'cleaners_checklists' => json_encode($cleaners_checklists), 
				'facilities' => $facilities,  
				'checkin_without_host' => $checkin_without_host,  
				'airport_pickup' => $airport_pickup,  
				'scooter_rental' => $scooter_rental,  
				'flexible_reservation' => $flexible_reservation,  
				'cleaning_fee' => $cleaning_fee,
				'datemodified' => time()
				];

		//die(print_r_pre($data));

		if($form_id > 0){

			$wpdb->update('vv_forms',$data,['ID' => $form_id]);

			$is_new = false;
			setSuccessMsg('Apartment Updated');
		}else{
			$data['dateadded'] = time();

			$wpdb->insert('vv_forms',$data);

			$form_id = $wpdb->insert_id;

			$is_new = true;
			if($form_id > 0){
				setSuccessMsg('Apartment Added');
			}else{
				setErrorMsg('An error occurred');
			}
		}


		$discount_id 	= POST_Request('discount_id');
		$discount_start = POST_Request('discount_start');
		$discount_end 	= POST_Request('discount_end');
		$discount 		= POST_Request('discount');

		for($i = 0; $i < count($discount); $i++){
			if($discount[$i] == 'delete' && gArrayItem($discount_id,$i) > 0){
				$wpdb->delete('vv_form_discounts',['apt_discount_id' => gArrayItem($discount_id,$i)]);
			}elseif($discount[$i] != ''){
				$data = ['form_id' => $form_id, 'datestart' => strtotime(gArrayItem($discount_start,$i)), 'dateend' => strtotime(gArrayItem($discount_end,$i)), 'discount' => $discount[$i]];

				//die(print_r_pre($data));

				if(gArrayItem($discount_id,$i) > 0){
					$wpdb->update('vv_form_discounts',$data,['apt_discount_id' => gArrayItem($discount_id,$i)]);
				}else{
					$wpdb->insert('vv_form_discounts', $data);
				}
			}
		}

		$apt_food_id 	= POST_Request('apt_food_id');
		$food_id 		= POST_Request('food_id');
		$food_name 		= POST_Request('food_name');
		$food_price 	= POST_Request('food_price');

		if(!is_array($food_name)) $food_name = array();

		for($i = 0; $i < count($food_name); $i++){
			if($food_name[$i] == 'delete' && gArrayItem($apt_food_id,$i) > 0){
				$wpdb->delete('vv_form_foods',['apt_food_id' => gArrayItem($apt_food_id,$i)]);
			}elseif($food_name[$i] != ''){
				$data = ['form_id' => $form_id, 'food_id' => gArrayItem($food_id,$i), 'price' => gArrayItem($food_price,$i), 'datemodified' => time()];


				if(gArrayItem($apt_food_id,$i) > 0){
					$wpdb->update('vv_form_foods',$data,['apt_food_id' => gArrayItem($apt_food_id,$i)]);
				}else{
					$data['dateadded'] = time();
					$wpdb->insert('vv_form_foods', $data);
				}
			}
		}


		$images_url 	= POST_Request('images_url');
		$images_id 		= POST_Request('images_id');
		$images_caption = POST_Request('images_caption');

		$images = [];

		for($i = 0; $i < count($images_url); $i++){
			$images[$i]['order'] 	= $i + 1;
			$images[$i]['thumb'] 	= $images_url[$i];
			$images[$i]['image_id'] = $images_id[$i];
			$images[$i]['caption'] 	= $images_caption[$i];
		}

		$d = [];
		$d['images'] = json_encode($images);

		$form = $this->get_form($form_id);
		if(gArrayItem($form,'post_id') == 0){

			$post_id = wp_insert_post(['post_type' => 'form','post_title' => $form['name'],'post_status' => 'publish']);
			if($post_id > 0){
				$d['post_id'] = $post_id;
			}
		}

		$wpdb->update('vv_forms',$d,['ID' => $form_id]);


		wp_redirect(vv_admin_url('forms-edit/?id='.$form_id));
		die();

	}

	public function get_forms($filter = array()){
		global $wpdb;

		$where = " 1 ";
		foreach($filter as $index => $value){
			$where .= " AND ".$index." = '".$value."' ";
		}
		
		$forms = $wpdb->get_results("SELECT * FROM vv_forms WHERE ".$where." ORDER BY district",ARRAY_A);
		for($i = 0; $i < count($forms); $i++){
			$forms[$i]['name'] = stripslashes($forms[$i]['name']);
		}

		return $forms;
	}

	public function get_form($id = 0){
		global $wpdb;

		$form = $wpdb->get_row("SELECT * FROM vv_forms WHERE ID = ".intval($id), ARRAY_A);
		if(gArrayItem($form,'ID') > 0){
			$form['name'] = stripslashes($form['name']);
		}

		return $form;
	}
	public function get_form_by_post($id = 0){
		global $wpdb;

		$form = $wpdb->get_row("SELECT * FROM vv_forms WHERE post_id = ".intval($id), ARRAY_A);
		if(gArrayItem($form,'ID') > 0){
			$form['name'] = stripslashes($form['name']);
		}

		return $form;
	}
	public function get_form_by_slug($slug){
		global $wpdb;

		$form = $wpdb->get_row("SELECT * FROM vv_forms WHERE url_slug = '".$slug."' ", ARRAY_A);
		if(gArrayItem($form,'ID') > 0){
			$form['name'] = stripslashes($form['name']);
		}

		return $form;
	}

	public function get_discounts($form_id){
		global $wpdb;

		$discounts = $wpdb->get_results("SELECT * FROM vv_form_discounts WHERE form_id = ".$form_id." ORDER BY datestart DESC ",ARRAY_A);
		if($discounts) return $discounts;
		else return array();
	}

	public function get_discount_val($form_id, $date = ''){

		if($date == '') $date = mktime(0,0,0);

		$discount_val = 0;
		$discounts = $this->get_discounts($form_id);

		//echo print_r_pre($discounts);
		foreach($discounts as $discount){
			$datestart = $discount['datestart'];
			$dateend   = $discount['dateend'];

			if($datestart > 0){
				if($dateend == 0) 		$dateend = strtotime("+100 Years");

				//echo $date.' > '.$datestart.' && '.$date.' < '.$dateend.' && '.$discount['discount'].' > '.$discount_val.'<br>';
				if($date > $datestart && $date < $dateend && $discount['discount'] > $discount_val){
					//echo 'discounted';
					$discount_val = $discount['discount'];
				}

			}

		}

		return $discount_val;

	}

	public function get_form_foods($form_id){
		global $wpdb;

		$foods = $wpdb->get_results("SELECT a.apt_food_id, a.price, b.food_id, b.name, b.image, b.image_id  FROM vv_form_foods a LEFT JOIN vv_foods b ON a.food_id = b.food_iD WHERE b.food_id IS NOT NULL AND a.form_id = ".$form_id." ORDER BY b.name ASC ",ARRAY_A);
		if($foods) return $foods;
		else return array();
	}

	public function get_form_foods_json(){
		$form_id = GET_Request('form_id');

		$foods = $this->get_form_foods($form_id);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode(['status' => 1, 'data' => $foods]);

	}



	public function delete_form($id = 0){
		global $wpdb;

		$wpdb->delete('vv_forms',['ID' => $id]);

		setSuccessMsg('Apartment Deleted Successfully');
		wp_redirect(vv_admin_url('forms'));
		die();
	}

}