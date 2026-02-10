<?php 

class vvBookings{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == 'delete-booking' && GET_Request('id') > 0){
			$this->delete_booking(GET_Request('id'));
		}elseif($action == 'get_bookings' && GET_Request('mode') == 'json'){
			$this->get_bookings_json();
		}elseif($action == 'check-booking-dates'){

			$filter = $_POST;
			$filter['exclude_ids'] = [POST_Request('booking_id')];

			$result = $this->search_apartment_bookings($filter);

			if(count($result) > 0) $data['status'] = 'available';
			else $data['status'] = 'unavailable';

			header('Content-Type: application/json; charset=utf-8');
			echo json_encode($data);

			die();
		}elseif($action == 'single_apartment_booking_step1'){
			$this->single_apartment_booking_step1();
		}
	}

	public function post_actions($action = ''){
		if($action == 'booking-save'){
			$this->save_booking();
		}
	}

	public function search_apartment_bookings($filter = []){

		global $wpdb;

		$num_guests = intval(gArrayItem($filter,'adults')) + intval(gArrayItem($filter,'children'));


		$where = " a.rooms >= ".gArrayItem($filter,'rooms')." AND a.max_guests >= ".$num_guests;


		if(gArrayItem($filter,'district_id') != ''){
			$where .= " AND a.district = ".gArrayItem($filter,'district_id');
		}

		if(gArrayItem($filter,'apartment_id') != ''){
			$where .= " AND a.ID = ".gArrayItem($filter,'apartment_id');
		}


		if(gArrayItem($filter,'check_in_date') != '' && gArrayItem($filter,'check_out_date') != ''){

			$where2 = [];

		    $date1 = gArrayItem($filter,'check_in_date');
		    $date2 = gArrayItem($filter,'check_out_date');
		    $dates = array();
		    $ctr = 0;
		    while($date1 < $date2){
		    	array_push($where2," b.dates LIKE '%".date("Y-m-d",$date1)."%' ");
		    	$date1 = strtotime("+1 day",$date1);
		    	$ctr++;
		    	if($ctr > 30) break;
		    }

			$where3 = " AND (SELECT COUNT(*) FROM vv_bookings b WHERE a.ID = b.apartment_id AND (".implode(" OR ",$where2).")  ";

			if(is_array(gArrayItem($filter,'exclude_ids')) && count(gArrayItem($filter,'exclude_ids')) > 0){
				$where3 .= " AND b.ID NOT IN (".implode(",",gArrayItem($filter,'exclude_ids')).")";
			}

			$where3 .= " ) = 0 ";


			$where .= $where3;
		}




		$sql = "SELECT a.* FROM vv_apartments a WHERE ".$where;


		$result = $wpdb->get_results($sql,ARRAY_A);

		//echo $sql;
		//echo print_r_pre($result);


		return $result;

	}

	public function save_booking(){

		global $wpdb;

		$booking_id 	= POST_Request('booking_id');

		$user_id 		= intval(POST_Request('user_id'));
		$do_add 		= true;

		if($user_id == 0 && POST_Request('register_user') == 1){

			$user_class = new vvUsers;
			$returnval = $user_class->register(['email' => POST_Request('email'), 'firstname' => POST_Request('firstname'), 'lastname' => POST_Request('lastname')]);

			if(intval(gArrayItem($returnval,'status')) == 0){
				if(intval(gArrayItem($returnval,'user_id')) > 0){
					$user_id = gArrayItem($returnval,'user_id');
				}else{
					setErrorMsg(implode("<br>",gArrayItem($returnval,'error_msg')));					
					$do_add = false;
				}
			}else{
				$user_id = gArrayItem($returnval,'user_id');
			}

		}


		if($do_add == true){

		    $postdata = array();
		    $postdata['user_id'] 			= $user_id;
		    $postdata['email'] 				= POST_Request('email');
		    $postdata['firstname'] 			= POST_Request('firstname');
		    $postdata['lastname'] 			= POST_Request('lastname');
		    $postdata['check_in_date' ] 	= POST_Request('check_in_date');
		    $postdata['check_out_date' ] 	= POST_Request('check_out_date');

		    $postdata['rooms' ] 			= POST_Request('rooms');
		    $postdata['adults' ] 			= POST_Request('adults');
		    $postdata['children' ]			= POST_Request('children');
		    $postdata['child_ages' ] 		= json_encode(POST_Request('child_age'));
		    $postdata['district_id'] 			= intval(POST_Request('district_id'));
		    $postdata['apartment_id'] 		= intval(POST_Request('apartment_id'));
		    
		    $postdata['datemodified'] 		= time();

		    $date1 = $postdata['check_in_date'];
		    $date2 = $postdata['check_out_date'];
		    $dates = array();
		    while($date1 < $date2){
		    	array_push($dates,date("Y-m-d",$date1));
		    	$date1 = strtotime("+1 day",$date1);
		    }

		    $postdata['dates'] = json_encode($dates);

		    $apartment_id = POST_Request('apartment_id');

		    $price 		= POST_Request('price_'.$apartment_id);
		    $discount 	= POST_Request('discount_'.$apartment_id);

		    $total = $price;
		    if($discount > 0) $total = $total - ($total * ($discount/100));

		    $postdata['price'] 		= $price;
		    $postdata['discount'] 	= $discount;
		    $postdata['total'] 		= $total;

		    if($booking_id > 0){

		    	$wpdb->update('vv_bookings',$postdata,['ID' => $booking_id]);

				setSuccessMsg('Booking Updated');

				$is_new = false;


		    }else{

			    $postdata['user_id'] 			= intval(POST_Request('user_id'));
			    $postdata['status' ] 			= 'pending';
			    $postdata['dateadded'] = time();

			    if(!$wpdb->insert('vv_bookings',$postdata)){
			    	$wpdb->show_errors();
			    	die();
			    }

			    $booking_id = $wpdb->insert_id;

			    $is_new = true;

				setSuccessMsg('Booking Added');
		    }


		    if($booking_id > 0){
		    	$item_ids = POST_Request('item_id');
		    	if(!is_array($item_ids)) $item_ids = array();

		    	$ctr = 0;
		    	foreach($item_ids as $item_id){

		    		$qty 	= intval(gArrayItem(POST_Request('item_qty'),$ctr));
		    		$price 	= gArrayItem(POST_Request('item_price'),$ctr);

		    		$total = $total + ($qty  * $price);

		    		if($item_id > 0){

		    			$wpdb->update('vv_booking_items',['qty' => $qty, 'price' => $price, 'datemodified' => time()], ['item_id' => $item_id]);

		    		}elseif($item_id == 'new'){
		    			$name = gArrayItem(POST_Request('item_name'),$ctr);
			    		$code 	= gArrayItem(POST_Request('item_code'),$ctr);

			    		$wpdb->insert('vv_booking_items', ['booking_id' => $booking_id, 'code' => $code, 'name' => $name, 'qty' => $qty, 'price' => $price, 'dateadded' => time(), 'datemodified' => time()]);
		    		}

		    		$ctr++;
		    	}
		
			    $wpdb->update('vv_bookings',['total' => $total],['ID' => $booking_id]);
		    }


		    if($is_new == true || POST_Request('resent_booking_confirmation') == 1){
		    	$email_templates = new vvEmailTemplates;
		    	$email_templates->send_booking_confirmation_to_user($booking_id);
		    }


			wp_redirect(vv_admin_url('booking'));
			die();

		}
	}

	public function get_booking_items($booking_id = 0){
		global $wpdb;

		$result = $wpdb->get_results("SELECT * FROM vv_booking_items WHERE booking_id = ".$booking_id." ORDER BY dateadded",ARRAY_A);
		if(!is_array($result)) $result = array();

		return $result;

	}

	public function get_bookings_json(){
		global $wpdb;

		$month 	= GET_Request('month');
		$year 	= GET_Request('year');

		$districts 	= vv_get_districts();
		$apartments = vv_get_apartments();

		if($month == '') 	$month = date("n");
		if($year == '') 	$year = date("Y");

		$start_date = mktime(0,0,0,$month,1,$year);
		$end_date = mktime(0,0,0,$month,date("t"),$year);

		$bookings = $this->get_bookings(['start_date' => $start_date, 'end_date' => $end_date]);

		$data = array();
		foreach($bookings as $booking){
			$url = vv_admin_url().'bookings-edit/?id='.$booking['ID'];

			$apartment_name = '';
			foreach($apartments as $apartment){
				if($booking['apartment_id'] == $apartment['ID']) $apartment_name = $apartment['name'];
			}
			$district_name = '';
			foreach($districts as $district){
				if($booking['district_id'] == $district['district_id']) $district_name = $district['name'];
			}

			array_push($data, [	'title' => $district_name.' - '.$apartment_name."\n".$booking['firstname'].' '.$booking['lastname'], 
								'start' => date("Y-m-d",$booking['check_in_date']), 
								'end' => date("Y-m-d",$booking['check_out_date']), 
								'url' => $url
							]);
		}
		
		header('Content-Type: application/json; charset=utf-8');
		echo json_encode($data);

		die();

	}

	public function get_bookings($filter = array()){
		global $wpdb;

		$where 		= " 1 ";
		$orderby 	= " ORDER BY dateadded DESC ";
		$limit 		= "";

		$per_page 		= 0;
		$pgnum 			= 1;
		$return_total	= 0;
		$total_rows 	= 0;

		foreach($filter as $index => $value){

			if($index == 'per_page') 			$per_page = $value;
			elseif($index == 'pgnum') 			$pgnum = $value;
			elseif($index == 'return_total') 	$return_total = 1;
			elseif($index == 'start_date') 		$where .= " AND a.check_in_date >= ".$value;
			elseif($index == 'end_date') 		$where .= " AND a.check_in_date <= ".$value;
			elseif($index == 'apartment_ids')	$where .= " AND a.apartment_id IN (".implode(",",$value).") ";
			else 								$where .= " AND a.".$index." = '".$value."' ";
		}


		if($return_total == 1){
			$total_rows = gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_rows FROM vv_bookings WHERE ".$where, ARRAY_A),'num_rows');			
		}

		if($per_page > 0){
			$offset 	= $per_page * ($pgnum - 1);
			$limit  	= " LIMIT ".$per_page." OFFSET ".$offset;
		}

		$sql 		= "SELECT a.*,b.name as apartment_name, c.name as district_name FROM vv_bookings a LEFT JOIN vv_apartments b ON a.apartment_id = b.ID LEFT JOIN vv_districts c ON a.district_id = c.district_id WHERE ".$where." ".$orderby." ".$limit;
		$bookings 	= $wpdb->get_results($sql,ARRAY_A);

		if(GET_Request('debug') == 1) {
			echo $sql;
			echo print_r_pre($bookings);
		}

		if($return_total){
			return ['total_rows' => $total_rows, 'bookings' => $bookings];
		}else{
			return $bookings;
		}
	}

	public function get_booking($id = 0){
		global $wpdb;

		$booking = $wpdb->get_row("SELECT * FROM vv_bookings WHERE ID = ".intval($id), ARRAY_A);

		return $booking;
	}



	public function count_rooms($booking_id){
		global $wpdb;

		return intval(gArrayItem($wpdb->get_row("SELECT COUNT(*) as num_rows FROM vv_rooms WHERE booking_id = ".$booking_id,ARRAY_A),'num_rows'));
	}

	public function delete_booking($id = 0){
		global $wpdb;

		$wpdb->delete('vv_bookings',['ID' => $id]);
		$wpdb->delete('vv_rooms',['booking_id' => $id]);

		setSuccessMsg('Booking Deleted Successfully');
		wp_redirect(vv_admin_url('bookings'));
		die();
	}


	function single_apartment_booking_step1(){

		include(get_stylesheet_directory().'/inc/single-apartment-init.php');
		include(get_stylesheet_directory().'/inc/single-apartment-booking.php');

		die();
	}



}