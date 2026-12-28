<?php

namespace MXP\MITypes;

use MXP\MITypes\Base\Singleton;

class Registry extends Singleton {

	protected App|null $app = null ;
	protected bool $isLoaded = false;
	protected bool $isCollected = false;
	protected array $buildinTypes = [];
	protected array $pluginTypes = [];
	protected array $registeredSlugs = [];

	private static ?Registry $current = null;

	/**
	 * Return the registry, shared with its child classes.
	 *
	 * To replace it, filter "mitypes_registry_class" before the first call.
	 *
	 * @return static
	 */
	public static function instance(): static {

		if( null === self::$current ){
			$class = apply_filters( 'mitypes_registry_class', static::class );

			if( ! is_string( $class ) || ! is_a( $class, self::class, true ) ){
				_doing_it_wrong( __METHOD__, 'mitypes_registry_class must return a child class of MXP\MITypes\Registry.', '1.9' );
				$class = static::class;
			}
			self::$current = new $class();
		}

		if( ! self::$current instanceof static ){
			throw new \LogicException( static::class . ' is not the current registry : use the mitypes_registry_class filter.' );
		}

		return self::$current;
	}

	/**
	 * Load the registry && inject the app as a dependency
	 *
	 * @return void
	 */
	public function load (): void{
		if( $this->isLoaded ){
			return;
		}
		$this->app = App::instance();
		$this->isLoaded = true;
	}

	/**
	 * Register buildin types
	 *
	 * @return void
	 */
    public function registerBuildInTypes (): void{

		$directory = $this->app->getDirectoryPath() . 'mitypes/item-types/';
		$files = scandir( $directory );
		$files = array_diff( $files, [ '.', '..' ] );

		$types = [];
		foreach( $files as $file ){

			if( ! file_exists( $directory . $file ) ){
				continue;
			}
			$settings = include $directory . $file ;
			if( Type::isType( $settings ) ){
				$settings = Type::toArray( $settings );
			}
			if( ! is_array( $settings ) ){
				continue;
			}
			$file = str_replace('.php', '', $file );
			$types[ $file ] = $settings ;
			ksort( $types );
			$this->buildinTypes = $types ;
		}
    }

	/**
	 * Register a type, from an array or an object
	 *
	 * Can be called at any time once the plugin is loaded : the type waits for
	 * acf/init if needed, or is loaded right away after it.
	 *
	 * The slug must be unique : a slug already used is refused.
	 *
	 * @param array|object $type
	 * @return bool false if the type is refused
	 */
	public function register( array|object $type ): bool {

		// Objects are converted later, once translations are available.
		if( Type::isType( $type ) ){

			if( ! Type::hasOutput( $type ) ){
				return false;
			}

		} else {

			$type = wp_parse_args( $type, [
				'slug'        => null,
				'icon'        => null,
				'label'       => null,
				'field-group' => null,
				'render'      => null,
			] );

			$has_render = $type['render'] || ( isset( $type['render_callback'] ) && is_callable( $type['render_callback'] ) );

			if( ! $type['slug'] || ! $type['label'] || ! $has_render ){
				return false;
			}
		}

		$slug = (string) ( is_array( $type ) ? $type['slug'] : $type->getSlug() );

		if( '' === $slug ){
			return false;
		}

		if( $this->isSlugUsed( $slug ) ){
			_doing_it_wrong( __METHOD__, esc_html( sprintf( 'The menu item type "%s" is already registered.', $slug ) ), '1.9' );
			return false;
		}

		if( $this->isCollected ){
			$type = $this->normalizeType( $type );
			if( null === $type ){
				return false;
			}
			$this->registeredSlugs[] = $slug;
			$this->pluginTypes[ $type['slug'] ] = $type;
			$this->loadTypeFields( $type );
			return true;
		}

		$this->registeredSlugs[] = $slug;

		add_filter( 'mitypes_item_types', function( $types ) use ( $type ) {
			$types[] = $type;
			return $types;
		} );

		return true;
	}

	/**
	 * Is the slug used by a buildin type or a registered one ?
	 *
	 * Buildin types are named after their file, as they may not be loaded yet.
	 *
	 * @param string $slug
	 * @return bool
	 */
	protected function isSlugUsed( string $slug ): bool {

		$buildin = array_map(
			fn( $file ) => basename( $file, '.php' ),
			glob( dirname( __DIR__ ) . '/mitypes/item-types/*.php' ) ?: []
		);

		return in_array( $slug, $buildin, true )
			|| in_array( $slug, $this->registeredSlugs, true )
			|| isset( $this->pluginTypes[ $slug ] );
	}

	/**
	 * Convert a type to the array format
	 *
	 * @param array|object $type
	 * @return array|null null without slug
	 */
	protected function normalizeType( $type ): ?array {

		if( Type::isType( $type ) ){
			$type = Type::toArray( $type );
		} elseif( is_object( $type ) ){
			$type = get_object_vars( $type );
		}

		return is_array( $type ) && ! empty( $type['slug'] ) ? $type : null;
	}

	/**
	 * Register Plugin Types
	 *
	 * @return void
	 */
	public function registerPluginTypes(): void {

		$items = apply_filters( 'mitypes_item_types', [] );
		$items = apply_filters( 'mitypes/item_types', $items  );
		$this->isCollected = true;

		ksort( $items ); // TODO : Sort by label

		$types = [];
		foreach( $items as $i => $type ){
			$type = $this->normalizeType( $type );
			if( null === $type ){
				continue;
			}
			$types[ $type['slug'] ] = $type ;
		}
		$this->pluginTypes = $types ;
	}


	/**
	 * Load All Types
	 *
	 * @return void
	 */
	public function loadTypes(): void {

		foreach( $this->getTypes() as $k => $collection ){

            foreach( $collection as $i => $type ){
                if( isset( $type['slug'] ) ){ if( 'post_type_archive' === $type['slug'] ){ continue; } }
				$this->loadTypeFields($type);
            }
        }
	}


	/**
	 * Load Fields for a Registered Types
	 * 
	 * @param [type] $type
	 * @return void
	 */
	protected function loadTypeFields( $type ): void {

		$has_field_group = ( isset( $type['field-group'] ) ) ;
		$has_callback    = ( isset( $type['callback'] ) ) ;

		if( $has_field_group ){

			$field_group = null ;

			if( is_string( $type['field-group'] ) && ! empty( $type['field-group'] ) && file_exists( $type['field-group'] ) ){
				$field_group = include( $type['field-group'] );
			}

			if( ! function_exists( 'acf_add_local_field_group' ) ){
				return ;
			}

			if( is_array( $field_group ) ){
				acf_add_local_field_group( $field_group );
			}

			if( is_array( $type['field-group'] ) ){
				acf_add_local_field_group( $type['field-group'] );
			}
		}

		if( $has_callback && is_callable( $type['callback'] ) ){
			call_user_func( $type['callback'] );
		}

	}


	/**
	 * Get Buildin Types
	 *
	 * @return array
	 */
	public function getBuildinTypes(): array{
		return $this->buildinTypes;
	}

	/**
	 * Get plugin types
	 *
	 * @return array
	 */
	public function getPluginTypes(): array{
		return $this->pluginTypes;
	}

	/**
	 * Get all types
	 *
	 * @return array
	 */
	public function getTypes(): array{
		
		return [
			'buildin' => $this->buildinTypes,
			'plugin'  => $this->pluginTypes,
		];
	}

}
