<?php
/**
 * Plugin Name: BrewHQ Keep Pickup Selected
 * Description: Keeps "Pickup from our store" selected at checkout when the customer's postcode moves them to a different shipping zone. Without this, WooCommerce switches them to paid delivery.
 * Version: 1.0.0
 * Author: XAVA Digital
 * Requires PHP: 7.2
 * Requires Plugins: woocommerce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Each shipping zone has its own pickup option (local_pickup:3, local_pickup:7). The cart doesn't
 * know the customer's postcode, so they can choose one zone's pickup and then lose it at checkout
 * when their postcode puts them in another zone. WooCommerce then falls back to the first option
 * in the list, which is delivery. Swap to the new zone's pickup option instead, if it has one.
 *
 * @param string       $default       The option WooCommerce is about to select.
 * @param array        $rates         Options available in the customer's current zone, keyed by rate ID.
 * @param string|false $chosen_method The option the customer had selected.
 * @return string
 */
function brewhq_keep_pickup_selected($default, $rates, $chosen_method) {
    if (!is_string($chosen_method) || !is_array($rates) || isset($rates[$chosen_method])) {
        return $default;
    }

    if (strpos($chosen_method, 'local_pickup:') !== 0) {
        return $default;
    }

    foreach (array_keys($rates) as $rate_id) {
        if (strpos($rate_id, 'local_pickup:') === 0) {
            return $rate_id;
        }
    }

    return $default;
}
add_filter('woocommerce_shipping_chosen_method', 'brewhq_keep_pickup_selected', 10, 3);
