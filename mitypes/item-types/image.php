<?php

/**
 * Load image size in "mitypes_image_size" field
 *
 * @since 1.0
 * 
 * @param array $field values of ACF selector
 * 
 * @return array $field to ACF selctor
 */
function mitypes_load_nav_menu_image_item_sizes( $field ) {
    
    $field['choices'] = array();
    $mitypes_image_sizes = get_intermediate_image_sizes() ;
    
    foreach ( $mitypes_image_sizes as $key => $size ) {
        $field['choices'][ $size ] = $size;
    }
    
    $field['choices'][ 'full' ] = 'full' ;
    ksort ( $field['choices'] ) ;

    return $field;
}


return new \MXP\MITypes\MenuItemTypes\Types\Image();
