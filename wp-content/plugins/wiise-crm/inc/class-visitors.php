<?php 

class wcrmVisitors{

	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == 'delete_customer' && GET_Request('id') > 0){
			$this->delete_visitor(GET_Request('id'));
		}elseif($action == 'visitors_autocomplete'){
			$this->visitors_autocomplete();
		}
	}

	public function post_actions($action = ''){
		if($action == 'save_visitor'){
			$this->save_visitor();
		}
	}



	public function get_visitors($filter = []){
		global $wpdb;

		$per_page 	= (gArrayItem($filter,'per_page') > 0) ? $filter['per_page'] : 50;
		$pgnum 		= (gArrayItem($filter,'pgnum') > 0) ? $filter['pgnum'] : 1;
		$offset 	= ($pgnum - 1) * $per_page;

		$order_by 		= 'date_visit';
		$order_by_pos 	= 'DESC';
		$where 			= "1 ";

		if(gArrayItem($filter,'srch') != ''){
			$where .= "  user_ip LIKE '%".$filter['srch']."%'  ";
		}


		if(intval(gArrayItem($filter,'admin_id')) > 0){
			$where .= " AND admin_id = ".$filter['admin_id']." ";
		}

		$today = date('Y-m-d');
		$week_start = date('Y-m-d',strtotime('last Sunday'));
		$week_end 	= date('Y-m-d', strtotime('sunday this week'));

		if(gArrayItem($filter,'today_only') == 1 || gArrayItem($filter,'filter') == 'new'){
			$where .= " AND date_visit >= '".$today." 00:00:00' AND date_visit <= '".$today." 23:59:59' ";
		}elseif(gArrayItem($filter,'active_only') == 1){
			$where .= " AND date_visit >= '".date("Y-m-d H:i:s",strtotime("-15 Minutes"))."' ";
		}elseif(gArrayItem($filter,'this_week_only') == 1){
			$where .= " AND date_visit >= '".$week_start." 00:00:00' AND date_visit <= '".$week_end." 23:59:59' ";
		}

		$total_visitors = gArrayItem($wpdb->get_row("SELECT COUNT(DISTINCT(user_ip)) as total_visitors FROM wcrm_visitors WHERE ".$where,ARRAY_A),'total_visitors');

		$visitors = [];
		if(gArrayItem($filter,'total_only') != 1 && $total_visitors > 0){
			$visitors = $wpdb->get_results("SELECT * FROM wcrm_visitors WHERE ".$where." GROUP BY user_ip ORDER BY ".$order_by." ".$order_by_pos."  LIMIT ".$per_page." OFFSET ".$offset,ARRAY_A);
		}

		return ['total_visitors' => $total_visitors, 'visitors' => $visitors];
	}




	public function delete_visitor($visitor_id = 0){
		global $wpdb;

		$wpdb->delete('wcrm_visitors',['ID' => $visitor_id]);
		setSuccessMsg('Visitor Deleted Successfully');
		wp_redirect(wcrm_admin_url('admin'));
	}


}