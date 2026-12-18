<?php
/**
 * Registers the theme's sidebar, footer, scrolling text, and modal widget areas.
 *
 * @package Penkode_Framework
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 *  ***************************************************
 *  Register a widget area with the supplied display settings.
 *  ***************************************************
 *
 * @param string $name         Widget area name.
 * @param string $id           Widget area ID.
 * @param string $description  Widget area description.
 * @param string $before_widget Markup before each widget.
 * @param string $after_widget Markup after each widget.
 * @param string $before_title Markup before each widget title.
 * @param string $after_title  Markup after each widget title.
 * @return void
 */
function widget_registration( $name, $id, $description, $before_widget, $after_widget, $before_title, $after_title ) {
	register_sidebar(
		array(
			'name'          => $name,
			'id'            => $id,
			'description'   => $description,
			'before_widget' => $before_widget,
			'after_widget'  => $after_widget,
			'before_title'  => $before_title,
			'after_title'   => $after_title,
		)
	);
}

/**
 *  ***************************************************
 *  Register all widget areas used by the theme.
 *  ***************************************************
 *
 * @return void
 */
function multiple_widget_init() {
	widget_registration( 'Sidebar 01', 'sidebar-1', '', '<div class="sidebox">', '</div>', '', '' );
	widget_registration( 'Contenido Pie', 'footer-1', '', '<div class="footerbox">', '</div>', '', '' );
	widget_registration( 'Scrolling Text', 'scrolling', '', '<div class="scrolling-text" id="scrolling-text-container">', '</div>', '', '' );
	widget_registration( 'Modal Content 01', 'modal-content-1', '', '<div class="modal-01">', '</div>', '', '' );
}

add_action( 'widgets_init', 'multiple_widget_init' );
