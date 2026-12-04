<?php
/**
 * View RFQ list link on the shop page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/woo-rfq/link-to-cart-shop.php.
 *
 * @version 1
 */

// phpcs:ignoreFile
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$view_your_cart_text = get_option('rfq_cart_wordings_view_rfq_cart', __('View List', 'woo-rfq-for-woocommerce'));
$view_your_cart_text = __($view_your_cart_text, 'woo-rfq-for-woocommerce');

// Stored-XSS review - Stored XSS risk. The saved Quote Request page URL is inserted into a storefront href without URL escaping. Settings text sanitization does not validate URL schemes or protect the quoted attribute.
// RFQ-XSS-07 Shop quote link markup.
// The shop template prints the quote URL inside href and the saved View List label
// as HTML without contextual escaping.
// Original code:
// echo "<a  class='rfqcart-link-shop rfqcart-link-shop-custom float_right' href='".($link_to_rfq_page)."' >".($view_your_cart_text)."</a>";
printf(
    '<a class="rfqcart-link-shop rfqcart-link-shop-custom float_right" href="%s">%s</a>',
    esc_url($link_to_rfq_page),
    esc_html($view_your_cart_text)
);
// Suggested fix - Render the URL with esc_url() and the translated link label with esc_html().

?>