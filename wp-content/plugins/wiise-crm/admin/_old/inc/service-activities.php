<?php


foreach($activities as $activity){
    ?>
    <div class="activity <?php echo ($activity['admin_id'] > 0) ? 'author-admin' : ' author-customer' ?> " >
        <?php 
        if($activity['action'] == 'added'){
            if($activity['admin_id'] > 0){
                $admin = get_user_by('ID',$activity['admin_id']);
                $firstname = get_user_meta($admin->ID,'first_name',true);
            }else{
                $firstname = $customer_firstname;
            }
            ?>
            <div class="row">
                <div class="col-1"><i class="fas fa-user-plus"></i></div>
                <div class="col-10">
                    <div class="row">
                        <div class="col-8">
                            <div class="action">Created by <?php echo $firstname ?></div>
                        </div>
                        <div class="col-4">
                            <div class="date"><?php echo $activity['dateadded'] ?></div>
                        </div>
                    </div>                    
                </div>
                <div class="col-1">

                </div>
            </div>
            <?php
        }elseif($activity['action'] == 'updated'){
            $admin = get_user_by('ID',$activity['admin_id']);
            $firstname = get_user_meta($admin->ID,'first_name',true);
            ?>
            <div class="row">
                <div class="col-1"><i class="fas fa-user-edit"></i></div>
                <div class="col-10">
                    <div class="row">
                        <div class="col-8">
                            <div class="action">Updated by <?php echo $firstname ?></div>
                        </div>
                        <div class="col-4">
                            <div class="date"><?php echo $activity['dateadded'] ?></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }elseif($activity['action'] == 'client_comment'){
            ?>
            <div class="row">
                <div class="col-1"><i class="fa fa-comment"></i></div>
                <div class="col-10">
                    <div class="row">
                        <div class="col-8">
                            <div class="action">Created by <?php echo $firstname ?></div>
                        </div>
                        <div class="col-4">
                            <div class="date"><?php echo $activity['dateadded'] ?></div>
                        </div>
                    </div>
                    <div class="details"><?php echo nl2br($activity['details']) ?></div>
                </div>
            </div>
            <?php
        }elseif($activity['action'] == 'admin_comment'){
            $admin = get_user_by('ID',$activity['admin_id']);
            $firstname = get_user_meta($admin->ID,'first_name',true);
            ?>
            <div class="row">
                <div class="col-1"><i class="fa fa-comment"></i></div>
                <div class="col-10">
                    <div class="row">
                        <div class="col-8">
                            <div class="action"><?php echo $firstname ?> Commented: </div>
                        </div>
                        <div class="col-4">
                            <div class="date"><?php echo $activity['dateadded'] ?></div>
                        </div>
                    </div>
                    <div class="details"><?php echo nl2br($activity['details']) ?></div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
    <?php
}