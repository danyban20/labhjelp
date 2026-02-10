<?php 

class wcrmOrders{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == '') $action = GET_Request('action');

		if($action == 'delete_order' && GET_Request('id') > 0){
			$this->delete_order(GET_Request('id'));
		}elseif($action == 'get_order_foods_json'){
			$this->get_order_foods_json();
		}elseif($action == 'upload_order_image'){
			$this->upload_image();
		}elseif($action == 'get_order_images_html' && GET_Request('id') > 0){
			$order = $this->get_order(GET_Request('id'))	;
			$this->get_order_images_html($order);
			die();
		}elseif($action == 'delete_order_type' && GET_Request('id') > 0){
			$this->delete_order_type(GET_Request('id'));
		}elseif($action == 'delete_order_activity' && GET_Request('id') > 0){
			$this->delete_order_activity(GET_Request('id'));
		}elseif($action == 'agree_inspection_date' && GET_Request('order') > 0){
			$this->agree_inspection_date(GET_Request('order'));
		}elseif($action == 'autocomplete_addsparepart'){
			$this->autocomplete_addsparepart();
		}
	}

	public function post_actions($action = ''){
		if($action == '') $action = POST_Request('action');

		if($action == 'save_order'){
			$this->wcrm_save_order();
		}elseif($action == 'save_order_step'){
			$this->save_order_step();
		}elseif($action == 'save_order_question'){
			$this->save_order_question();
		}elseif($action == 'save_orders_types'){
			$this->save_orders_types();
		}elseif($action == 'save_order_comment'){
			$this->save_order_comment();
		}elseif($action == 'suggest_order_inspection'){
			$this->suggest_order_inspection();
		}elseif($action == 'add_order_inspection'){
			$this->add_order_inspection();
		}elseif($action == 'order_inspection_date_approval'){
			$this->order_inspection_date_approval();
		}elseif($action == 'complete_order_inspection'){
			$this->complete_order_inspection();
		}
	}

	public function get_or_create_user($email = ''){
		global $wpdb;

		$firstname 		= trim(POST_Request('firstname'));
		$lastname 		= trim(POST_Request('lastname'));

		$user_id = 0;
		$contact = $wpdb->get_row("SELECT * FROM ".$wpdb->users." WHERE LCASE(user_email) LIKE '".strtolower($email)."' ",ARRAY_A);
		if(gArrayItem($contact,'ID') > 0){
			$user_id = $contact['ID'];
		}else{
			$random_password = wp_generate_password(12, false );

			$userdata 					= [];
			$userdata['user_email'] 	= $email;
			$userdata['display_name'] 	= $firstname.' '.$lastname;
			$userdata['user_nicename'] 	= strtolower(str_replace(" ","-",$firstname.'-'.$lastname));
			$userdata['first_name'] 	= $firstname;
			$userdata['last_name'] 		= $lastname;
			$userdata['user_login'] 	= $email;
			$userdata['user_pass']		= $random_password;
			$userdata['role'] 			= 'subscriber';

			$return = wp_insert_user($userdata);			
			if(!is_wp_error($return)){
				$user_id = $return;
			}

		}
		return $user_id;
	}

	public function wcrm_save_order(){
		global $wpdb;

		$order_id 	= POST_Request('order_id');

		$errors = [];

	 	$data = array(
	        'post_title'    => POST_Request('prod_name'),
	        'post_content'  => POST_Request('prod_description'),
	        'post_status'   => POST_Request('status'), // or 'draft' for unpublished
	        'post_author'   => get_current_user_id(),         // User ID of the author
	        'post_type' 	=> 'wcrm_orders',
	        'post_name' 	=> str_replace(" ","-",POST_Request('prod_sku'))
	    );

		if($order_id > 0){

			$wpdb->update($wpdb->posts,$data,['ID' => $order_id]);

			$is_new = false;
			setSuccessMsg('Order Updated');

			$add_activity = true;
		}else{

		    
		    // Insert the post into the database
		    $order_id = wp_insert_post($data,true);

			if (is_wp_error($order_id)) {
			    // Get error message
			    $error_message = $order_id->get_error_message();
			    setErrorMsg("Error creating post: " . $error_message);
			}else{
				setSuccessMsg('Order Added');
			}
		}


		wp_redirect(wcrm_admin_url('orders/edit/?id='.$order_id));
		die();
	}

	public function get_orders($filter = array()){
		global $wpdb;

		$where = " post_type = 'wcrm_orders' ";
		foreach($filter as $index => $value){
			if($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
				$where .= " AND ".$index." = '".$value."' ";	
			}
			
		}
		
		$total_orders = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_orders FROM ".$wpdb->posts." WHERE ".$where." ",ARRAY_A),"total_orders");

		$orders = [];
		if($total_orders > 0){

			$orders = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE ".$where." ORDER BY post_date DESC",ARRAY_A);
			for($i = 0; $i < count($orders); $i++){
			}
		}


		return ['orders' => $orders, 'total_orders' => $total_orders];
	}

	public function get_order($id = 0){
		global $wpdb;

		$order = $wpdb->get_row("SELECT * FROM ".$wpdb->posts." WHERE ID = ".intval($id), ARRAY_A);

		return $order;
	}

	public function get_order_by_slug($slug){
		global $wpdb;

		$order = $wpdb->get_row("SELECT * FROM wcrm_orders WHERE url_slug = '".$slug."' ", ARRAY_A);
		if(gArrayItem($order,'ID') > 0){
			$order['name'] = stripslashes($order['name']);
		}

		return $order;
	}







	public function autocomplete_addsparepart(){
		header('Content-Type: application/json');

		$q = sanitize_text_field(GET_Request('q'));


	    $args = array(
	        's' => $q, // Search parameter
	        'post_type' => wcrm_get_prod_post_type(), // Post type (you can change to 'page' or custom post types if needed)
	        'posts_per_page' => 10, // Number of posts per page
	        'post_status' => 'any'
	    );

	   // echo print_r_pre($args);

	    // Perform the query
	    $query = new WP_Query($args);

	   // echo print_r_pre($query);

	    $result = [];

	    // Check if posts were found
	    if ($query->have_posts()) {
	        while ($query->have_posts()) {
	            $query->the_post();

				$html = '<div>';
				$html .= '<input type="hidden" name="order[]" value="'.get_the_ID().'" > '.get_the_title();
				$html .= '</div>';

				array_push($result, array('value' => get_the_ID(), 'text' => get_the_title(), 'html' => $html));

	        }
	    }

	    // Reset post data
	    wp_reset_postdata();

		echo json_encode($result);
		die();
	}

	public function delete_order($id = 0, $redirect = true){
		global $wpdb;

		wp_delete_post($id);

		if($redirect){
			setSuccessMsg('Order Deleted Successfully');
			wp_redirect(wcrm_admin_url('orders'));
			die();
		}
	}



	public function upload_image(){
		global $wpdb;

		$order_id = GET_Request('id');
		$order = $this->get_order($order_id);

		if(gArrayItem($order,'ID') > 0){


			$images = wcrm_get_order_images($order);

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
						$wpdb->update('wcrm_orders',['images' => json_encode($images)],['ID' => $order_id]);

						echo print_r_pre($images);
					}

				}		
			}
		}
		die();
	}

	function get_order_images_html($order = []){
		$images = wcrm_get_order_images($order);
	    //echo '<pre>'.print_r($images,true).'</pre>';
	    if(count($images) > 0){ 
	        ?>
	        <ul id="imagesTable">
	            <?php 
	            foreach($images as $img){
	                if(gArrayItem($img,'thumb') != ''){
	                    $primary_class  = '';
	                    $primary_url    = wcrm_admin_url().'?action=set_order_primary_img&id='.$order['ID'].'&img='.$img['image_id'];
	                    $primary_click  = "return confirm('Set as Primary Image?')";
	                    if(gArrayItem($img,'order') == -100){
	                        $primary_class  = 'text-success';
	                        $primary_url    = '#';
	                        $primary_click  = '';
	                    }

	                    $caption = gArrayItem($img,'caption');
	                    ?>
	                    <li class="filtr-item order_img mb-1 bg-white" data-category="" data-sort="">
	                    	<input type="hidden" name="images_url[]" value="<?php echo $img['thumb'] ?>" >
	                    	<input type="hidden" name="images_id[]" value="<?php echo $img['image_id'] ?>" >
	                        <div class="border p-2">
	                            <div class="row">
	                                <div class="col-6 pr-1">
		                                <a href="<?php echo $img['thumb'] ?>" class="order_img-thumb" data-toggle="lightbox"  >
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
		                                    	<a href="<?php echo wcrm_admin_url().'?action=delete_order_image&id='.$order['ID'].'&img='.$img['image_id'] ?>" title="Delete" class="delete_img"  onclick="return deleteImage(this)"  ><i class="fa fa-trash" style="font-size:18px"></i></a>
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

	function delete_order_image($order_id = 0, $image_id = 0){
		$order = $this->get_order($order_id);
		$images = wcrm_get_order_images($order);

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
			$wpdb->update('wcrm_orders',['images' => json_encode($images2)],['ID' => $order_id]);
		}
		die();
	}

}