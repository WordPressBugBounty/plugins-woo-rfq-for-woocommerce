<?php
/**
 * Email Order Items
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/plain/email-order-items.php.
 *
 * @author NeahPlugins
 * @version 3.0.0
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see 	    https://docs.woocommerce.com/document/template-structure/
 * Originally authored by WooThemes.
 * @package 	WooCommerce/Templates/Emails
 */
// phpcs:ignoreFile
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$text_align = is_rtl() ? 'right' : 'left';

//global $show_prices;

//$show_prices = apply_filters( 'gpls_woo_rfq_order_item_product_show_price', $show_prices, $order );

if(!isset($show_prices)){
    $show_prices  = true;
}

if ($show_prices  == true) {
    gpls_woo_rfq_remove_filters();
}

foreach ( $items as $item_id => $item ) :
    if ( apply_filters( 'woocommerce_order_item_visible', true, $item ) ) {
        $product = $item->get_product();
        ?>
        <tr class="<?php echo esc_attr( apply_filters( 'woocommerce_order_item_class', 'order_item', $item, $order ) ); ?>">
            <td class="td" style="text-align:<?php echo ($text_align); ?>; vertical-align:middle; border: 1px solid #eee; font-family: 'Helvetica Neue', Helvetica, Roboto, Arial, sans-serif; word-wrap:break-word;"><?php

                // Show title/image etc
                if ( $show_image ) {
                    echo (apply_filters( 'woocommerce_order_item_thumbnail',
                        '<div style="margin-bottom: 5px"><img src="'
                        . ( $product->get_image_id() ?
                            current( wp_get_attachment_image_src( $product->get_image_id(), 'thumbnail' ) ) : wc_placeholder_img_src() )
                        . '" alt="' . esc_attr__( 'Product image', 'woo-rfq-for-woocommerce' ) . '" height="'
                        . esc_attr( $image_size[1] ) . '" width="' . esc_attr( $image_size[0] ) .
                        '" style="vertical-align:middle; margin-' . ( is_rtl() ? 'left' : 'right' ) . ': 10px;" /></div>', $item ));
                }

                // Product name
                //      47 Email order-item name.
                // The saved item name and filter result are interpreted as HTML.
                // echo (apply_filters( 'woocommerce_order_item_name', $item->get_name(), $item, false ));
                //      Apply wp_kses_post() after the filter to retain supported markup.
                echo wp_kses_post(apply_filters('woocommerce_order_item_name', $item->get_name(), $item, false));

                // SKU
                if ( $show_sku && is_object( $product ) && $product->get_sku() ) {
                    //      48 Email product SKU.
                    // The saved product SKU is printed as HTML text without escaping.
                    // echo ' (#' . ($product->get_sku()) . ')';
                    //      Escape the SKU with esc_html().
                    echo ' (#' . esc_html($product->get_sku()) . ')';
                }

                // allow other plugins to add additional product information here
                do_action( 'woocommerce_order_item_meta_start', $item_id, $item, $order, $plain_text );

                wc_display_item_meta( $item );

                if ( $show_download_links ) {
                    wc_display_item_downloads( $item );
                }

                // allow other plugins to add additional product information here
                do_action( 'woocommerce_order_item_meta_end', $item_id, $item, $order, $plain_text );

                ?></td>
            <td class="td" style="text-align:<?php echo ($text_align); ?>;
                    vertical-align:middle; border: 1px solid #eee; font-family: 'Helvetica Neue',
                    Helvetica, Roboto, Arial, sans-serif;"><?php echo (apply_filters( 'woocommerce_email_order_item_quantity',
                    $item->get_quantity(), $item )); ?></td>


            <?php if ($show_prices  == true || $sent_to_admin == true) : ?>
                <td class="td" style="text-align:left; vertical-align:middle; border: 1px solid #eee; font-family: 'Helvetica Neue', Helvetica, Roboto, Arial, sans-serif;"><?php echo ($order->get_formatted_line_subtotal( $item )); ?></td>
            <?php endif; ?>

        </tr>
        <?php
    }

    if ( $show_purchase_note && is_object( $product ) && ( $purchase_note = $product->get_purchase_note() ) ) : ?>
        <tr>
            <td colspan="3" style="text-align:<?php echo ($text_align); ?>;
                    vertical-align:middle; border: 1px solid #eee; font-family: 'Helvetica Neue', Helvetica, Roboto, Arial, sans-serif;">
                <?php
                    //      51 Email product purchase note.
                    // The stored purchase note and expanded shortcode output reach HTML without an allowlist.
                    // echo (wpautop( do_shortcode( ( $purchase_note ) ) ));
                    //      Apply wp_kses_post() after shortcode expansion and formatting.
                    echo wp_kses_post(wpautop(do_shortcode($purchase_note)));
                ?></td>
        </tr>
    <?php endif; ?>

<?php endforeach; ?>
