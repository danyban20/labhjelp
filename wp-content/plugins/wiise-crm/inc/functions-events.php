<?php

function wcrm_get_event_number($event = []){

    $date = gArrayItem($event,'dateadded');
    return date("Ym",strtotime($date)).gArrayItem($event,'ID');

}


if(!function_exists('get_event_date_from_month_year')){
    function get_event_date_from_month_year($event = [], $cdate = ''){

        $month = date("m",strtotime($cdate));
        $year = date("Y",strtotime($cdate));

        $date2 = '';

        if(gArrayItem($event,'event_type') == 'recurring'){
            $recurring_data = json_decode($event['recurring_data'],true);
            $recur_every    = gArrayItem($recurring_data,'recur_every');


            if($recur_every == 'every_year'){
                $date2 = gArrayItem($recurring_data,'dayofyear');
                if($date2 != ''){
                    $dyear = intval(date("Y",strtotime($date2)));
                    //echo $cdate.' == '. $date2.'<br>'; 
                    if($dyear < 2000) $dyear = 2000;
                    while($dyear <= $year){
                        if($cdate == $date2){
                            break;
                        }
                        $dyear++;
                        $date2 = date("Y-m-d",strtotime("+1 Year",strtotime($date2)));
                    }
    
                }

            }elseif($recur_every == 'every_month'){

                $nth = gArrayItem($recurring_data,'dayofmonth1');
                $weekday = gArrayItem($recurring_data,'dayofmonth2');
                $date2 = wcrm_get_monthly_recurring_date($year, $month, $nth, $weekday);

                //echo $cdate.' == '. $date2.'<br>'; 
            }elseif($recur_every == 'every_week'){
                $weekstart  = strtotime('last Sunday',strtotime($cdate));
                $dayofweek = intval(gArrayItem($recurring_data,'dayofweek'));
                $date2      = date("Y-m-d",strtotime("+".$dayofweek.' Days',$weekstart));
                //echo $cdate.' == '. $date2.'<br>'; 
            }elseif($recur_every == 'every_day'){
                $date2 = $cdate;
            }
            $date2 .= " ".gArrayItem($recurring_data,'start_time');
        }else{
            $date2 = date("Y-m-d H:i:s",strtotime(gArrayItem($event,'start')));
        }

        return $date2;
    }
}

if(!function_exists('get_event_dates_from_month_year')){
    function get_event_dates_from_month_year($event = [], $cdate = ''){

        $month = date("m",strtotime($cdate));
        $year = date("Y",strtotime($cdate));

        $start  = '';
        $end    = '';

        if($event['is_recurring'] == 1){
            $recurring_data = json_decode($event['recurring_data'],true);
            $recur_every    = gArrayItem($recurring_data,'recur_every');
            if($recur_every == 'every_year'){
                $start = gArrayItem($recurring_data,'dayofyear');
                if($start != ''){
                    $dyear = intval(date("Y",strtotime($start)));
                    //echo $cdate.' == '. $date2.'<br>'; 
                    if($dyear < 2000) $dyear = 2000;
                    while($dyear <= $year){
                        if($cdate == $start){
                            break;
                        }
                        $dyear++;
                        $start = date("Y-m-d",strtotime("+1 Year",strtotime($start)));
                    }
    
                }

            }elseif($recur_every == 'every_month'){
                $dayofmonth = gArrayItem($recurring_data,'dayofmonth');
                $start = date("Y-m-d",mktime(0,0,0,$month,$dayofmonth,$year));
                //echo $cdate.' == '. $date2.'<br>'; 
            }elseif($recur_every == 'every_week'){
                $weekstart  = strtotime('last Sunday',strtotime($cdate));
                $dayofweek = intval(gArrayItem($recurring_data,'dayofweek'));
                $start      = date("Y-m-d",strtotime("+".$dayofweek.' Days',$weekstart));
                //echo $cdate.' == '. $date2.'<br>'; 
            }elseif($recur_every == 'every_day'){
                $start = $cdate;
            }
            $start .= " ".gArrayItem($recurring_data,'start_time');
        }else{
            $start = date("Y-m-d H:i:s",strtotime(gArrayItem($event,'start')));
        }

        return ['start' => $start, 'end' => $end];
    }
}

if(!function_exists('wcrm_get_day_of_week')){
    function wcrm_get_day_of_week($d, $full = 1){
        $daysOfWeek = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
        $daysOfWeek2 = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        if($d > 6) $d = 6;
        if($full == 1){
            return $daysOfWeek2[$d];
        }else{
            return $daysOfWeek[$d];
        }

    }
}


if(!function_exists('wcrm_get_event_data')){
    function wcrm_get_event_data($event = [], $month = null, $day = null, $year = null){

        if(gArrayItem($event,'company_id') > 0){
            $company = wcrm_get_company($event['company_id']);
            $title = gArrayItem($company,'post_title');

            $company_data   = json_decode(gArrayItem($company,'post_content'),true);
            if(!is_array($company_data)) $company_data = [];
            $description    = wcrm_get_full_address_txt($company_data);
        }elseif(gArrayItem($event,'user_id')){
            $user = wcrm_get_user($event['user_id']);
            $title = gArrayItem($user,'firstname').' '.gArrayItem($user,'lastname');

            $user_address = json_decode(get_user_meta($event['user_id'],'user_address',true),true);
            if(!is_array($user_address)) $user_address = [];
            $description    = wcrm_get_full_address_txt($user_address);
        }elseif(gArrayItem($event,'service_id')){
            $service = wcrm_get_service($event['service_id']);
            $user = wcrm_get_user($service['user_id']);

            $user_address = json_decode(get_user_meta($event['user_id'],'user_address',true),true);
            if(!is_array($user_address)) $user_address = [];
            $description    = wcrm_get_full_address_txt($user_address);

        }else{
            $title = gArrayItem($event,'subject');
            $description = $subject;
        }

        $data = [];
        if(gArrayItem($event,'event_type') != 'recurring'){
            $data['event_id']       = gArrayItem($event,'ID');
            $data['title']          = stripslashes($title);
            $data['description']    = $description;
            if(gArrayItem($event,'allday_event')){
                $data['allDay'] = true;
                $data['start'] = date("Y-m-d",strtotime(gArrayItem($event,'start')));
            }else{
                $data['start'] = gArrayItem($event,'start');
                $data['end'] = gArrayItem($event,'end');
            }
            if(gArrayItem($event,'admin_id') > 0) $data['classNames'] =  ['admin-initials-'.$event['admin_id']];
            $data['id']             = date("Ymd",strtotime($data['start'])).gArrayItem($event,'ID');
        }else{

            if($day != null ){
                $data = wcrm_get_event_recurring_data_by_date($event, $month, $day, $year);
            }else{
                $firstDayOfMonth    = strtotime("$year-$month-01");
                $totalDays          = date('t', $firstDayOfMonth);
                $startDay           = date('w', $firstDayOfMonth);

                for ($day2 = 1; $day2 <= $totalDays; $day2++) {
                    $data1 = wcrm_get_event_recurring_data_by_date($event, $month, $day2, $year);
                    if(gArrayItem($data1,'event_id') != ''){
                        $data = $data1;
                        $data['title']          = stripslashes($title);
                        $data['description']    = $description;
                    }
                }
            }
        }

        return $data;

    }
}

if(!function_exists('wcrm_get_event_recurring_data_by_date')){
    function wcrm_get_event_recurring_data_by_date($event, $month, $day, $year){

        $recurring_data = json_decode($event['recurring_data'],true);
        $recur_every    = gArrayItem($recurring_data,'recur_every');

        $data = [];
        $cdate = date("Y-m-d",mktime(0,0,0,$month,$day,$year));     

        if($recur_every == 'every_year'){
            $start = gArrayItem($recurring_data,'dayofyear');
            if($start != ''){
                $dyear = intval(date("Y",strtotime($start)));
                //echo $cdate.' == '. $date2.'<br>'; 
                if($dyear < 2000) $dyear = 2000;
                while($dyear <= $year){
                    if($cdate == $start){
                        break;
                    }
                    $dyear++;
                    $start = date("Y-m-d",strtotime("+1 Year",strtotime($start)));
                }

            }

        }elseif($recur_every == 'every_month'){

            $nth = gArrayItem($recurring_data,'dayofmonth1');
            $weekday = gArrayItem($recurring_data,'dayofmonth2');
            $start = wcrm_get_monthly_recurring_date($year, $month, $nth, $weekday);

            //echo $cdate.' == '. $start.'<br>'; 
        }elseif($recur_every == 'every_week'){
            $weekstart  = strtotime('last Sunday',strtotime($cdate));
            $dayofweek = intval(gArrayItem($recurring_data,'dayofweek'));
            $start      = date("Y-m-d",strtotime("+".$dayofweek.' Days',$weekstart));
            //echo $cdate.' == '. $date2.'<br>'; 
        }elseif($recur_every == 'every_day'){
            $start = $cdate;
        }


        //echo $cdate.' == '.$start.'<br>';
        if($cdate == $start){
            $data['id']         = date("Ymd",strtotime($cdate)).gArrayItem($event,'ID');
            $data['event_id']   = gArrayItem($event,'ID');
            if(gArrayItem($event,'allday_event')){
                $data['allDay'] = true;
                $data['start']  = $start;
            }else{
                $data['start']  = $start.' '.gArrayItem($recurring_data,'start_time');
                $data['end']    = $start.' '.gArrayItem($recurring_data,'end_time');
            }
            if(gArrayItem($event,'admin_id') > 0) $data['classNames'] =  ['admin-initials-'.$event['admin_id']];
        }

        return $data;
    }
}


if(!function_exists('wcrm_get_monthly_recurring_date')){


    function wcrm_get_monthly_recurring_date($year, $month, $nth, $weekday) {
        $weekdays = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        if($nth == '1st') $nth = 1;
        if($nth == '2nd') $nth = 2;
        if($nth == '3rd') $nth = 3;
        if($nth == '4th') $nth = 4;

        if (!in_array($weekday, $weekdays) || $nth < 1 || $nth > 5) {
            return false; // Invalid input
        }

        // Start from the first day of the given month
        $date = new DateTime("$year-$month-01");

        // Find the first occurrence of the specified weekday
        while ($date->format('l') !== $weekday) {
            $date->modify('+1 day');
        }

        // Move to the nth occurrence
        $date->modify('+' . ($nth - 1) * 7 . ' days');

        // Ensure it's still within the same month
        if ((int)$date->format('m') !== (int)$month) {
            return false; // The nth occurrence doesn't exist (e.g., 5th Friday in February)
        }



        return $date->format('Y-m-d');
    }
}


if(!function_exists('wcrm_get_event_meta')){
    function wcrm_get_event_meta($filter = [], $key = ''){
        global $wpdb;

        $row = [];
        if(gArrayItem($filter,'event_num') != ''){
            $row = $wpdb->get_row("SELECT * FROM wcrm_events_meta WHERE event_num = '".$filter['event_num']."' AND meta_key = '".$key."' ",ARRAY_A);
        }elseif(gArrayItem($filter,'event_id') > 0){
            $row = $wpdb->get_row("SELECT * FROM wcrm_events_meta WHERE event_id = '".$filter['event_id']."' AND meta_key = '".$key."' ",ARRAY_A);
        }

        return gArrayItem($row,'meta_value');
    }
}

if(!function_exists('wcrm_save_event_meta')){
    function wcrm_save_event_meta($data){
        global $wpdb;

        $meta = $wpdb->get_row("SELECT * FROM wcrm_events_meta WHERE event_id = '".gArrayItem($data,'event_id')."' AND event_num = '".gArrayItem($data,'event_num')."' AND meta_key = '".gArrayItem($data,'meta_key')."' ",ARRAY_A);
        if(gArrayItem($meta,'event_meta_ID') > 0){
            $wpdb->update('wcrm_events_meta',['meta_value' => gArrayItem($data,'meta_value')], ['event_meta_ID' => gArrayItem($meta,'event_meta_ID')]);
        }else{
            $wpdb->insert('wcrm_events_meta',['event_id' => gArrayItem($data,'event_id'), 'event_num' => gArrayItem($data,'event_num'), 'meta_key' => gArrayItem($data,'meta_key'), 'meta_value' => gArrayItem($data,'meta_value')]);
        }
    }
}