<?php

defined( 'ABSPATH' ) or	die();

$attr = array(
    'title'  => array(),
    'class'  => array()
);

$nolink_tags = array(
    'p'    => $attr,
    'span' => $attr
);

$nolink_tags = apply_filters( 'mitypes_wpkses_nolink_tags', $nolink_tags );

// Is a submenu really displayed under this item ? (wp_nav_menu() can limit the depth)
$max_depth   = isset( $args->depth ) ? (int) $args->depth : 0;
$has_submenu = in_array( 'menu-item-has-children', (array) $item->classes, true )
    && ( 0 === $max_depth || $depth + 1 < $max_depth );

// The theme has to provide the script which opens the submenu and updates aria-expanded.
$is_button = $has_submenu && true === apply_filters( 'mitypes_nolink_submenu_button', false, $item, $args, $depth );

$tag        = $is_button ? 'button' : 'span';
$tag_extras = $is_button ? ' type="button" aria-expanded="false"' : '';

// $attributes is already escaped in renders.php
echo wp_kses( $args->before, $nolink_tags );
echo '<' . $tag . $tag_extras . $attributes . '>';
echo wp_kses( $args->link_before, $nolink_tags ) . esc_html( $title ) . wp_kses( $args->link_after, $nolink_tags );
echo '</' . $tag . '>';
echo wp_kses( $args->after, $nolink_tags );
