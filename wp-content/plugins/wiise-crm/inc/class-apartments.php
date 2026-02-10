<?php 

class vvApartments{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == 'delete-apartment' && GET_Request('id') > 0){
			$this->delete_apartment(GET_Request('id'));
		}elseif($action == 'get_apartment_foods_json'){
			$this->get_apartment_foods_json();
		}elseif($action == 'upload_apartment_image'){
			$this->upload_image();
		}elseif($action == 'get_apartment_images_html' && GET_Request('id') > 0){
			$apartment = $this->get_apartment(GET_Request('id'))	;
			$this->get_apartment_images_html($apartment);
			die();
		}elseif($action == 'delete_apartment_image' && GET_Request('id') > 0 && GET_Request('img') > 0){
			$this->delete_apartment_image(GET_Request('id'),GET_Request('img'));
		}
	}

	public function post_actions($action = ''){
		if($action == 'vv_save_apartment'){
			$this->save_apartment();
		}
	}

	public function save_apartment(){
		global $wpdb;

		$apartment_id 			= POST_Request('apartment_id');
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
			$sql = "SELECT COUNT(*) as num_rows FROM vv_apartments WHERE url_slug = '".$url_slug."'  AND ID != ".intval($apartment_id);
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

		if($apartment_id > 0){

			$wpdb->update('vv_apartments',$data,['ID' => $apartment_id]);

			$is_new = false;
			setSuccessMsg('Apartment Updated');
		}else{
			$data['dateadded'] = time();

			$wpdb->insert('vv_apartments',$data);

			$apartment_id = $wpdb->insert_id;

			$is_new = true;
			if($apartment_id > 0){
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
				$wpdb->delete('vv_apartment_discounts',['apt_discount_id' => gArrayItem($discount_id,$i)]);
			}elseif($discount[$i] != ''){
				$data = ['apartment_id' => $apartment_id, 'datestart' => strtotime(gArrayItem($discount_start,$i)), 'dateend' => strtotime(gArrayItem($discount_end,$i)), 'discount' => $discount[$i]];

				//die(print_r_pre($data));

				if(gArrayItem($discount_id,$i) > 0){
					$wpdb->update('vv_apartment_discounts',$data,['apt_discount_id' => gArrayItem($discount_id,$i)]);
				}else{
					$wpdb->insert('vv_apartment_discounts', $data);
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
				$wpdb->delete('vv_apartment_foods',['apt_food_id' => gArrayItem($apt_food_id,$i)]);
			}elseif($food_name[$i] != ''){
				$data = ['apartment_id' => $apartment_id, 'food_id' => gArrayItem($food_id,$i), 'price' => gArrayItem($food_price,$i), 'datemodified' => time()];


				if(gArrayItem($apt_food_id,$i) > 0){
					$wpdb->update('vv_apartment_foods',$data,['apt_food_id' => gArrayItem($apt_food_id,$i)]);
				}else{
					$data['dateadded'] = time();
					$wpdb->insert('vv_apartment_foods', $data);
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

		$apartment = $this->get_apartment($apartment_id);
		if(gArrayItem($apartment,'post_id') == 0){

			$post_id = wp_insert_post(['post_type' => 'apartment','post_title' => $apartment['name'],'post_status' => 'publish']);
			if($post_id > 0){
				$d['post_id'] = $post_id;
			}
		}

		$wpdb->update('vv_apartments',$d,['ID' => $apartment_id]);


		wp_redirect(vv_admin_url('apartments-edit/?id='.$apartment_id));
		die();

	}

	public function get_apartments($filter = array()){
		global $wpdb;

		$where = " 1 ";
		foreach($filter as $index => $value){
			$where .= " AND ".$index." = '".$value."' ";
		}
		
		$apartments = $wpdb->get_results("SELECT * FROM vv_apartments WHERE ".$where." ORDER BY district",ARRAY_A);
		for($i = 0; $i < count($apartments); $i++){
			$apartments[$i]['name'] = stripslashes($apartments[$i]['name']);
		}

		return $apartments;
	}

	public function get_apartment($id = 0){
		global $wpdb;

		$apartment = $wpdb->get_row("SELECT * FROM vv_apartments WHERE ID = ".intval($id), ARRAY_A);
		if(gArrayItem($apartment,'ID') > 0){
			$apartment['name'] = stripslashes($apartment['name']);
		}

		return $apartment;
	}
	public function get_apartment_by_post($id = 0){
		global $wpdb;

		$apartment = $wpdb->get_row("SELECT * FROM vv_apartments WHERE post_id = ".intval($id), ARRAY_A);
		if(gArrayItem($apartment,'ID') > 0){
			$apartment['name'] = stripslashes($apartment['name']);
		}

		return $apartment;
	}
	public function get_apartment_by_slug($slug){
		global $wpdb;

		$apartment = $wpdb->get_row("SELECT * FROM vv_apartments WHERE url_slug = '".$slug."' ", ARRAY_A);
		if(gArrayItem($apartment,'ID') > 0){
			$apartment['name'] = stripslashes($apartment['name']);
		}

		return $apartment;
	}

	public function get_discounts($apartment_id){
		global $wpdb;

		$discounts = $wpdb->get_results("SELECT * FROM vv_apartment_discounts WHERE apartment_id = ".$apartment_id." ORDER BY datestart DESC ",ARRAY_A);
		if($discounts) return $discounts;
		else return array();
	}

	public function get_discount_val($apartment_id, $date = ''){

		if($date == '') $date = mktime(0,0,0);

		$discount_val = 0;
		$discounts = $this->get_discounts($apartment_id);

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

	public function get_apartment_foods($apartment_id){
		global $wpdb;

		$foods = $wpdb->get_results("SELECT a.apt_food_id, a.price, b.food_id, b.name, b.image, b.image_id  FROM vv_apartment_foods a LEFT JOIN vv_foods b ON a.food_id = b.food_iD WHERE b.food_id IS NOT NULL AND a.apartment_id = ".$apartment_id." ORDER BY b.name ASC ",ARRAY_A);
		if($foods) return $foods;
		else return array();
	}

	public function get_apartment_foods_json(){
		$apartment_id = GET_Request('apartment_id');

		$foods = $this->get_apartment_foods($apartment_id);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode(['status' => 1, 'data' => $foods]);

	}



	public function delete_apartment($id = 0){
		global $wpdb;

		$wpdb->delete('vv_apartments',['ID' => $id]);

		setSuccessMsg('Apartment Deleted Successfully');
		wp_redirect(vv_admin_url('apartments'));
		die();
	}

	public function upload_image(){
		global $wpdb;

		$apartment_id = GET_Request('id');
		$apartment = $this->get_apartment($apartment_id);

		if(gArrayItem($apartment,'ID') > 0){


			$images = vv_get_apartment_images($apartment);

			$image = gArrayItem($_FILES,'file');
			if(gArrayItem($image,'tmp_name') !== ''){

				$upload = wp_handle_upload( 
					$_FILES[ 'file' ], 
					array( 'test_form' => false ) 
				);

				if(empty( $upload[ 'error' ] ) ) {

					// it is time to add our uploaded image into WordPress media library
					$attachment_id = wp_insert_attachment(
						array(
							'guid'           => $upload[ 'url' ],
							'post_mime_type' => $upload[ 'type' ],
							'post_title'     => basename( $upload[ 'file' ] ),
							'post_content'   => '',
							'post_status'    => 'inherit',
						),
						$upload[ 'file' ]
					);

					if( is_wp_error( $attachment_id ) || ! $attachment_id ) {
						wp_die( 'Upload error.' );
					}

					// update medatata, regenerate image sizes
					require_once( ABSPATH . 'wp-admin/includes/image.php' );

					wp_update_attachment_metadata(
						$attachment_id,
						wp_generate_attachment_metadata( $attachment_id, $upload[ 'file' ] )
					);


					$thumb = wp_get_attachment_image_url( $attachment_id, 'thumbnail' );


					if($thumb != ''){
						array_push($images,['thumb' => $thumb, 'image_id' => $attachment_id,'order' => (count($images) + 1)]);
						$wpdb->update('vv_apartments',['images' => json_encode($images)],['ID' => $apartment_id]);

						echo print_r_pre($images);
					}

				}		
			}
		}
		die();
	}

	function get_apartment_images_html($apartment = []){
		$images = vv_get_apartment_images($apartment);
	    //echo '<pre>'.print_r($images,true).'</pre>';
	    if(count($images) > 0){ 
	        ?>
	        <ul id="imagesTable">
	            <?php 
	            foreach($images as $img){
	                if(gArrayItem($img,'thumb') != ''){
	                    $primary_class  = '';
	                    $primary_url    = vv_admin_url().'?action=set_apartment_primary_img&id='.$apartment['ID'].'&img='.$img['image_id'];
	                    $primary_click  = "return confirm('Set as Primary Image?')";
	                    if(gArrayItem($img,'order') == -100){
	                        $primary_class  = 'text-success';
	                        $primary_url    = '#';
	                        $primary_click  = '';
	                    }

	                    $caption = gArrayItem($img,'caption');
	                    ?>
	                    <li class="filtr-item apartment_img mb-1 bg-white" data-category="" data-sort="">
	                    	<input type="hidden" name="images_url[]" value="<?php echo $img['thumb'] ?>" >
	                    	<input type="hidden" name="images_id[]" value="<?php echo $img['image_id'] ?>" >
	                        <div class="border p-2">
	                            <div class="row">
	                                <div class="col-6 pr-1">
		                                <a href="<?php echo $img['thumb'] ?>" class="apartment_img-thumb" data-toggle="lightbox"  >
		                                    <div style="background-image:url('<?php echo $img['thumb'] ?>')"></div>
		                                </a>
	                                </div>
	                                <div class="col-6 pl-1">
			                        	<div class="text-right"><a href="#" class="handle-sort" style="font-size:20px"><i class="fa fa-sort"></i></a></div>
	                                	<div class="">
		                                	<div class="form-group">
		                                		<label>Caption</label>
		                                    	<input type="text" name="images_caption[]" value="<?php echo $caption ?>" class="form-control form-control-sm" >
		                                    </div>
		                                    <div class="form-group">
		                                    	<a href="<?php echo vv_admin_url().'?action=delete_apartment_image&id='.$apartment['ID'].'&img='.$img['image_id'] ?>" title="Delete" class="delete_img"  onclick="return deleteImage(this)"  ><i class="fa fa-trash" style="font-size:18px"></i></a>
		                                    </div>
		                                </div>
	                                </div>
	                            </div>
	                            <div class="mt-2">
	                            </div>
	                        </div>
	                    </li>
	                    <?php 
	                }
	            }
	            ?>
	        </ul>
	        <?php 
	    } 
	}

	function delete_apartment_image($apartment_id = 0, $image_id = 0){
		$apartment = $this->get_apartment($apartment_id);
		$images = vv_get_apartment_images($apartment);

		$found = false;
		$images2 = [];
		foreach($images as $img){
			if(gArrayItem($img,'image_id') == $image_id){
				$found = true;
			}else{
				array_push($images2,$img);
			}
		}

		if($found){
			global $wpdb;
			$wpdb->update('vv_apartments',['images' => json_encode($images2)],['ID' => $apartment_id]);
		}
		die();
	}

}