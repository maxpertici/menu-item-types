<?php

defined( 'ABSPATH' ) or	die();

$p = get_field( 'mitypes_paragraph_text', $item->ID );

if( ! is_string( $p ) || '' === $p ){ return ; }

$attr = array(
    'title'  => array(),
    'class'  => array()
);

$p_tags = array(
    'p'    => $attr,
    'span' => $attr
);

$p_tags = apply_filters( 'mitypes_wpkses_paragraph_tags', $p_tags );

// Escape everything, then restore the line breaks added by ACF.
$text = str_replace( '&lt;br /&gt;', '<br />', esc_html( $p ) );

// $attributes is already escaped in renders.php
echo wp_kses( $args->before, $p_tags );
echo '<p' . $attributes . '>';
echo wp_kses( $args->link_before, $p_tags ) . $text . wp_kses( $args->link_after, $p_tags );
echo '</p>';
echo wp_kses( $args->after, $p_tags );
