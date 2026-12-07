<?php
/**
 * Menu's: items worden in eigen markup gezet, zodat ze passen bij het ontwerp.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bovenste niveau van een menulocatie als lijst [titel, url, actief].
 */
function thema_menu_items( $locatie ) {
	$locaties = get_nav_menu_locations();
	if ( empty( $locaties[ $locatie ] ) ) {
		return array();
	}
	$items = wp_get_nav_menu_items( $locaties[ $locatie ] );
	if ( ! $items ) {
		return array();
	}
	_wp_menu_item_classes_by_context( $items );

	$uit = array();
	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent !== 0 ) {
			continue;
		}
		$uit[] = array(
			'titel'  => $item->title,
			'url'    => $item->url,
			'actief' => in_array( 'current-menu-item', (array) $item->classes, true ) && 'custom' !== $item->type,
			'doel'   => $item->target,
		);
	}
	return $uit;
}

function thema_menu_naam( $locatie ) {
	$locaties = get_nav_menu_locations();
	if ( empty( $locaties[ $locatie ] ) ) {
		return '';
	}
	$menu = wp_get_nav_menu_object( $locaties[ $locatie ] );
	return $menu ? $menu->name : '';
}

/**
 * Tijdelijke actie (Uitgelicht) voor het open menu en de footer.
 * Null als hij uit staat, geen link heeft, de einddatum voorbij is of je al op de actiepagina bent.
 */
function thema_uitgelicht() {
	$s = thema_instellingen();
	if ( empty( $s['uitgelicht_aan'] ) || empty( $s['uitgelicht_link'] ) || empty( $s['uitgelicht_tekst'] ) ) {
		return null;
	}
	$tot = trim( (string) $s['uitgelicht_tot'] );
	if ( $tot && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $tot ) && wp_date( 'Y-m-d' ) > $tot ) {
		return null;
	}
	$hier = untrailingslashit( (string) strtok( home_url( add_query_arg( array() ) ), '?#' ) );
	if ( $hier && untrailingslashit( (string) strtok( $s['uitgelicht_link'], '?#' ) ) === $hier ) {
		return null;
	}
	return array(
		'label' => (string) $s['uitgelicht_label'],
		'tekst' => (string) $s['uitgelicht_tekst'],
		'sub'   => (string) $s['uitgelicht_sub'],
		'kort'  => (string) ( $s['uitgelicht_kort'] ?: $s['uitgelicht_tekst'] ),
		'url'   => (string) $s['uitgelicht_link'],
	);
}

/**
 * Terugval voor het hoofdmenu als er nog niets is ingesteld.
 */
function thema_hoofdmenu_items() {
	$items = thema_menu_items( 'hoofdmenu' );
	if ( $items ) {
		return $items;
	}
	return array(
		array( 'titel' => 'Gelegenheden', 'url' => home_url( '/#gelegenheden' ), 'actief' => false, 'doel' => '' ),
		array( 'titel' => 'Bussen', 'url' => home_url( '/#bussen' ), 'actief' => false, 'doel' => '' ),
		array( 'titel' => 'Over ons', 'url' => home_url( '/#overons' ), 'actief' => false, 'doel' => '' ),
		array( 'titel' => 'Contact', 'url' => home_url( '/#contact' ), 'actief' => false, 'doel' => '' ),
	);
}
