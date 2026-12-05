<?php

use Automattic\WooCommerce\Utilities\OrderUtil;

if (!defined('ABSPATH'))
    exit;

if (!class_exists('gpls_woo_rfq_functions')) {

    class gpls_woo_rfq_functions
    {
        function __construct()
        {

        }
    }

    function is_hpos()
    {
        $is_hpos = OrderUtil::custom_orders_table_usage_is_enabled();

        return $is_hpos;
    }


    function gpls_woo_rfq_woocommerce_order_needs_payment($needs_payment, $cart)
    {

        return true;
    }


    function gpls_woo_add_rfq_cart_custom_css()
    {

        if (!is_admin()) {

            $url_css = gpls_woo_rfq_URL . 'gpls_assets/css/gpls_woo_rfq.css';
            $url_css_path = gpls_woo_rfq_DIR . 'gpls_assets/css/gpls_woo_rfq.css';
            wp_enqueue_style('gpls_woo_rfq_css', $url_css, array(), filemtime( __FILE__ ));
            $custom_css = ".bundle_price { visibility: collapse !important; }";
            wp_add_inline_style('gpls_woo_rfq_css', $custom_css);
        }

    }

    function gpls_woo_add_rfq_cart_custom_js()
    {
        if (!is_admin()) {
            $url_js = gpls_woo_rfq_URL . 'gpls_assets/js/gpls_woo_rfq.js';
            $url_js_path = gpls_woo_rfq_DIR . 'gpls_assets/js/gpls_woo_rfq.js';
            wp_enqueue_script('gpls_woo_rfq_js', $url_js, array('jquery'), filemtime( __FILE__ ), true);


        }
    }


    function gpls_woo_add_rfq_change_text_custom_js()
    {
    }

    function gpls_woo_add_rfq_change_text_footer_rfq()
    {
        if (!is_admin()) {


            $url_js = gpls_woo_rfq_URL . 'gpls_assets/js/rfq_dummy.js';
            $url_js_path = gpls_woo_rfq_DIR . 'gpls_assets/js/rfq_dummy.js';
            wp_enqueue_script('rfq_dummy_js', $url_js, array('jquery'), filemtime( __FILE__ ), true);

            $update_rfq_cart_button = get_option('rfq_cart_wordings_gpls_woo_rfq_update_rfq_cart_button', '');


            if ($update_rfq_cart_button != '') {

                $custom_js = "jQuery( document ).bind('ready ajaxComplete', function() {";
                $update_label_json = wp_json_encode(
                    (string) $update_rfq_cart_button,
                    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
                );
                $custom_js .= "jQuery(\".actions [name='update_cart']\").text(" . $update_label_json . ");";
                $custom_js .= "jQuery(\".actions [name='update_cart']\").val(" . $update_label_json . ");";
                $custom_js .= "jQuery(\".actions [name='update_cart']\").show();";
                $custom_js .= "});";

            } else {
                $custom_js = "jQuery( document ).bind('ready ajaxComplete', function() {";
                $custom_js .= "jQuery(\".actions [name='update_cart']\").show();";
                $custom_js .= "});";
            }

            $view_your_cart_text = get_option('rfq_cart_wordings_view_rfq_cart', '');


            if ($view_your_cart_text != '') {

                $view_label_json = wp_json_encode(
                    (string) $view_your_cart_text,
                    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
                );
                $custom_js .= "jQuery(document).bind('wc_fragments_loaded ajaxComplete', function(){
                    jQuery('.added_to_cart').text(" . $view_label_json . ");});";
                $custom_js .= "jQuery('.woocommerce-message .wc-forward').text(" . $view_label_json . ");";

            }

            wp_add_inline_script('rfq_dummy_js', $custom_js);

        }


    }

    function gpls_woo_add_rfq_change_text_footer_normal()
    {
        if (!is_admin()) {

            $url_js = gpls_woo_rfq_URL . 'gpls_assets/js/rfq_dummy.js';
            $url_js_path = gpls_woo_rfq_DIR . 'gpls_assets/js/rfq_dummy.js';
            wp_enqueue_script('rfq_dummy_js', $url_js, array('jquery'), filemtime( __FILE__ ), true);

            $update_rfq_cart_button =
                get_option('rfq_cart_wordings_gpls_woo_rfq_update_rfq_cart_button'
                    , __('Update Quote Request', 'woo-rfq-for-woocommerce'));


            if ($update_rfq_cart_button != '') {
                $custom_js = "jQuery(document).bind('ready ajaxComplete', function() {";
                $custom_js .= "jQuery(\".actions [name='update_cart']\").show();";
                $custom_js .= "});";
            }

            wp_add_inline_script('rfq_dummy_js', $custom_js);

        }
    }


    function gpls_woo_add_rfq_mode_remove_subtotals_custom_css()
    {
        if (!is_admin()) {
            $url_css = gpls_woo_rfq_URL . 'gpls_assets/css/gpls_woo_rfq.css';
            $url_css_path = gpls_woo_rfq_DIR . 'gpls_assets/css/gpls_woo_rfq.css';
            wp_enqueue_style('gpls_woo_rfq_css', $url_css, array(), filemtime( __FILE__ ));
            $custom_css = ".site-header .widget_shopping_cart p.total,.cart-subtotal,.tax-rate,.tax-total,.order-total,.product-price,.product-subtotal { visibility: collapse }";
            wp_add_inline_style('gpls_woo_rfq_css', $custom_css);
        }

    }

    function gpls_woo_add_rfq_cart_update_custom_js()
    {

        if (!is_admin()) {
            $url_js = gpls_woo_rfq_URL . 'gpls_assets/js/gpls_woo_rfq.js';
            $url_js_path = gpls_woo_rfq_DIR . 'gpls_assets/js/gpls_woo_rfq.js';
            wp_enqueue_script('gpls_woo_rfq_js', $url_js, array('jquery'), filemtime( __FILE__ ), true);

            $checkout_page_title_option = get_option('settings_gpls_woo_rfq_rfq_checkout_page_title_option');
            $custom_js = "jQuery(window).on('load',function(){jQuery('.rfq_checkout_form').hide();});";

            if (!is_user_logged_in()) {
                $custom_js = $custom_js . "";
            }

            wp_add_inline_script('gpls_woo_rfq_js', $custom_js);
        }

    }

    function gpls_woo_rfq_init_wp_enqueue_scripts()
    {
        if (!is_admin()) {
        }

    }

    function rfq_cart_wordings_ajax_added_to_cart()
    {

        if (!is_admin()) {
            $url_js = gpls_woo_rfq_URL . 'gpls_assets/js/gpls_woo_rfq.js';
            $url_js_path = gpls_woo_rfq_DIR . 'gpls_assets/js/gpls_woo_rfq.js';
            wp_enqueue_script('gpls_woo_rfq_js', $url_js, array('jquery'), filemtime( __FILE__ ), true);

            $view_your_cart_text = get_option('rfq_cart_wordings_view_rfq_cart', __('View cart', 'woo-rfq-for-woocommerce'));


            $custom_js = "jQuery(document.body).on('wc_fragments_loaded', function(){
        jQuery('.added_to_cart').text('" . $view_your_cart_text . "');});";

            if (!is_user_logged_in()) {
                $custom_js = $custom_js . "";
            }

            wp_add_inline_script('gpls_woo_rfq_js', $custom_js);
        }

    }


    function gpls_woo_rfq_individual_price_hidden_tax($price, $qty, $product)
    {


        if ($product->get_type() == 'external') {
            return $price;
        }

        $temp_price = $price;

        $p = false;

        $rfq_enable = false;

        if (isset($product) && is_object($product)) {
            $data = $product->get_data();

            $this_price = $data["price"];

            if (trim($data["sale_price"]) != '') {
                $this_price = $data["sale_price"];
            }

            $type = $product->get_type();
            if ($type == 'simple' || $type == 'variable') {
                if (trim($this_price) === '') {
                }
            }

            $rfq_enable = gpls_woo_get_rfq_enable($product);

            if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] != "rfq") {


                switch ($rfq_enable) {
                    case 'no':
                        break;
                    case '':
                        break;
                    case 'yes':
                        if (get_option('settings_gpls_woo_rfq_normal_checkout_show_prices', 'no') == 'no') {
                            $temp_price = $p;
                        } else {
                            if (!isset($price) || trim($price) == '' || $price == 0) {
                            }
                        }

                        break;
                }
            }

            if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] == "rfq") {

                if (get_option('settings_gpls_woo_rfq_show_prices', 'no') == 'no') {
                    $temp_price = $p;
                }

            }

            if (function_exists('is_user_logged_in')) {
                if (get_option('settings_gpls_woo_rfq_hide_visitor_prices', 'no') == 'yes' && !is_user_logged_in()) {
                    $temp_price = $p;

                }
            }

            $temp_price = apply_filters('gpls_woo_rfq_get_price_hidden_html', $temp_price, $price, $product, $rfq_enable);

        }

        return $temp_price;

    }


    function gpls_woo_rfq_individual_price_hidden($price, $product)
    {

        if ($product->get_type() == 'external') {
            return $price;
        }

        $temp_price = $price;

        $p = false;

        $rfq_enable = 'no';

        if (isset($product) && is_object($product)) {

            $data = $product->get_data();

            $this_price = $data["price"];

            if (trim($data["sale_price"]) != '') {
                $this_price = $data["sale_price"];
            }

            $type = $product->get_type();
            if ($type == 'simple' || $type == 'variable') {
                if (trim($this_price) === '') {
                }
            }

            $rfq_enable = gpls_woo_get_rfq_enable($product);


            if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] != "rfq") {

                switch ($rfq_enable) {
                    case 'no':
                        break;
                    case '':
                        break;
                    case 'yes':
                        if (get_option('settings_gpls_woo_rfq_normal_checkout_show_prices', 'no') == 'no') {

                            $temp_price = $p;
                        } else {
                            if (!isset($price) || trim($price) == '' || $price == 0) {
                            }
                        }

                        break;
                }


            }

            if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] === "rfq") {


                if (get_option('settings_gpls_woo_rfq_show_prices', 'no') === 'no') {

                    $temp_price = $p;

                }
            }
            if (function_exists('is_user_logged_in')) {
                if (get_option('settings_gpls_woo_rfq_hide_visitor_prices', 'no') === 'yes' && !is_user_logged_in()) {

                    $temp_price = $p;

                }
            }


            $temp_price = apply_filters('gpls_woo_rfq_get_individual_price_hidden', $temp_price, $price, $product, $rfq_enable);

        }


        return $temp_price;

    }


    function gpls_woo_rfq_individual_price_html_from_to($price, $from, $to, $product)
    {


        if ($product->get_type() == 'external') {
            return $price;
        }

        if (isset($price)) {
            $temp_price = $price;
        } else {
            $temp_price = false;
        }

        $p = false;

        if (isset($product) && is_object($product)) {


            $rfq_enable = gpls_woo_get_rfq_enable($product);

            if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] != "rfq") {

                switch ($rfq_enable) {
                    case 'no':
                        break;
                    case '':
                        break;
                    case 'yes':
                        if (get_option('settings_gpls_woo_rfq_normal_checkout_show_prices', 'no') == 'no') {
                            $temp_price = $p;
                        } else {
                            if (!isset($price) || trim($price) == '' || $price == 0) {
                            }
                        }

                        break;
                }
            }

            if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] == "rfq") {
                if (get_option('settings_gpls_woo_rfq_show_prices', 'no') == 'no') {
                    $temp_price = $p;
                }
            }

            if (function_exists('is_user_logged_in')) {
                if (get_option('settings_gpls_woo_rfq_hide_visitor_prices', 'no') == 'yes' && !is_user_logged_in()) {
                    $temp_price = $p;
                }
            }


            $temp_price = apply_filters('gpls_woo_rfq_get_price_html_from_to', $temp_price, $price, $product, $rfq_enable);
        }


        return $temp_price;

    }


    function gpls_woo_rfq_woocommerce_stock_html($availability_html, $availability, $product)
    {
        return $availability_html;
    }


    function gpls_woo_rfq_individual_price_hidden_html($price, $product)
    {


        if ($product->get_type() == 'external') {
            return $price;
        }

        $temp_price = $price;
        $p = false;

        $rfq_enable = false;

        if (isset($product) && is_object($product)) {

            $data = $product->get_data();

            $this_price = $data["price"];

            if (trim($data["sale_price"]) != '') {
                $this_price = $data["sale_price"];
            }
            $type = $product->get_type();
            if ($type == 'simple' || $type == 'variable') {
                if (trim($this_price) === '') {
                }
            }

            $rfq_enable = gpls_woo_get_rfq_enable($product);


            if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] != "rfq") {

                switch ($rfq_enable) {
                    case 'no':
                        break;
                    case '':
                        break;
                    case 'yes':
                        if (get_option('settings_gpls_woo_rfq_normal_checkout_show_prices', 'no') == 'no') {
                            $temp_price = $p;

                        } else {
                            if (!isset($price) || trim($price) == '' || $price == 0) {
                            }
                        }

                        break;
                }
            }


            if (get_option('settings_gpls_woo_rfq_checkout_option', 'normal_checkout') == "rfq"
                || (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] == "rfq")) {

                if (get_option('settings_gpls_woo_rfq_show_prices', 'no') == 'no') {
                    $temp_price = $p;
                } else {

                }

            }

            if (function_exists('is_user_logged_in')) {
                if (get_option('settings_gpls_woo_rfq_hide_visitor_prices', 'no') == 'yes' && !is_user_logged_in()) {
                    $temp_price = $p;

                }
            }


            $temp_price = apply_filters('gpls_woo_rfq_get_price_hidden_html', $temp_price, $price, $product, $rfq_enable);

        }

        return $temp_price;

    }


    function gpls_woo_rfq_individual_price_hidden_variation_html($price, $product, $min_or_max, $display)
    {
        if (!is_admin()) {
            if (gpls_empty($price)) {
            }
        }

        if ($product->get_type() == 'external') {
            return $price;
        }

        $temp_price = $price;
        $p = false;

        $rfq_enable = false;

        if (isset($product) && is_object($product)) {
            $data = $product->get_data();

            $this_price = $data["price"];

            if (trim($data["sale_price"]) != '') {
                $this_price = $data["sale_price"];
            }

            $type = $product->get_type();
            if ($type == 'simple' || $type == 'variable') {
                if (trim($this_price) === '') {
                }
            }

            $rfq_enable = gpls_woo_get_rfq_enable($product);

            if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] != "rfq") {

                switch ($rfq_enable) {
                    case 'no':
                        break;
                    case '':
                        break;
                    case 'yes':
                        if (get_option('settings_gpls_woo_rfq_normal_checkout_show_prices', 'no') == 'no') {
                            $temp_price = $p;
                        } else {
                            if (!isset($price) || trim($price) == '' || $price == 0) {
                            }
                        }

                        break;
                }
            }

            if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] == "rfq") {

                if (get_option('settings_gpls_woo_rfq_show_prices', 'no') == 'no') {
                    $temp_price = $p;
                }
            }

            if (function_exists('is_user_logged_in')) {
                if (get_option('settings_gpls_woo_rfq_hide_visitor_prices', 'no') == 'yes' && !is_user_logged_in()) {
                    $temp_price = $p;

                }
            }


            $temp_price = apply_filters('gpls_woo_rfq_get_price_hidden_variation_html', $temp_price, $price, $product, $rfq_enable);

        }


        return $temp_price;

    }


    function gpls_woo_rfq_product_is_on_sale($is_on_sale, $product)
    {

        if ($product->get_type() == 'external') {
            return $is_on_sale;
        }

        $temp_is_on_sale = $is_on_sale;

        $rfq_enable = false;

        if (isset($product) && is_object($product)) {


            $rfq_enable = gpls_woo_get_rfq_enable($product);


            if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] != "rfq") {

                switch ($rfq_enable) {
                    case 'no':
                        break;
                    case '':
                        break;
                    case 'yes':
                        if (get_option('settings_gpls_woo_rfq_normal_checkout_show_prices', 'no') == 'no') {

                            $temp_is_on_sale = false;
                        }
                        break;
                }


            }

            if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] == "rfq") {

                if (get_option('settings_gpls_woo_rfq_show_prices', 'no') == 'no') {

                    $temp_is_on_sale = false;
                }
            }

            $temp_is_on_sale = apply_filters('gpls_woo_rfq_is_on_sale', $temp_is_on_sale, $product, $rfq_enable);

        }


        return $temp_is_on_sale;

    }

    function gpls_woo_rfq_woocommerce_get_order_item_totals($total_rows, $order)
    {
        if (is_object($order) == false || $order == null || $order == false) {
            return $total_rows;
        }

        if ($order->get_status() == "gplsquote-req") {
            $total_rows = array();


        }

        $total_rows = apply_filters('gpls_woo_rfq_woocommerce_get_order_item_totals', $total_rows, $order);

        return $total_rows;

    }


    function gpls_woo_rfq_get_formatted_order_total($formatted_total, $order)
    {

        if (is_object($order) == false || $order == null || $order == false) {
            return $formatted_total;
        }

        if ($order->get_status() == "gplsquote-req") {
            $formatted_total = '';

        }

        $formatted_total = apply_filters('gpls_woo_rfq_woocommerce_get_formatted_order_total', $formatted_total, $order);


        return $formatted_total;
    }

    function gpls_woo_rfq_order_formatted_line_subtotal($subtotal, $item, $order)
    {

        if (is_object($order) == false || $order == null || $order == false) {
            return $subtotal;
        }

        if ($order->get_status() == "gplsquote-req") {
            $subtotal = '';

        }


        $subtotal = apply_filters('gpls_woo_rfq_woocommerce_order_formatted_line_subtotal', $subtotal, $item, $order);


        return $subtotal;
    }


    function gpls_woo_rfq_woocommerce_ship_to_different_address_checked($ship_to_destination)
    {
        if (!is_user_logged_in()) {
            return false;
        }
    }


    if (!function_exists('gpls_woo_rfq_remove_http')) {
        function gpls_woo_rfq_remove_http($url)
        {
            $disallowed = array('http://', 'https://');
            foreach ($disallowed as $d) {
                if (strpos($url, $d) === 0) {
                    return str_replace($d, '', $url);
                }
            }
            return $url;
        }
    }

    function gpls_woo_rfq_before_main_content()
    {

        if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] == "rfq") {
            return;
        }


        $gpls_woo_rfq_cart = gpls_woo_rfq_get_item('gpls_woo_rfq_cart');

        if (($gpls_woo_rfq_cart == false)) {
            return;
        }

        $link_to_rfq_page = pls_woo_rfq_get_link_to_rfq();

        ob_start();

        wc_get_template('woo-rfq/link-to-cart-pages.php',
            array('link_to_rfq_page' => $link_to_rfq_page,
            ), '', gpls_woo_rfq_WOO_PATH);

        $link = ob_get_clean();
        echo $link;

        ?>


        <?php


    }

    function gpls_woo_rfq_woocommerce_thankyou($orderid)
    {


        if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] == "rfq") {
            return;
        }


        $gpls_woo_rfq_cart = gpls_woo_rfq_get_item('gpls_woo_rfq_cart');

        if (($gpls_woo_rfq_cart == false)) {
            return;
        }

        $link_to_rfq_page = (pls_woo_rfq_get_link_to_rfq());

        $view_your_cart_text = get_option('rfq_cart_wordings_view_rfq_cart', __('View List', 'woo-rfq-for-woocommerce'));

        $rfq_cart_reminder = __('You have items in your Request for Quote Cart', 'woo-rfq-for-woocommerce');

        printf(
            '<div class="fqcart-link-div-shop fqcart-link-div-shop-custom">%s. <a class="rfqcart-link-shop rfqcart-link-shop-custom" href="%s">%s</a></div>',
            esc_html($rfq_cart_reminder),
            esc_url($link_to_rfq_page),
            esc_html($view_your_cart_text)
        );

        ?>


        <?php


    }



    function gpls_woo_rfq_get_rfq_cart()
    {

        global $woocommerce;

        if (is_admin() || $woocommerce == null) {
            return false;
        }
        if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] == "rfq") {
            return false;
        }


        if (

            isset($_REQUEST['gpls_woo_rfq_nonce'])
            && wp_verify_nonce(sanitize_key(wp_unslash($_REQUEST['gpls_woo_rfq_nonce'])), 'gpls_woo_rfq_handle_rfq_cart_nonce')
            &&
            isset($_REQUEST['key']) && ($_REQUEST['key'] != false)
        ) {


            ob_start();

            $order_factory = new WC_Order_Factory();
            if (
                wp_verify_nonce(sanitize_key(wp_unslash($_REQUEST['gpls_woo_rfq_nonce'])), 'gpls_woo_rfq_handle_rfq_cart_nonce')
            ) {
                $order_id = wc_get_order_id_by_order_key(sanitize_text_field(wp_unslash($_REQUEST['key'])));
                $order = $order_factory->get_order(sanitize_text_field(wp_unslash($order_id)));

                ob_start();
                if (!$order) {
                    wc_get_template('woo-rfq/rfq-cart-empty.php',
                        array('confirmation_message' => ''),
                        '', gpls_woo_rfq_WOO_PATH);

                    echo ob_get_clean();
                    return false;
                }
            }

            $current_user_order = true;


            if ( is_user_logged_in()) {
                $order_user_id = $order->get_user_id();
                if ($order_user_id == get_current_user_id()) {


                }else {
                    $current_user_order = false;;

                }

            } else {
                $order_user_id = $order->get_user_id();


                if (isset($_REQUEST['gpls_woo_rfq_nonce'])
                    && wp_verify_nonce(sanitize_key(wp_unslash($_REQUEST['gpls_woo_rfq_nonce'])), 'gpls_woo_rfq_handle_rfq_cart_nonce')
                    && isset($_REQUEST['ukey'])) {

                    $ukey = sanitize_text_field(wp_unslash($_REQUEST['ukey']));

                } else {

                    $current_user_order = false;;
                }


                $gpls_woo_rfq_LQ = gpls_woo_rfq_get_item('gpls_woo_rfq_LQ');

                if (!$gpls_woo_rfq_LQ || !is_array($gpls_woo_rfq_LQ)) {
                    $current_user_order = false;

                } else {

                    $last_order_id = $gpls_woo_rfq_LQ['order_id'];

                    if (!$last_order_id || ($last_order_id !== $order->get_id())) {

                        $current_user_order = false;;

                    }


                    $order_unique_id = $gpls_woo_rfq_LQ['order_unique_id'];

                    if (!$order_unique_id || ($ukey !== wp_hash($order_unique_id))) {
                        $current_user_order = false;;
                    }

                }


            }
            if ($current_user_order == false) {


                ob_start();

                wc_get_template('woo-rfq/rfq-cart-empty.php',
                    array('confirmation_message' => ''),
                    '', gpls_woo_rfq_WOO_PATH);

                echo ob_get_clean();
                exit;

            }


            do_action('gpls_woo_rfq_before_thankyou');

            $default_temp = 'checkout/thankyou.php';

            $normal_template = apply_filters('gpls_woo_rfq_normal_thankyou_template', $default_temp, $order);

            wc_get_template($normal_template, array('order' => $order));

            return ob_get_clean();
        }


        $gpls_woo_rfq_cart = gpls_woo_rfq_get_item('gpls_woo_rfq_cart');


        if (($gpls_woo_rfq_cart != false)) {

            ob_start();
            $confirmation_message = get_option('rfq_cart_wordings_gpls_woo_rfq_update_rfq_cart_button',
                __('Update Quote Request', 'woo-rfq-for-woocommerce'));
            $confirmation_message = __($confirmation_message, 'woo-rfq-for-woocommerce');

            wc_get_template('woo-rfq/rfq-cart.php',
                array('confirmation_message' => $confirmation_message),
                '', gpls_woo_rfq_WOO_PATH);

            gpls_woo_rfq_cart_delete('gpls_woo_rfq_cart_notices');

            return ob_get_clean();

        } else {

            ob_start();

            wc_get_template('woo-rfq/rfq-cart-empty.php',
                array('confirmation_message' => ''),
                '', gpls_woo_rfq_WOO_PATH);

            return ob_get_clean();
        }
    }




    function gpls_woo_rfq_get_fav_cart()
    {

        if (!defined('ABSPATH')) {
            exit;
        }
        $allow_favs=get_option('settings_gpls_woo_rfq_allow_favorites','no');
        $allow_favs_anon=get_option('settings_gpls_woo_rfq_allow_anon_favorites','no');

        if (($allow_favs=="yes" && is_user_logged_in()) ||
            (get_current_user_id() ==0 && $allow_favs=="yes" && $allow_favs_anon=='yes') ) {
            ob_start();

            wc_get_template('woo-rfq/fav-cart.php',
                array('confirmation_message' => ''),
                '', gpls_woo_rfq_WOO_PATH);

            echo ob_get_clean();
        }

    }


    function gpls_woo_rfq_woocommerce_coupons_enabled($enable_coupon)
    {

        if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] == "rfq") {
            if (get_option('settings_gpls_woo_rfq_show_prices', 'no') == 'no') {
                $enable_coupon = get_option('woocommerce_enable_coupons', 'no') == 'yes' && get_option('settings_gpls_woo_rfq_allow_coupon_entry', 'no') == 'yes';
            }
        }
        return $enable_coupon;

    }

    function gpls_woo_rfq_hide_prices($price, $product)
    {

        if ($product->get_type() == 'external') {
            return $price;
        }

        $price = '';
        $price = apply_filters('gpls_woo_rfq_hide_prices', $price, $product);

        return $price;
    }


    function gpls_woo_rfq_total_prices($value)
    {

        $value = false;
        $value = apply_filters('gpls_woo_rfq_total_prices', $value);
        return $value;
    }

    function gpls_woo_rfq_hide_cart_prices($_product, $cart_item, $cart_item_key)
    {

        $price = false;
        $price = apply_filters('gpls_woo_rfq_hide_cart_prices', $price, $_product, $cart_item, $cart_item_key);
        return $price;
    }

    function gpls_woo_rfq_hide_woocommerce_cart_product_price($product_price, $product)
    {


        if ($product->get_type() == 'external') {
            return $product_price;
        }

        $temp_product_price = false;
        $temp_product_price = apply_filters('gpls_woo_rfq_hide_woocommerce_cart_product_price', $temp_product_price, $product_price, $product);
        return $temp_product_price;
    }

    function gpls_woo_rfq_hide_woocommerce_cart_product_subtotal($product_subtotal, $product, $quantity)
    {

        if ($product->get_type() == 'external') {
            return $product_subtotal;
        }

        $temp_get_product_subtotal = '';
        $temp_get_product_subtotal = apply_filters('gpls_woo_rfq_hide_woocommerce_cart_product_subtotal', $temp_get_product_subtotal, $product_subtotal, $product, $quantity);
        return $temp_get_product_subtotal;
    }


    function gpls_woo_rfq_hide_woocommerce_cart_item_subtotal($product_subtotal, $cart_item, $cart_item_key)
    {


        $temp_get_product_subtotal = false;
        $temp_get_product_subtotal = apply_filters('gpls_woo_rfq_hide_woocommerce_cart_item_subtotal', $temp_get_product_subtotal, $product_subtotal, $cart_item, $cart_item_key);


        return $temp_get_product_subtotal;

    }


    function gpls_woo_rfq_hide_woocommerce_cart_subtotal($cart_subtotal, $compound, $cart)
    {

        global $cart;
        $temp_cart_subtotal = false;
        $temp_cart_subtotal = apply_filters('gpls_woo_rfq_hide_woocommerce_cart_subtotal', $temp_cart_subtotal, $cart_subtotal, $compound, $cart);
        return $temp_cart_subtotal;
    }


    function gpls_rfq_validate_cart_quantities($cart, $submitted_cart, $is_update = false)
    {
        if (!is_array($submitted_cart)) {
            gpls_woo_rfq_add_notice(__('Invalid quote cart quantities.', 'woo-rfq-for-woocommerce'), 'error');
            return false;
        }

        foreach ($cart as $item_key => $item) {
            $submitted_item = $submitted_cart[$item_key] ?? array();
            if (!is_array($submitted_item)) {
                gpls_woo_rfq_add_notice(__('Invalid quote cart quantities.', 'woo-rfq-for-woocommerce'), 'error');
                return false;
            }

            $is_component = isset($item['bundled_by']) || isset($item['composite_parent']);
            $has_input = !$is_component && array_key_exists('qty', $submitted_item);
            if ($is_update && !$has_input) {
                continue;
            }

            $quantity = $has_input ? $submitted_item['qty'] : ($item['quantity'] ?? null);
            if ($has_input && is_string($quantity)) {
                $quantity = wp_unslash($quantity);
            }
            if (!is_numeric($quantity) || !is_finite((float) $quantity) || $quantity < 0) {
                gpls_woo_rfq_add_notice(__('Enter a valid quantity for each quote item.', 'woo-rfq-for-woocommerce'), 'error');
                return false;
            }

            if ($is_update) {
                $product_id = apply_filters('woocommerce_cart_item_product_id', $item['product_id'], $item, $item_key);
                $filtered = apply_filters('gpls_rfq_stock_amount_cart_item', $quantity, $product_id, $item_key, $item);
                if ($filtered != $quantity) {
                    $message = apply_filters('gpls_rfq_stock_amount_cart_item_message', '', $product_id);
                    if ($message !== '') {
                        gpls_woo_rfq_add_notice($message, 'info');
                    }
                }
                $quantity = $filtered;
            }

            if (!is_numeric($quantity) || !is_finite((float) $quantity) || $quantity < 0 || $quantity >= PHP_INT_MAX) {
                gpls_woo_rfq_add_notice(__('Enter a valid quantity for each quote item.', 'woo-rfq-for-woocommerce'), 'error');
                return false;
            }

            $stock_quantity = wc_stock_amount($quantity);
            if ($quantity != $stock_quantity) {
                gpls_woo_rfq_add_notice(__('Enter a supported quantity for each quote item.', 'woo-rfq-for-woocommerce'), 'error');
                return false;
            }

            if ($has_input && 0 == $stock_quantity) {
                unset($cart[$item_key]);
                continue;
            }

            if (!$is_component) {
                $product_id = empty($item['variation_id']) ? ($item['product_id'] ?? 0) : $item['variation_id'];
                $product = $product_id ? wc_get_product($product_id) : false;
                if (!$product instanceof WC_Product) {
                    gpls_woo_rfq_add_notice(__('A quote item is no longer available.', 'woo-rfq-for-woocommerce'), 'error');
                    return false;
                }

                $maximum = $product->get_max_purchase_quantity();
                if ($stock_quantity < $product->get_min_purchase_quantity() || ($maximum >= 0 && $stock_quantity > $maximum)) {
                    gpls_woo_rfq_add_notice(__('The quantity is outside the allowed range for this quote item.', 'woo-rfq-for-woocommerce'), 'error');
                    return false;
                }
            }

            $cart[$item_key]['quantity'] = $stock_quantity;
        }

        return $cart;
    }

    function gpls_rfq_update_rfq_cart()
    {
        if (gpls_woo_rfq_verify_cart_form_nonce($_POST['gpls_woo_rfq_nonce'] ?? '') &&
            isset($_POST['gpls-woo-rfq_update']) && ($_POST['gpls-woo-rfq_update'] == "true")
            && !isset($_POST['remove_rfq_item'])
        ) {


            $gpls_woo_rfq_cart = gpls_woo_rfq_get_item('gpls_woo_rfq_cart');

            if ($gpls_woo_rfq_cart == false) return;

            $updated_cart = gpls_rfq_validate_cart_quantities($gpls_woo_rfq_cart, $_POST['cart'] ?? array(), true);
            if (false !== $updated_cart) {
                gpls_woo_rfq_cart_set('gpls_woo_rfq_cart', $updated_cart);
            }

            $return_url = pls_woo_rfq_get_link_to_rfq();


        }
    }

    function gpls_rfq_remove_rfq_cart_item()
    {
        $item_key = $_POST['remove_rfq_item'] ?? '';
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
            || !is_string($item_key) || $item_key === ''
            || !gpls_woo_rfq_verify_cart_form_nonce($_POST['gpls_woo_rfq_nonce'] ?? '')
        ) {
            return;
        }

        $item_key = wp_unslash($item_key);
        $gpls_woo_rfq_cart = gpls_woo_rfq_get_item('gpls_woo_rfq_cart');
        if (!is_array($gpls_woo_rfq_cart) || !array_key_exists($item_key, $gpls_woo_rfq_cart)) {
            return;
        }

        unset($gpls_woo_rfq_cart[$item_key]);
        gpls_woo_rfq_cart_set('gpls_woo_rfq_cart', $gpls_woo_rfq_cart);
    }


    function gpls_rfq_remove_fav_cart_item()
    {
        if (isset($_REQUEST['gpls_woo_fav_nonce'])
            && is_string($_REQUEST['gpls_woo_fav_nonce'])
            && wp_verify_nonce(sanitize_key(wp_unslash($_REQUEST['gpls_woo_fav_nonce'])), gpls_woo_rfq_favorites_nonce_action('gpls_woo_rfq_handle_rfq_fav_cart_nonce'))
            && isset($_REQUEST['remove_fav_item']) && isset($_REQUEST['man-deleted'])) {

            $product_id = filter_var($_REQUEST['man-deleted'], FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
            if (!$product_id) {
                return;
            }

            if (is_user_logged_in()) {
                np_delete_fav_rec_by_user_id_product_id(get_current_user_id(), $product_id);
            } else {
                $favorites = gpls_woo_rfq_get_item('gpls_woo_fav_array');
                if (is_array($favorites)) {
                    unset($favorites[$product_id]);
                    gpls_woo_rfq_cart_set('gpls_woo_fav_array', $favorites);
                }
            }

        }

    }


    function gpls_rfq_add_fav_cart_item()
    {


        if (isset($_REQUEST['single_fav_id']) && isset($_REQUEST['_wpnonce'])
            && is_string($_REQUEST['_wpnonce'])
            && wp_verify_nonce(sanitize_key(wp_unslash($_REQUEST['_wpnonce'])), gpls_woo_rfq_favorites_nonce_action('fav_id_nonce'))
            && isset($_REQUEST['single_fav_id'])) {

            $product_id = filter_var($_REQUEST['product_id'] ?? null, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
            $product = $product_id ? wc_get_product($product_id) : false;
            if (!gpls_woo_rfq_can_view_product($product)) {
                return;
            }

            $gpls_woo_fav_array = is_user_logged_in() ? array() : gpls_woo_rfq_get_item('gpls_woo_fav_array');

            if (!$gpls_woo_fav_array) {

                $gpls_woo_fav_array = array();
            }

            $new_arr = array();
            $gpls_woo_fav_array[$product_id] = $new_arr;

            if (is_user_logged_in()) {

                $user=new WP_User(get_current_user_id());

                $first='';
                $last='';
                if(empty($user->user_firstname)){
                    $first=$user->display_name;
                }else{
                    $first=$user->user_firstname;
                }
                if(empty($user->user_lastname)){
                    $last=$user->display_name;
                }else{
                    $last=$user->user_lastname;
                }
                $image_id = $product->get_image_id();
                $product_image = wp_get_attachment_image_url( $image_id, 'thumbnail' );
                $image_url = wp_get_attachment_image_url( $image_id, 'thumbnail' );
                if ( $image_url ) {
                    $product_image= '<img style="max-width:100px;max-height:100px" src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $product->get_name() ) . '" />';
                }
                $product_url=$product->get_permalink();

                np_add_fav_rec($user->ID, $product_id,$first,
                    $last,$user->user_email,
                    $product_url,$product_image,null,null,
                    null);
            }else{

                gpls_woo_rfq_cart_set('gpls_woo_fav_array', $gpls_woo_fav_array);
            }


        }

    }


    function gpls_woo_rfq_get_product($id)
    {
        $product_id = 0;
        $variation_id = 0;
        $variation = array();

        $variable_product = wc_get_product($id);
        if (!$variable_product)
            return false;


        if ($variable_product->get_type() === "variable") {
            $variation = $variable_product->get_available_variations();
            $product_id = $variable_product->get_id();
            $variation_id = $id;
        } else {
            $product_id = $id;
        }


        return array("product-id" => $product_id, "variation-id" => $variation_id, "variation" => $variation);
    }

    function gpls_woo_rfq_get_checkout_return_url($submission)
    {
        $quote_url = pls_woo_rfq_get_link_to_rfq();
        if (($submission['rfqform_location'] ?? '') !== 'product') {
            return $quote_url;
        }

        $product_id = filter_var($submission['global_product_id'] ?? null, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
        $product = $product_id ? wc_get_product($product_id) : false;
        if (!$product || !is_post_publicly_viewable($product->get_id()) || post_password_required($product->get_id())) {
            return $quote_url;
        }

        $product_url = $product->get_permalink();
        return $product_url ? wp_validate_redirect($product_url, $quote_url) : $quote_url;
    }

    function gpls_woo_rfq_handle_checkout()
    {

        do_action('gpls_woo_rfq_before_normal_checkout_proceed');

        $proceed = true;

        $proceed = apply_filters('gplswoo_before_normal_checkout_proceed', $proceed);

        do_action('gpls_woo_rfq_after_normal_checkout_proceed', $proceed);

        if (!$proceed) {
            return;
        }

        if (is_user_logged_in()) {
            gpls_woo_rfq_handle_customer_checkout();

        } else {
            gpls_woo_rfq_handle_anon_checkout();
        }


    }

    function gpls_woo_rfq_handle_customer_checkout()
    {

        try {


            $gpls_woo_rfq_cart = gpls_woo_rfq_get_item('gpls_woo_rfq_cart');

            if (($gpls_woo_rfq_cart != false)) {


                if (!gpls_woo_rfq_verify_cart_form_nonce($_POST['gpls_woo_rfq_nonce'] ?? '')) {
                    return;
                }

                if (count($gpls_woo_rfq_cart) == 0) {
                    gpls_woo_rfq_add_notice(get_option('rfq_cart_wordings_rfq_cart_is_empty', __('You RFQ cart is empty and was not submitted', 'woo-rfq-for-woocommerce'), 'error'));
                    return;
                }
                $gpls_woo_rfq_cart = gpls_rfq_validate_cart_quantities($gpls_woo_rfq_cart, $_POST['cart'] ?? array());
                if (false === $gpls_woo_rfq_cart) {
                    return;
                }

                if (count($gpls_woo_rfq_cart) == 0) {
                    gpls_woo_rfq_add_notice(get_option('rfq_cart_wordings_rfq_cart_is_empty', __('You RFQ cart is empty and was not submitted', 'woo-rfq-for-woocommerce'), 'error'));
                    return;
                }


                $customer_id = apply_filters('woocommerce_checkout_customer_id', get_current_user_id());
                $user = get_user_by('id', $customer_id);

                $billing_email = $user->user_email;


                $order = wc_create_order(array(
                    'status' => 'pending',
                    'customer_id' => $customer_id,
                    'billing_email' => $billing_email
                ));


                $pf = new WC_Product_Factory();

                foreach ($gpls_woo_rfq_cart as $cart_item_key => $cart_item) {


                    $ids = gpls_woo_rfq_get_product($cart_item['product_id']);

                    $product_id = $cart_item['product_id'];

                    $_product = $pf->get_product($product_id);

                    if (!$_product) {
                        continue;
                    }

                    if (isset($cart_item['variation_id'])) {
                        $variation_id = $cart_item['variation_id'];
                    }
                    if (isset($ids['variations'])) {
                        $variations = $ids['variations'];
                    }

                    $quantity = $cart_item['quantity'];

                    if (!isset($variations)) {

                        if ($_product->get_type() === 'variable') {

                            $var_product = new WC_Product_Variable($product_id);
                            $variations = $var_product->get_available_variations();
                        } else {
                            $variations = array();
                        }
                    }

                    $cart_item = apply_filters('gpls_woo_rfq_cart_item', $cart_item, $quantity, $ids, $product_id, $_product, $variation_id, $variations);


                    if (!empty($cart_item['addons']) && class_exists('GPLS_WOO_RFQ_PLUS')) {

                        if (!isset($cart_item['bundled_by']) && !isset($cart_item['composite_parent'])) {
                            $item_id = $order->add_product(
                                $cart_item['data'],
                                $cart_item['quantity'],
                                array('subtotal' => $cart_item['line_subtotal'], 'total' => $cart_item['line_total'],
                                    'variation' => $cart_item['variation']
                                )
                            );
                        }

                    } else {

                        if (!isset($cart_item['bundled_by']) && !isset($cart_item['composite_parent'])) {
                            $item_id = $order->add_product(
                                $cart_item['data'],
                                $cart_item['quantity'],
                                array('variation' => $cart_item['variation']
                                )
                            );
                        }
                    }


                    $item = $order->get_item($item_id);

                    do_action('gpls_woo_rfq_add_to_order_custom_products', $_product, $cart_item, $cart_item_key, $item_id, $item, $order);

                    do_action('gpls_woo_rfq_order_item_meta', $item_id, $cart_item, $cart_item_key);


                    if (version_compare(WC()->version, '3.0', ">=")) {

                        $cart_item_temp = new WC_Order_Item($cart_item_key);

                        do_action('woocommerce_new_order_item', $item_id, $cart_item_temp, $order->get_id());

                        do_action('gpls_woo_rfq_woocommerce_new_order_item', $item_id, $cart_item, $order->get_id());
                    }
                    if (version_compare(WC()->version, '3.0', "<") || class_exists('VPC_Public')) {
                        do_action('gpls_woo_rfq_woocommerce_new_order_item', $item_id, $cart_item, $order->get_id());
                    }

                    do_action('rfqtk_woocommerce_checkout_create_order_line_item', $item, $cart_item_key, $gpls_woo_rfq_cart[$cart_item_key], $item_id, $cart_item);

                }


                $order->calculate_shipping();

                $order->calculate_taxes();

                $order->calculate_totals(true);

                $name_billing = 'billing';
                $address_billing = apply_filters('woocommerce_my_account_my_address_formatted_address', array(
                    'first_name' => get_user_meta($customer_id, $name_billing . '_first_name', true),
                    'last_name' => get_user_meta($customer_id, $name_billing . '_last_name', true),
                    'phone' => get_user_meta($customer_id, $name_billing . '_phone', true),
                    'company' => get_user_meta($customer_id, $name_billing . '_company', true),
                    'address_1' => get_user_meta($customer_id, $name_billing . '_address_1', true),
                    'address_2' => get_user_meta($customer_id, $name_billing . '_address_2', true),
                    'city' => get_user_meta($customer_id, $name_billing . '_city', true),
                    'state' => get_user_meta($customer_id, $name_billing . '_state', true),
                    'postcode' => get_user_meta($customer_id, $name_billing . '_postcode', true),
                    'country' => get_user_meta($customer_id, $name_billing . '_country', true)
                ), $customer_id, $name_billing);

                $name = 'shipping';
                $address_shipping = apply_filters('woocommerce_my_account_my_address_formatted_address', array(
                    'first_name' => get_user_meta($customer_id, $name . '_first_name', true),
                    'last_name' => get_user_meta($customer_id, $name . '_last_name', true),
                    'company' => get_user_meta($customer_id, $name . '_company', true),
                    'phone' => get_user_meta($customer_id, $name . '_phone', true),
                    'address_1' => get_user_meta($customer_id, $name . '_address_1', true),
                    'address_2' => get_user_meta($customer_id, $name . '_address_2', true),
                    'city' => get_user_meta($customer_id, $name . '_city', true),
                    'state' => get_user_meta($customer_id, $name . '_state', true),
                    'postcode' => get_user_meta($customer_id, $name . '_postcode', true),
                    'country' => get_user_meta($customer_id, $name . '_country', true)
                ), $customer_id, $name);

                $order->set_address($address_billing, 'billing');

                $order->set_address($address_shipping, 'shipping');

                $order->set_date_created(current_time('mysql', 0));


                $order->set_payment_method("gpls-rfq");

                if (isset($_POST['rfq_message'])) {
                    $message = trim(esc_html((sanitize_text_field(wp_unslash($_POST['rfq_message'])))));
                } else {
                    $message = "";
                }

                if (isset($message) && trim($message) != "") {
                    $order->set_customer_note($message);


                    $user = get_user_by('id', get_current_user_id());
                    $comment_author = $user->display_name;
                    $comment_author_email = $user->user_email;


                    $comment_post_ID = $order->get_id();
                    $comment_author_url = '';
                    $comment_content = $message;
                    $comment_agent = 'Customer';
                    $comment_type = 'order_note';
                    $comment_parent = 0;
                    $comment_approved = 1;
                    $commentdata = apply_filters('woocommerce_new_order_note_data', compact('comment_post_ID',
                        'comment_author', 'comment_author_email', 'comment_author_url', 'comment_content',
                        'comment_agent', 'comment_type', 'comment_parent', 'comment_approved'),
                        array('order_id' => $order->get_id(), 'is_customer_note' => 1));

                    $comment_id = wp_insert_comment($commentdata);


                    add_comment_meta($comment_id, 'is_customer_note', 1);

                    add_comment_meta($comment_id, 'note_added_by_customer', 1);


                }


                do_action('woocommerce_checkout_update_order_meta', $order->get_id(), $_POST);

                gpls_woo_rfq_cart_delete('gpls_woo_rfq_cart');

                $confirmation_message = get_option('gpls_woo_rfq_quote_submit_confirm_message', __('Your quote request has been successfully submitted!', 'woo-rfq-for-woocommerce'));

                gpls_woo_rfq_add_notice($confirmation_message, 'success');
                wc_add_notice($confirmation_message, 'success');

                $order_id = $order->get_id();

                do_action('gpls_woo_rfq_customer_checkout_end', $order_id, $_POST);

                $order->update_status("gplsquote-req");


                $return_url = gpls_woo_rfq_get_checkout_return_url($_POST);

                do_action('gpls_woo_rfq_after_normal_checkout', $order_id);

                $key = $order->get_order_key();

                $customer_unique_id = $customer_id;

                if (isset(WC()->session)) {
                    $customer_id = WC()->session->get_customer_unique_id();
                }


                $order_unique_id = wp_generate_uuid4();
                $hashed_order_unique_id = wp_hash($order_unique_id);
                $nonce = wp_create_nonce('gpls_woo_rfq_handle_rfq_cart_nonce');
                gpls_woo_rfq_cart_set('gpls_woo_rfq_LQ', array('order_id' => $order_id,
                    'nonce' => sanitize_key(wp_unslash($nonce)),
                    'customer_id' => $customer_id,
                    'anon' => 0,
                    'order_unique_id' => $order_unique_id
                ));
                wp_safe_redirect(add_query_arg(array('gpls_woo_rfq_nonce' => $nonce, 'key' => $key, 'ukey' => $hashed_order_unique_id), $return_url));

                exit;


            }
        } catch (Exception $ex) {
            np_write_log($ex->getMessage(), __FILE__, __LINE__);
        }


    }


    function gpls_woo_rfq_handle_anon_checkout()
    {

        if (!gpls_woo_rfq_verify_cart_form_nonce($_POST['gpls_woo_rfq_nonce'] ?? '')) {
            return;
        }


        try {

            $gpls_woo_rfq_cart = gpls_woo_rfq_get_item('gpls_woo_rfq_cart');

            if (($gpls_woo_rfq_cart != false)) {


                $name_billing = 'billing';

                $billing_state = "";

                if (isset($_POST['rfq_state_select'])) {
                    if ($_POST['rfq_state_select'] == "" && isset($_POST['rfq_state_text'])) {
                        $billing_state = sanitize_text_field(wp_unslash($_POST['rfq_state_text']));
                    } else {
                        $billing_state = sanitize_text_field(wp_unslash($_POST['rfq_state_select']));
                    }
                } else {
                    $billing_state = '';
                }

                if (!is_user_logged_in() && (!isset($_POST['rfq_fname']) || !isset($_POST['rfq_lname']) || !isset($_POST['rfq_email_customer']))) {

                    gpls_woo_rfq_add_notice(__('Please enter first name, last name and a valid email', 'woo-rfq-for-woocommerce'), 'error');

                    return;
                }

                $valid = true;

                if (isset($_POST['rfq_email_customer'])) {


                    if (!is_email(sanitize_text_field(wp_unslash(($_POST['rfq_email_customer']))))) {

                        gpls_woo_rfq_add_notice(__('Invalid email address.', 'woo-rfq-for-woocommerce'), 'error');

                        $valid = false;
                    }
                }

                if (isset($_POST['rfq_phone'])) {

                    if (!WC_Validation::is_phone(sanitize_text_field(wp_unslash($_POST['rfq_phone'])))) {

                        gpls_woo_rfq_add_notice(__('Invalid phone number.', 'woo-rfq-for-woocommerce'), 'error');

                        $valid = false;
                    }
                }

                if ($valid == false) {
                    return;
                }


                $address_billing = array(
                    'first_name' => sanitize_text_field(wp_unslash($_POST['rfq_fname'])),
                    'last_name' => sanitize_text_field(wp_unslash($_POST['rfq_lname'])),
                    'company' => sanitize_text_field(isset($_POST['rfq_company']) ? sanitize_text_field(wp_unslash($_POST['rfq_company'])) : ""),
                    'email' => sanitize_text_field(isset($_POST['rfq_email_customer']) ? sanitize_text_field(wp_unslash($_POST['rfq_email_customer'])) : ""),
                    'phone' => sanitize_text_field(isset($_POST['rfq_phone']) ? sanitize_text_field(wp_unslash($_POST['rfq_phone'])) : ""),
                    'address_1' => sanitize_text_field(isset($_POST['rfq_address']) ? sanitize_text_field(wp_unslash($_POST['rfq_address'])) : ""),
                    'address_2' => sanitize_text_field(isset($_POST['rfq_address2']) ? sanitize_text_field(wp_unslash($_POST['rfq_address2'])) : ""),
                    'city' => sanitize_text_field(isset($_POST['rfq_city']) ? sanitize_text_field(wp_unslash($_POST['rfq_city'])) : ""),
                    'state' => sanitize_text_field(wp_unslash($billing_state)),
                    'postcode' => sanitize_text_field(isset($_POST['rfq_zip']) ? sanitize_text_field(wp_unslash($_POST['rfq_zip'])) : ""),
                    'country' => sanitize_text_field(isset($_POST['rfq_billing_country']) ? sanitize_text_field(wp_unslash($_POST['rfq_billing_country'])) : "")
                );

                if (count($gpls_woo_rfq_cart) == 0) {
                    gpls_woo_rfq_add_notice(get_option('rfq_cart_wordings_rfq_cart_is_empty', __('You RFQ cart is empty and was not submitted', 'woo-rfq-for-woocommerce'), 'error'));
                    return;
                }


                $gpls_woo_rfq_cart = gpls_rfq_validate_cart_quantities($gpls_woo_rfq_cart, $_POST['cart'] ?? array());
                if (false === $gpls_woo_rfq_cart) {
                    return;
                }
                if (!$gpls_woo_rfq_cart) {
                    gpls_woo_rfq_add_notice(get_option('rfq_cart_wordings_rfq_cart_is_empty', __('You RFQ cart is empty and was not submitted', 'woo-rfq-for-woocommerce')), 'error');
                    return;
                }


                $customer_id = apply_filters('woocommerce_checkout_customer_id', get_current_user_id());


                $username = trim($address_billing['first_name'] . ' ' . $address_billing['last_name']);
                $account_policy = get_option('rfq_cart_sc_section_rfq_page_create_accounts', 'yes');
                $requested_account = '1' === ($_POST['rfq_createaccount'] ?? '');
                $create_account = in_array($account_policy, array('always', 'always_pwd'), true)
                    || ('yes' === $account_policy && $requested_account);

                if (!is_user_logged_in() && $create_account) {
                    $submitted_password = $_POST['account_password'] ?? '';
                    if ('always_pwd' === $account_policy && (!is_string($submitted_password) || trim($submitted_password) === '')) {
                        gpls_woo_rfq_add_notice(__('Please choose a password for your account.', 'woo-rfq-for-woocommerce'), 'error');
                        return;
                    }

                    $password = 'always' !== $account_policy && is_string($submitted_password) && trim($submitted_password) !== ''
                        ? wp_unslash($submitted_password)
                        : wp_generate_password();
                    $new_customer = wc_create_new_customer($address_billing['email'], '', $password);



                    if (is_wp_error($new_customer)) {

                        np_write_log($new_customer->get_error_message(), __FILE__, __LINE__);
                        gpls_woo_rfq_add_notice($new_customer->get_error_message(), 'error');
                    } else {
                        $customer_id = absint($new_customer);
                        $new_user = get_user_by('id', $customer_id);
                        if ($new_user) {
                            $username = $new_user->user_login;
                        }

                        update_user_meta($customer_id, 'first_name', $address_billing['first_name']);
                        update_user_meta($customer_id, 'last_name', $address_billing['last_name']);
                        foreach ($address_billing as $field => $value) {
                            update_user_meta($customer_id, 'billing_' . $field, $value);
                            update_user_meta($customer_id, 'shipping_' . $field, $value);
                        }
                    }
                }

                $order = wc_create_order(array(
                    'status' => 'pending',
                    'customer_id' => $customer_id,
                    'billing_email' => sanitize_text_field(wp_unslash($_POST['rfq_email_customer'] ?? ''))
                ));


                $pf = new WC_Product_Factory();

                foreach ($gpls_woo_rfq_cart as $cart_item_key => $cart_item) {


                    $ids = gpls_woo_rfq_get_product($cart_item['product_id']);


                    $product_id = $cart_item['product_id'];

                    $_product = $pf->get_product($product_id);
                    if (!$_product) {
                        continue;
                    }

                    if (isset($cart_item['variation_id'])) {
                        $variation_id = $cart_item['variation_id'];
                    }
                    if (isset($ids['variations'])) {
                        $variations = $ids['variations'];
                    }
                    $quantity = $cart_item['quantity'];


                    if (!isset($variations)) {

                        if ($_product->get_type() === 'variable') {

                            $var_product = new WC_Product_Variable($product_id);
                            $variations = $var_product->get_available_variations();
                        } else {
                            $variations = array();
                        }
                    }


                    $cart_item = apply_filters('gpls_woo_rfq_cart_item', $cart_item, $quantity, $ids, $product_id, $_product, $variation_id, $variations);


                    if (!empty($cart_item['addons']) && class_exists('GPLS_WOO_RFQ_PLUS')) {

                        if (!isset($cart_item['bundled_by']) && !isset($cart_item['composite_parent'])) {
                            $item_id = $order->add_product(
                                $cart_item['data'],
                                $cart_item['quantity'],
                                array('subtotal' => $cart_item['line_subtotal'], 'total' => $cart_item['line_total'],
                                    'variation' => $cart_item['variation']
                                )
                            );
                        }

                    } else {

                        if (!isset($cart_item['bundled_by']) && !isset($cart_item['composite_parent'])) {
                            $item_id = $order->add_product(
                                $cart_item['data'],
                                $cart_item['quantity'],
                                array('variation' => $cart_item['variation']
                                )
                            );
                        }
                    }


                    $item = $order->get_item($item_id);

                    do_action('gpls_woo_rfq_add_to_order_custom_products', $_product, $cart_item, $cart_item_key, $item_id, $item, $order);

                    do_action('gpls_woo_rfq_order_item_meta', $item_id, $cart_item, $cart_item_key);

                    if (version_compare(WC()->version, '3.0', ">=")) {

                        $cart_item_temp = new WC_Order_Item($cart_item_key);

                        do_action('woocommerce_new_order_item', $item_id, $cart_item_temp, $order->get_id());
                        do_action('gpls_woo_rfq_woocommerce_new_order_item', $item_id, $cart_item, $order->get_id());

                    }

                    if (version_compare(WC()->version, '3.0', "<") || class_exists('VPC_Public')) {
                        do_action('gpls_woo_rfq_woocommerce_new_order_item', $item_id, $cart_item, $order->get_id());
                    }

                    do_action('rfqtk_woocommerce_checkout_create_order_line_item', $item, $cart_item_key, $gpls_woo_rfq_cart[$cart_item_key], $item_id, $cart_item);
                }


                $name = 'shipping';

                $order->set_address($address_billing, 'billing');
                $order->set_address($address_billing, 'shipping');


                $order->set_billing_email(sanitize_text_field(wp_unslash($_POST['rfq_email_customer'] ?? '')));
                $order->set_billing_first_name(sanitize_text_field(wp_unslash($_POST['rfq_fname'] ?? '')));
                $order->set_billing_last_name(sanitize_text_field(wp_unslash($_POST['rfq_lname'] ?? '')));


                $order->set_date_created(current_time('mysql', 0));

                $order->calculate_shipping();

                $order->calculate_taxes();
                $order->calculate_totals();

                $order->set_payment_method("gpls-rfq");

                if (isset($_POST['rfq_message'])) {
                    $message = trim(esc_html((sanitize_text_field(wp_unslash(($_POST['rfq_message']))))));
                } else {
                    $message = "";
                }

                if (isset($message) && trim($message) != "") {
                    $order->set_customer_note($message);


                    $comment_author = $username;
                    $comment_author_email = sanitize_text_field(wp_unslash($_POST['rfq_email_customer'] ?? ''));

                    $comment_post_ID = $order->get_id();
                    $comment_author_url = '';
                    $comment_content = $message;
                    $comment_agent = 'Customer';
                    $comment_type = 'order_note';
                    $comment_parent = 0;
                    $comment_approved = 1;
                    $commentdata = apply_filters('woocommerce_new_order_note_data', compact('comment_post_ID',
                        'comment_author', 'comment_author_email', 'comment_author_url',
                        'comment_content', 'comment_agent', 'comment_type', 'comment_parent',
                        'comment_approved'), array('order_id' => $order->get_id(), 'is_customer_note' => 1));

                    $comment_id = wp_insert_comment($commentdata);


                    add_comment_meta($comment_id, 'is_customer_note', 1);

                    add_comment_meta($comment_id, 'note_added_by_customer', 1);


                }


                do_action('woocommerce_checkout_update_order_meta', $order->get_id(), $_POST);

                gpls_woo_rfq_cart_delete('gpls_woo_rfq_cart');

                $confirmation_message = get_option('gpls_woo_rfq_quote_submit_confirm_message',
                    __('You RFQ has been successfully submitted!', 'woo-rfq-for-woocommerce'));

                gpls_woo_rfq_add_notice($confirmation_message, 'success');
                wc_add_notice($confirmation_message, 'success');
                $order_id = $order->get_id();

                do_action('gpls_woo_rfq_customer_checkout_end', $order_id, $_POST);

                $order->update_status("gplsquote-req");

                $return_url = gpls_woo_rfq_get_checkout_return_url($_POST);

                do_action('gpls_woo_rfq_after_normal_checkout', $order_id);

                $key = $order->get_order_key();


                $nonce = wp_create_nonce('gpls_woo_rfq_handle_rfq_cart_nonce');
                $order_unique_id = wp_generate_uuid4();
                $hashed_order_unique_id = wp_hash($order_unique_id);
                gpls_woo_rfq_cart_set('gpls_woo_rfq_LQ', array('order_id' => $order_id,
                    'nonce' => sanitize_key(wp_unslash($nonce)),
                    'customer_id' => $customer_id,
                    'anon' => 0,
                    'order_unique_id' => $order_unique_id
                ));
                wp_safe_redirect(add_query_arg(array('gpls_woo_rfq_nonce' => $nonce, 'key' => $key, 'ukey' => $hashed_order_unique_id), $return_url));


                exit;

            }
        } catch (Exception $ex) {
            np_write_log($ex->getMessage(), __FILE__, __LINE__);
        }
    }

    function gpls_woo_rfq_woocommerce_before_checkout_process()
    {


    }


    function gpls_woo_rfq_woocommerce_cart_emptied()
    {


    }

    function gpls_woo_rfq_order_received()
    {

    }


    function gpls_woo_rfq_woocommerce_RFQ_load_payment_gateway()
    {
    }


    function gpls_woo_rfq_woocommerce_RFQ_only_add_to_cart()
    {
        if (!isset($_POST['_wpnonce'])
            || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'] ?? '')), 'woocommerce-process_checkout')) {
            return;
        }


        if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) &&
            sanitize_text_field(wp_unslash($GLOBALS["gpls_woo_rfq_checkout_option"] ?? '')) == 'rfq') {

            gpls_woo_rfq_remove_filters();

        }


    }

    function gpls_woo_rfq_filter_check()
    {
        if ($GLOBALS["gpls_woo_rfq_show_prices"] == 'yes') {

            gpls_woo_rfq_remove_filters();
            gpls_woo_rfq_remove_filters_normal_checkout();
        }
    }


    function gpls_woo_rfq_remove_filters()
    {
        remove_filter('woocommerce_cart_product_price', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_cart_totals_order_total_html', 'gpls_woo_rfq_total_prices');
        remove_filter('woocommerce_cart_item_price', 'gpls_woo_rfq_hide_cart_prices', 10, 3);
        remove_filter('woocommerce_cart_product_price', 'gpls_woo_rfq_hide_woocommerce_cart_product_price', 10, 2);
        remove_filter('woocommerce_cart_product_subtotal', 'gpls_woo_rfq_hide_woocommerce_cart_product_subtotal', 10, 3);
        remove_filter('woocommerce_cart_item_subtotal', 'gpls_woo_rfq_hide_woocommerce_cart_item_subtotal', 10, 3);
        remove_filter('woocommerce_cart_subtotal', 'gpls_woo_rfq_hide_woocommerce_cart_subtotal', 10, 3);
        remove_filter('woocommerce_get_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_sale_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);

        remove_filter('woocommerce_get_price_excluding_tax', 'gpls_woo_rfq_individual_price_hidden_tax', 1000, 3);
        remove_filter('woocommerce_get_price_including_tax', 'gpls_woo_rfq_individual_price_hidden_tax', 1000, 3);

        remove_filter('woocommerce_product_get_price', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_product_is_on_sale', 'gpls_woo_rfq_product_is_on_sale', 1000, 2);
        remove_filter('woocommerce_bundle_is_on_sale', 'gpls_woo_rfq_product_is_on_sale', 1000, 2);
        remove_filter('woocommerce_bundle_sale_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_bundle_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_grouped_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_bundled_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_variation_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_variable_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_free_sale_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_get_variation_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_get_price_html_from_to', 'gpls_woo_rfq_individual_price_html_from_to', 1000, 4);
        remove_filter('woocommerce_get_variation_price', 'gpls_woo_rfq_individual_price_hidden_variation_html', 1000, 4);
        remove_filter('woocommerce_get_variation_sale_price', 'gpls_woo_rfq_individual_price_hidden_variation_html', 1000, 4);
        remove_filter('woocommerce_get_variation_regular_price', 'gpls_woo_rfq_individual_price_hidden_variation_html', 1000, 4);
        remove_filter('woocommerce_order_formatted_line_subtotal', 'gpls_woo_rfq_order_formatted_line_subtotal', 100, 3);
        remove_filter('woocommerce_get_formatted_order_total', 'gpls_woo_rfq_get_formatted_order_total', 100, 2);
        remove_filter('woocommerce_get_order_item_totals', 'gpls_woo_rfq_woocommerce_get_order_item_totals', 100, 2);


    }


    function gpls_woo_rfq_is_purchasable($purchasable, $product)
    {

        $checkout_option = $GLOBALS["gpls_woo_rfq_checkout_option"];

        if ('rfq' === $checkout_option) {
            return gpls_woo_rfq_can_view_product($product);
        }

        return gpls_woo_rfq_normal_is_purchasable($purchasable, $product);
    }


    function gpls_woo_rfq_normal_is_purchasable($purchasable, $product)
    {
        if (!gpls_woo_rfq_can_view_product($product)) {
            return false;
        }

        return 'yes' === gpls_woo_get_rfq_enable($product) ? true : $purchasable;
    }

    function gpls_woo_rfq_get_availability($availability, $product)
    {
        return true;


    }


    function gpls_woo_rfq_cart_item_remove_link($link, $cart_item_key)
    {

        $gpls_woo_rfq_cart = gpls_woo_rfq_get_item('gpls_woo_rfq_cart');

        if (($gpls_woo_rfq_cart = false)) {
            return '';
        }


        if (isset($gpls_woo_rfq_cart[$cart_item_key])) {
            $cart_item = $gpls_woo_rfq_cart[$cart_item_key];
            if (isset($cart_item['bundled_by']) && isset($cart_item['bundled_by'])) {

                {

                    return '';
                }
            }
        }

        return $link;
    }

    function gpls_woo_rfq_create_page()
    {
        $create_page_once = get_option('gpls_woo_rfq_qr_page_check');

        if ($create_page_once != "yes") {

            $checkout_option = 0;
            if (get_option('settings_gpls_woo_rfq_checkout_option', 'normal_checkout') == 'rfq') {
                $checkout_option = 1;
            }

            $rfq_page = get_option('rfq_cart_sc_section_show_link_to_rfq_page', NULL);

            if ($rfq_page == false) {

                if ($checkout_option == 1) {
                    try {

                        $page = get_page_params();

                        $pageid = wp_insert_post($page, false);

                        if ($pageid == true) {

                            $new_page = get_post($pageid);
                            update_option('rfq_cart_sc_section_show_link_to_rfq_page', $new_page->guid);
                        }


                    } catch (Exception $e) {

                    }
                }
            }

            update_option('gpls_woo_rfq_qr_page_check', "yes");
        }


        $allow_favorites = get_option('settings_gpls_woo_rfq_allow_favorites', 'no');

        $allow_favs=get_option('settings_gpls_woo_rfq_allow_favorites','no');
        $allow_favs_anon=get_option('settings_gpls_woo_rfq_allow_anon_favorites','no');

        if (($allow_favs=="yes" && is_user_logged_in()) ||
            (get_current_user_id() ==0 && $allow_favs=="yes" && $allow_favs_anon=='yes') ) {

            $create_page_once = get_option('gpls_woo_fav_qr_page_check');
            if ($create_page_once != "yes") {

                $checkout_option = 1;

                $rfq_page = get_option('rfq_cart_sc_section_link_to_favorites_page', NULL);

                if ($rfq_page == false) {

                    if ($checkout_option == 1) {
                        try {

                            $page = get_fav_page_params();

                            $pageid = wp_insert_post($page, false);

                            if ($pageid == true) {

                                $new_page = get_post($pageid);
                                update_option('rfq_cart_sc_section_link_to_favorites_page', $new_page->guid);
                            }


                        } catch (Exception $e) {

                        }
                    }
                }

                update_option('gpls_woo_fav_qr_page_check', "yes");
            }

        }


    }

    function gpls_woo_rfq_hide_rfq_page($items, $menu, $args)
    {



        $page_post = null;

        $checkout_option = 0;
        if (get_option('settings_gpls_woo_rfq_checkout_option', 'normal_checkout') == 'rfq') {
            $checkout_option = 1;
        }


        if (function_exists('is_user_logged_in')) {
            if (get_option('settings_gpls_woo_rfq_checkout_option', 'normal_checkout') == 'normal_checkout'
                && (get_option('settings_gpls_woo_rfq_hide_visitor_prices', 'no') == 'yes' && !is_user_logged_in())
            ) {
            }
        }

        if ($checkout_option == 1) {

            $home = home_url() . '/quote-request/';

            $rfq_page = get_option('rfq_cart_sc_section_show_link_to_rfq_page', $home);

            if (isset($rfq_page) &&!is_admin()) {

                $link_to_rfq_page_url = trim($rfq_page);

                if ($link_to_rfq_page_url != false && isset($link_to_rfq_page_url)) {
                    $link_to_rfq_page_url = trim(preg_replace('"' . gpls_woo_rfq_remove_http(get_site_url()) . '"', '',
                        gpls_woo_rfq_remove_http($link_to_rfq_page_url)));

                    $link_to_rfq_page_path = $link_to_rfq_page_url;

                    $page_post = get_page_by_path($link_to_rfq_page_path);
                }


                if ($page_post != null) {

                    foreach ($items as $key => $item) {
                        if ($item->object_id == $page_post->ID)
                            unset($items[$key]);
                    }

                }
            }
        }

        $allow_favs=get_option('settings_gpls_woo_rfq_allow_favorites','no');
        $allow_favs_anon=get_option('settings_gpls_woo_rfq_allow_anon_favorites','no');


        if (get_option('settings_gpls_woo_rfq_allow_favorites', 'no') == 'no'
        ||get_option('settings_gpls_woo_rfq_allow_menu', 'no') == 'no'
        ||  (get_current_user_id() ==0 &&  $allow_favs_anon=='no')
        )
        {

                $rfq_page = get_option('rfq_cart_sc_section_link_to_favorites_page', NULL);

                if (isset($rfq_page)) {

                    $link_to_rfq_page_url = trim($rfq_page);

                    if ($link_to_rfq_page_url != false && isset($link_to_rfq_page_url)) {
                        $link_to_rfq_page_url = trim(preg_replace('"' . gpls_woo_rfq_remove_http(get_site_url()) . '"', '',
                            gpls_woo_rfq_remove_http($link_to_rfq_page_url)));

                        $link_to_rfq_page_path = $link_to_rfq_page_url;

                        $page_post = get_page_by_path($link_to_rfq_page_path);
                    }


                    if ($page_post != null &&!is_admin()) {

                        foreach ($items as $key => $item) {
                            if ($item->object_id == $page_post->ID)
                                unset($items[$key]);
                        }

                    }
                }

        }


        return $items;
    }

    function gpls_woo_rfq_check_menu()
    {

        $page_post = null;
        $checkout_option = 0;

        if (get_option('settings_gpls_woo_rfq_checkout_option', 'normal_checkout') == 'normal_checkout') {
            $checkout_option = 1;
        }

        if ($checkout_option == 11) {

            $run_once = get_option('gpls_woo_rfq_menu_check');

            if ($run_once == false) {

                $rfq_page = get_option('rfq_cart_sc_section_show_link_to_rfq_page', NULL);

                if (trim($rfq_page) != '' && $rfq_page != NULL) {

                    $page_post_id = url_to_postid($rfq_page);

                    if ($page_post_id == null) {
                        return;
                    }

                    $page_request = get_post($page_post_id);

                    if ($page_request != null && $page_request->post_status == 'publish') {

                        $pageid = $page_request->ID;

                        try {
                            $menu_name = 'primary';
                            $locations = get_nav_menu_locations();

                            if (count($locations) == 0) {
                                return;
                            }

                            $menu_id = $locations[$menu_name];

                            $mymenu = wp_get_nav_menu_object($menu_id);
                            $menuID = (int)$mymenu->term_id;

                            $itemData = array(
                                'menu-item-object-id' => $pageid,
                                'menu-item-parent-id' => 0,
                                'menu-item-position' => 100,
                                'menu-item-object' => 'page',
                                'menu-item-type' => 'post_type',
                                'menu-item-status' => 'publish'
                            );


                            wp_update_nav_menu_item($menuID, 0, $itemData);

                            update_option('gpls_woo_rfq_menu_check', true);

                        } catch (Exception $e) {

                        }

                    }
                }


            }
        }


    }

    function gpls_woo_rfq_get_id_from_guid($guid)
    {
        global $wpdb;

        return ($guid);

    }


    function gpls_woo_rfq_woocommerce_cart_totals_fee_html($total, $fee)
    {

        $temp_total = false;


        return $temp_total;

    }

    function gpls_woo_rfq_woocommerce_woocommerce_product_is_in_stock($status)
    {


        if (get_option('settings_gpls_woo_rfq_checkout_option', 'normal_checkout') == "rfq") {
            $status = 'instock';

        }

        return $status;


    }

    function get_page_params()
    {
        $page = array();
        $page['post_type'] = 'page';
        $page['post_content'] = '[gpls_woo_rfq_get_cart_sc]';
        $page['post_parent'] = 0;
        $page['post_status'] = 'publish';
        $page['post_title'] = 'Quote Request';
        $page['post_author'] = 1;
        $page['post_name'] = 'quote-request';
        $page['comment_status'] = 'closed';
        $page['ping_status'] = 'closed';

        return $page;
    }


    function get_fav_page_params()
    {
        $page = array();
        $page['post_type'] = 'page';
        $page['post_content'] = '[gpls_woo_rfq_get_favs_sc]';
        $page['post_parent'] = 0;
        $page['post_status'] = 'publish';
        $page['post_title'] = 'Favorites';
        $page['post_author'] = 1;
        $page['post_name'] = 'product-favorites';
        $page['comment_status'] = 'closed';
        $page['ping_status'] = 'closed';

        return $page;
    }


    function gpls_woo_rfq_print_script_init()
    {

        if (!is_admin()) {


            $url_js = gpls_woo_rfq_URL . 'gpls_assets/js/gpls_woo_rfq.js';
            $url_js_path = gpls_woo_rfq_DIR . 'gpls_assets/js/gpls_woo_rfq.js';
            wp_enqueue_script('gpls_woo_rfq_js', $url_js, array('jquery'), filemtime( __FILE__ ), true);

            $url_css = gpls_woo_rfq_URL . 'gpls_assets/css/gpls_woo_rfq.css';
            $url_css_path = gpls_woo_rfq_DIR . 'gpls_assets/css/gpls_woo_rfq.css';
            wp_enqueue_style('gpls_woo_rfq_css', $url_css, array(), filemtime( __FILE__ ));


            $is_product_page = false;


            if (isset($_SERVER['REQUEST_URI'])) {
                $url = get_site_url() . sanitize_url(wp_unslash($_SERVER['REQUEST_URI']));

            }


            $path = wp_parse_url($url, PHP_URL_PATH);
            $path_array = explode("/", trim($path, "/"));


            if ($path_array[0] == "product") {
                $is_product_page = true;
            }

            global $wp_query;
            if (isset($wp_query)) {
                if (function_exists('is_product')) {
                    if (is_product()) {
                        $is_product_page = true;
                    }
                }
            }


            if ($is_product_page == true) {

                global $product;

                if (get_the_ID() == false) return;

                if (!is_object($product) && !function_exists('wc_get_product')) return;

                if (!is_object($product)) $product = wc_get_product(get_the_ID());

                if (!isset($product) || !is_object($product)) {
                    return;
                }

                if ($product->get_type() == 'external') {
                    return;
                }

                $rfq_enable = gpls_woo_get_rfq_enable($product);

                $rfq_product_script = "";

                $rfq_enable = gpls_woo_get_rfq_enable($product);

                $rfq_check = false;
                $normal_check = false;
                $rfq_check = false;
                $normal_check = false;

                if (get_option('settings_gpls_woo_rfq_checkout_option', 'normal_checkout') == "rfq") {
                    add_filter('woocommerce_cart_needs_payment', 'gpls_woo_rfq_cart_needs_payment', 1000, 2);

                    $rfq_check = true;
                    $normal_check = false;

                    if (get_option('settings_gpls_woo_rfq_show_prices', 'no') == 'yes') {
                        $rfq_check = false;
                        $normal_check = true;
                    }
                }

                if (get_option('settings_gpls_woo_rfq_checkout_option', 'normal_checkout') == "normal_checkout") {
                    $rfq_check = false;
                    $normal_check = true;
                }

                if (function_exists('is_user_logged_in')) {
                    if (get_option('settings_gpls_woo_rfq_hide_visitor_prices', 'no') == 'yes' && !is_user_logged_in()) {
                        $rfq_check = true;
                        $normal_check = false;

                    }
                }

                if ($rfq_enable != 'yes' ||
                    (isset($GLOBALS["gpls_woo_rfq_checkout_option"])
                        && $GLOBALS["gpls_woo_rfq_checkout_option"] == "rfq")) return;

                if (($normal_check == false || get_option('settings_gpls_woo_rfq_normal_checkout_show_prices', 'no') != 'no')) return;


                $custom_js =
                    "      
               if (typeof jQuery != 'undefined') {


    jQuery(document ).ready( function() {
    
     jQuery('.gpls_rfq_set' ).on( 'click', function() {
});

 jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >*).show();


    jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >*').attr('style','visibility: visible !important;');

    jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >*').attr('style','opacity: 1 !important;');



            jQuery( '#woo_pp_ec_button_product' ).hide();
        jQuery( '#woo_pp_ec_button_product' ).attr('style','display: none ');
        jQuery( '#single_add_to_cart_button' ).hide();
        jQuery( '#single_add_to_cart_button' ).attr('style','display: none ');
        jQuery( '.woocommerce-Price-amount,.from, .price,.total, .bundle_price,.wc-pao-col2,.wc-pao-subtotal-line, .product-selector__price' ).hide();
        jQuery( '.woocommerce-Price-amount,.from, .price,.total, .bundle_price,.wc-pao-col2,.wc-pao-subtotal-line, .product-selector__price' ).attr('style','display: none ');

        jQuery( '.woocommerce-Price-amount,.from, .price,.total, .bundle_price,.wc-pao-col2,.wc-pao-subtotal-line, .product-selector__price' ).hide();
        jQuery( '.woocommerce-Price-amount,.from, .price,.total, .bundle_price,.wc-pao-col2,.wc-pao-subtotal-line, .product-selector__price' ).attr('style','visibility: collapse');

       

    });
    
     jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >*').show();


    jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >*').attr('style','visibility: visible !important;');

    jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >*').attr('style','opacity: 1 !important;');
    
}
";
                wp_add_inline_script('gpls_woo_rfq_js', $custom_js);

                $custom_css = "
                .related .woocommerce-Price-amount >*,
.related .from >*,
.related .price >*,
.related .total >*
.related .amount >*
.related .bundle_price >*{
    visibility: visible !important ;
    

}

.related .woocommerce-Price-amount,
.related .price,
.related .total,
.related .bundle_price,
.related .amount{
    
    visibility:visible !important;
}
                
                .woocommerce-Price-amount,.from, .price, .product-selector__price,
                  .total, .bundle_price,.wc-pao-col2{visibility: collapse}
#woo_pp_ec_button_product {display:none !important}
.single-product div.product form.cart .single_add_to_cart_button{visibility: hidden}
.gpls_rfq_set{visibility:visible !important}

.related .woocommerce-Price-amount >*,
.related .from >*,
.related .price >*,
.related .total >*
.related .amount >*
.related .bundle_price >*{
    visibility: visible !important ;
    

}

.related .woocommerce-Price-amount,
.related .price,
.related .total,
.related .bundle_price,
.related .amount{
   
    visibility:visible !important;
}


";

                wp_add_inline_style('gpls_woo_rfq_css', $custom_css);

            }


        }

    }


    function gpls_woo_rfq_print_script()
    {

        if (!is_admin()) {


            $url_js = gpls_woo_rfq_URL . 'gpls_assets/js/gpls_woo_rfq.js';
            $url_js_path = gpls_woo_rfq_DIR . 'gpls_assets/js/gpls_woo_rfq.js';
            wp_enqueue_script('gpls_woo_rfq_js', $url_js, array('jquery'), filemtime( __FILE__ ), true);

            $url_css = gpls_woo_rfq_URL . 'gpls_assets/css/gpls_woo_rfq.css';
            $url_css_path = gpls_woo_rfq_DIR . 'gpls_assets/css/gpls_woo_rfq.css';
            wp_enqueue_style('gpls_woo_rfq_css', $url_css, array(), filemtime( __FILE__ ));


            $is_product_page = false;

            if (isset($_SERVER['REQUEST_URI'])) {
                $url = get_site_url() . sanitize_url(wp_unslash($_SERVER['REQUEST_URI']));

            }

            $path = wp_parse_url($url, PHP_URL_PATH);
            $path_array = explode("/", trim($path, "/"));


            if ($path_array[0] == "product") {
                $is_product_page = true;
            }

            global $wp_query;
            if (isset($wp_query)) {
                if (function_exists('is_product')) {
                    if (is_product()) {
                        $is_product_page = true;
                    }
                }
            }


            if ($is_product_page == true) {

                $custom_js =
                    "      
              if (typeof jQuery != 'undefined') {

    jQuery(document ).ready( function() {
     jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >*').show();


    jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >*').attr('style','visibility: visible !important;');

    jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >*').attr('style','opacity: 1 !important;');
        jQuery('.gpls_rfq_set' ).on( 'click', function() {
});
       
        jQuery( '#woo_pp_ec_button_product' ).hide();
        jQuery( '#woo_pp_ec_button_product' ).attr('style','display: none ');
        jQuery( '#single_add_to_cart_button' ).hide();
        jQuery( '#single_add_to_cart_button' ).attr('style','display: none ');
        jQuery( '.woocommerce-Price-amount,.from, .price,.total, .bundle_price,.wc-pao-col2,.wc-pao-subtotal-line, .product-selector__price' ).hide();
        jQuery( '.woocommerce-Price-amount,.from, .price,.total, .bundle_price,.wc-pao-col2,.wc-pao-subtotal-line, .product-selector__price' ).attr('style','visibility: collapse ');

        jQuery( '.woocommerce-Price-amount,.from, .price,.total, .bundle_price,.wc-pao-col2,.wc-pao-subtotal-line, .product-selector__price' ).hide();
        jQuery( '.woocommerce-Price-amount,.from, .price,.total, .bundle_price,.wc-pao-col2,.wc-pao-subtotal-line, .product-selector__price' ).attr('style','visibility: collapse');

   

    });
     jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >').show();


    jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >*').attr('style','visibility: visible !important;');

    jQuery( '.related .woocommerce-Price-amount >*,' +
        '.related .from >*,' +
        '.related .price >*,' +
        '.related .total >*,' +
        '.related .amount >*,' +
        '.related  .bundle_price >*').attr('style','opacity: 1 !important;');
}
";
                wp_add_inline_script('gpls_woo_rfq_js', $custom_js);

                echo "<div class='gpls_script' style='display: none'><script> "
                    . ($custom_js) . '</script></div>';


                esc_html("<div class='gpls_script'
                 style='display: none'><style>.single_add_to_cart_button 
                 { visibility: hidden} 
                 #woo_pp_ec_button_product {display:none !important}
                  .gpls_rfq_set{visibility: visible !important;}</style></div>");

                $custom_css = "
                
                .related .woocommerce-Price-amount >*,
.related .from >*,
.related .price >*,
.related .total >*
.related .amount >*
.related .bundle_price >*{
    visibility: visible !important ;
   

}

.related .woocommerce-Price-amount,
.related .price,
.related .total,
.related .bundle_price,
.related .amount{
     
     visibility: visible !important ;
}
                
                .woocommerce-Price-amount,.from, .price, .product-selector__price,  .total, .bundle_price,.wc-pao-col2 {visibility: collapse}
#woo_pp_ec_button_product {visibility: collapse}

.single-product div.product form.cart .single_add_to_cart_button{visibility: hidden}
.gpls_rfq_set{visibility:visible !important}

.related .woocommerce-Price-amount >*,
.related .from >*,
.related .price >*,
.related .total >*
.related .amount >*
.related .bundle_price >*{
    visibility: visible !important ;
     

}

.related .woocommerce-Price-amount,
.related .price,
.related .total,
.related .bundle_price,
.related .amount{
    
     visibility: visible !important ;
}
";

                wp_add_inline_style('gpls_woo_rfq_css', $custom_css);

                echo '<div class="gpls_script" style="display: none"><style>'
                    . ($custom_css) . '</style></div>';


            }


        }

    }


    function gpls_woo_rfq_print_script_show_single_add()
    {


        if (!is_admin()) {


            $rfq_product_script = "jQuery(document ).ready( function() { jQuery( '.single_add_to_cart_button' ).show();
                jQuery( '.single_add_to_cart_button' ).attr('style','visibility: visible');
                 jQuery('.single_add_to_cart_button').prop('disabled',false);;
                 jQuery('.gpls_rfq_set').prop('disabled', false);  
                  
                });";


            echo "<div class='gpls_script' style='display: none'><script> " .
                $rfq_product_script . '</script></div>';

            $url_js = gpls_woo_rfq_URL . 'gpls_assets/js/gpls_woo_rfq.js';
            $url_js_path = gpls_woo_rfq_DIR . 'gpls_assets/js/gpls_woo_rfq.js';
            wp_enqueue_script('gpls_woo_rfq_js', $url_js, array('jquery'), filemtime( __FILE__ ), true);


            $custom_js =
                "jQuery(document ).ready( function() { jQuery( '.single_add_to_cart_button' ).show();
                jQuery( '.single_add_to_cart_button' ).attr('style','visibility: visible');
                 jQuery('.single_add_to_cart_button').prop('disabled',false);;
                 jQuery('.gpls_rfq_set').prop('disabled', false);
                 
                
                });";

            wp_add_inline_script('gpls_woo_rfq_js', $custom_js);


            $url_css = gpls_woo_rfq_URL . 'gpls_assets/css/gpls_woo_rfq.css';
            $url_css_path = gpls_woo_rfq_DIR . 'gpls_assets/css/gpls_woo_rfq.css';
            wp_enqueue_style('gpls_woo_rfq_css', $url_css, array(), filemtime( __FILE__ ));

            $custom_css = ".single_add_to_cart_button {visibility:visible;} ";
            wp_add_inline_style('gpls_woo_rfq_css', $custom_css);
        }

    }

function gpls_woo_rfq_woocommerce_add_to_cart($cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data)
    {
        $request = $_REQUEST;
        $is_set = false;

        gpls_woo_rfq_cart_delete('gpls_woo_rfq_cart_notices');

        global $woocommerce;

        gpls_woo_rfq_remove_filters_normal_checkout();

        $checkout_option = "normal_checkout";

        if (isset($GLOBALS["gpls_woo_rfq_checkout_option"])) {
            $checkout_option = $GLOBALS["gpls_woo_rfq_checkout_option"];
        }


        $product = wc_get_product($product_id);

        $rfq_enable_rfq_checkout = gpls_woo_get_rfq_enable($product);
        if(!isset($_REQUEST['rfq_id'])){
            $rfq_enable_rfq_checkout="no";
        }

        $rfq_enable_rfq_checkout = apply_filters('rfq_enable_rfq_checkout_filter',
            $rfq_enable_rfq_checkout, $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data);

        if ($checkout_option == "rfq") {

            add_filter('woocommerce_is_purchasable', 'gpls_woo_rfq_is_purchasable', 1000, 2);
            add_filter('woocommerce_variation_is_purchasable', 'gpls_woo_rfq_is_purchasable', 1000, 2);

            add_filter('woocommerce_is_purchasable', 'gpls_woo_rfq_normal_is_purchasable', 1000, 2);
            add_filter('woocommerce_variation_is_purchasable', 'gpls_woo_rfq_normal_is_purchasable', 1000, 2);

            do_action('gpls_woo_rfq_woocommerce_add_to_woo_cart_action',
                $rfq_enable_rfq_checkout, $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data);

            return;
        }

        if (!(isset($_POST['_wpnonce']) && wp_verify_nonce(sanitize_key(wp_unslash($_POST['_wpnonce'])), 'rfq_id_nonce')
        )

        ) {

            if ($checkout_option == "normal_checkout") {

                if ($rfq_enable_rfq_checkout == 'yes') {

                    WC()->cart->remove_cart_item($cart_item_key);

                    return;
                }
            }

        } else {
            $is_set = false;
        }


        $product = wc_get_product($product_id);
        $rfq_enable = gpls_woo_get_rfq_enable($product);

        $is_an_rfq = false;


        if (($rfq_enable == 'yes'
                && isset($_REQUEST["rfq_product_id"]) && $_REQUEST["rfq_product_id"] != "-1")
            || ($rfq_enable == 'yes' && isset($_GET["add-to-cart"]))) {
            $is_an_rfq = true;
        }
        if (($rfq_enable == 'yes' && isset($_GET["add-to-cart"]))
            && get_option('settings_gpls_woo_rfq_normal_checkout_show_prices', 'no') == 'yes'
            && !isset($_REQUEST["rfq_product_id"])
        ) {
            $is_an_rfq = false;
        }


        $is_an_rfq = apply_filters('gpls_woo_rfq_is_an_rfq_add_to_cart', $is_an_rfq, $_REQUEST, $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data, $rfq_enable);


        $product = wc_get_product($product_id);

        do_action('gpls_woo_rfq_woocommerce_before_add_to_rfq_cart', $is_an_rfq, $request, $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data);

        $quantity = apply_filters('gpls_woo_rfq_woocommerce_quantity_add_to_rfq_cart', $quantity, $cart_item_key, $product_id);


        do_action('gpls_woo_rfq_woocommerce_add_to_cart_is_normal', $is_an_rfq, $request, $cart_item_key, $product_id, $quantity, $variation_id, $variation,
            $cart_item_data, $rfq_enable);

        if ($is_an_rfq) {

            WC()->cart->cart_contents[$cart_item_key]['keep'] = 'no';


            add_filter('woocommerce_is_purchasable', 'gpls_woo_rfq_normal_is_purchasable', 1000, 2);
            add_filter('woocommerce_variation_is_purchasable', 'gpls_woo_rfq_normal_is_purchasable', 1000, 2);

            add_filter('wc_add_to_cart_message_html', 'gpls_woo_rfq_remove_cart_notices', 1, 3);


            $gpls_woo_rfq_cart = gpls_woo_rfq_get_item('gpls_woo_rfq_cart');

            if (($gpls_woo_rfq_cart == false)) {
                $gpls_woo_rfq_cart = array();
            }

            if (isset($gpls_woo_rfq_cart[$cart_item_key])) {
                $old_qty = $gpls_woo_rfq_cart[$cart_item_key]['quantity'];
            } else {
                $old_qty = 0;
            }

            $new_quantity = $old_qty + $quantity;

            $new_quantity = apply_filters('gpls_woo_rfq_woocommerce_quantity_add_to_rfq_cart', $new_quantity, $cart_item_key, $product_id);

            $gpls_woo_rfq_cart[$cart_item_key] = WC()->cart->cart_contents[$cart_item_key];

            $gpls_woo_rfq_cart[$cart_item_key]['quantity'] = $new_quantity;

            $gpls_woo_rfq_cart[$cart_item_key]['product'] = $product;


            do_action('gpls_woo_rfq_add_custom_products', $product, $cart_item_key);

            $cart = WC()->cart;

            do_action('gpls_woo_rfq_add_to_cart_set_transient', $gpls_woo_rfq_cart, $cart, $product, $cart_item_key);

            $gpls_woo_rfq_cart_do_set = true;

            $gpls_woo_rfq_cart_do_set = apply_filters('gpls_woo_rfq_cart_do_set', $gpls_woo_rfq_cart_do_set, $is_an_rfq, $gpls_woo_rfq_cart, $cart, $product, $cart_item_key);

            if ($gpls_woo_rfq_cart_do_set) {

                $get_record = gpls_woo_rfq_cart_set('gpls_woo_rfq_cart', $gpls_woo_rfq_cart);

                if ($get_record != false) {
                    $is_set = "yes";
                }
            }


        } else {

            WC()->cart->cart_contents[$cart_item_key]['keep'] = 'yes';


        }

        if ($is_an_rfq) {
            if (get_option('settings_gpls_woo_rfq_normal_checkout_show_prices', 'no') == 'yes') {


                WC()->cart->set_quantity($cart_item_key, WC()->cart->get_cart_item_quantities()[$product_id] - $quantity);

                if (isset(WC()->cart->get_cart_item_quantities()[$product_id]) && WC()->cart->get_cart_item_quantities()[$product_id] == 0) {
                    WC()->cart->remove_cart_item($cart_item_key);
                }
                WC()->cart->persistent_cart_update();
                WC()->cart->get_totals();
            } else {
                WC()->cart->remove_cart_item($cart_item_key);
            }
        }

        gpls_woo_rfq_add_filters_normal_checkout();

        if ($is_set) {

            do_action('gpls_woo_rfq_woocommerce_after_add_to_rfq_cart_finished', $product_id, $is_set);
        }


    }


    function gpls_woo_rfq_remove_filters_normal_checkout()
    {
        remove_filter('woocommerce_cart_product_price', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_cart_totals_order_total_html', 'gpls_woo_rfq_total_prices');
        remove_filter('woocommerce_cart_item_price', 'gpls_woo_rfq_hide_cart_prices', 10, 3);
        remove_filter('woocommerce_cart_product_price', 'gpls_woo_rfq_hide_woocommerce_cart_product_price', 10, 2);
        remove_filter('woocommerce_cart_product_subtotal', 'gpls_woo_rfq_hide_woocommerce_cart_product_subtotal', 10, 3);
        remove_filter('woocommerce_cart_item_subtotal', 'gpls_woo_rfq_hide_woocommerce_cart_item_subtotal', 10, 3);
        remove_filter('woocommerce_cart_subtotal', 'gpls_woo_rfq_hide_woocommerce_cart_subtotal', 10, 3);

        remove_filter('woocommerce_get_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_sale_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_get_price_excluding_tax', 'gpls_woo_rfq_individual_price_hidden_tax', 1000, 3);
        remove_filter('woocommerce_get_price_including_tax', 'gpls_woo_rfq_individual_price_hidden_tax', 1000, 3);
        remove_filter('woocommerce_product_get_price', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_product_is_on_sale', 'gpls_woo_rfq_product_is_on_sale', 1000, 2);
        remove_filter('woocommerce_bundle_is_on_sale', 'gpls_woo_rfq_product_is_on_sale', 1000, 2);
        remove_filter('woocommerce_bundle_sale_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_bundle_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_grouped_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_bundled_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_variation_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_variable_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_free_sale_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_get_variation_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        remove_filter('woocommerce_get_price_html_from_to', 'gpls_woo_rfq_individual_price_html_from_to', 1000, 4);
        remove_filter('woocommerce_get_variation_price', 'gpls_woo_rfq_individual_price_hidden_variation_html', 1000, 4);
        remove_filter('woocommerce_get_variation_sale_price', 'gpls_woo_rfq_individual_price_hidden_variation_html', 1000, 4);
        remove_filter('woocommerce_get_variation_regular_price', 'gpls_woo_rfq_individual_price_hidden_variation_html', 1000, 4);
        remove_filter('woocommerce_order_formatted_line_subtotal', 'gpls_woo_rfq_order_formatted_line_subtotal', 100, 3);
        remove_filter('woocommerce_get_formatted_order_total', 'gpls_woo_rfq_get_formatted_order_total', 100, 2);
        remove_filter('woocommerce_get_order_item_totals', 'gpls_woo_rfq_woocommerce_get_order_item_totals', 100, 2);


    }

    function gpls_woo_rfq_add_filters_normal_checkout()
    {


        add_filter('woocommerce_get_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        add_filter('woocommerce_sale_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);


        if (gpls_woo_rfq_verify_cart_form_nonce($_POST['gpls_woo_rfq_nonce'] ?? '') &&
            !isset($_POST['gpls-woo-rfq_checkout']) && !isset($_POST['woocommerce-process-checkout-nonce'])) {

            add_filter('woocommerce_get_price_excluding_tax', 'gpls_woo_rfq_individual_price_hidden_tax', 1000, 3);
            add_filter('woocommerce_get_price_including_tax', 'gpls_woo_rfq_individual_price_hidden_tax', 1000, 3);

        }

        add_filter('woocommerce_product_get_price', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        add_filter('woocommerce_product_is_on_sale', 'gpls_woo_rfq_product_is_on_sale', 1000, 2);
        add_filter('woocommerce_bundle_is_on_sale', 'gpls_woo_rfq_product_is_on_sale', 1000, 2);
        add_filter('woocommerce_bundle_sale_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        add_filter('woocommerce_bundle_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        add_filter('woocommerce_grouped_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        add_filter('woocommerce_bundled_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        add_filter('woocommerce_variation_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        add_filter('woocommerce_variable_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        add_filter('woocommerce_free_sale_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        add_filter('woocommerce_free_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        add_filter('woocommerce_get_variation_price_html', 'gpls_woo_rfq_individual_price_hidden_html', 1000, 2);
        add_filter('woocommerce_get_price_html_from_to', 'gpls_woo_rfq_individual_price_html_from_to', 1000, 4);
        add_filter('woocommerce_get_variation_price', 'gpls_woo_rfq_individual_price_hidden_variation_html', 1000, 4);
        add_filter('woocommerce_get_variation_sale_price', 'gpls_woo_rfq_individual_price_hidden_variation_html', 1000, 4);
        add_filter('woocommerce_get_variation_regular_price', 'gpls_woo_rfq_individual_price_hidden_variation_html', 1000, 4);
        add_filter('woocommerce_order_formatted_line_subtotal', 'gpls_woo_rfq_order_formatted_line_subtotal', 100, 3);
        add_filter('woocommerce_get_formatted_order_total', 'gpls_woo_rfq_get_formatted_order_total', 100, 2);
        add_filter('woocommerce_get_order_item_totals', 'gpls_woo_rfq_woocommerce_get_order_item_totals', 100, 2);


    }

    function gpls_woo_rfq_remove_cart_notices($message, $products, $show_qty)
    {


        if (isset($GLOBALS["gpls_woo_rfq_checkout_option"]) && $GLOBALS["gpls_woo_rfq_checkout_option"] == "rfq") {
            $link_to_rfq_page = wc_get_cart_url();
        } else {
            $link_to_rfq_page = pls_woo_rfq_get_link_to_rfq();
        }

        $view_your_cart_text = get_option('rfq_cart_wordings_view_rfq_cart', __('View List', 'woo-rfq-for-woocommerce'));

        $product_was_added_to_quote_request = gpls_woo_rfq_get_option('rfq_cart_wordings_product_was_added_to_quote_request', "Product was successfully added to quote request.");
        $product_was_added_to_quote_request = __($product_was_added_to_quote_request, 'woo-rfq-for-woocommerce');

        $link = wc_get_template_html('woo-rfq/link-to-cart-shop.php', array('link_to_rfq_page' => $link_to_rfq_page,), '', gpls_woo_rfq_WOO_PATH);


        $message = $product_was_added_to_quote_request . $link;
        $notice = gpls_woo_rfq_get_item('gpls_woo_rfq_cart_notices');

        $notice_message = sprintf(
            esc_html(isset($notice["message"]) ? $notice["message"] : "")
        );

        if (isset($notice["type"])) {
            $message = $message . '<br />' . $notice_message;
        }

        gpls_woo_rfq_cart_delete('gpls_woo_rfq_cart_notices');

        return $message;

    }


    function gpls_woo_rfq_get_option($string, $default)
    {

        $option = get_option($string, __($default, 'woo-rfq-for-woocommerce'));


        return $option;

    }


    function gpls_woo_rfq_cart_needs_payment($needs_payment, $cart)
    {

        if (WC()->cart != null) {

            $totals = WC()->cart->get_totals();

            if (get_option('settings_gpls_woo_rfq_plus_skip_zero_cart') == "yes"
                && $totals['total'] == 0) {

                return false;
            }
        }

        return true;
    }


    function gpls_woo_create_an_account_function()
    {
        $account_options = get_option('rfq_cart_sc_section_rfq_page_create_accounts', 'yes');
        if (!in_array($account_options, array('yes', 'always_pwd'), true)) {
            return;
        }

        $home = home_url() . '/quote-request/';

        $rfq_page = get_option('rfq_cart_sc_section_show_link_to_rfq_page', $home);

        if (isset($_SERVER['REQUEST_URI'])) {
            $actual_link = get_site_url() . sanitize_url(wp_unslash($_SERVER['REQUEST_URI']));

        }

        if ((strtolower(wp_parse_url(trim($rfq_page))['path'])) !==
            (strtolower(wp_parse_url(trim($actual_link))['path']))) {
            return;
        }
        $url_js = gpls_woo_rfq_URL . 'gpls_assets/js/gpls_woo_password.js';
        $url_js_path = gpls_woo_rfq_DIR . 'gpls_assets/js/gpls_woo_password.js';
        wp_enqueue_script('gpls_woo_password_js', $url_js, array('jquery', 'password-strength-meter'), filemtime( __FILE__ ), true);

        $localized_script = array(
            'account_option' => $account_options,
        );

        wp_localize_script('gpls_woo_password_js', 'localized_script', $localized_script);


        wc_get_template('woo-rfq/account_password.php',
            array(), '', gpls_woo_rfq_WOO_PATH);

    }


    function filter_gpls_woo_rfq_add_show_prices_to_wc_emails($args)
    {


        $args['show_prices'] = true;
        return $args;
    }


    function filter_gpls_woo_rfq_add_hide_prices_to_wc_emails($args)
    {

        $args['show_prices'] = false;
        return $args;
    }

    function is_rfq_enabled($_product_id)
    {
        $_product = wc_get_product($_product_id);


        $rfq_enable = gpls_woo_get_rfq_enable($_product);

        return $rfq_enable;
    }


    if (!function_exists('gpls_woo_rfq_is_view_order_page')) {
        function gpls_woo_rfq_is_view_order_page()
        {


            if (isset($_SERVER['REQUEST_URI'])) {
                $actual_link = get_site_url() . sanitize_url(wp_unslash($_SERVER['REQUEST_URI']));

            }

            $current_page = gpls_woo_rfq_remove_http((trim(preg_replace('{/$}', '', $actual_link))));
            $page_id = wc_get_page_id('myaccount');
            $perma_link = gpls_woo_rfq_remove_http(wc_get_page_permalink('myaccount'));
            $result = (gpls_woo_rfq_plus_startsWith($current_page, $perma_link) && isset($wp->query_vars['view-order']));

            return $result;
        }
    }

    add_filter('bulk_actions-edit-product', 'gpls_woo_rfq_product_bulk_actions', 100);
    add_filter('handle_bulk_actions-edit-product', 'gpls_woo_rfq_handle_product_bulk_actions', 100, 3);
    add_filter('manage_posts_columns', 'gpls_woo_rfqtk_columns_head');


    add_action('manage_posts_custom_column', 'gpls_woo_rfqtk_columns_content', 10, 2);

    add_filter('manage_edit-product_sortable_columns', 'gpls_woo_rfqtk_sortable_columns');
    add_filter('pre_get_posts', 'gpls_woo_rfqtk_column_orderby');

    add_filter('manage_edit-product_columns', 'gpls_woo_rfq_basic_column', 20);
    add_action('manage_posts_custom_column', 'gpls_woo_rfq_basic_values');


    function gpls_woo_rfq_basic_values($column_name)
    {

        if ($column_name == '_gpls_woo_rfq_rfq_enable') {
            $col = get_post_meta(get_the_ID(), '_gpls_woo_rfq_rfq_enable', true);
            if ($col == "yes") {
                echo "Y";
            } else {
                echo "N";
            }

        }


    }


    function gpls_woo_rfq_basic_column($columns_array)
    {

        if (!$columns_array) return $columns_array;
        return array_slice($columns_array, 0, 11, true)
            + array('_gpls_woo_rfq_rfq_enable' => 'RFQ')

            + array_slice($columns_array, 11, NULL, true);


    }


    function gpls_woo_rfqtk_columns_content($column_name, $post_ID)
    {
        if (!isset($_GET['post_type']) || $_GET['post_type'] != 'shop_order')
        {
            return $column_name;
        }

        if ($column_name == '_gpls_woo_rfq_rfq_enable') {
            $size = get_post_meta($post_ID, '_gpls_woo_rfq_rfq_enable', true);
            $rfq_enable = get_post_meta($post_ID, '_gpls_woo_rfq_rfq_enable', true);
            $size = !isset($size) ? '' : $rfq_enable;
            if ($size == 'yes') {
                $size = 'X';
            } else {
                $size = '';
            }

            echo esc_html($size);
        }
    }


    function gpls_woo_rfqtk_column_orderby($query)
    {

        $orderby = $query->get('orderby');

        if ('RFQ' == $orderby) {

            $meta_query = array(
                'relation' => 'OR',
                array(
                    'key' => '_gpls_woo_rfq_rfq_enable',
                    'compare' => 'EXISTS'
                ),
                array(
                    'key' => '_gpls_woo_rfq_rfq_enable',
                    'compare' => 'NOT EXISTS'
                ),
            );

            $query->set('meta_query', $meta_query);
            $query->set('orderby', 'meta_value');

        }
    }


    function gpls_woo_rfqtk_sortable_columns($columns)
    {


        $columns['_gpls_woo_rfq_rfq_enable'] = 'RFQ';

        return $columns;
    }

    function gpls_woo_rfqtk_columns_head($defaults)
    {


        if (!isset($_GET['post_type']) || $_GET['post_type'] != 'shop_order')
        {
            return $defaults;
        }
        if (get_query_var('post_type')) {
            $defaults['_gpls_woo_rfq_rfq_enable'] = 'RFQ';
        }

        return $defaults;
    }


    function gpls_woo_rfq_handle_product_bulk_actions($redirect_to, $action, $ids)
    {
        $actions = array('_gpls_woo_rfq_rfq_enable' => 'yes', '_gpls_woo_rfq_rfq_enable_remove' => 'no');
        if (!is_string($action) || !isset($actions[$action]) || !is_array($ids)) {
            return $redirect_to;
        }

        $changed_ids = array();
        foreach ($ids as $id) {
            $product_id = filter_var($id, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
            if (!$product_id || 'product' !== get_post_type($product_id) || !current_user_can('edit_post', $product_id)) {
                continue;
            }

            $product = wc_get_product($product_id);
            if (!$product) {
                continue;
            }

            update_post_meta($product_id, '_gpls_woo_rfq_rfq_enable', $actions[$action]);
            $changed_ids[] = $product_id;

            if (!in_array($product->get_type(), array('variable-subscription', 'variable'), true)) {
                continue;
            }

            foreach ($product->get_available_variations() as $variation) {
                $variation_id = filter_var($variation['variation_id'] ?? null, FILTER_VALIDATE_INT, array('options' => array('min_range' => 1)));
                if ($variation_id && 'product_variation' === get_post_type($variation_id)
                    && $product_id === wp_get_post_parent_id($variation_id)
                    && current_user_can('edit_post', $variation_id)) {
                    update_post_meta($variation_id, '_gpls_woo_rfq_rfq_enable', $actions[$action]);
                }
            }
        }

        $redirect_to = add_query_arg(array(
            'post_type' => 'product',
            'changed' => count($changed_ids),
            'ids' => implode(',', $changed_ids),
        ), $redirect_to);

        return esc_url_raw($redirect_to);
    }

    function gpls_woo_rfq_product_bulk_actions($actions)
    {

        $actions['_gpls_woo_rfq_rfq_enable'] = __('RFQ: enable RFQ', 'woo-rfq-for-woocommerce');
        $actions['_gpls_woo_rfq_rfq_enable_remove'] = __('RFQ: Undo enable RFQ', 'woo-rfq-for-woocommerce');
        return $actions;
    }
}

