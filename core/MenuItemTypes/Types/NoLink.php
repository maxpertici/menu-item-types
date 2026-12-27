<?php

namespace MXP\MITypes\MenuItemTypes\Types;

use MXP\MITypes\App;
use MXP\MITypes\MenuItemTypes\MenuItemType;

class NoLink extends MenuItemType {

	public function getSlug(): string {
		return 'nolink';
	}

	public function getLabel(): string {
		return __( 'No link', 'menu-item-types');
	}

	public function getTemplate(): string {
		return dirname( __DIR__, 3 ) . '/mitypes/renders/templates/nolink.php';
	}

	public function getFieldGroup(): array|string|null {

		$app = App::instance();

		return array(

			'key'      => $app->acf_group_prefix.'nolink',
			'title'    => __( 'Nolink settings group', 'menu-item-types' ),

			'fields'   => array(),

			'location' => array(
				array(
					array(
						'param' => 'mitypes',
						'operator' => '==',
						'value' => 'nolink',
					),
				),
			),

			'menu_order' => 70,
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
