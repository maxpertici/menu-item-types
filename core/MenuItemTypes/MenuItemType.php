<?php

namespace MXP\MITypes\MenuItemTypes;

/**
 * Base class to declare a menu item type as an object.
 *
 * Extend it, then register an instance on the "mitypes_init" hook :
 * mitypes_register_type( new My_Type() );
 */
abstract class MenuItemType {

	/**
	 * Unique identifier of the type
	 *
	 * @return string
	 */
	abstract public function getSlug(): string;

	/**
	 * Name displayed in the admin
	 *
	 * @return string
	 */
	abstract public function getLabel(): string;

	/**
	 * Front output of the menu item. Must return the HTML, not echo it.
	 *
	 * @param \WP_Post $item       The menu item
	 * @param object   $args       The wp_nav_menu() arguments
	 * @param int      $depth      Depth of the menu item
	 * @param string   $attributes Link attributes, already escaped
	 * @return string
	 */
	abstract public function render( $item, $args, int $depth, string $attributes ): string;

	/**
	 * Icon : URL or inline SVG
	 *
	 * @return string
	 */
	public function getIcon(): string {
		return '';
	}

	/**
	 * ACF field group : array, or path of a file which returns it
	 *
	 * @return array|string|null
	 */
	public function getFieldGroup(): array|string|null {
		return null;
	}

	/**
	 * Called once the type is loaded, to attach hooks
	 *
	 * @return void
	 */
	public function boot(): void {}

	/**
	 * Convert to the array format used by the factory
	 *
	 * @return array
	 */
	final public function toArray(): array {
		return [
			'slug'            => $this->getSlug(),
			'icon'            => $this->getIcon(),
			'label'           => $this->getLabel(),
			'field-group'     => $this->getFieldGroup(),
			'render'          => null,
			'render_callback' => function( $item, $slug, $args, $depth, $attributes = '' ){
				return $this->render( $item, $args, (int) $depth, $attributes );
			},
			'callback'        => [ $this, 'boot' ],
		];
	}
}
