    <div class="collapse" id="detail<?php echo $activity_2['ID'] ?>" data-parent_id="<?php echo $activity_2['ID'] ?>">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0 <?php echo (gArrayItem($activity_2,'admin_id') > 0) ? ' admin ' : '' ?>">
                    <span class="admin-initials <?php echo 'admin-initials-'.gArrayItem($activity_2,'admin_id') ?> "><?php echo substr(gArrayItem($tmp_data,'firstname'),0,1).substr(gArrayItem($tmp_data,'lastname'),0,1) ?></span> <?php echo $tmp_data['title_2'] ?>
                </h4>
                <div class="position-absolute" style="top:10px;right:15px"><a href="#" data-toggle="closeDetail" ><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
            </div>
            <div class="card-body activity_detail_box">
                <?php //echo print_r_pre($activity_2) ?>
                <div class="timestamp text-right"><?php echo gArrayItem($tmp_data,'firstname').' '.gArrayItem($tmp_data,'lastname').' | '.date("d-m-Y H:i",strtotime($activity_2['dateadded'])) ?></div>
                <div class="details"><?php echo $tmp_data['details'] ?></div>
                <div class="action-btn">
                    <div>
                        <button data-toggle="openWriteComment" data-target="#detailReply<?php echo $activity_2['ID'] ?>" class="btn btn-secondary">Add Comment</button>
                        <div class="dropdown">
                            <a href="#" class="pt-1 pb-1 pl-0 pr-0 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/more-vertical-2.svg" ></a>
                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                <a class="dropdown-item"  href="#" data-toggle="openWriteComment" data-target="#detailReply<?php echo $activity_2['ID'] ?>">Comment</a>
                                <?php echo $action_dropdown ?>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="collapse detailSubReply ml-0" id="detailReply<?php echo $activity_2['ID'] ?>" data-parent_id="<?php echo $activity_2['ID'] ?>">
                    <div class="card">
                        <div class="card-header position-relative">
                            <h4 class="card-title mb-0">Write Comment</h4>
                            <div class="position-absolute" style="top:10px;right:10px"><a href="#" data-toggle="closeWriteComment" data-target="#detail<?php echo $activity_2['ID'] ?>"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                        </div>
                        <div class="card-body">                    
                            <form method="post">
                                <input type="hidden" name="wcrm_action" value="save_service_comment">
                                <input type="hidden" name="service_id" value="<?php echo $service_id ?>" >
                                <input type="hidden" name="parent_id" value="<?php echo $activity_2['comment_parent_id'] ?>">
                                <div class="form-group">
                                    <textarea name="comments" class="form-control form-control-sm bg-white" style="min-height: 150px;"></textarea>
                                </div>
                                <p><input type="checkbox" name="send_email" value="1" checked> Send Email to Customer</p>
                                <div class="mt-4">
                                    <button class="btn btn-primary" >Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
