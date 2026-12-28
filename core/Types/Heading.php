<?php

namespace MXP\MITypes\Types;

use MXP\MITypes\App;
use MXP\MITypes\Type;

class Heading extends Type {

	public function getSlug(): string {
		return 'heading';
	}

	public function getLabel(): string {
		return __( 'Heading', 'menu-item-types');
	}

	public function getTemplate(): string {
		return dirname( __DIR__, 2 ) . '/mitypes/renders/templates/heading.php';
	}

	public function isLink(): bool {
		return false;
	}

	public function getFieldGroup(): array|string|null {

		$app = App::instance();

		return array(
			'key'    => $app->acf_group_prefix . $this->getSlug(),
			'title'  => __( 'Heading settings group', 'menu-item-types' ),
			'fields' => array(
				array(
					'key'   => $app->acf_field_prefix . $this->getSlug() . '_selector',
					'label' => __( 'Heading level' , 'menu-item-types'),
					'name'  => 'mitypes_heading_selector',
					'type'  => 'select',

					'instructions'      => '',
					'required'          => 0,
					'conditional_logic' => 0,

					'wrapper' => array(
						'width' => '',
						'class' => 'mitypes-heading__selector',
						'id'    => '',
					),

					'choices' => array(
						'h2' => __( 'Heading 2', 'menu-item-types' ),
						'h3' => __( 'Heading 3', 'menu-item-types' ),
						'h4' => __( 'Heading 4', 'menu-item-types' ),
						'h5' => __( 'Heading 5', 'menu-item-types' ),
						'h6' => __( 'Heading 6', 'menu-item-types' ),
					),

					'default_value' => false,
					'allow_null'    => 0,
					'multiple'      => 0,
					'ui'            => 0,
					'return_format' => 'value',
					'ajax'          => 0,
					'placeholder'   => '',
				),
			),

			'location' => array(
				array(
					array(
						'param'    => 'mitypes',
						'operator' => '==',
						'value'    => $this->getSlug(),
					),
				),
			),
			'menu_order'            => 90,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => '',
			'active'                => true,
			'description'           => '',
		);
	}
}
