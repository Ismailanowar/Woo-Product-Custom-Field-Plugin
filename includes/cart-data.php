<?php

if(!defined('ABSPATH')){
exit;
}

function wpcf_save_cart_item_data($cart_item_data,$product_id){

if(isset($_POST['custom_name'])){
$cart_item_data['custom_name'] = sanitize_text_field($_POST['custom_name']);
}

/* Upload logo */
if(!empty($_FILES['custom_logo']['name'])){

require_once plugin_dir_path(__FILE__).'upload-image.php';

$logo = wpcf_upload_logo();

if($logo){
$cart_item_data['custom_logo'] = $logo;
}

}

/* Extra price */
$cart_item_data['extra_price'] = 5;

return $cart_item_data;

}

add_filter('woocommerce_add_cart_item_data','wpcf_save_cart_item_data',10,2);


function wpcf_add_extra_price($cart){

foreach($cart->get_cart() as $cart_item){

if(isset($cart_item['extra_price'])){

$price = $cart_item['data']->get_price();
$cart_item['data']->set_price($price + $cart_item['extra_price']);

}

}

}

add_action('woocommerce_before_calculate_totals','wpcf_add_extra_price');