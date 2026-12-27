<?php

namespace MXP\MITypes\MenuItemTypes\Types;

use MXP\MITypes\MenuItemTypes\MenuItemType;

class PostTypeArchive extends MenuItemType {

	public function getSlug(): string {
		return 'post_type_archive';
	}

	public function getLabel(): string {
		return __( 'Post Type Archive', 'menu-item-types');
	}
}
