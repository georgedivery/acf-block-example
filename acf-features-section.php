<?php
/**
 * Plugin Name: ACF Features Section Block
 */

if (!defined('ABSPATH')) exit;

add_action('acf/init', function () {
    if (!function_exists('acf_register_block_type')) return;

    $block_dirs = glob(__DIR__ . '/blocks/*', GLOB_ONLYDIR);
    if (!$block_dirs) return;

    foreach ($block_dirs as $dir) {
        $config = $dir . '/block.php';
        if (!file_exists($config)) continue;

        $settings = include $config;
        acf_register_block_type($settings);
    }
});

