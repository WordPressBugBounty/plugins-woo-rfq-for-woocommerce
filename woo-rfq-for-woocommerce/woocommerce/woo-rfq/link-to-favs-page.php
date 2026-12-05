<?php
/**
 * View favorites link
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/woo-rfq/link-to-favs-page.php.
 *
 * @author NeahPlugins
 * @version 1
 */

// phpcs:ignoreFile
if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

$view_favs = get_option('settings_rfq_favs_wordings_view_favs_cart', __('View Favorites', 'woo-rfq-for-woocommerce'));
$view_favs = __($view_favs, 'woo-rfq-for-woocommerce');

$favorites = get_option('rfq_cart_sc_section_link_to_favorites_page', home_url().'/favorites/');
$favorites = __($favorites, 'woo-rfq-for-woocommerce');
$link_to_fav_page=strtolower($favorites);

//           Stored XSS risk. The saved Favorites page URL is inserted into a storefront href without URL escaping. Settings text sanitization does not validate URL schemes or protect the quoted attribute.
//      08 Favorites link markup.
// The template renders the stored Favorites page URL and label as raw HTML.
// Lowercasing an option does not validate its scheme or protect the attribute.
// Original code:
// echo "<div style='display: block'><a  class='link_to_fav_page_link' href='".$link_to_fav_page."' >".$view_favs."</a></div>";
printf(
    '<div style="display: block"><a class="link_to_fav_page_link" href="%s">%s</a></div>',
    esc_url($link_to_fav_page),
    esc_html($view_favs)
);
/*      Escape the URL for the href context and the translated label for HTML text.
 * Complete replacement:
 * printf(
 *     '<div style="display: block"><a class="link_to_fav_page_link" href="%1$s">%2$s</a></div>',
 *     esc_url($link_to_fav_page),
 *     esc_html($view_favs)
 * );
 */

?>