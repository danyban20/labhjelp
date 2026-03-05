<?php
$filter             = ['per_page' => 1, 'pgnum' => 1, 'return_total' => 1,'total_only' =>1];

$filter2 = $filter;
$filter2['read_status'] = 'unread';
$unread_inbox           = $this->tasks_class->get_inbox($filter2);
$total_unread = intval(gArrayItem($unread_inbox,'total_rows'));

$logged_user_level = wcrm_get_logged_user_level();
?>
        <!-- HEADER MOBILE-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-mobile__bar">
                <div class="container-fluid">
                    <div class="header-mobile-inner">
                        <a class="logo" href="index.html">
                            Wiise CRM
                        </a>
                        <button class="hamburger hamburger--slider" type="button">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <nav class="navbar-mobile">
                <div class="container-fluid">
                    <ul class="navbar-mobile__list list-unstyled">
                        <li class="has-sub">
                            <a class="js-arrow <?php echo (strpos($admin_file,'dashboard') !== false) ? 'open' : '' ?>" href="#">
                                <img src="<?php echo wcrm_plugins_url().'admin/images/icon/dashboard.svg' ?>" class="icon" >Dashboard</a>
                            <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                <li>
                                    <a href="<?php echo wcrm_admin_url('dashboard') ?>" class=" <?php echo ($admin_file == 'dashboard') ? 'active' : '' ?>"  >Dashboard</a>
                                </li>
                                <li>
                                    <a href="<?php echo wcrm_admin_url('dashboard/inbox') ?>" class=" <?php echo ($admin_file == 'dashboard/inbox') ? 'active' : '' ?>"  >Inbox <span class="badge badge-info p-1 btn-primary"><?php echo $total_unread ?></span></a>
                                </li>
                            </ul>
                        </li>
                        <?php 
                        if(in_array($logged_user_level,['superadmin','developer','admin','manager','contact'],true)){
                            ?>
                            <li class="has-sub">
                                <a class="js-arrow <?php echo (strpos($admin_file,'tasks') !== false) ? 'open' : '' ?> " href="#">
                                    <img src="<?php echo wcrm_plugins_url().'admin/images/icon/calendar.svg' ?>" class="icon" > Tasks</a>
                                <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                    <?php 
                                    if(in_array($logged_user_level,['superadmin','developer','admin','manager'],true)){
                                        ?>
                                        <li>
                                            <a href="#" class="btnAddTask" >Add New Task</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('tasks/list') ?>" class=" <?php echo ($admin_file == 'tasks/list') ? 'active' : '' ?>"  >All Tasks</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('tasks/list').'?admin_id='.get_current_user_id() ?>" class=" <?php echo ($admin_file == 'tasks/list' && GET_Request('admin_id' == get_current_user_id())) ? 'active' : '' ?>"  >My Tasks</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('tasks/calendar') ?>" class=" <?php echo ($admin_file == 'tasks/calendar') ? 'active' : '' ?>"  >Calendar</a>
                                        </li>
                                    <?php }else{
                                        ?>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('tasks/list') ?>" class=" <?php echo ($admin_file == 'tasks/list') ? 'active' : '' ?>"  >All Tasks</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('tasks/calendar') ?>" class=" <?php echo ($admin_file == 'tasks/calendar') ? 'active' : '' ?>"  >Calendar</a>
                                        </li>
                                        <?php
                                    }
                                    ?>
                                </ul>
                            </li>
                            <?php 
                        }
                        if(in_array($logged_user_level,['superadmin','developer','admin','manager'],true)){
                            ?>
                            <li class="has-sub">
                                <a class="js-arrow <?php echo (strpos($admin_file,'marketing') !== false) ? 'open' : '' ?>" href="<?php echo wcrm_admin_url('marketing/lists') ?>">
                                    <img src="<?php echo wcrm_plugins_url().'admin/images/icon/customers.svg' ?>" class="icon" >  Marketing</a>
                                    <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('marketing/lists') ?>" class=" <?php echo ($admin_file == 'tasks/list') ? 'active' : '' ?>"  >All List</a>
                                        </li>
                                        <li>
                                           <a href="<?php echo wcrm_admin_url('marketing/contacts') ?>" class=" <?php echo ($admin_file == 'tasks/contacts') ? 'active' : '' ?>"  >Contacts</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('marketing/audiences') ?>" class=" <?php echo ($admin_file == 'tasks/audiences') ? 'active' : '' ?>"  >Audience</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('marketing/campaigns') ?>" class=" <?php echo ($admin_file == 'tasks/campaigns') ? 'active' : '' ?>"  >Campaigns</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('marketing/campaign_templates') ?>" class=" <?php echo ($admin_file == 'tasks/campaign_templates') ? 'active' : '' ?>"  >Campaign Templates</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('marketing/leadgenerators') ?>" class=" <?php echo ($admin_file == 'marketing/leadgenerators') ? 'active' : '' ?>"  >Lead Generators</a>
                                        </li>
                                    </ul>
                            </li>
                            <li class="has-sub">
                                <a class="js-arrow <?php echo (strpos($admin_file,'leadgens') !== false) ? 'open' : '' ?>" href="<?php echo wcrm_admin_url('leadgens') ?>">
                                    <img src="<?php echo wcrm_plugins_url().'admin/images/icon/customers.svg' ?>" class="icon" >  Lead Generators</a>
                                    <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('leadgens/add') ?>" class=" <?php echo ($admin_file == 'leadgens/add') ? 'active' : '' ?>" >Add New</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('leadgens') ?>" class=" <?php echo ($admin_file == 'leadgens/list') ? 'active' : '' ?>"  >All Generators</a>
                                        </li>
                                    </ul>
                            </li>
                            <li class="has-sub">
                                <a class="js-arrow <?php echo (strpos($admin_file,'products') !== false) ? 'open' : '' ?>" href="<?php echo wcrm_admin_url('products/list') ?>">
                                    <img src="<?php echo wcrm_plugins_url().'admin/images/icon/products.svg' ?>" class="icon" >  Products</a>
                                    <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('products/add') ?>" class=" <?php echo ($admin_file == 'products/add') ? 'active' : '' ?>" >Add Product</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('products') ?>" class=" <?php echo ($admin_file == 'products/list') ? 'active' : '' ?>"  >All Products</a>
                                        </li>
                                    </ul>
                            </li>
                            <li class="has-sub">
                                <a class="js-arrow <?php echo (strpos($admin_file,'customers') !== false) ? 'open' : '' ?>" href="<?php echo wcrm_admin_url('customers/list') ?>">
                                    <img src="<?php echo wcrm_plugins_url().'admin/images/icon/customers.svg' ?>" class="icon" >  Customers</a>
                                    <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('customers/add') ?>" class=" <?php echo ($admin_file == 'customers/add') ? 'active' : '' ?>" >Add New Customer</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('customers') ?>" class=" <?php echo ($admin_file == 'customers/list') ? 'active' : '' ?>"  >All Customers</a>
                                        </li>
                                        <?php if(in_array($logged_user_level,['superadmin','developer','admin'],true)){ ?>
                                            <li>
                                                <a href="<?php echo wcrm_admin_url('companies') ?>" class=" <?php echo ($admin_file == 'companies') ? 'active' : '' ?>"  >All Companies</a>
                                            </li>
                                        <?php } ?>
                                    </ul>
                            </li>

                            <li class="">
                                <a class="" href="<?php echo wcrm_admin_url('admins') ?>">
                                    <img src="<?php echo wcrm_plugins_url().'admin/images/icon/admin_accounts.svg' ?>" class="icon" >  Admin Accounts</a>
                            </li>
                            <li class="has-sub">
                                <a class="js-arrow <?php echo (strpos($admin_file,'settings') !== false) ? 'open' : '' ?>" href="<?php echo wcrm_admin_url('settings/list') ?>">
                                    <img src="<?php echo wcrm_plugins_url().'admin/images/icon/settings.svg' ?>" class="icon" >  Settings</a>
                                    <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('settings') ?>" class=" <?php echo ($admin_file == 'settings' || $admin_file == 'settings/general') ? 'active' : '' ?>"  >General Settings</a>
                                        </li>
                                       <?php if(in_array($logged_user_level,['superadmin','developer'],true)){ ?>                                
                                            <li>
                                                <a href="<?php echo wcrm_admin_url('settings/login_page') ?>" class=" <?php echo ($admin_file == 'settings/login_page') ? 'active' : '' ?>" >Login Page</a>
                                            </li>
                                            <?php 
                                        }
                                        ?>

                                        <li>
                                            <a href="<?php echo wcrm_admin_url('settings/services_types') ?>" class=" <?php echo ($admin_file == 'settings/services_types') ? 'active' : '' ?>" >Services Types</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('settings/email-templates') ?>" class=" <?php echo (strpos($admin_file,'settings/email-template') !== false) ? 'active' : '' ?>" >Email Templates</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo wcrm_admin_url('settings/filemanager') ?>" class=" <?php echo ($admin_file == 'settings/filemanager') ? 'active' : '' ?>" >File Manager</a>
                                        </li>
                                    </ul>
                            </li>
                            <?php 
                        }
                        ?>
                        <li class="has-sub">
                            <a href="#" class="btnLogout"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/log-out.svg' ?>" class="icon" > Log Out</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <!-- END HEADER MOBILE-->
