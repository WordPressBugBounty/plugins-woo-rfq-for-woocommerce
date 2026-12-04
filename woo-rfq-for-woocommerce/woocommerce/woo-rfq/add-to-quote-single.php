<?php
/**
 * View RFQ list link on the single product page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/woo-rfq/add-to-quote-single.php.
 * @author  Neah Plugins
 * @version 2
 */
// phpcs:ignoreFile

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

$css1='';
if(is_plugin_active('rfqtk/rfqtk.php')) {

    $rfq_cart_sc_section_rfq_page_update_cart_button_color = get_option('rfq_cart_sc_section_rfq_page_add_to_quote_button_color', '');
    $rfq_cart_sc_section_rfq_page_submit_quote_button_background = get_option('rfq_cart_sc_section_rfq_page_add_to_quote_button_background', '');

    $rfq_cart_sc_section_rfq_page_update_cart_mouse_over_background = get_option('rfq_cart_sc_section_rfq_page_add_to_quote_button_mouse_over_background', '');
    $rfq_cart_sc_section_rfq_page_update_cart_mouse_over_color = get_option('rfq_cart_sc_section_rfq_page_add_to_quote_button_mouse_over_color', '');


    $css1 = ".gpls_rfq_css{
    color:" . $rfq_cart_sc_section_rfq_page_update_cart_button_color . " !important;
    background-color:" . $rfq_cart_sc_section_rfq_page_submit_quote_button_background . " !important;

}
.gpls_rfq_css:hover{
     color:" . $rfq_cart_sc_section_rfq_page_update_cart_mouse_over_color . " !important;
    background-color:" . $rfq_cart_sc_section_rfq_page_update_cart_mouse_over_background . " !important;

}";


    echo '<style>' . esc_html($css1) . '</style>';
}

if (($in_rfq == true) && isset($link_to_rfq_page)) {

    // RFQ-XSS-30 Visible single-product quote link.
    // The saved quote-page URL and View List wording reach an href and HTML text without escaping.
    // $view_rfq_cart_button = "<a class='rfqcart-link-single' style='text-align: center' href='" . $link_to_rfq_page . "'>" . $view_your_cart_text . "</a>";
    // Suggested fix - Escape the destination with esc_url() and the wording with esc_html().
    $view_rfq_cart_button = "<a class='rfqcart-link-single' style='text-align: center' href='" . esc_url($link_to_rfq_page) . "'>" . esc_html($view_your_cart_text) . "</a>";

    $view_rfq_cart_button = apply_filters('gpls_woo_rfq_view_rfq_cart_button', $view_rfq_cart_button, $in_rfq, $rfq_check, $normal_check, $rfq_enable, $product);

    echo ($view_rfq_cart_button);

} else {
    // RFQ-XSS-31 Hidden single-product quote link.
    // The saved quote-page URL and View List wording reach an href and HTML text without escaping.
    // $view_rfq_cart_button = "<a class='rfqcart-link' style='display:none !important;text-align: center' href='" . $link_to_rfq_page . "'>" . $view_your_cart_text . "</a>";
    // Suggested fix - Escape the destination with esc_url() and the wording with esc_html().
    $view_rfq_cart_button = "<a class='rfqcart-link' style='display:none !important;text-align: center' href='" . esc_url($link_to_rfq_page) . "'>" . esc_html($view_your_cart_text) . "</a>";

    $view_rfq_cart_button = apply_filters('gpls_woo_rfq_view_rfq_cart_button', $view_rfq_cart_button, $in_rfq, $rfq_check, $normal_check, $rfq_enable, $product);

    echo ($view_rfq_cart_button);
}

echo '<div style="clear:both;margin-bottom:10px"></div>';
//
// RFQ-XSS-55 Single-product quote button event attributes.
// The styling filter can supply values that are inserted as raw JavaScript event handlers.
// Original code:
// $single_add_to_cart_button = "
//                 <button type='submit' name='add-to-cart'
//                   onmouseover=" . $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_onmouseover'] . ';' . $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_background_onmouseover'] .
//     " onmouseout=" . $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_onmouseout'] . ';' . $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_background_onmouseout'] .
//     " onload=" . $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_onmouseout'] . ';' . $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_background_onmouseout'] .
//     " class='single_add_to_cart_button button alt  gpls_rfq_set gpls_rfq_css'
//               value='" . $product->get_id() . "'>" . esc_html($request_quote) . "</button>
//                 <input type='hidden' value='-1' name='rfq_product_id' id='rfq_product_id'/>
//                 <input type='hidden'  name='rfq_single_product' id='rfq_product_id'/>";
// Suggested fix - Use the existing CSS hover styling and omit dynamic event attributes.
$single_add_to_cart_button = "
                <button type='submit' name='add-to-cart'
                        class='single_add_to_cart_button button alt gpls_rfq_set gpls_rfq_css'
              value='" . $product->get_id() . "'>" . esc_html($request_quote) . "</button>
                <input type='hidden' value='-1' name='rfq_product_id' id='rfq_product_id'/>
                <input type='hidden'  name='rfq_single_product' id='rfq_product_id'/>";
wp_nonce_field('rfq_id_nonce');


$single_add_to_cart_button = apply_filters('gpls_woo_rfq_single_add_to_cart_button',
    $single_add_to_cart_button, $in_rfq, $rfq_check, $normal_check, $rfq_enable, $product);

echo ($single_add_to_cart_button);// phpcs:ignore WordPress.Security.EscapeOutput
echo "<div class='gpls_script' style='display: none'><script> " .
    $rfq_product_script . '</script></div>';


?>



