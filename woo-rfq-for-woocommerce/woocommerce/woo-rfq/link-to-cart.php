<?php
/**
 * View RFQ list link
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/woo-rfq/link-to-cart.php.
 *
 * @author NeahPlugins
 * @version 1
 */

// phpcs:ignoreFile
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$view_your_cart_text = get_option('rfq_cart_wordings_view_rfq_cart', __('View List', 'woo-rfq-for-woocommerce'));
$view_your_cart_text = __($view_your_cart_text, 'woo-rfq-for-woocommerce');

//           Stored XSS risk. The saved Quote Request page URL is inserted into a storefront href without URL escaping. Settings text sanitization does not validate URL schemes or protect the quoted attribute.
echo "<div style='display: block'><a  class='link_to_rfq_page_link' href='".esc_url($link_to_rfq_page)."' >".esc_html($view_your_cart_text)."</a></div>";
//      Render the URL with esc_url() and the translated link label with esc_html().

?>