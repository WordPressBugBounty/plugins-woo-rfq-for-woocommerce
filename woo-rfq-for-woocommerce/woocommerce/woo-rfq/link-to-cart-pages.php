<?php
/**
 * View RFQ list link for pages
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/woo-rfq/link-to-cart-pages.php.
 * @author  Neah Plugins
 * @version 1
 */

// phpcs:ignoreFile
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}


$view_your_cart_text = get_option('rfq_cart_wordings_view_rfq_cart', __('View List', 'woo-rfq-for-woocommerce'));
$view_your_cart_text = __($view_your_cart_text, 'woo-rfq-for-woocommerce');



// Stored-XSS review - Stored XSS risk. The saved Quote Request page URL is inserted into a storefront href without URL escaping. Settings text sanitization does not validate URL schemes or protect the quoted attribute.
// RFQ-XSS-06 Quote page link markup.
// The storefront link prints the saved quote URL inside href and the saved View List
// label as HTML. The settings text sanitizer neither validates URL schemes nor
// encodes quotes.
// Original code:
// echo "<div class='fqcart-link-div-shop  fqcart-link-div-shop-custom'><a  class='link_to_rfq_cart' href='".($link_to_rfq_page)."' >".($view_your_cart_text)."</a></div>";
printf(
    '<div class="fqcart-link-div-shop fqcart-link-div-shop-custom"><a class="link_to_rfq_cart" href="%s">%s</a></div>',
    esc_url($link_to_rfq_page),
    esc_html($view_your_cart_text)
);
// Suggested fix - Render the URL with esc_url() and the translated link label with esc_html().
?>