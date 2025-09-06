<?php
/*
Plugin Name: Jbee WP custom colors
Description: 
Version: 0.1
License: GPL
Author: Julien Bruneel
Author URI: https://julienbruneel.fr/
*/

// Activer une palette de couleurs personnalisée
function mon_theme_couleurs_gutenberg()
{
  add_theme_support('disable-custom-colors');
  add_theme_support('editor-color-palette', [
    [
      'name' => __('Primary Light', 'jbee'),
      'slug' => 'primarylight',
      'color' => '#7fa7bc',
    ],
    [
      'name' => __('Primary', 'jbee'),
      'slug' => 'primary',
      'color' => '#4d7c94',
    ],
    [
      'name' => __('Primary Dark', 'jbee'),
      'slug' => 'primarydark',
      'color' => '#365768',
    ],
    [
      'name' => __('Secondary Light', 'jbee'),
      'slug' => 'secondarylight',
      'color' => '#ffda66',
    ],
    [
      'name' => __('Secondary', 'jbee'),
      'slug' => 'secondary',
      'color' => '#ffc100',
    ],
    [
      'name' => __('Secondary Dark', 'jbee'),
      'slug' => 'secondarydark',
      'color' => '#b28700',
    ],
    [
      'name' => __('Warning', 'jbee'),
      'slug' => 'warning',
      'color' => '#ff8c42',
    ],
    [
      'name' => __('Danger', 'jbee'),
      'slug' => 'danger',
      'color' => '#d64545',
    ],
    [
      'name' => __('Success', 'jbee'),
      'slug' => 'success',
      'color' => '#4caf50',
    ],
    [
      'name' => __('White', 'jbee'),
      'slug' => 'white',
      'color' => '#f4f4f4',
    ],
    [
      'name' => __('Black', 'jbee'),
      'slug' => 'black',
      'color' => '#1a1a1a',
    ],
  ]);
}
add_action('after_setup_theme', 'mon_theme_couleurs_gutenberg');