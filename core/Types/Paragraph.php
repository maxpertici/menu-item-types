<?php

namespace MXP\MITypes\Types;

use MXP\MITypes\App;
use MXP\MITypes\Type;

class Paragraph extends Type {

	public function getSlug(): string {
		return 'paragraph';
	}

	public function getLabel(): string {
		return __( 'Paragraph', 'menu-item-types');
	}

	public function getTemplate(): string {
		return dirname( __DIR__, 2 ) . '/mitypes/renders/templates/paragraph.php';
	}

	public function isLink(): bool {
		return false;
	}

	public function getFieldGroup(): array|string|null {

		$app = App::instance();

		return array(

			'key'      => $app->acf_group_prefix . $this->getSlug(),
			'title'    => __( 'Paragraph settings group', 'menu-item-types' ),

			'fields' => array(

				array(
					'key'   => $app->acf_field_prefix . $this->getSlug() . '_text',
					'label' => __( 'Text' , 'menu-item-types'),
					'name'  => 'mitypes_paragraph_text',
					'type'  => 'textarea',

					'instructions' => '',
					'required' => 0,
					'conditional_logic' => 0,

					'wrapper' => array(
						'width' => '',
						'class' => 'mitypes-paragraph__text',
						'id' => '',
					),

					'default_value' => '',
					'placeholder' => '',
					'maxlength' => '',
					'rows' => '',
					'new_lines' => 'br',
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
