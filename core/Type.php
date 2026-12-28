<?php

namespace MXP\MITypes;

/**
 * Base class to declare a menu item type as an object.
 *
 * Extend it, then register an instance, on any hook once the plugin is loaded :
 * mitypes_register_type( new My_Type() );
 */
abstract class Type {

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
	 * Front output of the menu item. Return the HTML or echo it.
	 *
	 * Between render() and getTemplate(), the one of the most derived class is used,
	 * getTemplate() if both are in the same class.
	 *
	 * @param \WP_Post $item       The menu item
	 * @param object   $args       The wp_nav_menu() arguments
	 * @param int      $depth      Depth of the menu item
	 * @param string   $attributes Link attributes, already escaped
	 * @return string|void
	 */
	public function render( $item, $args, int $depth, string $attributes ) {}

	/**
	 * Path of a render file, as an alternative to render()
	 *
	 * @return string
	 */
	public function getTemplate(): string {
		return '';
	}

	/**
	 * Icon : URL or inline SVG
	 *
	 * @return string
	 */
	public function getIcon(): string {
		return '';
	}

	/**
	 * Does the output use the link attributes (href, target, rel, title) ?
	 *
	 * @return bool
	 */
	public function isLink(): bool {
		return true;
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
	 * Is it an object which describes a type ?
	 *
	 * Extending this class is not required, so a type can be declared
	 * before this plugin is loaded : only getSlug() and getLabel() are needed,
	 * with render() or getTemplate().
	 *
	 * @param mixed $type
	 * @return bool
	 */
	final public static function isType( $type ): bool {
		return is_object( $type ) && method_exists( $type, 'getSlug' ) && method_exists( $type, 'getLabel' );
	}

	/**
	 * Does the object provide an output ?
	 *
	 * @param object $type
	 * @return bool
	 */
	final public static function hasOutput( object $type ): bool {

		if( method_exists( $type, 'getTemplate' ) && '' !== (string) $type->getTemplate() ){
			return true;
		}

		return method_exists( $type, 'render' )
			&& self::class !== ( new \ReflectionMethod( $type, 'render' ) )->getDeclaringClass()->getName();
	}

	/**
	 * Convert an object to the array format used by the registry
	 *
	 * @param object $type
	 * @return array
	 */
	final public static function toArray( object $type ): array {

		$template = method_exists( $type, 'getTemplate' ) ? (string) $type->getTemplate() : '';

		// A child class which only overrides render() must not keep the template of its parent
		if( '' !== $template && method_exists( $type, 'render' ) ){
			$render_class   = ( new \ReflectionMethod( $type, 'render' ) )->getDeclaringClass()->getName();
			$template_class = ( new \ReflectionMethod( $type, 'getTemplate' ) )->getDeclaringClass()->getName();
			if( is_subclass_of( $render_class, $template_class ) ){
				$template = '';
			}
		}

		$settings = [
			'slug'        => $type->getSlug(),
			'icon'        => method_exists( $type, 'getIcon' ) ? $type->getIcon() : '',
			'label'       => $type->getLabel(),
			'field-group' => method_exists( $type, 'getFieldGroup' ) ? $type->getFieldGroup() : null,
			'render'      => $template,
			'is-link'     => method_exists( $type, 'isLink' ) ? (bool) $type->isLink() : true,
		];

		if( method_exists( $type, 'boot' ) ){
			$settings['callback'] = [ $type, 'boot' ];
		}

		if( '' === $template && self::hasOutput( $type ) ){
			$settings['render_callback'] = function( $item, $slug, $args, $depth, $attributes = '' ) use ( $type ){
				ob_start();
				try {
					$html = $type->render( $item, $args, (int) $depth, $attributes );
				} catch( \Throwable $e ){
					ob_end_clean();
					throw $e;
				}
				return ob_get_clean() . ( is_string( $html ) ? $html : '' );
			};
		}

		return $settings;
	}
}
