                    <div class="activity-action" id="wall_action" >
                        <div class="action-btn">
                            <div>
                                <button data-toggle="openWriteComment" data-target="#wall_write_email_reply" class="btn btn-secondary">Add Email Reply</button>
                                <div class="dropdown">
                                    <a href="#" class="pt-1 pb-1 pl-0 pr-0 dropdown-toggle btn-sm" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/more-vertical-2.svg" ></a>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item"  href="#" data-toggle="openWriteComment" data-target="#wall_write_email_reply">Add Email Reply</a>
                                        <a class="dropdown-item"  href="#" data-toggle="openWriteComment" data-target="#wall_write_comment">Add Content</a>
                                        <?php echo $action_dropdown ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="collapse detailSubReply ml-0" id="wall_write_email_reply" data-parent_id="0">
                            <div class="card mb-0">
                                <div class="card-header position-relative">
                                    <h4 class="card-title mb-0">Add Email Reply</h4>
                                    <div class="position-absolute" style="top:10px;right:10px"><a href="#" data-toggle="closeWriteComment" data-target="#wall_action"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                                </div>
                                <div class="card-body">                    
                                    <form method="post">
                                        <input type="hidden" name="wcrm_action" value="save_task_email_reply">
                                        <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                                        <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                                        <input type="hidden" name="parent_id" value="">
                                        <div class="form-group">
                                            <textarea name="comments" class="form-control form-control-sm bg-white" style="min-height: 150px;"></textarea>
                                        </div>
                                        <?php 
                                       display_send_email_to_customer($task);
                                        ?>
                                        <div class="mt-0">
                                            <button class="btn btn-primary btn-sm" >Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="collapse detailSubReply ml-0" id="wall_write_comment" data-parent_id="0">
                            <div class="card mb-0">
                                <div class="card-header position-relative">
                                    <h4 class="card-title mb-0">Write Content</h4>
                                    <div class="position-absolute" style="top:10px;right:10px"><a href="#" data-toggle="closeWriteComment" data-target="#wall_action"><img src="<?php echo wcrm_plugins_url() ?>admin/images/icon/close-1.svg" ></a></div>
                                </div>
                                <div class="card-body">                    
                                    <form method="post">
                                        <input type="hidden" name="wcrm_action" value="save_task_comment">
                                        <input type="hidden" name="task_id" value="<?php echo $task_id ?>" >
                                        <input type="hidden" name="active_date" value="<?php echo $active_date ?>" >
                                        <input type="hidden" name="parent_id" value="">
                                        <div class="form-group">
                                            <textarea name="comments" class="form-control form-control-sm bg-white" style="min-height: 150px;"></textarea>
                                        </div>
                                        <?php 
                                        display_send_email_to_assignee($task);
                                        ?>
                                        <div class="mt-0">
                                            <button class="btn btn-primary btn-sm" >Submit</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
