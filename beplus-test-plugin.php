<?php
/**
 * Plugin Name: Beplus Test Plugin
 * Plugin URI: https://beplusthemes.com
 * Description: Test plugin for Beplus Manager deploy testing.
 * Version: 1.6.0
 * Author: Beplus
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'admin_notices', function () {
    echo '<div class="notice notice-info"><p>Beplus Test Plugin v1.0.0 is active.</p></div>';
} );
