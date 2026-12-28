<?php

use MXP\MITypes\App;
use MXP\MITypes\Registry;

defined( 'ABSPATH' ) or	die();

/**
 * Enqueue script for admin
 */
function mitypes_nav_menu_enqueue_scripts( $hook ){

    if ( 'nav-menus.php' != $hook ) {
        return;
    }

    wp_register_style( 'mitypes_nav_menu_style', plugins_url( './css/mitypes-nav-menu.css', __FILE__ ) );
    $nav_menu_items_has_icons = apply_filters('mitypes_nav_menu_items_has_icons', true);
    if( true === $nav_menu_items_has_icons ){
        wp_enqueue_style( 'mitypes_nav_menu_style' );
    }

    // Must stay in the head : the menu items markup calls it from inline scripts.
    wp_register_script( 'mitypes_nav_menu_script', plugins_url( './js/mitypes-nav-menu.js', __FILE__ ), array( 'jquery' ), App::instance()->getVersion(), false );
    wp_enqueue_script( 'mitypes_nav_menu_script' );

}

add_action( 'admin_enqueue_scripts', 'mitypes_nav_menu_enqueue_scripts' );



/**
 * Load the ACF uploader assets (media modal, TinyMCE, link modal) up front.
 *
 * ACF only enqueues them when a field that needs them is rendered. A menu item
 * added via AJAX is rendered after the page has loaded, which is too late.
 */
function mitypes_nav_menu_enqueue_acf_uploader( $hook ){

    if ( 'nav-menus.php' != $hook ) {
        return;
    }

    if( function_exists( 'acf_enqueue_uploader' ) ){
        acf_enqueue_uploader();
    }
}

add_action( 'admin_enqueue_scripts', 'mitypes_nav_menu_enqueue_acf_uploader' );



/**
 * Customize custom menu item types in menu screen
 *
 * @return void
 */
function mitypes_nav_menu_mark_item_type( $item_id, $item, $depth, $args, $id )  {

    $registry = Registry::instance();
    $menu_item_types = $registry->getTypes();

    $item_type =  $item->type ;
    $hide_url_of_nav_item = false ;
    
    // check if has meta & suported
    $custom_item_type = get_post_meta( $item_id , '_mitypes_custom_item_type' , true );
    if( '' != $custom_item_type ){
    
        // find item type
        $mit_buildin = array_keys( $menu_item_types['buildin'] );
        $mit_plugin  = array_keys( $menu_item_types['plugin'] );
        $miytpes_supported = array_merge( $mit_buildin, $mit_plugin );
        
        if( in_array( $custom_item_type , $miytpes_supported ) && ( 'post_type_archive' != $custom_item_type  ) ){
            $item_type = $custom_item_type ;
            $hide_url_of_nav_item = true ;
        }
    }

    echo '<script> mitypes_set_menu_item_type_css( '.$item_id.', "' . $item_type . '", ' . $hide_url_of_nav_item . ' ); </script>';
}

add_action( 'wp_nav_menu_item_custom_fields', 'mitypes_nav_menu_mark_item_type', 10, 5 );



/**
 * Add CSS for menu item types
 */
function mitypes_mit_items_icons_css( $hook ){

    $registry = Registry::instance();
    $menu_item_types = $registry->getTypes();

    $nav_menu_items_has_icons = apply_filters('mitypes_nav_menu_items_has_icons', true);

    if( true === $nav_menu_items_has_icons && isset( $menu_item_types['plugin'] ) && count( $menu_item_types['plugin'] ) > 0 ){

        echo '<style>';
        foreach( $menu_item_types['plugin'] as $item ) :
            $icon = isset( $item['icon'] ) && '' != $item['icon'] ? $item['icon'] : false;
            $icon = str_contains( $icon, '<svg') ? str_replace('"', '\'', 'data:image/svg+xml;utf8,'. preg_replace("/\s+/", " ", $icon)) : esc_url($icon);
            if( $icon ){
                echo '#menu-to-edit .mitypes-item__'.$item['slug'].' .item-title:before {';
                echo 'background: url("'.$icon.'") center center / 20px 20px no-repeat transparent;';
                echo '}';
            }

        endforeach;
        echo '</style>';
    }
}

add_action( 'admin_head', 'mitypes_mit_items_icons_css' );
