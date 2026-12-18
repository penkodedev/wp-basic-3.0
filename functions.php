<?php
/**
 * Theme bootstrap: load feature modules from the inc directory.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once get_template_directory() . '/inc/dashboard/dashboard.php';
require_once get_template_directory() . '/inc/dashboard/theme-settings.php';
require_once get_template_directory() . '/inc/dashboard/slides.php';
require_once get_template_directory() . '/inc/dashboard/counter-stats.php';
require_once get_template_directory() . '/inc/utils/include-js.php';
require_once get_template_directory() . '/inc/utils/browser-sync.php';

require_once get_template_directory() . '/inc/custom-posts/post-types.php';
require_once get_template_directory() . '/inc/custom-meta/custom-fields.php';
require_once get_template_directory() . '/inc/custom-taxonomies/taxonomies.php';

require_once get_template_directory() . '/inc/editor/shortcodes.php';
require_once get_template_directory() . '/inc/editor/modal-shortcode.php';

require_once get_template_directory() . '/inc/register/widgets.php';
require_once get_template_directory() . '/inc/register/register-nav-menus.php';
require_once get_template_directory() . '/inc/security/security.php';

// Optional modules; leave disabled until they are needed.
// require_once get_template_directory() . '/inc/woocommerce/woo-functions.php'; Optional.
// require_once get_template_directory() . '/inc/block-patterns/patterns.php'; Optional.

require_once get_template_directory() . '/inc/setup/theme-support.php';
require_once get_template_directory() . '/inc/dashboard/user-management.php';
require_once get_template_directory() . '/inc/media/webp.php';
require_once get_template_directory() . '/inc/api/news-search.php';
require_once get_template_directory() . '/inc/utils/enqueue-styles.php';
require_once get_template_directory() . '/inc/navigation/menu-customizations.php';
require_once get_template_directory() . '/inc/utils/content.php';
