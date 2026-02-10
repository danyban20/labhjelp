<div class="wcrm_Step">
	<input type="hidden" name="action" value="wiise_crm_save_lead_gen_step">
	<h3>Step</h3>
	<div class="form-wrap">
		<div class="form-group">
			<label>Step Name</label>
			<input name="step_name" class="form-control d-inline" value="<?php echo gArrayItem($leadgen_step,'name') ?>"  required > 
		</div>
	</div>
	<hr>
	<div class="row">
		<div class="col-md-6">
			<h3>Questions</h3>
			<div class="border p-3">
				<ul class="questions" id="questions_wrap">
					<?php
					$questions = json_decode(gArrayItem($leadgen_step,'questions'),true);
					if(!is_array($questions)) $questions = [];

					//echo print_r_pre($questions);

					$question_num = 0;
					foreach($questions as $leadgen_question){
						//echo print_r_pre($leadgen_question);
						?>
						<li><?php include('lead_gen-form-question.php'); ?></li>
						<?php
						$question_num++;
					}

					?>
				</ul>
				<div><button type="button" class="btn btn-sm btn-secondary p-2 btnAddQuestion">Add Question</button></div>
			</div>
		</div>
	</div>

	<p class="mt-4"><button type="submit" style="vertical-align: top" class="btn btn-primary">Save</button></p>

</div>


<div id="addQuestionTemplate" style="display:none">
	<?php 
	$leadgen_question = []; 
	include('question.php'); 
	?>
</div>

<?php 
global $wiise_footer_scripts;
ob_start();
?>

<script type="text/javascript">
	var question_num = 0;
	function wcrm_AddChoice(obj){
		step = jQuery(obj).attr('data-step');
		question = jQuery(obj).attr('data-question');
		html = '<tr>';
		html += '<td class="p-1"><input type="text" name="questions['+question_num+'][choice_value][]" class="form-control form-control-sm" value="" ></td>';
		html += '<td class="p-1"><input type="text" name="questions['+question_num+'][choice_label][]" class="form-control form-control-sm" value="" ></td>';
		html += '<td class="p-1"><a href="#" onclick="return wcrm_DeleteChoice(this)"><i class="fa fa-times"></i></a></td>';
		html += '</tr>';

		question_num++;
		jQuery(obj).closest('table').find('tbody').append(html);
	}
	function wcrm_DeleteChoice(obj){
		if(confirm('Remove choice?')){
			jQuery(obj).parent().parent().remove();
		}
	}
	function wcrm_ChangeAnswerType(obj){
		val = jQuery(obj).val();
		if(val == 'single_choice' || val == 'multiple_choice'){
			jQuery(obj).closest('li').find('.choices_wrap').show();
		}else{
			jQuery(obj).closest('li').find('.choices_wrap').hide();
		}
	}
	function wcrm_ChangeVisibility(obj){
		val = jQuery(obj).val();
		if(val == 'show' || val == 'hide'){
			jQuery(obj).closest('li').find('.visibility_wrap').show();
		}else{
			jQuery(obj).closest('li').find('.visibility_wrap').hide();
		}
	}
	jQuery(document).ready(function (){
		let $ = jQuery.noConflict();
		$('.btnAddQuestion').click(function (){
			html = $('#addQuestionTemplate').html();
			$('#questions_wrap').append('<li>'+html+'</li>');
		});
	});

</script>

<?php 
$wiise_footer_scripts .= ob_get_clean();
