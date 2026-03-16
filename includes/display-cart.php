<?php

if(!defined('ABSPATH')){
exit;
}


function wpcf_display_cart_item_data($item_data,$cart_item){

if(isset($cart_item['custom_name'])){
$item_data[] = array(
'name'=>'Custom Name',
'value'=>$cart_item['custom_name']
);
}

if(isset($cart_item['custom_logo'])){
$item_data[] = array(
'name'=>'Logo',
'value'=>'<img src="'.$cart_item['custom_logo'].'" width="50">'
);
}

/* Show extra price */

if(isset($cart_item['extra_price'])){
$item_data[] = array(
'name'=>'Extra Price',
'value'=>'+$'.$cart_item['extra_price']
);
}

return $item_data;

}

add_filter('woocommerce_get_item_data','wpcf_display_cart_item_data',10,2);