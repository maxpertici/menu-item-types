<?php

namespace MXP\MITypes\Types;

use MXP\MITypes\App;
use MXP\MITypes\Type;

class Image extends Type {

	public function getSlug(): string {
		return 'image';
	}

	public function getLabel(): string {
		return __( 'Image', 'menu-item-types');
	}

	public function getTemplate(): string {
		return dirname( __DIR__, 2 ) . '/mitypes/renders/templates/image.php';
	}

	public function boot(): void {
		add_filter( 'acf/load_field/name=mitypes_image_size', 'mitypes_load_nav_menu_image_item_sizes' );
	}

	public function isLink(): bool {
		return false;
	}

	public function getFieldGroup(): array|string|null {

		$app = App::instance();

		return array(
			'key'      => $app->acf_group_prefix . $this->getSlug(),
			'title'    => __( 'Image settings group', 'menu-item-types' ),
			'fields' => array(
				array(
					'key' => $app->acf_field_prefix . $this->getSlug() . '_selector',
					'label' => __( 'Image', 'menu-item-types' ),
					'name' => 'mitypes_image_media',

					'type' => 'image',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,

					'wrapper' => array(
						'width' => '50',
						'class' => 'mitypes-image__media',
						'id' => '',
					),

					'return_format' => 'array',
					'preview_size' => 'thumbnail',
					'library' => 'all',

					'min_width' => '',
					'min_height' => '',
					'min_size' => '',
					'max_width' => '',
					'max_height' => '',
					'max_size' => '',
					'mime_types' => '',
				),

				array(
					'key'   => $app->acf_field_prefix . $this->getSlug() . '_size',
					'label' => __( 'Size', 'menu-item-types' ),
					'name'  => 'mitypes_image_size',

					'type' => 'select',
					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,

					'wrapper' => array(
						'width' => '50',
						'class' => 'mitypes-image__size',
						'id'    => '',
					),

					'choices' => array(),

					'default_value' => false,
					'allow_null' => 0,
					'multiple' => 0,
					'ui' => 0,

					'return_format' => 'array',
					'ajax' => 0,
					'placeholder' => '',
				),

			),
			'location' => array(
				array(
					array(
						'param' => 'mitypes',
						'operator' => '==',
						'value' => $this->getSlug(),
					),
				),
			),
			'menu_order' => 90,
			'position' => 'normal',
			'style' => 'default',
			'label_placement' => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen' => '',
			'active' => true,
			'description' => '',
		);
	}
}
