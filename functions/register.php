<?php

use MXP\MITypes\MenuItemTypes\MenuItemTypesRegistry;

/**
 * Register Menu Item Type
 * 
 * slug
 * icon
 * label
 * field-group
 * render
 * render_callback
 * callback
 *
 * @param array|object $args Array of settings, or object (see MXP\MITypes\MenuItemTypes\MenuItemType)
 * @return bool false if the type is refused
 */
function mitypes_register_type( $args = array() ){
    // Query strings have always been accepted, through wp_parse_args()
    if( ! is_object( $args ) ){
        $args = wp_parse_args( $args );
    }

    return MenuItemTypesRegistry::instance()->register( $args );
}
