<?php

if(!defined('ABSPATH')){
exit;
}

function wpcf_add_product_field(){

echo '<div class="custom-product-field">

<p>
<label>Custom Name</label><br>
<input type="text" name="custom_name" placeholder="Enter Name">
</p>

<p>
<label>Upload Logo</label><br>
<input type="file" name="custom_logo">
</p>

</div>';

}

add_action('woocommerce_before_add_to_cart_button','wpcf_add_product_field');