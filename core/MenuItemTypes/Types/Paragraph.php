<?php

namespace MXP\MITypes\MenuItemTypes\Types;

use MXP\MITypes\App;
use MXP\MITypes\MenuItemTypes\MenuItemType;

class Paragraph extends MenuItemType {

	public function getSlug(): string {
		return 'paragraph';
	}

	public function getLabel(): string {
		return __( 'Paragraph', 'menu-item-types');
	}

	public function getTemplate(): string {
		return dirname( __DIR__, 3 ) . '/mitypes/renders/templates/paragraph.php';
	}

	public function getFieldGroup(): array|string|null {

		$app = App::instance();

		return array(

			'key'      => $app->acf_group_prefix.'paragraph',
			'title'    => __( 'Paragraph settings group', 'menu-item-types' ),

			'fields' => array(

				array(
					'key'   => $app->acf_field_prefix . 'paragraph_text',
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
						'value' => 'paragraph',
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
