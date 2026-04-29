<?php
function metro_theme_setup() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo');

  register_nav_menus(array(
    'main-menu' => 'Main Navigation'
  ));
}
add_action('after_setup_theme', 'metro_theme_setup');

function metro_theme_styles() {
  wp_enqueue_style('metro-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'metro_theme_styles');