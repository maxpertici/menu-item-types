<?php

defined( 'ABSPATH' ) or	die();

$img_array = get_field( 'mitypes_image_media', $item->ID );
$img_id    = is_array( $img_array ) && isset( $img_array['ID'] ) ? (int) $img_array['ID'] : 0;

if( $img_id <= 0 ){ return ; }

$attr = array(
    'src'           => array(),
    'srcset'        => array(),
    'sizes'         => array(),
    'class'         => array(),
    'alt'           => array(),
    'loading'       => array(),
    'decoding'      => array(),
    'fetchpriority' => array(),
    'style'         => array(),
    'width'         => array(),
    'height'        => array(),
);

$img_tags = array(
    'img'  => $attr,
    'p'    => $attr,
    'span' => $attr,
);

$img_tags = apply_filters( 'mitypes_wpkses_image_tags', $img_tags );

$img_size = get_field( 'mitypes_image_size', $item->ID );
$size     = is_array( $img_size ) && ! empty( $img_size['value'] ) ? $img_size['value'] : 'thumbnail';

// $attributes is already escaped in renders.php
echo wp_kses( $args->before, $img_tags );
echo '<span' . $attributes . '>';
echo wp_kses( $args->link_before, $img_tags );
echo wp_kses( wp_get_attachment_image( $img_id, $size ), $img_tags );
echo wp_kses( $args->link_after, $img_tags );
echo '</span>';
echo wp_kses( $args->after, $img_tags );
