<?php
function wcrm_create_tables() {
    wcrm_check_tables();
}

function wcrm_check_tables() {
    global $wpdb;
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $charset_collate = $wpdb->get_charset_collate();

    // Map of table_name => CREATE statement (without trailing semicolon)
    $tables = [

        // ---- VISITORS ----
        "wcrm_visitors" => "
            CREATE TABLE wcrm_visitors (
                ID bigint(20) unsigned NOT NULL AUTO_INCREMENT,
                user_ip varchar(45) COLLATE utf8mb4_unicode_520_ci NOT NULL,
                country varchar(10) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
                user_id bigint(20) unsigned DEFAULT NULL,
                details text COLLATE utf8mb4_unicode_520_ci NOT NULL,
                date_visit datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY  (ID)
            ) $charset_collate",

        // ---- EVENTS ----
        "wcrm_events" => "
            CREATE TABLE wcrm_events (
                ID int(11) NOT NULL AUTO_INCREMENT,
                service_type varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
                admin_id int(11) NOT NULL,
                user_id int(11) NOT NULL,
                service_id int(11) NOT NULL,
                company_id int(11) NOT NULL,
                subject varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
                created_by int(11) NOT NULL,
                title varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
                description text COLLATE utf8mb4_unicode_ci NOT NULL,
                allday_event tinyint(1) NOT NULL,
                start datetime DEFAULT NULL,
                end datetime DEFAULT NULL,
                event_type varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
                is_recurring tinyint(1) NOT NULL,
                is_read tinyint(1) NOT NULL,
                recurring_data varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
                tasks text COLLATE utf8mb4_unicode_ci NOT NULL,
                status varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
                dateadded datetime NOT NULL,
                dateupdated datetime NOT NULL,
                PRIMARY KEY  (ID)
            ) $charset_collate",

        "wcrm_events_activities" => "
            CREATE TABLE wcrm_events_activities (
                ID int(11) NOT NULL AUTO_INCREMENT,
                event_id int(11) NOT NULL,
                admin_id int(11) NOT NULL,
                comment text COLLATE utf8mb4_unicode_ci NOT NULL,
                dateadded datetime NOT NULL,
                PRIMARY KEY  (ID)
            ) $charset_collate",

        "wcrm_events_meta" => "
            CREATE TABLE wcrm_events_meta (
                event_meta_ID int(11) NOT NULL AUTO_INCREMENT,
                event_id int(11) NOT NULL,
                event_num varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
                meta_key varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
                meta_value text COLLATE utf8mb4_unicode_ci NOT NULL,
                PRIMARY KEY  (event_meta_ID)
            ) $charset_collate",

        // ---- LEAD GENERATORS ----
        "wcrm_leadgenerators" => "
            CREATE TABLE wcrm_leadgenerators (
                ID int(11) NOT NULL AUTO_INCREMENT,
                name varchar(200) NOT NULL,
                status varchar(20) NOT NULL DEFAULT 'pending',
                dateadded datetime NOT NULL,
                dateupdated datetime NOT NULL,
                PRIMARY KEY  (ID)
            ) $charset_collate",

        "wcrm_leadgens_questions" => "
            CREATE TABLE wcrm_leadgens_questions (
                ID int(11) NOT NULL AUTO_INCREMENT,
                step_id int(11) NOT NULL,
                question text NOT NULL,
                answer_type varchar(30) NOT NULL,
                choices text NOT NULL,
                visibility text NOT NULL,
                orderno int(11) NOT NULL,
                PRIMARY KEY  (ID)
            ) $charset_collate",

        "wcrm_leadgens_steps" => "
            CREATE TABLE wcrm_leadgens_steps (
                ID int(11) NOT NULL AUTO_INCREMENT,
                leadgen_id int(11) NOT NULL,
                name varchar(200) NOT NULL,
                questions text NOT NULL,
                html text NOT NULL,
                orderno int(11) NOT NULL,
                PRIMARY KEY  (ID)
            ) $charset_collate",

        // ---- ORDERS ----
        "wcrm_orders" => "
            CREATE TABLE wcrm_orders (
                ID int(11) NOT NULL AUTO_INCREMENT,
                service_id int(11) NOT NULL,
                status varchar(30) COLLATE utf8_unicode_ci NOT NULL,
                dateadded datetime NOT NULL,
                dateupdated datetime NOT NULL,
                PRIMARY KEY  (ID),
                KEY service_id (service_id)
            ) $charset_collate",

        // ---- REDIRECTS ----
        "wcrm_redirects" => "
            CREATE TABLE wcrm_redirects (
                ID int(11) NOT NULL AUTO_INCREMENT,
                code varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
                url varchar(250) COLLATE utf8mb4_unicode_ci NOT NULL,
                dateadded datetime NOT NULL,
                datelastvisited datetime DEFAULT NULL,
                num_visits int(11) NOT NULL,
                PRIMARY KEY  (ID)
            ) $charset_collate",

        // ---- SERVICES & RELATED ----
        "wcrm_services" => "
            CREATE TABLE wcrm_services (
                ID int(10) unsigned NOT NULL AUTO_INCREMENT,
                user_id int(11) NOT NULL,
                admin_id int(11) NOT NULL,
                is_read tinyint(1) NOT NULL,
                subject varchar(255) COLLATE utf8mb4_unicode_520_ci NOT NULL,
                description text COLLATE utf8mb4_unicode_520_ci NOT NULL,
                status varchar(50) COLLATE utf8mb4_unicode_520_ci NOT NULL,
                service_type varchar(50) COLLATE utf8mb4_unicode_520_ci DEFAULT NULL,
                service_priority tinyint(4) NOT NULL,
                inspection_data longtext COLLATE utf8mb4_bin DEFAULT NULL,
                created_from varchar(50) COLLATE utf8mb4_unicode_520_ci NOT NULL,
                dateadded datetime NOT NULL,
                dateupdated datetime NOT NULL,
                dateresolved datetime DEFAULT NULL,
                date_to_complete datetime NOT NULL,
                PRIMARY KEY  (ID),
                KEY user_id (user_id),
                KEY admin_id (admin_id)
            ) $charset_collate",

        "wcrm_services_activities" => "
            CREATE TABLE wcrm_services_activities (
                ID int(10) unsigned NOT NULL AUTO_INCREMENT,
                service_id int(11) NOT NULL,
                parent_id int(11) NOT NULL,
                admin_id int(11) NOT NULL,
                action varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
                email_sent tinyint(1) NOT NULL,
                details text COLLATE utf8mb4_unicode_520_ci NOT NULL,
                status varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL,
                message_id varchar(100) COLLATE utf8mb4_unicode_520_ci NOT NULL,
                dateadded datetime NOT NULL,
                dateupdated datetime NOT NULL,
                PRIMARY KEY  (ID),
                KEY service_id (service_id)
            ) $charset_collate",

        "wcrm_services_inspections" => "
            CREATE TABLE wcrm_services_inspections (
                ID int(10) unsigned NOT NULL AUTO_INCREMENT,
                service_id int(11) NOT NULL,
                activity_id int(11) NOT NULL,
                event_id int(11) NOT NULL,
                date datetime NOT NULL,
                status varchar(30) COLLATE utf8mb4_unicode_520_ci NOT NULL,
                tasks text COLLATE utf8mb4_unicode_520_ci NOT NULL,
                extra_data text COLLATE utf8mb4_unicode_520_ci NOT NULL,
                PRIMARY KEY  (ID),
                KEY service_id (service_id),
                KEY activity_id (activity_id)
            ) $charset_collate",

        "wcrm_services_products" => "
            CREATE TABLE wcrm_services_products (
                ID int(10) unsigned NOT NULL AUTO_INCREMENT,
                service_id int(11) NOT NULL,
                activity_id int(11) NOT NULL,
                product_id int(11) NOT NULL,
                product_name varchar(200) COLLATE utf8mb4_unicode_520_ci NOT NULL,
                qty int(11) NOT NULL,
                price decimal(10,2) NOT NULL,
                status varchar(20) COLLATE utf8mb4_unicode_520_ci NOT NULL,
                dateadded datetime NOT NULL,
                PRIMARY KEY  (ID),
                KEY service_id (service_id),
                KEY activity_id (activity_id)
            ) $charset_collate",

        // ---- TASKS & RELATED ----
        "wcrm_tasks" => "
            CREATE TABLE wcrm_tasks (
                ID int(11) NOT NULL AUTO_INCREMENT,
                task_num varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
                user_id int(11) NOT NULL,
                admin_id int(11) NOT NULL,
                company_id int(11) NOT NULL,
                is_read tinyint(1) NOT NULL,
                subject varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
                description text COLLATE utf8mb4_unicode_ci NOT NULL,
                status varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
                task_type varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
                service_type varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
                priority tinyint(4) NOT NULL,
                created_from varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
                dateadded datetime NOT NULL,
                dateupdated datetime NOT NULL,
                datereceived datetime DEFAULT NULL,
                dateresolved datetime DEFAULT NULL,
                start datetime DEFAULT NULL,
                end datetime DEFAULT NULL,
                allday tinyint(1) NOT NULL,
                recurring_data longtext COLLATE utf8mb4_bin NOT NULL,
                date_to_complete datetime NOT NULL,
                checklist text COLLATE utf8mb4_unicode_ci NOT NULL,
                is_private tinyint(1) NOT NULL,
                PRIMARY KEY  (ID)
            ) $charset_collate",

        "wcrm_tasks_activities" => "
            CREATE TABLE wcrm_tasks_activities (
                ID int(11) NOT NULL AUTO_INCREMENT,
                task_id int(11) NOT NULL,
                task_date date DEFAULT NULL,
                parent_id int(11) NOT NULL,
                admin_id int(11) NOT NULL,
                action varchar(200) NOT NULL,
                email_sent tinyint(1) NOT NULL,
                details text NOT NULL,
                status varchar(100) NOT NULL,
                message_id varchar(100) NOT NULL,
                dateadded datetime NOT NULL,
                dateupdated datetime NOT NULL,
                PRIMARY KEY  (ID),
                KEY service_id (task_id)
            ) $charset_collate",

        "wcrm_tasks_inspections" => "
            CREATE TABLE wcrm_tasks_inspections (
                ID int(11) NOT NULL AUTO_INCREMENT,
                task_id int(11) NOT NULL,
                task_date date DEFAULT NULL,
                activity_id int(11) NOT NULL,
                event_id int(11) NOT NULL,
                date datetime NOT NULL,
                status varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
                checklist text COLLATE utf8mb4_unicode_ci NOT NULL,
                extra_data text COLLATE utf8mb4_unicode_ci NOT NULL,
                PRIMARY KEY  (ID),
                KEY service_id (task_id)
            ) $charset_collate",

        "wcrm_tasks_meta" => "
            CREATE TABLE wcrm_tasks_meta (
                meta_id int(11) NOT NULL AUTO_INCREMENT,
                task_id int(11) NOT NULL,
                task_date date NOT NULL,
                meta_key varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
                meta_value text COLLATE utf8mb4_unicode_ci NOT NULL,
                PRIMARY KEY  (meta_id)
            ) $charset_collate",

        "wcrm_tasks_products" => "
            CREATE TABLE wcrm_tasks_products (
                ID int(11) NOT NULL AUTO_INCREMENT,
                task_id int(11) NOT NULL,
                task_date date DEFAULT NULL,
                activity_id int(11) NOT NULL,
                product_id int(11) NOT NULL,
                product_name varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
                qty int(11) NOT NULL,
                price decimal(10,2) NOT NULL,
                status varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
                dateadded datetime NOT NULL,
                PRIMARY KEY  (ID),
                KEY service_id (task_id),
                KEY activity_id (activity_id)
            ) $charset_collate",

        "wcrm_task_history" => "
            CREATE TABLE wcrm_task_history (
                ID int(11) NOT NULL AUTO_INCREMENT,
                task_id int(11) NOT NULL,
                activity_id int(11) NOT NULL,
                admin_id int(11) NOT NULL,
                task_date date DEFAULT NULL,
                action varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
                dateadded datetime NOT NULL,
                PRIMARY KEY  (ID)
            ) $charset_collate"
    ];

    foreach ( $tables as $table_name => $sql ) {
        if ( $wpdb->get_var( $wpdb->prepare( "SHOW TABLES LIKE %s", $table_name ) ) !== $table_name ) {
            dbDelta( $sql );
        }
    }
}
