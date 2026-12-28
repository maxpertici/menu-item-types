<?php

namespace MXP\MITypes\Types;

use MXP\MITypes\App;
use MXP\MITypes\Type;

class NoLink extends Type {

	public function getSlug(): string {
		return 'nolink';
	}

	public function getLabel(): string {
		return __( 'No link', 'menu-item-types');
	}

	public function getTemplate(): string {
		return dirname( __DIR__, 2 ) . '/mitypes/renders/templates/nolink.php';
	}

	public function isLink(): bool {
		return false;
	}

	public function getFieldGroup(): array|string|null {

		$app = App::instance();

		return array(

			'key'      => $app->acf_group_prefix . $this->getSlug(),
			'title'    => __( 'Nolink settings group', 'menu-item-types' ),

			'fields'   => array(),

			'location' => array(
				array(
					array(
						'param' => 'mitypes',
						'operator' => '==',
						'value' => $this->getSlug(),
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
