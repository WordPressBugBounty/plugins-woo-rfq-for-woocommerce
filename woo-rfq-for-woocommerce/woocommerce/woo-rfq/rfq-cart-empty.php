<?php
/**
 * Empty cart page
 * @author  Neah Plugins
 * This template can be overridden by copying it to yourtheme/woocommerce/woo-rfq/rfq-cart-empty.php.
 *
 * @version 1
 */
// phpcs:ignoreFile
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

if(!isset($confirmation_message) || is_admin())return;

?>
<div style="clear:both; ">
<p class="cart-empty">
	<h3>

        <?php
        $quote_request_empty = get_option('rfq_cart_wordings_quote_request_currently_empty', __('Your Quote Request List is Currently Empty.', 'woo-rfq-for-woocommerce'));
        $quote_request_empty = __($quote_request_empty, 'woo-rfq-for-woocommerce');
        // RFQ-XSS-14 Empty quote cart heading.
        // The empty-cart template prints the stored heading in HTML text. Settings
        // sanitization and translations do not provide an output boundary for older or
        // imported values.
        // Original code:
        // echo ($quote_request_empty);
        echo esc_html($quote_request_empty);
        ?>

    </h3>
</p>


<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
	<p class="rfq-return-to-shop">
		<a class="button wc-backward" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
			<?php
            $return_to_shop = get_option('rfq_cart_wordings_return_to_shop', __('Return To Shop', 'woo-rfq-for-woocommerce'));
            $return_to_shop = __($return_to_shop, 'woo-rfq-for-woocommerce');
            // RFQ-XSS-15 Quote cart Return to Shop label.
            // The template prints the stored Return to Shop label directly as link markup. Older
            // or imported settings can contain HTML.
            // Original code:
            // echo ($return_to_shop);
            echo esc_html($return_to_shop);

            ?>
		</a>
	</p>
<?php endif; ?>


</div>
    <div style="clear: both"></div>

<?php


?>