<?php
/*
Plugin Name: Woo Product Custom Field
Description: Add custom field to WooCommerce product page.
Version: 1.0
Author: Md Ismail Hossain
*/

if(!defined('ABSPATH')){
exit;
}

function wpcf_init_plugin(){

if(!class_exists('WooCommerce')){
return;
}

require_once plugin_dir_path(__FILE__).'includes/product-field.php';
require_once plugin_dir_path(__FILE__).'includes/cart-data.php';
require_once plugin_dir_path(__FILE__).'includes/display-cart.php';
require_once plugin_dir_path(__FILE__).'includes/order-data.php';

}

add_action('plugins_loaded','wpcf_init_plugin');

add_filter('woocommerce_product_single_add_to_cart_text','wpcf_enable_file_upload');

function wpcf_enable_file_upload(){
echo '<script>
document.querySelector("form.cart").setAttribute("enctype","multipart/form-data");
</script>';
}