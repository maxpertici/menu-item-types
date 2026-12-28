<?php

namespace MXP\MITypes\Types;

use MXP\MITypes\Type;

class PostTypeArchive extends Type {

	public function getSlug(): string {
		return 'post_type_archive';
	}

	public function getLabel(): string {
		return __( 'Post Type Archive', 'menu-item-types');
	}
}
