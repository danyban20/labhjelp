<?php 

class wcrmProducts{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == '') $action = GET_Request('action');

		if($action == 'delete_product' && GET_Request('id') > 0){
			$this->delete_product(GET_Request('id'));
		}elseif($action == 'get_product_foods_json'){
			$this->get_product_foods_json();
		}elseif($action == 'upload_product_image'){
			$this->upload_image();
		}elseif($action == 'get_product_images_html' && GET_Request('id') > 0){
			$product = $this->get_product(GET_Request('id'))	;
			$this->get_product_images_html($product);
			die();
		}elseif($action == 'delete_product_type' && GET_Request('id') > 0){
			$this->delete_product_type(GET_Request('id'));
		}elseif($action == 'delete_product_activity' && GET_Request('id') > 0){
			$this->delete_product_activity(GET_Request('id'));
		}elseif($action == 'agree_inspection_date' && GET_Request('product') > 0){
			$this->agree_inspection_date(GET_Request('product'));
		}elseif($action == 'autocomplete_addproduct'){
			$this->autocomplete_addproduct();
		}
	}

	public function post_actions($action = ''){
		if($action == '') $action = POST_Request('action');

		if($action == 'save_product'){
			$this->wcrm_save_product();
		}elseif($action == 'save_product_step'){
			$this->save_product_step();
		}elseif($action == 'save_product_question'){
			$this->save_product_question();
		}elseif($action == 'save_products_types'){
			$this->save_products_types();
		}elseif($action == 'save_product_comment'){
			$this->save_product_comment();
		}elseif($action == 'suggest_product_inspection'){
			$this->suggest_product_inspection();
		}elseif($action == 'add_product_inspection'){
			$this->add_product_inspection();
		}elseif($action == 'product_inspection_date_approval'){
			$this->product_inspection_date_approval();
		}elseif($action == 'complete_product_inspection'){
			$this->complete_product_inspection();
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

	public function wcrm_save_product(){
		global $wpdb;

		$product_id 	= POST_Request('product_id');

		$errors = [];

	 	$data = array(
	        'post_title'    => POST_Request('prod_name'),
	        'post_content'  => POST_Request('prod_description'),
	        'post_status'   => POST_Request('status'), // or 'draft' for unpublished
	        'post_author'   => get_current_user_id(),         // User ID of the author
	        'post_type' 	=> $wpdb->wcrm_prod_post_type,
	        'post_name' 	=> str_replace(" ","-",POST_Request('prod_sku'))
	    );

		if($product_id > 0){

			$wpdb->update($wpdb->posts,$data,['ID' => $product_id]);

			$is_new = false;
			setSuccessMsg('Product Updated');

			$add_activity = true;
		}else{

		    
		    // Insert the post into the database
		    $product_id = wp_insert_post($data,true);

			if (is_wp_error($product_id)) {
			    // Get error message
			    $error_message = $product_id->get_error_message();
			    setErrorMsg("Error creating post: " . $error_message);
			}else{
				setSuccessMsg('Product Added');
			}
		}


		wp_redirect(wcrm_admin_url('products/edit/?id='.$product_id));
		die();
	}

	public function get_products($filter = array()){
		global $wpdb;

		$where = " post_type = '".$wpdb->wcrm_prod_post_type."' ";
		foreach($filter as $index => $value){
			if($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
				$where .= " AND ".$index." = '".$value."' ";	
			}
			
		}
		
		$total_products = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_products FROM ".$wpdb->posts." WHERE ".$where." ",ARRAY_A),"total_products");

		$products = [];
		if($total_products > 0){

			$products = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE ".$where." ORDER BY post_date DESC",ARRAY_A);
			for($i = 0; $i < count($products); $i++){
			}
		}


		return ['products' => $products, 'total_products' => $total_products];
	}

	public function get_product($id = 0){
		global $wpdb;

		$product = $wpdb->get_row("SELECT * FROM ".$wpdb->posts." WHERE ID = ".intval($id), ARRAY_A);

		return $product;
	}

	public function get_product_by_slug($slug){
		global $wpdb;

		$product = $wpdb->get_row("SELECT * FROM wcrm_products WHERE url_slug = '".$slug."' ", ARRAY_A);
		if(gArrayItem($product,'ID') > 0){
			$product['name'] = stripslashes($product['name']);
		}

		return $product;
	}







	public function autocomplete_addproduct(){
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
				$html .= '<input type="hidden" name="product[]" value="'.get_the_ID().'" > '.get_the_title();
				$html .= '</div>';

				$price = get_post_meta(get_the_ID(),'wcrm_prod_price',true);

				array_push($result, array('value' => get_the_ID(), 'text' => get_the_title(), 'price' => $price, 'html' => $html));

	        }
	    }

	    // Reset post data
	    wp_reset_postdata();

		echo json_encode($result);
		die();
	}

	public function delete_product($id = 0, $redirect = true){
		global $wpdb;

		wp_delete_post($id);

		if($redirect){
			setSuccessMsg('Product Deleted Successfully');
			wp_redirect(wcrm_admin_url('products'));
			die();
		}
	}



	public function upload_image(){
		global $wpdb;

		$product_id = GET_Request('id');
		$product = $this->get_product($product_id);

		if(gArrayItem($product,'ID') > 0){


			$images = wcrm_get_product_images($product);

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
						//$wpdb->update('wcrm_products',['images' => json_encode($images)],['ID' => $product_id]);

						echo print_r_pre($images);
					}

				}		
			}
		}
		die();
	}

	function get_product_images_html($product = []){
		$images = wcrm_get_product_images($product);
	    //echo '<pre>'.print_r($images,true).'</pre>';
	    if(count($images) > 0){ 
	        ?>
	        <ul id="imagesTable">
	            <?php 
	            foreach($images as $img){
	                if(gArrayItem($img,'thumb') != ''){
	                    $primary_class  = '';
	                    $primary_url    = wcrm_admin_url().'?action=set_product_primary_img&id='.$product['ID'].'&img='.$img['image_id'];
	                    $primary_click  = "return confirm('Set as Primary Image?')";
	                    if(gArrayItem($img,'order') == -100){
	                        $primary_class  = 'text-success';
	                        $primary_url    = '#';
	                        $primary_click  = '';
	                    }

	                    $caption = gArrayItem($img,'caption');
	                    ?>
	                    <li class="filtr-item product_img mb-1 bg-white" data-category="" data-sort="">
	                    	<input type="hidden" name="images_url[]" value="<?php echo $img['thumb'] ?>" >
	                    	<input type="hidden" name="images_id[]" value="<?php echo $img['image_id'] ?>" >
	                        <div class="border p-2">
	                            <div class="row">
	                                <div class="col-6 pr-1">
		                                <a href="<?php echo $img['thumb'] ?>" class="product_img-thumb" data-toggle="lightbox"  >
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
		                                    	<a href="<?php echo wcrm_admin_url().'?action=delete_product_image&id='.$product['ID'].'&img='.$img['image_id'] ?>" title="Delete" class="delete_img"  onclick="return deleteImage(this)"  ><i class="fa fa-trash" style="font-size:18px"></i></a>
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

	function delete_product_image($product_id = 0, $image_id = 0){
		$product = $this->get_product($product_id);
		$images = wcrm_get_product_images($product);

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
			$wpdb->update('wcrm_products',['images' => json_encode($images2)],['ID' => $product_id]);
		}
		die();
	}

}