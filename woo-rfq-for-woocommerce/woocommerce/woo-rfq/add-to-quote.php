<?php
/**
 * Add to quote form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/woo-rfq/add-to-quote.php.
 *
 * @author NeahPlugins
 * @version 2
 */
// phpcs:ignoreFile

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}?>

<?php
$css1='';
if(is_plugin_active('rfqtk/rfqtk.php')) {

    $rfq_cart_sc_section_rfq_page_update_cart_button_color = get_option('rfq_cart_sc_section_rfq_page_add_to_quote_button_color', '');
    $rfq_cart_sc_section_rfq_page_submit_quote_button_background = get_option('rfq_cart_sc_section_rfq_page_add_to_quote_button_background', '');

    $rfq_cart_sc_section_rfq_page_update_cart_mouse_over_background = get_option('rfq_cart_sc_section_rfq_page_add_to_quote_button_mouse_over_background', '');
    $rfq_cart_sc_section_rfq_page_update_cart_mouse_over_color = get_option('rfq_cart_sc_section_rfq_page_add_to_quote_button_mouse_over_color', '');
    /*
    $css1 = ".rfq_button{
        color:" . $rfq_cart_sc_section_rfq_page_update_cart_button_color . " !important;
        background-color:" . $rfq_cart_sc_section_rfq_page_submit_quote_button_background . " !important;

    }
    .rfq_button:hover{
         color:" . $rfq_cart_sc_section_rfq_page_update_cart_mouse_over_color . " !important;
        background-color:" . $rfq_cart_sc_section_rfq_page_update_cart_mouse_over_background . " !important;

    }";
    */

// Limit settings to color token syntax so they cannot add CSS rules or declarations.
    $sanitize_button_color = static function ($color) {
        if (!is_string($color)) {
            return '';
        }

        $color = trim($color);
        $color_pattern = '/\A(?:\#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})|[a-z]+|(?:rgba?|hsla?)\([0-9a-z.,%+\/ \-]+\))\z/i';

        return preg_match($color_pattern, $color) ? $color : '';
    };

    $button_color = $sanitize_button_color($rfq_cart_sc_section_rfq_page_update_cart_button_color);
    $button_background = $sanitize_button_color($rfq_cart_sc_section_rfq_page_submit_quote_button_background);
    $button_hover_color = $sanitize_button_color($rfq_cart_sc_section_rfq_page_update_cart_mouse_over_color);
    $button_hover_background = $sanitize_button_color($rfq_cart_sc_section_rfq_page_update_cart_mouse_over_background);

    $css1 = ".rfq_button{
    color:{$button_color} !important;
    background-color:{$button_background} !important;
}
.rfq_button:hover{
    color:{$button_hover_color} !important;
    background-color:{$button_hover_background} !important;
}";

    echo '<style>' . esc_html($css1) . '</style>';// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

    $css1 = apply_filters('gpls_before_add_to_quote_styles', $css1);

// $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_styles']=$css1;
// Inline styles accept declaration lists. The stylesheet above handles selectors and hover.
}
$button_inline_style = '';
if (is_string($css1) && strpbrk($css1, '{}') === false) {
    $button_inline_style = safecss_filter_attr($css1);
}
?>

<div style="clear:both">
<form  style="display: block;" class="woo_rfq_after_shop_loop_button"
      data-rfq-product-id='<?php /* echo ($rfq_id); */ echo esc_attr($rfq_id); ?>'
      action='<?php echo esc_url($product->add_to_cart_url()) ?>' method='post'>
                        <?php $nonce = wp_create_nonce('rfq_id_nonce');
                        wp_nonce_field('rfq_id_nonce'); ?>
                        <input type='hidden' value='<?php /* echo ($rfq_id); */ echo esc_attr($rfq_id); ?>' name='rfq_id' id='rfq_id'/>
                        <input type='hidden' value='<?php /* echo ($data_var); */ echo esc_attr($data_var); ?>' name='rfq_var' id='rfq_var'/>
                        <input class='variation_id' type='hidden' id='rfq_variation_id' name='rfq_variation_id'/>
                      <input type='hidden' value='<?php /* echo ($product_type); */ echo esc_attr($product_type); ?>' name='product_type' id='product_type'/>
                        <input type='hidden' value='<?php /* echo ($product->get_id()); */ echo esc_attr($product->get_id()); ?>' name='rfq_product_id'
                               id='rfq_product_id'/>
                       <?php if(!class_exists('GPLS_WOO_RFQ_PLUS') || get_option("gpls_rfq_show_add_to_quote_qty","no")!="yes"): ?>
                       <?php /*
                       <input type='submit'  name='submit' value='<?php echo esc_attr($request_quote) ?>123' id='rfq_button_<?php echo ($rfq_id); ?>'
                              class='button rfq_button '
                       style="<?php echo $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_styles'] ?>"
                       onmouseover="<?php echo ($gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_onmouseover'])
                           . ';' . ($gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_background_onmouseover']) ?>"
                       onmouseout="<?php echo ($gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_onmouseout']) . ';' .
                           ($gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_background_onmouseout']) ?>"/>
                       */ ?>
                       <input type='submit' name='submit' value='<?php echo esc_attr($request_quote); ?>'
                              id='rfq_button_<?php echo esc_attr($rfq_id); ?>' class='button rfq_button'
                              style="<?php echo esc_attr($button_inline_style); ?>"/>
                       <?php else:
                           /*
                           do_action("gpls_rfq_add_to_quote_qty_action",
                               $rfq_id,$gpls_woo_rfq_file_add_to_quote_styles,$product,$request_quote,$data_var,$rfq_check)
                           */
                           // The quantity templates print these values directly in HTML attributes.
                           // The leading semicolon allows the one-row template to append these declarations.
                           $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_styles'] =
                               $button_inline_style === '' ? '' : ';' . esc_attr($button_inline_style);
                           $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_onmouseover'] = '';
                           $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_background_onmouseover'] = '';
                           $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_onmouseout'] = '';
                           $gpls_woo_rfq_file_add_to_quote_styles['gpls_woo_rfq_page_button_background_onmouseout'] = '';

                           do_action('gpls_rfq_add_to_quote_qty_action',
                               $rfq_id, $gpls_woo_rfq_file_add_to_quote_styles, $product, esc_attr($request_quote), $data_var, $rfq_check);
                       ?>
                       <?php endif; ?>
                        <div style="display:none !important;max-width:20px !important; text-align: center !important;margin-left: auto !important;margin-right:auto  !important" id='image_<?php /* echo ($rfq_id); */ echo esc_attr($rfq_id); ?>'>
                            <image style="max-width:10px !important" src="<?php /* echo (gpls_woo_rfq_URL) ?>/gpls_assets/img/select2-spinner.gif */ echo esc_url(gpls_woo_rfq_URL . 'gpls_assets/img/select2-spinner.gif'); ?>"></image></div>
                        <div id='note_<?php /* echo $rfq_id; */ echo esc_attr($rfq_id); ?>'></div>



</form>
</div>
