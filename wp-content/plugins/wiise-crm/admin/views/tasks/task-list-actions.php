                                <div class="dropdown">
                                    <button class="btn btn-plain dropdown-toggle btn-sm pl-0 pr-0" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-ellipsis-v"></i></button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <a class="dropdown-item" href="<?php echo wcrm_admin_url('tasks/details').'?id='.$task_number ?>" >Details</a>
                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateTaskDetailsModal<?php echo $task['ID']?>"  >Edit Details</a>
                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateTaskDescriptionModal<?php echo $task['ID']?>" >Edit Description</a>
                                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#updateCustomerModal<?php echo $task['ID']?>" >Edit Customer</a>
                                        <a class="dropdown-item btnMarkUnread" data-task_id="<?php echo $task_id ?>" href="#"  <?php echo ($task['is_read'] == 0) ? 'style="display:none"' : '' ?>  >Mark Unread</a>
                                        <hr class="mb-1 mt-1">
                                        <a class="dropdown-item btnArchiveTask" data-task_id="<?php echo $task_id ?>" href="#"  >Archive</a>
                                        <a class="dropdown-item btnForceDeleteTask" data-task_id="<?php echo $task_id ?>" href="#"  >Delete Permanently</a>
                                    </div>
                                </div>     
