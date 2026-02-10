<?php 

class wcrmEvents{
    private $daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
    private $daysOfWeek2 = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == '') $action = GET_Request('action');

		if($action == 'delete_event' && GET_Request('id') > 0){
			$this->delete_event(GET_Request('id'));
		}elseif($action == 'get_event_foods_json'){
			$this->get_event_foods_json();
		}elseif($action == 'upload_event_image'){
			$this->upload_image();
		}elseif($action == 'get_event_images_html' && GET_Request('id') > 0){
			$event = $this->get_event(GET_Request('id'))	;
			$this->get_event_images_html($event);
			die();
		}elseif($action == 'delete_event_type' && GET_Request('id') > 0){
			$this->delete_event_type(GET_Request('id'));
		}elseif($action == 'delete_event_activity' && GET_Request('id') > 0){
			$this->delete_event_activity(GET_Request('id'));
		}elseif($action == 'agree_inspection_date' && GET_Request('event') > 0){
			$this->agree_inspection_date(GET_Request('event'));
		}elseif($action == 'reply_event_products_request' && GET_Request('event') > 0){
			$this->reply_event_products_request(GET_Request('event'));
		}elseif($action == 'set_event_priority'){
			$this->set_event_priority();
		}elseif($action == 'migrate_events'){
			$this->migrate_events();
		}elseif($action == 'change_calendar_view'){
			$this->change_calendar_view();
		}elseif($action == 'add_event_autocomplete'){
			$this->add_event_autocomplete();
		}elseif($action == 'get_event_info_json'){
			$this->get_event_info_json();
		}elseif($action == 'get_events_data_json'){
			$this->get_events_data_json();
		}elseif($action == 'get_event_detail_box'){
			$this->get_event_detail_box();
		}
	}

	public function post_actions($action = ''){
		if($action == '') $action = POST_Request('action');

		if($action == 'save_event'){
			$this->save_event();
		}elseif($action == 'save_event_step'){
			$this->save_event_step();
		}elseif($action == 'save_event_question'){
			$this->save_event_question();
		}elseif($action == 'save_events_types'){
			$this->save_events_types();
		}elseif($action == 'save_event_comment'){
			$this->save_event_comment();
		}elseif($action == 'update_event_assigned_to'){
			$this->update_event_assigned_to();
		}elseif($action == 'update_event_status'){
			$this->update_event_status();
		}elseif($action == 'complete_event'){
			$this->complete_event();
		}elseif($action == 'update_event_type'){
			$this->update_event_type();
		}elseif($action == 'mark_read'){
			$this->mark_read(POST_Request('id'));
			die();
		}elseif($action == 'mark_unread' || $action == 'mark_event_unread'){
			$this->mark_unread(POST_Request('id'));
			die();
		}elseif($action == 'mark_unimportant'){
			$this->mark_unimportant(POST_Request('id'));
			die();
		}
	}

	public function save_event(){
		global $wpdb;


		$email 			= trim(POST_Request('email'));
		$recurring_data = [];
		$subject 		= POST_Request('subject');

		$event_type 	= POST_Request('event_type');
		$allday_event 	= POST_Request('allday_event');

		$start_time = (POST_Request('start_time_hr') != '') ? POST_Request('start_time_hr').':' : '00:';
		$start_time .= (POST_Request('start_time_min') != '') ? POST_Request('start_time_min').':' : '00:';
		$end_time 	= (POST_Request('end_time_hr') != '') ? POST_Request('end_time_hr').':' : '00:';
		$end_time 	.= (POST_Request('end_time_min') != '') ? POST_Request('end_time_min').':' : '00:';


		$todo_tasks = POST_Request('todo_tasks');
		if(!is_array($todo_tasks)) $todo_tasks = [];

		if($event_type == 'add_inspection'){
			$start 			= POST_Request('start_date');

			if($start == '') $start = date("Y-m-d");
			
			$start 		.= ' '.$start_time.'00';
			$end 		= null;				

			$services_class = new wcrmServices;

			$_POST['comments']			= POST_Request('comment');

			if(POST_Request('event_id') > 0){
				$_POST['inspection_date'] 	= POST_Request('start_date');
				$_POST['inspection_time'] 	= $start_time.'00';

				$event_id 			= POST_Request('event_id');
				$services_class 	= new wcrmServices;
				$service 			= $services_class->get_service(POST_Request('service_id'));
				$inspection_id 		= 0;

				if(gArrayItem($service,'ID') > 0){
				    $inspection_data 	= $services_class->get_inspection_data($service);

					foreach($inspection_data as $data){
						if($data['event_id'] == $event_id) $inspection_id = $data['ID'];
					}

				}
				$_POST['inspection_id']  = $inspection_id;

				$activity_id = $services_class->edit_service_inspection(false);
			}else{
				$_POST['inspection_date'] 	= [POST_Request('start_date')];
				$_POST['inspection_time'] 	= [$start_time.'00'];
				$activity_id = $services_class->add_service_inspection();
			}


			if(POST_Request('event_id') > 0){
					setSuccessMsg('Service Inspection  Updated');
					wp_redirect(POST_Request('return_url'));
			}else{
				if($activity_id > 0){
					setSuccessMsg('Service Inspection Added');
					wp_redirect(wcrm_admin_url('events/calendar'));
				}else{
					setErrorMsg('An error occurred');
					wp_redirect(wcrm_admin_url('events/calendar'));
				}
			}

		}else{

			if($event_type == 'single'){
				$start 			= POST_Request('start_date');

				if($start == '') $start = date("Y-m-d");

				if($allday_event == 1){
					$start .= ' 00:00:00';
					$end = POST_Request('start_date').' 23:59:59';
				}else{
					$end 		= $start.' '.$end_time.'00';				
					$start 		.= ' '.$start_time.'00';
				}
			}else{
				$recur_every 	= POST_Request('recur_every');

				$recurring_data['recur_every'] 	= $recur_every;
				$recurring_data['dayofweek'] 	= POST_Request('recur_every_dayofweek');
				$recurring_data['dayofmonth1'] 	= POST_Request('recur_every_month1');
				$recurring_data['dayofmonth2'] 	= POST_Request('recur_every_month2');
				$recurring_data['dayofyear'] 	= POST_Request('recur_every_dayofyear');
				$recurring_data['start_time'] 	= $start_time.'00';
				$recurring_data['end_time'] 	= $end_time.'00';

				$start = null;
				$end = null;
			}


			$data = array(
			    'subject'    		=> $subject,
			    'service_type'    	=> POST_Request('service_type'),
			    'description'  		=> POST_Request('comment'),
			    'created_by'   		=> get_current_user_id(),
			    'admin_id'			=> POST_Request('admin_id'),
			    'service_id'		=> POST_Request('service_id'),
			    'user_id'			=> POST_Request('user_id'),
			    'company_id'		=> POST_Request('company_id'),
			    'event_type'		=> $event_type,
			    'allday_event'		=> $allday_event,
			    'start'				=> $start,
			    'end'				=> $end,
			    'tasks'				=> json_encode($todo_tasks),
			    'recurring_data'	=> json_encode($recurring_data),
			    'dateupdated'		=> date("Y-m-d H:i:s")
			);

			if(POST_Request('event_id') > 0){
				$event_id = POST_Request('event_id');

				$wpdb->update('wcrm_events',$data,['ID' => $event_id]);

				$action = 'edit';
			}else{
				$data['dateadded'] = date("Y-m-d H:i:s");
				$result = $wpdb->insert('wcrm_events',$data);
				//echo print_r_pre($result);
				$event_id = $wpdb->insert_id;
				$action = 'add';
			}



			//echo $event_id;
			//die();

			if($event_id > 0){
				if($action == 'edit'){
					setSuccessMsg('Event Updated');
					wp_redirect(POST_Request('return_url'));
				}else{
					setSuccessMsg('Event Created');
					wp_redirect(wcrm_admin_url('events/calendar'));
				}
			}else{
				setErrorMsg('An error occurred');
				wp_redirect(wcrm_admin_url('events/calendar'));
			}

		}
		die();
	}

	public function get_events($filter = []){
		global $wpdb;

		$per_page 	= (gArrayItem($filter,'per_page') > 0) ? $filter['per_page'] : 50;
		$pgnum 		= (gArrayItem($filter,'pgnum') > 0) ? $filter['pgnum'] : 1;
		$offset 	= ($pgnum - 1) * $per_page;

		$order_by 			= 'dateadded';
		$order_by_pos 		= 'DESC';
		$where 				= "1 ";
		$join_inspections 	= false;

		$where_date 			= "";

		if(gArrayItem($filter,'from_date') != ''){
			$where_date .= " a.start >=  '".$filter['from_date']."' ";
		}
		if(gArrayItem($filter,'to_date') != ''){
			$where_date .= ($where_date != '') ? ' AND ' : '';
			$where_date .= " a.start <=  '".$filter['to_date']."' ";
		}

		if(gArrayItem($filter,'month') != '' && gArrayItem($filter,'year') != ''){
			$datetime = mktime(0,0,0,$filter['month'],1,$filter['year']);
			$start 	= date("Y-m-d H:i:s",$datetime);
			$end 	= date("Y-m-d H:i:s",strtotime("-1 Second",strtotime("+1 Month",$datetime)));
			$where .= " AND (( a.event_type != 'recurring' AND  a.start >= '".$start."' AND a.start <= '".$end."' )  OR (a.event_type = 'recurring') )";
		}else{

		}



		if(gArrayItem($filter,'srch') != ''){
			$where .= " ( a.title LIKE '%".$filter['srch']."%' OR a.description LIKE '%".$filter['srch']."%' ) ";
		}

		if(is_array(gArrayItem($filter,'exclude')) && count(gArrayItem($filter,'exclude'))){
			$where .= " AND a.ID NOT IN (".implode(",",$filter['exclude']).") ";
		}

		$user_ids = [];

		if(gArrayItem($filter,'user_id') > 0){
			array_push($user_ids,gArrayItem($filter,'user_id'));
		}

		if(gArrayItem($filter,'admin_id') != ''){
			array_push($user_ids,gArrayItem($filter,'admin_id'));
		}


		$user_level = wcrm_get_logged_user_level();
		if($user_level == 'premium'){
			$company_id = get_user_meta(get_current_user_id(),'company_id',true);
			if($company_id > 0){
				$args = [
				    'meta_key'   => 'company_id',
				    'meta_value' => $company_id, 
				    'fields'     => 'ID', 
				];

				$query_c 	= new WP_User_Query($args);
				$user_ids 	= $query_c->get_results();
			}
		}


		if(intval(gArrayItem($filter,'admin_id')) > 0){
			$where .= " AND a.admin_id = ".$filter['admin_id']." ";
		}

		$week_start = date('Y-m-d',strtotime('last Sunday'));
		$week_end 	= date('Y-m-d', strtotime('sunday this week'));
		$today 		= date('Y-m-d');

		if(gArrayItem($filter,'today_only') == 1 || gArrayItem($filter,'filter') == 'new'){
			$where .= " AND a.dateadded >= '".$today." 00:00:00' AND a.dateadded <= '".$today." 23:59:59' ";
		}elseif(gArrayItem($filter,'this_week_only') == 1){
			$where .= " AND a.dateadded >= '".$week_start." 00:00:00' AND a.dateadded <= '".$week_end." 23:59:59' ";
		}



		$total_events = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_events FROM wcrm_events a WHERE ".$where,ARRAY_A),'total_events');
		if(GET_Request('debug')) echo '<br>'.$wpdb->last_query;
		$events = [];
		if(gArrayItem($filter,'total_only') != 1 && $total_events > 0){
			$events = $wpdb->get_results("SELECT * FROM wcrm_events a WHERE ".$where." ORDER BY ".$order_by." ".$order_by_pos."  LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
		}

		if(GET_Request('debug')) echo print_r_pre($events);
		return ['total_events' => $total_events, 'events' => $events];
	}

	public function get_event($id = 0){
		global $wpdb;

		$event = $wpdb->get_row("SELECT * FROM wcrm_events WHERE ID = ".$id,ARRAY_A);

		return $event;

	}


	public function mark_read($event_id = 0){
		global $wpdb;
		if(GET_Request('type') == 'inbox'){
			update_post_meta($event_id,'is_read',1);
		}else{
			global $wpdb;
			$wpdb->update('wcrm_events',['is_read' => 1],['ID' => $event_id]);
		}
	}

	public function mark_unread($event_id){
		global $wpdb;
		if(GET_Request('type') == 'inbox'){
			update_post_meta($event_id,'is_read',0);
		}else{
			$wpdb->update('wcrm_events',['is_read' => 0],['ID' => $event_id]);
		}
	}

	public function mark_unimportant($event_id){
		global $wpdb;
		if(GET_Request('type') == 'inbox'){
			update_post_meta($event_id,'is_read',-1);
		}else{
			$wpdb->update('wcrm_events',['is_read' => -1],['ID' => $event_id]);
		}
	}


	public function update_event_assigned_to(){
		global $wpdb;
		$admin_id = POST_Request('admin_id');
		$event_id = POST_Request('event_id');

		$wpdb->update('wcrm_events',['admin_id' => $admin_id],['ID' => $event_id]);

		setSuccessMsg('Event assignee has been updated.');

		if(POST_Request('return_url') != '') wp_redirect(POST_Request('return_url'));
		else wp_redirect(wcrm_admin_url('calendar'));
		die();
	}


	public function update_event_status(){
		$event_id 	= POST_Request('event_id');
		$event_num 	= POST_Request('event_num');
		$status 	= POST_Request('event_status');

		wcrm_save_event_meta(['event_id' => $event_id, 'event_num' => $event_num, 'meta_key' => 'status', 'meta_value' => $status]);

		setSuccessMsg('Event status has been updated.');

		if(POST_Request('return_url') != '') wp_redirect(POST_Request('return_url'));
		else wp_redirect(wcrm_admin_url('calendar'));
		die();
	}

	public function change_calendar_view(){
		$view = GET_Request('view');
		if($view != ''){
			set_transient('wcrm_calendar_view', $view, 3600);								
		}
		wp_redirect(wcrm_admin_url('events/calendar'));
	}


	public function delete_event($id = 0, $redirect = true){
		global $wpdb;

	    $wpdb->delete('wcrm_events_activities',['event_id' => $id]);
	    $wpdb->delete('wcrm_events_meta',['event_id' => $id]);
	    $wpdb->delete('wcrm_events',['ID' => $id]);
	    
		if($redirect){
			setSuccessMsg('Event Deleted Successfully');
			wp_redirect(wcrm_admin_url('events'));
			die();
		}
	}

	public function get_event_info_json(){
		$event_id = GET_Request('event_id');

		$event = $this->get_event($event_id);

		$event['recurring_data'] = json_decode($event['recurring_data'],true);
		if(!is_array($event['recurring_data'])) $$event['recurring_data'] = [];

		$event['tasks'] = json_decode($event['tasks'],true);
		if(!is_array($event['tasks'])) $$event['tasks'] = [];

		$event['user_firstname'] = '';
		$event['user_lastname'] = '';
		if($event['user_id'] > 0){
			$users_class = new wcrmUsers;
			$user = $users_class->get_user($event['user_id']);
			$event['user_firstname'] = $user['firstname'];
			$event['user_lastname'] = $user['lastname'];
		}

		$event['company_name'] = '';
		if($event['company_id'] > 0){
			$companies_class = new wcrmCompanies;
			$company = $companies_class->get_company($event['company_id']);
			$event['company_name'] = $company['post_title'];
		}

		$event['service'] = [];
		if($event['service_id'] > 0){
			$services_class = new wcrmServices;
			$service = $services_class->get_service($event['service_id']);
			$event['service'] = $service;
		}

		header('Content-Type: application/json');
		echo json_encode($event);
		die();
	}

	public function get_events_data_json(){

		$start 			= strtotime(explode("T",GET_Request('start'))[0]);
		$month 			= date("m",$start);
		$year 			= date("Y",$start);


		$filter         = ['month' => $month, 'year' => $year, 'admin_id' => $admin_id];
		$data           = $this->get_events($filter);
		$events_data    = gArrayItem($data,'events');
		$calendar_data  =  $this->getCalendarEventsJson($month, $year, $events_data);


		header('Content-Type: application/json');
		echo $calendar_data;
		die();
	}

    public function getCalendarEventsJson($month = null, $year = null, $events = [], $extra_data = []) {
    	global $wpdb, $wcrm_admins;

    	$company_class 		= new wcrmCompanies;
    	$users_class 		= new wcrmUsers;
    	$services_class 	= new wcrmServices;

    	$events_array = [];

    	$calendar_action = gArrayItem($extra_data,'action');

        if ($month === null) $month = date('m');
        if ($year === null) $year = date('Y');


        //echo print_r_pre($events);
		// loop for one-time events
		foreach($events as $event){

			$title 		= '';
			$subject 	= gArrayItem($event,'subject');

			if(gArrayItem($event,'service_id') > 0){

			}


			$data = wcrm_get_event_data($event, $month, null, $year);

			if(gArrayItem($data,'event_id') != ''){
				array_push($events_array,$data);
			}

		}        

		if(GET_Request('debug')) echo print_r_pre($events_array);
        return json_encode($events_array);
    }

    public function get_event_detail_box(){
    	global $wcrm_admins;

		wcrm_set_admins_session();


    	$event_num 	= GET_Request('event');
    	$year 		= substr($event_num,0,4);
    	$month 		= substr($event_num,4,2);
    	$day 		= substr($event_num,6,2);
    	$id 		= substr($event_num,8,strlen($event_num)-1);


    	$event_data = $this->get_event($id);
       	$admin_id 	= gArrayItem($event_data,'admin_id');


		$data = wcrm_get_event_data($event_data, $month, $day, $year);

		//echo print_r_pre($data);

        echo '<div class="collapse show" id="eventDetail-'.$event_num.'" >';
        echo '<div class="card">';
        echo '<div class="card-header">';
        echo '<h4 class="card-title mb-0 admin'.$admin_id.'">';
        if($initials != '') echo '<span class="admin-initials admin-initials-'.$admin_id.' mr-2" >'.$initials.'</span> ';
        echo stripcslashes(wcrm_get_status_name_text(gArrayItem($event_data,'service_type')));
        echo '</h4>';
        echo '<div class="position-absolute" style="top:10px;right:15px"><a href="#" onclick="return closeEventDetail(this)" ><img src="'.wcrm_icon('close-1.svg').'" ></a></div>';
        echo '</div>';
        echo '<div class="card-body" style="background-color:#f8fdfe">';

        include(WCRM_PLUGIN_PATH.'/admin/views/events/event-detail.php');

        echo '</div></div></div>';



    	die();
    }


    public function getMiniCalendarHtml($month = null, $year = null, $events = [], $extra_data = []) {
    	global $wpdb, $wcrm_admins;

    	$calendar_action = gArrayItem($extra_data,'action');

        if ($month === null) $month = date('m');
        if ($year === null) $year = date('Y');

        $firstDayOfMonth 	= strtotime("$year-$month-01");
        $totalDays 			= date('t', $firstDayOfMonth);
        $startDay 			= date('w', $firstDayOfMonth);
        
        $calendar_html = "<table class='calendar'>";
        $calendar_html .= '<thead>';
        $calendar_html .= "<tr class='calendar-header'><th colspan='7'><div>" . date('F Y', $firstDayOfMonth) . "</div></th></tr>";
        $calendar_html .= "<tr>";
        $details_html = '';
        
        foreach ($this->daysOfWeek as $day) {
            $calendar_html .= "<th>".strtoupper($day)."</th>";
        }
        $calendar_html .= "</tr>";
        $calendar_html .= '</thead>';
        $calendar_html .= '<tbody><tr>';

        for ($i = 0; $i < $startDay; $i++) {
            $calendar_html .= "<td class='empty'></td>";
        }

        for ($day = 1; $day <= $totalDays; $day++) {
            if (($i % 7) == 0) {
                $calendar_html .= "</tr><tr>";
            }

            $cdate = date("Y-m-d",mktime(0,0,0,$month,$day,$year));

            $calendar_html .= '<td class="day';
            if( $cdate == date("Y-m-d")) $calendar_html .= ' today ';

            $num_found = 0;
            foreach($events as $data){

            	$date2 = get_event_date_from_month_year($data, $cdate);
            	$date3 = date("Y-m-d",strtotime($date2));
            	if($cdate == $date3){
            		$num_found++;
            	}
            }

            if($num_found > 2) $num_found = 'more';

            $calendar_html .= ' num_events_'.$num_found;

            $calendar_html .=  '" onclick="userClickedDate = true; wcrmCalendar.changeView(\'timeGridDay\', \''.$cdate.'\');" >';

            $calendar_html .= '<div class="event">';

            $calendar_html .= '<span class="daynum">'.$day.'</span>';
            //$calendar_html .= date("Y-m-d",mktime(0,0,0,$month,$day,$year)).' == '.date("Y-m-d");
            $calendar_html .= '</div>';
            $calendar_html .= "</td>";
            $i++;
        }

        while (($i % 7) != 0) {
            $calendar_html .= "<td class='empty'></td>";
            $i++;
        }

        $calendar_html .= "</tr></tbody></table>";



        return $calendar_html;
    }


    function getWeekHtml($start, $end, $events_data){

    	$calendar_html = '';
    	$details_html = '';

    	$calendar_html = '<div class="calendar_week">';
    	$calendar_html .= '<div class="thead">';
    	$calendar_html .= '<div class="tr">';
    	$calendar_html .= '<div class="th">&nbsp;</div>';
    	for($weekday = 0; $weekday < 7; $weekday++){
    		$calendar_html .= '<div class="th">'.$this->daysOfWeek2[$weekday].'</div>';
    	}
    	$calendar_html .= '</div>';
    	$calendar_html .= '</div>';
    	$calendar_html .= '<div class="tbody">';

    	for($hour = 0; $hour < 23; $hour++){
    		$hour_2 = ($hour < 10) ? '0'.$hour.':00' : $hour.':00';
    		$calendar_html .= '<div class="tr">';
    		$calendar_html .= '<div class="td">'.$hour_2.'</div>';
	    	for($weekday = 0; $weekday < 7; $weekday++){
	    		$calendar_html .= '<div class="td">';
	    		$calendar_html .= '<div class="event">&nbsp;</div>';
	    		$calendar_html .= '</div>';
	    	}
    		$calendar_html .= '</div>';
    	}
    	$calendar_html .= '</div>';
    	$calendar_html .= '</div>';

        return ['calendar_html' => $calendar_html, 'details_html' => $details_html];

    }



	public function add_event_autocomplete(){
		global $wpdb;

		header('Content-Type: application/json');

		$search_term 	= GET_Request('q');
	    $result 		= [];


		if(GET_Request('event_type') == 'add_inspection'){
			$services = $wpdb->get_results("SELECT * FROM wcrm_services WHERE service_num LIKE '%".$search_term."%'  LIMIT 10",ARRAY_A);
			foreach($services as $service){
				array_push($result, array('value' => $service['ID'], 'text' => 'Service Case #:'.$service['service_num'], 'name' =>'Service Case #:'.$service['service_num'],  'type' => 'service'));
			}
		}



		$args 		= ['number' => 10];
		$m_query 	= [];

		array_push($m_query,array('key' => 'wcrm_user_level', 'value' => 'admin', 'compare' => 'NOT LIKE' ));

		if($search_term != ''){
			$args['search'] = '*' . esc_attr( $search_term ) . '*';
			array_push($m_query,array('key' => 'first_name', 'value' => trim($search_term), 'compare' => 'LIKE' ));
			array_push($m_query,array('key' => 'last_name', 'value' => trim($search_term), 'compare' => 'LIKE' ));
		}


		if(count($m_query) > 0) $args['meta_query'] = array_merge(array('relation' => 'OR'), $m_query);

		$args = [
		    'search' => '*'.$search_term.'*', // Add wildcard for partial matches
		    'search_columns' => ['user_email'], // Search specifically in the email column
		    'number' => 10
		];


		$query_user = new WP_User_Query($args);	

		$users_found = $query_user->get_results();


		if(count($users_found) > 0){
			foreach($users_found as $user){
				$firstname = get_user_meta($user->ID,'first_name',true);
				$lastname = get_user_meta($user->ID,'last_name',true);

				array_push($result, array('value' => $user->ID, 'text' => 'Customer: '.$user->user_email.' - '.$firstname.' '.$lastname, 'name' => $firstname.' '.$lastname,  'type' => 'user'));
			}	
		}

		// GET COMPANIES

		$q = sanitize_text_field(GET_Request('q'));
	    $rows = $wpdb->get_results("SELECT * FROM ".$wpdb->posts." WHERE post_type = 'wcrm_companies' AND LCASE(post_title) LIKE '%".$q."%' LIMIT 10");



	    // Check if posts were found
	    foreach($rows as $row){

				array_push($result, array('value' => $row->ID, 'text' => 'Company: '.$row->post_title, 'name' => $row->post_title, 'type' => 'company'));

	    }

	    // Reset post data
	    wp_reset_postdata();

		echo wcrm_jsonEncode($result);
			


		die();
	}


}