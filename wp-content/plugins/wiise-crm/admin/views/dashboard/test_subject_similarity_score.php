<h2 class="pg_title">Subject Similarity Score Checker</h2>
<?php 

if(POST_Request('wcrm_action') == 'test_subject_similarity_score'){
      $subject1 = POST_Request('subject1') ;
      $subject2 = POST_Request('subject2') ;
      $score = wcrm_subject_similarity_score($subject1, $subject2);

      if($score > 60){
        echo '<div class="alert alert-success">The similarity score is '.$score.'/100. It passes</div>';
      }else{
        echo '<div class="alert alert-warning ">The similarity score is '.$score.'/100. It fails.</div>';

      }

}
?> 
<div class="row">
  <div class="col-md-6 pt-4 ">
    <form method="post">
      <input type="hidden" name="wcrm_action" value="test_subject_similarity_score">
      <div class="form-group">
        <input type="text" name="subject1" class="form-control form-control-sm" value="<?php echo stripslashes(POST_Request('subject1')) ?>" placeholder="Subject 1">
      </div>
      <div class="form-group">
        <input type="text" name="subject2"class="form-control form-control-sm" value="<?php echo stripslashes(POST_Request('subject2')) ?>" placeholder="Subject 2">
      </div>
      <div class="form-group">
        <button type="submit" class="btn btn-primary btn-sm">Check</button>
      </div>
    </form>  
  </div>
</div>