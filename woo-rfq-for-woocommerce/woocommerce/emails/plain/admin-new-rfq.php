<?php
/**
 * Admin new RFQ email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/plain/admin-new-rfq.php.
 *
 * @author NeahPlugins
 * @version 1
 */
// phpcs:ignoreFile
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}
$plain_text = false;
$show_prices = true;
$hide_admin = false;
$text_align  = is_rtl() ? 'right' : 'left';
$margin_side = is_rtl() ? 'left' : 'right';

$show_image=true;
$show_image=apply_filters('rfqtk_email_show_image',$show_image,$email);

?>
<?php

?>
<?php do_action('woocommerce_email_header', $email_heading, $email); ?>

    <p><?php  /* translators: %s: customer */ /*      24 Billing name in plain-text email conversion.
     * The template inserts the order's persisted billing name as HTML. Standard checkout
     * sanitizes names, but order imports and integrations can pass other stored values.
     * The plain-text path also constructs HTML before conversion.
     *
     * Original code:
     * printf((__('You have received an request for a quote from %s. The request is as follows:', 'woo-rfq-for-woocommerce')),
     * ($order->get_formatted_billing_full_name()));
     */
    printf(
        esc_html__('You have received an request for a quote from %s. The request is as follows:', 'woo-rfq-for-woocommerce'),
        esc_html($order->get_formatted_billing_full_name())
    ); ?></p>

<?php do_action('woocommerce_email_before_order_table', $order, $sent_to_admin, $plain_text, $email); ?>

    <h2><a class="link" href="<?php echo (admin_url('post.php?post=' . $order->get_id() . '&action=edit')); ?>">
            <?php  /* translators: %s: number */
            printf((__('Order #%s', 'woo-rfq-for-woocommerce')), ($order->get_order_number())); ?></a>
        (<?php printf('<time datetime="%s">%s</time>', (date_i18n('c', strtotime($order->get_date_created()))),
            (date_i18n(wc_date_format(), strtotime($order->get_date_created())))); ?>)</h2>

    <table class="td" cellspacing="0" cellpadding="6"
           style="width: 100%; font-family: 'Helvetica Neue', Helvetica, Roboto, Arial, sans-serif;" border="1">
        <thead>
        <tr>
            <th class="td" scope="col"
                style="text-align:<?php echo esc_attr( $text_align ); ?>;"><?php printf((__('Product', 'woo-rfq-for-woocommerce'))); ?></th>
            <th class="td" scope="col"
                style="text-align:<?php echo esc_attr( $text_align ); ?>;"><?php printf((__('Quantity', 'woo-rfq-for-woocommerce'))); ?></th>
            <th class="td" scope="col"
                style="text-align:<?php echo esc_attr( $text_align ); ?>;"><?php printf((__('Price', 'woo-rfq-for-woocommerce'))); ?></th>


        </tr>
        </thead>
        <tbody>
        <?php


        add_filter('woocommerce_email_order_items_args', 'filter_gpls_woo_rfq_add_show_prices_to_wc_emails', 100, 1);

        gpls_woo_rfq_remove_filters_normal_checkout();

        echo (rfqtk_get_email_order_items($order, array(
            'items' => $order->get_items(),
            'show_sku' => true,
            'show_image' => $show_image,
            'image_size' => array(128, 128),
            'plain_text' => $plain_text,
            'show_prices' => $show_prices,
            'sent_to_admin' => true,
            'hide_admin' => $hide_admin,


        ))); ?>

        </tbody>
        <tfoot>
        <?php


        if ($totals = $order->get_order_item_totals()) {
            $i = 0;
            foreach ($totals as $total) {
                $i++;
                ?>
                <tr>
                <th class="td" scope="row" colspan="2"
                    style="text-align:<?php echo esc_attr( $text_align ); ?>; <?php if ($i == 1) echo 'border-top-width: 4px;'; ?>"><?php echo ($total['label']); ?></th>
                <td class="td"
                    style="text-align:<?php echo esc_attr( $text_align ); ?>; <?php if ($i == 1) echo 'border-top-width: 4px;'; ?>"><?php if (!$hide_admin) echo ($total['value']); ?></td>
                </tr><?php
            }
        }


        ?>
        </tfoot>
    </table>

<?php


?>

<?php do_action('woocommerce_email_after_order_table', $order, $sent_to_admin, $plain_text, $email); ?>


<?php do_action('woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email); ?>

<?php do_action('woocommerce_admin_email_order_meta', $order, $sent_to_admin, $plain_text, $email); ?>

<?php do_action('woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email); ?>

<?php
if ($additional_content) {
    //      42 Additional email content.
    // Saved email content reaches the HTML template after formatting without an HTML allowlist.
    // echo (wpautop(wptexturize($additional_content)));
    //      Apply wp_kses_post() after formatting to retain supported markup.
    echo wp_kses_post(wpautop(wptexturize($additional_content)));
}
?>

<?php do_action('woocommerce_email_footer', $email); ?>

<?php gpls_woo_rfq_add_filters_normal_checkout(); ?>