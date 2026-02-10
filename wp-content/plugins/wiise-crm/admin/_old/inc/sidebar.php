
<!-- MENU SIDEBAR-->
<aside class="menu-sidebar d-none d-lg-block">
    <div class="logo">
        <a href="#">
           <img src="<?php echo wcrm_plugins_url().'admin/images/wiise-crm-logo.png' ?>" >
        </a>
    </div>
    <div class="menu-sidebar__content js-scrollbar1">
        <nav class="navbar-sidebar">
            <ul class="list-unstyled navbar__list">
                <li class="<?php echo ($admin_file == 'dashboard') ? 'active' : '' ?>">
                    <a class="js-arrow" href="<?php echo wcrm_admin_url('dashboard') ?>" ><i class="fas fa-tachometer-alt"></i>Dashboard</a>
                </li>
                <li class="has-sub <?php echo (strpos($admin_file,'services') !== false) ? 'active' : '' ?>">
                    <a class="js-arrow  <?php echo (strpos($admin_file,'services') !== false) ? 'open' : '' ?>" href="#"><i class="fas fa-calendar-alt"></i>Service Management</a>
                    <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'services') !== false) ? 'style="display:block"' : '' ?> >
                        <li>
                            <a href="<?php echo wcrm_admin_url('services') ?>" class=" <?php echo ($admin_file == 'services') ? 'active' : '' ?>"  >All Services</a>
                        </li>
                        <li>
                            <a href="<?php echo wcrm_admin_url('services/add') ?>" class=" <?php echo ($admin_file == 'services/add') ? 'active' : '' ?>" >Add Service</a>
                        </li>
                    </ul>
                </li>
                <li class="has-sub <?php echo (strpos($admin_file,'leadgens') !== false) ? 'active' : '' ?>">
                    <a class="js-arrow  <?php echo (strpos($admin_file,'leadgens') !== false) ? 'open' : '' ?>" href="#"><i class="fas fa-calendar-alt"></i>Lead Generators</a>
                    <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'leadgens') !== false) ? 'style="display:block"' : '' ?> >
                        <li>
                            <a href="<?php echo wcrm_admin_url('leadgens') ?>" class=" <?php echo ($admin_file == 'leadgens') ? 'active' : '' ?>"  >All Generators</a>
                        </li>
                        <li>
                            <a href="<?php echo wcrm_admin_url('leadgens-add') ?>" class=" <?php echo ($admin_file == 'leadgens-add') ? 'active' : '' ?>" >Add New</a>
                        </li>
                    </ul>
                </li>
                <li class="has-sub <?php echo (strpos($admin_file,'orders') !== false) ? 'active' : '' ?>">
                    <a class="js-arrow  <?php echo (strpos($admin_file,'orders') !== false) ? 'open' : '' ?>" href="#"><i class="fas fa-calendar-alt"></i>Orders</a>
                    <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'orders') !== false) ? 'style="display:block"' : '' ?> >
                        <li>
                            <a href="<?php echo wcrm_admin_url('order-add') ?>" class=" <?php echo ($admin_file == 'order-add') ? 'active' : '' ?>" >Add Order</a>
                        </li>
                        <li>
                            <a href="<?php echo wcrm_admin_url('orders') ?>" class=" <?php echo ($admin_file == 'orders') ? 'active' : '' ?>"  >All Orders</a>
                        </li>
                    </ul>
                </li>
                <li class="has-sub <?php echo (strpos($admin_file,'products') !== false) ? 'active' : '' ?>">
                    <a class="js-arrow  <?php echo (strpos($admin_file,'products') !== false) ? 'open' : '' ?>" href="#"><i class="fas fa-calendar-alt"></i>Products</a>
                    <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'products') !== false) ? 'style="display:block"' : '' ?> >
                        <li>
                            <a href="<?php echo wcrm_admin_url('product-add') ?>" class=" <?php echo ($admin_file == 'product-add') ? 'active' : '' ?>" >Add Product</a>
                        </li>
                        <li>
                            <a href="<?php echo wcrm_admin_url('products') ?>" class=" <?php echo ($admin_file == 'products') ? 'active' : '' ?>"  >All Products</a>
                        </li>
                    </ul>
                </li>
                <li class="has-sub <?php echo (strpos($admin_file,'contacts') !== false) ? 'active' : '' ?>">
                    <a class="js-arrow  <?php echo (strpos($admin_file,'customers') !== false) ? 'open' : '' ?>" href="#"><i class="fas fa-calendar-alt"></i>Customers</a>
                    <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'customers') !== false) ? 'style="display:block"' : '' ?> >
                        <li>
                            <a href="<?php echo wcrm_admin_url('customers') ?>" class=" <?php echo ($admin_file == 'customers') ? 'active' : '' ?>"  >All Customers</a>
                        </li>
                        <li>
                            <a href="<?php echo wcrm_admin_url('customer-add') ?>" class=" <?php echo ($admin_file == 'customer-add') ? 'active' : '' ?>" >Add Customer</a>
                        </li>
                    </ul>
                </li>
                <li class="has-sub <?php echo (strpos($admin_file,'pages') !== false) ? 'active' : '' ?>">
                    <a class="js-arrow  <?php echo (strpos($admin_file,'pages') !== false) ? 'open' : '' ?>" href="#"><i class="fas fa-calendar-alt"></i>Pages</a>
                    <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'pages') !== false) ? 'style="display:block"' : '' ?> >
                        <li>
                            <a href="<?php echo wcrm_admin_url('page-add') ?>" class=" <?php echo ($admin_file == 'page-add') ? 'active' : '' ?>" >Add Page</a>
                        </li>
                        <li>
                            <a href="<?php echo wcrm_admin_url('pages') ?>" class=" <?php echo ($admin_file == 'pages') ? 'active' : '' ?>"  >All Pages</a>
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
                <li class="<?php echo (strpos($admin_file,'admins') !== false) ? 'active' : '' ?>">
                    <a href="#"><i class="fas fa-calendar-alt"></i>Admin Accounts</a>
                </li>
                <li class="has-sub <?php echo (strpos($admin_file,'settings') !== false) ? 'active' : '' ?>">
                    <a class="js-arrow  <?php echo (strpos($admin_file,'settings') !== false) ? 'open' : '' ?>" href="#"><i class="fas fa-calendar-alt"></i>Settings</a>
                    <ul class="list-unstyled navbar__sub-list js-sub-list"  <?php echo (strpos($admin_file,'settings') !== false) ? 'style="display:block"' : '' ?> >
                        <li>
                            <a href="<?php echo wcrm_admin_url('settings') ?>" class=" <?php echo ($admin_file == 'settings') ? 'active' : '' ?>"  >General Settings</a>
                        </li>
                        <li>
                            <a href="<?php echo wcrm_admin_url('settings-services_types') ?>" class=" <?php echo ($admin_file == 'settings-services_types') ? 'active' : '' ?>" >Services Types</a>
                        </li>
                        <li>
                            <a href="<?php echo wcrm_admin_url('settings-email') ?>" class=" <?php echo ($admin_file == 'settings-email') ? 'active' : '' ?>" >Email Settings</a>
                        </li>
                        <li>
                            <a href="<?php echo wcrm_admin_url('settings-filemanager') ?>" class=" <?php echo ($admin_file == 'settings-filemanager') ? 'active' : '' ?>" >File Manager</a>
                        </li>
                    </ul>
                </li>
                <li class="<?php echo (strpos($admin_file,'profile') !== false) ? 'active' : '' ?>">
                    <a href="#"><i class="fas fa-calendar-alt"></i>Account</a>
                </li>
                <li class="">
                    <a href="<?php echo wcrm_admin_url('?action=logout') ?>" onclick="return confirm('Are you sure you want to logout?')"><i class="fas fa-calendar-alt"></i>Log Out</a>
                </li>
                
            </ul>
        </nav>
        <br>
    </div>
</aside>
<!-- END MENU SIDEBAR-->
