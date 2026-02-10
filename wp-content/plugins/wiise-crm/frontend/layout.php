<?php 

ob_start();
include("views/".$frontend_file.'.php');
$page_content = ob_get_clean();


echo $page_content;
?>
