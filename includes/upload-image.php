<?php

if(!defined('ABSPATH')){
exit;
}

function wpcf_upload_logo(){

if(!empty($_FILES['custom_logo']['name'])){

require_once(ABSPATH.'wp-admin/includes/file.php');

$uploaded = wp_handle_upload($_FILES['custom_logo'],array('test_form'=>false));

if(isset($uploaded['url'])){
return $uploaded['url'];
}

}

return '';

}