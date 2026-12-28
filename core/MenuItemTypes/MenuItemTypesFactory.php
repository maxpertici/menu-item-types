<?php

namespace MXP\MITypes\MenuItemTypes;

use MXP\MITypes\Registry;

/**
 * Former name of Registry, kept for backward compatibility.
 *
 * This file is only loaded when the former name is used.
 */

// _deprecated_class() exists since WordPress 6.4
if( function_exists( '_deprecated_class' ) ){
	_deprecated_class( __NAMESPACE__ . '\MenuItemTypesFactory', '1.9', Registry::class );
}

class_alias( Registry::class, __NAMESPACE__ . '\MenuItemTypesFactory' );

// Never executed : lets Composer's optimized autoloader and IDEs find the former name.
if( false ){
	/**
	 * @deprecated 1.9 Use Registry instead.
	 */
	class MenuItemTypesFactory extends Registry {}
}
