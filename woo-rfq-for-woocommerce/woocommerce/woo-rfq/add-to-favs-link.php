<?php
/**
 * Add to favorites button
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/woo-rfq/add-to-favs-link.php.
 * @author  Neah Plugins
 * @version 1
 */

// phpcs:ignoreFile
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$add_to_favs = get_option('settings_gpls_woo_rfq_add_to_favorites_label',__('Add to Favorites','woo-rfq-for-woocommerce'));
$add_to_favs = __($add_to_favs,'woo-rfq-for-woocommerce');

// RFQ-XSS-17 Add to Favorites button label.
// The button prints the stored Add to Favorites label as HTML. An imported or
// otherwise unfiltered stored value can introduce markup inside the button.
// Original code:
// echo "<div style='display: block'><button  class='link_to_favs_page'  >".$add_to_favs."</button></div>";
echo '<div style="display: block"><button class="link_to_favs_page">'
    . esc_html($add_to_favs) . '</button></div>';

?>