<?php 
$question 		= gArrayItem($leadgen_question,'question');
$answer_type 	= gArrayItem($leadgen_question,'answer_type');
$choices 		= gArrayItem($leadgen_question,'choices');
$choice_value 	= gArrayItem($leadgen_question,'choice_value');
$choice_label 	= gArrayItem($leadgen_question,'choice_label');
$positon 		= intval(gArrayItem($leadgen_question,'position'));

$visibility  	= gArrayItem($leadgen_question,'visibility');

if(!is_array($choice_value)) $choice_value = [];
if(!is_array($choice_label)) $choice_label = [];



$is_new = false;
if($question == ''){
	$is_new = true;
}

if($question_num > 0){
	$subtitle = 'Edit';
}else{
	$subtitle = 'Add New';
}
 
?>

<div class="p-2 border mb-1 rounded-2">
	<div class="form-group">
		<label>Question</label>
		<input type="text" name="question[]" class="form-control form-control-sm question_input"value="<?php echo $question ?>" required>
	</div>
	<div class="form-group">
		<label>Answer Type</label>
		<select name="answer_type[]" class="answer_type form-control form-control-sm w-auto" onchange="wcrm_ChangeAnswerType(this)" >
			<option value="single_text" <?php echo ($answer_type == 'single_text') ? 'selected' : '' ?> >Single-line Text</option>
			<option value="multiline_text" <?php echo ($answer_type == 'multiline_text') ? 'selected' : '' ?> >Multi-line Text</option>
			<option value="single_choice" <?php echo ($answer_type == 'single_choice') ? 'selected' : '' ?> >Single Choice</option>
			<option value="multiple_choice" <?php echo ($answer_type == 'multiple_choice') ? 'selected' : '' ?> >Multiple Choice</option>
		</select>
	</div>
	<div class="form-group choices_wrap" <?php if($answer_type != 'single_choice' && $answer_type  != 'multiple_choice' ) echo 'style="display:none"' ?> >
		<div class="form-group">
			<label>Choices</label>
			<textarea name="choices[]" class="form-control form-control-sm" style="height: 100px;" ><?php echo stripcslashes($choices) ?></textarea>
			<div><em style="font-size:11px;line-height:1.1">Enter 1 choice per line. To show different label and value, you can separate them by "|". <br> Ex: red | Red</em></div>
		</div>
	</div>
	<?php 
	if(gArrayItem($prev_step,'ID') > 0){
		$prev_questions = json_decode(gArrayItem($prev_step,'questions'),true);
		if(!is_array($prev_questions)) $prev_questions = [];
		$num_choices = 0;
		foreach($prev_questions as $prev_question){
			if(gArrayItem($prev_question,'answer_type') == 'single_choice' || gArrayItem($prev_question,'answer_type') == 'multiple_choice') $num_choices++; 
		}
		if($num_choices > 0){
			?>
			<div class="form-group">
				<label>Visibility Condition</label>
				<select name="visibility_condition[]" class="form-control form-control-sm" onchange="wcrm_ChangeVisibility(this)" style="width:100px" >
					<option value="none">None</option>
					<option value="show">Show</option>
					<option value="hide">Hide</option>
				</select>
			</div>
			<div class="visibility_wrap"  <?php if($visibility != 'show' && $visibility  != 'hide' ) echo 'style="display:none"' ?>>
				<div class="form-group">
					<label>If Question: </label>
					<select name="question_cond[]" class="form-control form-control-sm" onchange="wcrm_ChangeQuestionCond(this)">
						<?php 
						$qnum = 1;
						foreach($prev_questions as $prev_question){
							$q 		= gArrayItem($prev_question,'question');
							?>
							<option value="<?php echo $q ?>" data-qnum="<?php echo $qnum ?>" ><?php echo $q ?></option>
							<?php
							$qnum ++; 
						}
						?>
					</select> 
					<span> = </span>
					<select name="question_cond_ans[]" >
						<?php 
						$qnum = 1;
						foreach($prev_questions as $prev_question){
							$q 			= gArrayItem($prev_question,'question');
							$q_choices 	= explode("\n",gArrayItem($prev_question,'choices'));
							foreach($q_choices as $qc){
								?>
								<option value="<?php echo $qc ?>" data-qnum="<?php echo $qnum ?>" ><?php echo stripcslashes($qc) ?></option>
								<?php
							}
							$qnum ++; 
						}
						?>
					</select>
				</div>
			</div>
			<?php 
		}
	}
	?>
</div>
