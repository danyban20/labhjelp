<?php
$filter             = ['per_page' => 1, 'pgnum' => 1, 'return_total' => 1,'total_only' =>1];

$filter2 = $filter;
$filter2['read_status'] = 'unread';
$unread_inbox           = $this->tasks_class->get_inbox($filter2);
$total_unread = intval(gArrayItem($unread_inbox,'total_rows'));

$logged_user_level = wcrm_get_logged_user_level();
?>
<!-- MENU SIDEBAR-->
<aside class="menu-sidebar d-none d-lg-block" style="overflow: visible; z-index: 9;">
    <div class="logo">
        <a href="#">
           <img src="<?php echo wcrm_plugins_url().'admin/images/wiise-crm-logo.png' ?>" id="site_logo" >
            </a>
    </div>
    <div class="menu-sidebar__content <?php /*js-scrollbar1*/ ?>">
        <nav class="navbar-sidebar">
            <ul class="list-unstyled navbar__list navbar-1">
                <li class="has-sub <?php echo (strpos($admin_file,'dashboard') !== false) ? 'active' : '' ?>">
                    <a href="<?php echo wcrm_admin_url('dashboard') ?>" ><img src="<?php echo wcrm_plugins_url().'admin/images/icon/dashboard.svg' ?>" class="icon" > Dashboard</a>
                    <i class="js-arrow fa  <?php echo (strpos($admin_file,'dashboard') !== false) ? 'open' : '' ?>"></i>
                    <ul class="list-unstyled navbar__sub-list js-sub-list"   >
                        <li>
                            <a href="<?php echo wcrm_admin_url('dashboard') ?>" class=" <?php echo ($admin_file == 'dashboard') ? 'active' : '' ?>"  >Dashboard</a>
                        </li>
                        <li>
                            <a href="<?php echo wcrm_admin_url('dashboard/inbox') ?>" class=" <?php echo ($admin_file == 'dashboard/inbox') ? 'active' : '' ?>"  >Inbox <span class="badge badge-info p-1 btn-primary"><?php echo $total_unread ?></span></a>
                        </li>
                        <li>
                            <a href="<?php echo wcrm_admin_url('dashboard/email-contacts') ?>" class=" <?php echo ($admin_file == 'dashboard/email-contacts') ? 'active' : '' ?>"  >Email Contacts</a>
                        </li>
                    </ul>
                </li>
                <?php 
                if(in_array($logged_user_level,['superadmin','developer','admin','manager','contact'],true)){
                    ?>
                    <li class="has-sub <?php echo (strpos($admin_file,'tasks') !== false) ? 'active' : '' ?>">
                        <?php 
                        if(in_array($logged_user_level,['superadmin','developer','admin','manager'],true)){
                            ?>
                            <a href="<?php echo wcrm_admin_url('tasks/list') ?>"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/calendar.svg' ?>" class="icon" > Task Manager</a>
                            <i class="js-arrow fa  <?php echo (strpos($admin_file,'tasks') !== false) ? 'open' : '' ?>"></i>
                            <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'tasks') !== false) ? 'style="display:block"' : '' ?> >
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
                            </ul>
                        <?php }else{ ?>
                            <a href="<?php echo wcrm_admin_url('tasks/list') ?>"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/calendar.svg' ?>" class="icon" > Task Manager</a>
                            <i class="js-arrow fa  <?php echo (strpos($admin_file,'tasks') !== false) ? 'open' : '' ?>"></i>
                            <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'tasks') !== false) ? 'style="display:block"' : '' ?> >
                                <li>
                                    <a href="<?php echo wcrm_admin_url('tasks/list') ?>" class=" <?php echo ($admin_file == 'tasks/list') ? 'active' : '' ?>"  >All Tasks</a>
                                </li>
                                <li>
                                    <a href="<?php echo wcrm_admin_url('tasks/calendar') ?>" class=" <?php echo ($admin_file == 'tasks/calendar') ? 'active' : '' ?>"  >Calendar</a>
                                </li>
                            </ul>
                        <?php } ?>
                    </li>
                    <?php 
                    if(in_array($logged_user_level,['superadmin','developer','admin','manager'],true)){
                        ?>
                        <li class="has-sub <?php echo (strpos($admin_file,'marketing') !== false) ? 'active' : '' ?>">
                            <a href="<?php echo wcrm_admin_url('marketing/lists') ?>"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/customers.svg' ?>" class="icon" > Marketing</a>
                            <i class="js-arrow fa  <?php echo (strpos($admin_file,'marketing') !== false) ? 'open' : '' ?>"></i>
                            <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'marketing') !== false) ? 'style="display:block"' : '' ?> >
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
                        <?php /*
                        <li class="has-sub <?php echo (strpos($admin_file,'services') !== false) ? 'active' : '' ?>">
                            <a href="<?php echo wcrm_admin_url('services') ?>"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/service_management.svg' ?>" class="icon" > Service Management</a>
                            <i class="js-arrow fa  <?php echo (strpos($admin_file,'services') !== false) ? 'open' : '' ?>"></i>
                            <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'services') !== false) ? 'style="display:block"' : '' ?> >
                                <li>
                                    <a href="#" data-target="#addServiceModal" data-toggle="modal" >Add New Case</a>
                                </li>
                                <li>
                                    <a href="<?php echo wcrm_admin_url('services') ?>" class=" <?php echo ($admin_file == 'services/list') ? 'active' : '' ?>"  >All Service Cases</a>
                                </li>
                            </ul>
                        </li>
                        <li class="has-sub <?php echo (strpos($admin_file,'events') !== false) ? 'active' : '' ?>">
                            <a href="<?php echo wcrm_admin_url('events/calendar') ?>"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/calendar.svg' ?>" class="icon" > Activities</a>
                            <i class="js-arrow fa  <?php echo (strpos($admin_file,'events') !== false) ? 'open' : '' ?>"></i>
                            <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'events') !== false) ? 'style="display:block"' : '' ?> >
                                <li>
                                    <a href="#" class="btnAddEvent" >Add New Event</a>
                                </li>
                                <li>
                                    <a href="<?php echo wcrm_admin_url('events') ?>" class=" <?php echo ($admin_file == 'events') ? 'active' : '' ?>"  >All Events</a>
                                <li>
                                    <a href="<?php echo wcrm_admin_url('events/calendar') ?>" class=" <?php echo ($admin_file == 'events/list') ? 'active' : '' ?>"  >Calendar</a>
                                </li>
                            </ul>
                        </li>
                        */ ?>
                        <li class="has-sub <?php echo (strpos($admin_file,'leadgens') !== false) ? 'active' : '' ?>">
                            <a href="<?php echo wcrm_admin_url('leadgens') ?>"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/lead_generator.svg' ?>" class="icon" > Lead Generators</a>
                            <i class="js-arrow fa  <?php echo (strpos($admin_file,'leadgens') !== false) ? 'open' : '' ?>"></i>
                            <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'leadgens') !== false) ? 'style="display:block"' : '' ?> >
                                <li>
                                    <a href="<?php echo wcrm_admin_url('leadgens/add') ?>" class=" <?php echo ($admin_file == 'leadgens/add') ? 'active' : '' ?>" >Add New</a>
                                </li>
                                <li>
                                    <a href="<?php echo wcrm_admin_url('leadgens') ?>" class=" <?php echo ($admin_file == 'leadgens/list') ? 'active' : '' ?>"  >All Generators</a>
                                </li>
                            </ul>
                        </li>
                        <li class="has-sub <?php echo (strpos($admin_file,'orders') !== false) ? 'active' : '' ?>">
                            <a href="<?php echo wcrm_admin_url('orders') ?>"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/orders.svg' ?>" class="icon" > Orders</a>
                            <i class="js-arrow fa  <?php echo (strpos($admin_file,'orders') !== false) ? 'open' : '' ?>"></i>
                            <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'orders') !== false) ? 'style="display:block"' : '' ?> >
                                <li>
                                    <a href="<?php echo wcrm_admin_url('orders/add') ?>" class=" <?php echo ($admin_file == 'orders/add') ? 'active' : '' ?>" >Add Order</a>
                                </li>
                                <li>
                                    <a href="<?php echo wcrm_admin_url('orders') ?>" class=" <?php echo ($admin_file == 'orders/list') ? 'active' : '' ?>"  >All Orders</a>
                                </li>
                            </ul>
                        </li>
                        <li class="has-sub <?php echo (strpos($admin_file,'products') !== false) ? 'active' : '' ?>">
                            <a href="<?php echo wcrm_admin_url('products') ?>"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/products.svg' ?>" class="icon" > Products</a>
                            <i class="js-arrow fa  <?php echo (strpos($admin_file,'products') !== false) ? 'open' : '' ?>"></i>
                            <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'products') !== false) ? 'style="display:block"' : '' ?> >
                                <li>
                                    <a href="<?php echo wcrm_admin_url('products/add') ?>" class=" <?php echo ($admin_file == 'products/add') ? 'active' : '' ?>" >Add Product</a>
                                </li>
                                <li>
                                    <a href="<?php echo wcrm_admin_url('products') ?>" class=" <?php echo ($admin_file == 'products/list') ? 'active' : '' ?>"  >All Products</a>
                                </li>
                            </ul>
                        </li>
                        <li class="has-sub <?php echo (strpos($admin_file,'customers') !== false) ? 'active' : '' ?>">
                            <a href="<?php echo wcrm_admin_url('customers') ?>"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/customers.svg' ?>" class="icon" > Customers</a>
                            <i class="js-arrow fa  <?php echo (strpos($admin_file,'customers') !== false) ? 'open' : '' ?>" ></i>
                            <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'customers') !== false) ? 'style="display:block"' : '' ?> >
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
                        <?php /*
                        <li class="has-sub <?php echo (strpos($admin_file,'pages') !== false) ? 'active' : '' ?>">
                            <a class="js-arrow  <?php echo (strpos($admin_file,'pages') !== false) ? 'open' : '' ?>" href="#"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/customers.svg' ?>" class="icon" > Pages</a>
                            <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'pages') !== false) ? 'style="display:block"' : '' ?> >
                                <li>
                                    <a href="<?php echo wcrm_admin_url('pages') ?>" class=" <?php echo ($admin_file == 'pages') ? 'active' : '' ?>"  >All Pages</a>
                                </li>
                                <li>
                                    <a href="<?php echo wcrm_admin_url('pages/add') ?>" class=" <?php echo ($admin_file == 'pages/add') ? 'active' : '' ?>" >Add Page</a>
                                </li>
                            </ul>
                        </li>
                        <li class="has-sub <?php echo (strpos($admin_file,'reports') !== false) ? 'active' : '' ?>">
                            <a class="js-arrow  <?php echo (strpos($admin_file,'reports') !== false) ? 'open' : '' ?>" href="#"><i class="fas fa-calendar-alt"></i>Reports</a>
                            <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'reports') !== false) ? 'style="display:block"' : '' ?> >
                                <li>
                                    <a href="<?php echo wcrm_admin_url('reports') ?>" class=" <?php echo ($admin_file == 'reports') ? 'active' : '' ?>" >General Reports</a>
                                </li>
                            </ul>
                        </li>
                        */
                    } 
                }
                ?>
                <?php 
                /*
                <li class="<?php echo (strpos($admin_file,'account') !== false) ? 'active' : '' ?>">
                    <a href="<?php echo wcrm_admin_url('account') ?>"><i class="fas fa-calendar-alt"></i>My Account</a>
                </li>
                <?php
                */ 
                ?>                
            </ul>
            <ul class="list-unstyled navbar__list navbar-2">
                <?php if(in_array($logged_user_level,['superadmin','developer','admin'],true)){ ?>
                    <li class="<?php echo (strpos($admin_file,'admins') !== false) ? 'active' : '' ?>">
                        <a href="<?php echo wcrm_admin_url('admins') ?>"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/admin_accounts.svg' ?>" class="icon" > Admin Accounts</a>
                    </li>
                    <li class="has-sub <?php echo (strpos($admin_file,'settings') !== false) ? 'active' : '' ?>">
                        <a href="<?php echo wcrm_admin_url('settings') ?>"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/settings.svg' ?>" class="icon" > Settings</a>
                        <i class="js-arrow fa  <?php echo (strpos($admin_file,'settings') !== false) ? 'open' : '' ?>" ></i>
                        <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'settings') !== false) ? 'style="display:block"' : '' ?> >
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
                                <a href="<?php echo wcrm_admin_url('settings/company_types') ?>" class=" <?php echo ($admin_file == 'settings/company_types') ? 'active' : '' ?>" >Company Types</a>
                            </li>
                            <li>
                                <a href="<?php echo wcrm_admin_url('settings/email-templates') ?>" class=" <?php echo (strpos($admin_file,'settings/email-template') !== false) ? 'active' : '' ?>" >Email Templates</a>
                            </li>
                            <li>
                                <a href="<?php echo wcrm_admin_url('settings/filemanager') ?>" class=" <?php echo ($admin_file == 'settings/filemanager') ? 'active' : '' ?>" >File Manager</a>
                            </li>
                        </ul>
                    </li>
                <?php } ?>
                <li class="">
                    <a href="#" class="btnLogout"><img src="<?php echo wcrm_plugins_url().'admin/images/icon/log-out.svg' ?>" class="icon" > Log Out</a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
<!-- END MENU SIDEBAR-->
