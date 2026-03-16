<?php
/**
 * Skolekassa 2017 child theme functions.
 *
 * @package Skolekassa_2017
 */

/**
 * Register custom navigation menus.
 */
function skolekassa_2017_register_menus() {
    register_nav_menus( array(
        'primary' => __( 'Primary Menu', 'skolekassa-2017' ),
        'sidebar' => __( 'Sidebar Menu', 'skolekassa-2017' ),
    ) );
}
add_action( 'after_setup_theme', 'skolekassa_2017_register_menus' );

/**
 * Display the primary navigation menu.
 */
function skolekassa_2017_display_menu( $location = 'primary' ) {
    if ( has_nav_menu( $location ) ) {
        wp_nav_menu( array(
            'theme_location' => $location,
            'menu_class'     => 'nav-menu',
            'container'      => 'nav',
            'container_id'   => 'site-navigation',
            'container_class' => 'main-navigation',
            'depth'          => 2,
        ) );
    }
}
