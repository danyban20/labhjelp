<?php 

class wcrmLeadGenerators{
	public function __construct(){
	}

	public function get_actions($action = ''){
		if($action == '') $action = GET_Request('action');

		if($action == 'delete-leadgenerator' && GET_Request('id') > 0){
			$this->delete_leadgenerator(GET_Request('id'));
		}elseif($action == 'get_leadgenerator_foods_json'){
			$this->get_leadgenerator_foods_json();
		}
	}

	public function post_actions($action = ''){
		if($action == '') $action = POST_Request('action');

		if($action == 'save_leadgenerator_info'){
			$this->save_leadgenerator_info();
		}elseif($action == 'save_leadgenerator_step'){
			$this->save_leadgenerator_step();
		}elseif($action == 'save_leadgenerator_question'){
			$this->save_leadgenerator_question();
		}
	}

	public function save_leadgenerator_info(){
		global $wpdb;

		$leadgen_id 		= POST_Request('leadgen_id');
		$name 					= POST_Request('name');


		$data = ['name' => $name, 
				'dateupdated' => date("Y-m-d H:i:s")
				];

		//die(print_r_pre($data));

		if($leadgen_id > 0){

			$wpdb->update('wcrm_leadgenerators',$data,['ID' => $leadgen_id]);

			$is_new = false;
			setSuccessMsg('Lead Generator Updated');
		}else{
			$data['dateadded'] = date("Y-m-d H:i:s");

			$wpdb->insert('wcrm_leadgenerators',$data);

			$leadgen_id = $wpdb->insert_id;

			$is_new = true;
			if($leadgen_id > 0){
				setSuccessMsg('Lead Generator Added');
			}else{
				setErrorMsg('An error occurred');
			}
		}



		wp_redirect(wcrm_admin_url('leadgens-edit/?id='.$leadgen_id));
		die();

	}

	public function get_leadgenerators($filter = array()){
		global $wpdb;

		$where = " 1 ";
		foreach($filter as $index => $value){
			if($index != 'per_page' && $index != 'pgnum' && $index != 'return_total'){
				$where .= " AND ".$index." = '".$value."' ";	
			}
			
		}
		
		$leadgenerators = $wpdb->get_results("SELECT * FROM wcrm_leadgenerators WHERE ".$where." ORDER BY dateadded DESC",ARRAY_A);
		for($i = 0; $i < count($leadgenerators); $i++){
			$leadgenerators[$i]['name'] = stripslashes($leadgenerators[$i]['name']);
		}

		return $leadgenerators;
	}

	public function get_leadgenerator($id = 0){
		global $wpdb;

		$leadgenerator = $wpdb->get_row("SELECT * FROM wcrm_leadgenerators WHERE ID = ".intval($id), ARRAY_A);
		if(gArrayItem($leadgenerator,'ID') > 0){
			$leadgenerator['name'] = stripslashes($leadgenerator['name']);
		}

		return $leadgenerator;
	}
	public function get_leadgenerator_by_post($id = 0){
		global $wpdb;

		$leadgenerator = $wpdb->get_row("SELECT * FROM wcrm_leadgenerators WHERE post_id = ".intval($id), ARRAY_A);
		if(gArrayItem($leadgenerator,'ID') > 0){
			$leadgenerator['name'] = stripslashes($leadgenerator['name']);
		}

		return $leadgenerator;
	}
	public function get_leadgenerator_by_slug($slug){
		global $wpdb;

		$leadgenerator = $wpdb->get_row("SELECT * FROM wcrm_leadgenerators WHERE url_slug = '".$slug."' ", ARRAY_A);
		if(gArrayItem($leadgenerator,'ID') > 0){
			$leadgenerator['name'] = stripslashes($leadgenerator['name']);
		}

		return $leadgenerator;
	}

	###########################################################
	// STEPS
	###########################################################


	public function get_steps($leadgen_id = 0){
		global $wpdb;

		$steps = $wpdb->get_results("SELECT * FROM wcrm_leadgens_steps WHERE leadgen_id = ".$leadgen_id." ORDER BY orderno ASC LIMIT 100 ",ARRAY_A);
		if($steps) return $steps;
		else return array();
	}

	public function get_step($id = 0){
		global $wpdb;

		$step = $wpdb->get_row("SELECT * FROM wcrm_leadgens_steps WHERE ID = ".intval($id), ARRAY_A);
		if(gArrayItem($step,'ID') > 0){
			$step['name'] = stripslashes($step['name']);
		}

		return $step;
	}


	public function save_leadgenerator_step(){
		global $wpdb;

		$leadgen_id 		= POST_Request('leadgen_id');
		$step_id 			= POST_Request('step_id');
		$name 				= POST_Request('name');
		$version 			= POST_Request('version');




		$data = ['name' => $name, 
				'leadgen_id' => $leadgen_id
				];


		if($version == 'new'){
			$data['html'] = POST_Request('formHTML');
		}

		//die(print_r_pre($data));

		if($step_id > 0){

			$wpdb->update('wcrm_leadgens_steps',$data,['ID' => $step_id]);

			$is_new = false;
			setSuccessMsg('Lead Generator Step Updated');
		}else{

			$wpdb->insert('wcrm_leadgens_steps',$data);

			$step_id = $wpdb->insert_id;

			$is_new = true;
			if($step_id > 0){
				setSuccessMsg('Lead Generator Step Added');
			}else{
				setErrorMsg('An error occurred');
			}
		}

		wp_redirect(wcrm_admin_url('leadgens-edit-step/?step='.$step_id));
		die();

	}


	###########################################################
	// QUESTIONS
	###########################################################

	public function get_questions($filter = []){
		global $wpdb;

		$where = " 1 ";

		if(gArrayItem($filter,'leadgen_id') > 0) $where .= " AND leadgen_id = ".$filter['leadgen_id'];

		$total_questions = gArrayItem($wpdb->get_row("SELECT COUNT(*) as total_questions FROM wcrm_leadgens_questions WHERE ".$where." ",ARRAY_A),"total_questions");

		$questions = [];
		if($total_questions > 0){

			$questions = $wpdb->get_results("SELECT * FROM wcrm_leadgens_questions WHERE ".$where." ORDER BY dateadded DESC",ARRAY_A);
			for($i = 0; $i < count($questions); $i++){
			}
		}

		return ['questions' => $questions, 'total_questions' => $total_questions];

	}

	public function get_question($id = 0){
		global $wpdb;

		$question = $wpdb->get_row("SELECT * FROM wcrm_leadgens_questions WHERE ID = ".intval($id), ARRAY_A);
		if(gArrayItem($question,'ID') > 0){
			$question['question'] = stripslashes($question['question']);
		}

		return $question;
	}


	public function save_leadgenerator_question(){
		global $wpdb;

		$question_id 		= POST_Request('question_id');
		$step_id 			= POST_Request('step_id');
		$question 			= POST_Request('question');
		$answer_type 		= POST_Request('answer_type');

		$choice_label 		= POST_Request('choice_label');
		$choice_value		= POST_Request('choice_value');
		$choices 			= [];

		for($i = 0; $i < count($choice_label); $i++){
			array_push($choices,['label' => $choice_label[$i], 'value' => $choice_value[$i]]);
		}

		$data = ['question' => $question, 
				'step_id' => $step_id,
				'answer_type' => $answer_type,
				'choices' => json_encode($choices)
				];

		//die(print_r_pre($data));

		if($question_id > 0){

			$wpdb->update('wcrm_leadgens_questions',$data,['ID' => $question_id]);

			$is_new = false;
			setSuccessMsg('Lead Generator Question Updated');
		}else{

			$wpdb->insert('wcrm_leadgens_questions',$data);

			$question_id = $wpdb->insert_id;

			$is_new = true;
			if($question_id > 0){
				setSuccessMsg('Lead Generator Question Added');
			}else{
				setErrorMsg('An error occurred');
			}
		}

		wp_redirect(wcrm_admin_url('leadgens-edit-question/?question='.$question_id));
		die();

	}



	public function get_leadgenerator_foods_json(){
		$leadgen_id = GET_Request('leadgen_id');

		$foods = $this->get_leadgenerator_foods($leadgen_id);

		header('Content-Type: application/json; charset=utf-8');
		echo json_encode(['status' => 1, 'data' => $foods]);

	}



	public function delete_leadgenerator($id = 0){
		global $wpdb;

		$wpdb->delete('wcrm_leadgenerators',['ID' => $id]);

		setSuccessMsg('Apartment Deleted Successfully');
		wp_redirect(wcrm_admin_url('leadgenerators'));
		die();
	}

}