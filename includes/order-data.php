<?php

if(!defined('ABSPATH')){
exit;
}

function wpcf_add_order_item_meta($item,$cart_item_key,$values,$order){

if(isset($values['custom_name'])){
$item->add_meta_data('Custom Name',$values['custom_name']);
}

if(isset($values['custom_logo'])){
$item->add_meta_data('Logo',$values['custom_logo']);
}

}

add_action('woocommerce_checkout_create_order_line_item','wpcf_add_order_item_meta',10,4);