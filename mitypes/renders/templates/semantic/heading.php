<?php

defined( 'ABSPATH' ) or	die();

// Unknown or missing level : keep the text, without heading semantics.
$hn = get_field( 'mitypes_heading_selector', $item->ID );
$hn = in_array( $hn, array( 'h2', 'h3', 'h4', 'h5', 'h6' ), true ) ? $hn : 'span';

$attr = array(
    'title'  => array(),
    'class'  => array()
);

$heading_tags = array(
    'h2'   => $attr,
    'h3'   => $attr,
    'h4'   => $attr,
    'h5'   => $attr,
    'h6'   => $attr,
    'p'    => $attr,
    'span' => $attr
);

$heading_tags = apply_filters( 'mitypes_wpkses_heading_tags', $heading_tags );

// $attributes is already escaped in renders.php
echo wp_kses( $args->before, $heading_tags );
echo '<' . $hn . $attributes . '>';
echo wp_kses( $args->link_before, $heading_tags ) . esc_html( $title ) . wp_kses( $args->link_after, $heading_tags );
echo '</' . $hn . '>';
echo wp_kses( $args->after, $heading_tags );
