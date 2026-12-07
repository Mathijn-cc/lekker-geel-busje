<?php
/**
 * Eenmalige taken na een uitrol. De workflow roept na elke uitrol de actie thema_na_uitrol aan
 * (wp eval). Elke taak draait één keer per omgeving; wat gedaan is, staat in de optie thema_uitroltaken.
 * Nieuwe taak: voeg een sleutel toe met een nieuwe naam (bijv. over-ons-v2), nooit een bestaande hergebruiken.
 */

defined( 'ABSPATH' ) || exit;

function thema_uitroltaken() {
	return array(
		'over-ons-v1' => 'thema_plaats_overonspagina',
		'stickers-naar-bento-v1' => 'thema_stickers_naar_bento',
		'beelden-opnieuw-v1'     => 'thema_beelden_opnieuw',
		'vloeiend-scrollen-uit-v1' => 'thema_vloeiend_scrollen_uit',
		'beelden-opnieuw-v2'     => 'thema_beelden_opnieuw',
		'webp-kopieen-v4'        => 'thema_webp_kopieen',
		'menu-prijzen-faq-weg-v1' => 'thema_menu_prijzen_faq_weg',
		'faq-copy-v3'            => 'thema_faq_copy_zetten',
		'vrijgezellenfeest-v1'    => 'thema_plaats_vrijgezellenfeest',
		'blog-v1'                 => 'thema_blog_opzetten',
		'vrijgezellenfeest-v2'    => 'thema_plaats_vrijgezellenfeest',
		'fotos-inventaris-v1'     => 'thema_fotos_inventaris',
		'fotoselectie-uploaden-v1' => 'thema_fotoselectie_uploaden',
		'fotoselectie-toewijzen-v1' => 'thema_fotoselectie_toewijzen',
		'citaat-over-ons-v1'      => 'thema_citaat_over_ons',
		'ruimte-standaard-v1'     => 'thema_ruimte_standaard',
		'ruimte-offerte-intro-v1' => 'thema_ruimte_offerte_intro',
		'vrijgezellenfeest-fotos-v1' => 'thema_vrijgezellenfeest_fotos_terug',
		'blog-fotos-v1'           => 'thema_blog_fotos',
		'fotoselectie-opruimen-v1' => 'thema_fotoselectie_opruimen',
		'fotos-inventaris-v2'      => 'thema_fotos_inventaris',
		'fotoselectie-over-ons-v1' => 'thema_fotoselectie_over_ons_hero',
		'blog-tips-en-tricks-v1'  => 'thema_blog_tips_en_tricks',
		'blog-auteur-rol-v1'      => 'thema_blog_auteur_rol',
		'blog-ideeen-v1'          => 'thema_blog_ideeen_plaatsen',
		'blog-opdrachten-v1'      => 'thema_blog_opdrachten_plaatsen',
		'blog-onderwerp-adres-v1' => 'thema_blog_onderwerp_adres',
		'reviews-kop-v1'          => 'thema_reviews_kop_vervangen',
		'blog-in-footer-v1'       => 'thema_blog_in_footer',
		'reviews-trustindex-v1'   => 'thema_reviews_naar_trustindex',
		'een-werkdag-v1'          => 'thema_een_werkdag',
		'adresvelden-v1'          => 'thema_adres_velden_toevoegen',
		'adresvelden-v2'          => 'thema_offerte_indeling',
		'adresvelden-v3'          => 'thema_offerte_indeling',
		'adresvelden-v4'          => 'thema_offerte_indeling',
		'bedrijfsuitje-blog-v1'   => 'thema_bedrijfsuitje_blog',
		'bedrijfsuitje-v1'        => 'thema_plaats_bedrijfsuitje',
		'bedrijfsuitje-blog-v2'   => 'thema_bedrijfsuitje_blog',
		'bedrijfsuitje-v2'        => 'thema_plaats_bedrijfsuitje',
		'blog-in-hoofdmenu-v1'    => 'thema_blog_in_hoofdmenu',
		'bedrijfsuitje-blog-v3'   => 'thema_bedrijfsuitje_blog',
		'bedrijfsuitje-v3'        => 'thema_plaats_bedrijfsuitje',
		'bedrijfsuitje-volgorde-v1' => 'thema_bedrijfsuitje_volgorde',
		'drinken-in-de-bus-v1'    => 'thema_drinken_in_de_bus',
		'bruiloft-blog-v1'        => 'thema_bruiloft_blog',
		'bruiloft-volgorde-v1'    => 'thema_bruiloft_volgorde',
		'bruiloft-v1'             => 'thema_plaats_bruiloft',
		'bruiloft-volgorde-v2'    => 'thema_bruiloft_volgorde',
		'bruiloft-v2'             => 'thema_plaats_bruiloft',
		'bruiloft-blog-v2'        => 'thema_bruiloft_blog',
		'bruiloft-v3'             => 'thema_plaats_bruiloft',
		'bruiloft-v4'             => 'thema_plaats_bruiloft',
		'bruiloft-offertekop-v1'  => 'thema_bruiloft_offertekop',
		'bruiloft-achtergrond-v1' => 'thema_bruiloft_achtergrond',
		'trip-blog-v1'            => 'thema_trip_blog',
		'trip-volgorde-v1'        => 'thema_trip_volgorde',
		'trip-v1'                 => 'thema_plaats_trip',
		'geen-voetbal-v1'         => 'thema_geen_voetbal',
		'festival-blog-v1'        => 'thema_festival_blog',
		'festival-volgorde-v1'    => 'thema_festival_volgorde',
		'festival-v1'             => 'thema_plaats_festival',
		'copy-17nov-v1'           => 'thema_copy_17nov',
		'trip-blog-v2'            => 'thema_trip_blog',
		'vval-stoelen-v1'         => 'thema_plaats_vval_stoelen',
		'vval-agenda-link-v1'     => 'thema_vval_agenda_link',
		'vval-stoelen-v2'         => 'thema_plaats_vval_stoelen',
		'vval-agenda-link-v2'     => 'thema_vval_agenda_link',
		'vval-stoelen-v3'         => 'thema_plaats_vval_stoelen',
		'vval-agenda-link-v3'     => 'thema_vval_agenda_link',
		'vval-stoelen-v4'         => 'thema_vval_geen_maximum',
		'vval-uitgelicht-v1'      => 'thema_vval_uitgelicht',
		'staan-mag-v1'            => 'thema_staan_mag',
		'contact-snelle-vraag-v1' => 'thema_contact_snelle_vraag',
		'bedankt-v1'              => 'thema_plaats_bedankt',
		'bedankt-bevestiging-v1'  => 'thema_bedankt_bevestigingen',
		'bedankt-playlist-v1'     => 'thema_bedankt_playlist_link',
		'bedankt-fotorol-v1'      => 'thema_bedankt_fotorol',
		'bedankt-opschonen-v1'    => 'thema_bedankt_opschonen',
		'bedankt-volgorde-v1'     => 'thema_bedankt_volgorde',
		'bedankt-route-midden-v1' => 'thema_bedankt_route_midden',
		'bedankt-playlist-v2'     => 'thema_bedankt_playlist_nieuw',
		'rank-math-instellingen-v1' => 'thema_rank_math_instellen',
		'rank-math-velden-v1'     => 'thema_rank_math_velden',
		'redirects-oude-site-v1'  => 'thema_redirects_oude_site',
		'redirects-oude-site-v2'  => 'thema_redirects_oude_site',
		'logo-google-v1'          => 'thema_logo_google',
		'locaties-v1'             => 'thema_plaats_locaties',
		'footer-locaties-v1'      => 'thema_footer_locaties',
		'locaties-v2'             => 'thema_plaats_locaties',
		'tilburg-seo-v1'          => 'thema_tilburg_seo',
		'plaatsnamen-gelegenheden-v1' => 'thema_plaatsnamen_gelegenheden',
		'footer-locaties-v2'      => 'thema_footer_locaties',
		'hub-links-weg-v1'        => 'thema_hub_links_weg',
		'breda-v1'                => 'thema_plaats_breda',
		'locaties-hub-v1'         => 'thema_plaats_locaties_hub',
		'breda-cocktail-link-v1'  => 'thema_breda_cocktail_link',
		'foto-kandidaten-v1'      => 'thema_foto_kandidaten',
		'juridisch-live-v1'       => 'thema_juridisch_van_live',
		'home-h1-v1'              => 'thema_home_h1_google',
		'muziek-25nov-v1'         => 'thema_muziek_25nov',
		'spelling-25nov-v1'       => 'thema_spelling_25nov',
		'seo-25nov-v1'            => 'thema_seo_25nov',
		'faq-stops-v1'            => 'thema_faq_stops_herstellen',
		'vval-agenda-link-v4'     => 'thema_vval_agenda_link_direct',
		'home-vval-banner-v1'     => 'thema_home_vval_banner',
		'foto-kandidaten-v2'      => 'thema_foto_kandidaten',
		'vrije-fotos-v1'          => 'thema_vrije_fotos_plaatsen',
		'foto-kandidaten-shaker-v1' => 'thema_foto_kandidaten_shaker',
		'vrije-fotos-v2'          => 'thema_vrije_fotos_plaatsen',
		'foto-kandidaten-sloep-v1' => 'thema_foto_kandidaten_sloep',
		'foto-kandidaten-sloep-v2' => 'thema_foto_kandidaten_sloep2',
		'home-vval-banner-plek-v1' => 'thema_home_vval_banner_verplaatsen',
		'google-tag-manager-v1'   => 'thema_google_tag_manager',
		'huisregels-v1'           => 'thema_plaats_huisregels',
		'huisregels-v2'           => 'thema_plaats_huisregels',
		'huisregels-v3'           => 'thema_plaats_huisregels',
	);
}

add_action( 'thema_na_uitrol', function () {
	$gedaan = (array) get_option( 'thema_uitroltaken', array() );
	foreach ( thema_uitroltaken() as $sleutel => $functie ) {
		if ( isset( $gedaan[ $sleutel ] ) || ! function_exists( $functie ) ) {
			continue;
		}
		$uitkomst          = call_user_func( $functie );
		$gedaan[ $sleutel ] = array( 'tijd' => gmdate( 'c' ), 'uitkomst' => $uitkomst );
		update_option( 'thema_uitroltaken', $gedaan, false );
		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			WP_CLI::log( 'Uitroltaak ' . $sleutel . ': ' . wp_json_encode( $uitkomst ) );
		}
	}
} );

/**
 * De weergave Stickers is vervangen door Bento: opgeslagen blokken omzetten, zodat opnieuw opslaan ze niet terugzet naar Tabs.
 */
function thema_stickers_naar_bento() {
	global $wpdb;
	return (int) $wpdb->query(
		$wpdb->prepare(
			"UPDATE {$wpdb->postmeta} SET meta_value = %s WHERE meta_key LIKE %s AND meta_value = %s",
			'bento',
			$wpdb->esc_like( 'blokken_' ) . '%' . $wpdb->esc_like( '_weergave' ),
			'stickers'
		)
	);
}

/**
 * Alle formaten van de afbeeldingen opnieuw maken: de nieuwe kaartformaten (kaart-s, kaart-m)
 * en de lagere kwaliteit (82/78) gelden anders alleen voor nieuwe uploads.
 */
function thema_beelden_opnieuw() {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 0 );
	}
	$ids    = get_posts( array(
		'post_type'      => 'attachment',
		'post_mime_type' => array( 'image/jpeg', 'image/png', 'image/webp' ),
		'post_status'    => 'inherit',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	) );
	$klaar  = 0;
	$fouten = array();
	foreach ( $ids as $id ) {
		$bestand = wp_get_original_image_path( $id );
		if ( ! $bestand || ! file_exists( $bestand ) ) {
			$fouten[] = $id;
			continue;
		}
		$meta = wp_generate_attachment_metadata( $id, $bestand );
		if ( is_wp_error( $meta ) || empty( $meta ) ) {
			$fouten[] = $id;
			continue;
		}
		wp_update_attachment_metadata( $id, $meta );
		$klaar++;
	}
	return array( 'opnieuw' => $klaar, 'fouten' => $fouten );
}

/**
 * Vloeiend scrollen (Lenis) standaard uit: het kost scroll-responsiviteit en levert hier weinig op.
 * Daarna is het per omgeving gewoon weer aan te zetten in de thema-instellingen.
 */
function thema_vloeiend_scrollen_uit() {
	$s = get_option( THEMA_OPTIE, array() );
	if ( ! is_array( $s ) ) {
		return 'geen instellingen';
	}
	$s['vloeiend_scrollen'] = 0;
	update_option( THEMA_OPTIE, $s );
	return 'uit';
}

/**
 * WebP-kopieen naast elk formaat zetten (bestand.jpg.webp), in de naamgeving van SiteGround Speed Optimizer.
 * SiteGround levert die kopie uit aan browsers met WebP-ondersteuning, maar maakt hem niet aan voor formaten
 * die later opnieuw gegenereerd zijn. Elke kopie wordt direct uit het origineel geschaald, niet uit de
 * verkleinde JPEG, zodat er maar een keer gecomprimeerd wordt en de foto scherp blijft.
 */
function thema_webp_kopieen( $alleen = array() ) {
	if ( ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		return 'geen webp-ondersteuning';
	}
	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 0 );
	}
	/* WordPress zet de kwaliteit terug naar het filter zodra het uitvoerformaat wisselt; daarom via het filter. */
	$kwaliteit = function ( $q, $mime ) {
		return 'image/webp' === $mime ? 80 : $q;
	};
	add_filter( 'wp_editor_set_quality', $kwaliteit, 99, 2 );
	$ids     = get_posts( array(
		'post_type'      => 'attachment',
		'post_mime_type' => array( 'image/jpeg', 'image/png' ),
		'post_status'    => 'inherit',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'post__in'       => $alleen ? array_map( 'intval', (array) $alleen ) : array(),
	) );
	$gemaakt = 0;
	$fouten  = 0;
	foreach ( $ids as $id ) {
		$hoofd  = get_attached_file( $id );
		$bron   = wp_get_original_image_path( $id );
		$meta   = wp_get_attachment_metadata( $id );
		if ( ! $hoofd || ! $bron || ! file_exists( $bron ) || empty( $meta['width'] ) ) {
			continue;
		}
		$map    = trailingslashit( dirname( $hoofd ) );
		$doelen = array( $hoofd => array( (int) $meta['width'], (int) $meta['height'] ) );
		foreach ( (array) ( $meta['sizes'] ?? array() ) as $maat ) {
			if ( ! empty( $maat['file'] ) ) {
				$doelen[ $map . $maat['file'] ] = array( (int) $maat['width'], (int) $maat['height'] );
			}
		}
		foreach ( $doelen as $bestand => $wh ) {
			$editor = wp_get_image_editor( $bron );
			if ( is_wp_error( $editor ) ) {
				$fouten++;
				continue;
			}
			$grootte = $editor->get_size();
			if ( $wh[0] < $grootte['width'] ) {
				/* Zelfde breedte en hoogte als de JPEG van dit formaat, met dezelfde uitsnede uit het midden. */
				$editor->resize( $wh[0], $wh[1], true );
			}
			$uit = $editor->save( $bestand . '.webp', 'image/webp' );
			if ( is_wp_error( $uit ) ) {
				$fouten++;
				continue;
			}
			if ( ! empty( $uit['path'] ) && $uit['path'] !== $bestand . '.webp' && file_exists( $uit['path'] ) ) {
				rename( $uit['path'], $bestand . '.webp' );
			}
			$gemaakt++;
		}
	}
	remove_filter( 'wp_editor_set_quality', $kwaliteit, 99 );
	return array( 'webp' => $gemaakt, 'fouten' => $fouten );
}

/**
 * Geen losse links meer naar Prijzen en Veelgestelde vragen in de menu's: de vragen staan op de pagina's
 * waar ze bij horen, en een aparte vragenpagina levert in Google niets extra's op.
 */
function thema_menu_prijzen_faq_weg() {
	$weg = 0;
	foreach ( wp_get_nav_menus() as $menu ) {
		foreach ( (array) wp_get_nav_menu_items( $menu->term_id ) as $item ) {
			if ( in_array( strtolower( trim( $item->title ) ), array( 'prijzen', 'veelgestelde vragen' ), true ) ) {
				wp_delete_post( $item->ID, true );
				$weg++;
			}
		}
	}
	return array( 'verwijderd' => $weg );
}

/**
 * Foto + quote van Robbie op Over ons: de foto in de mediabibliotheek (map Fotoselectie) en het blok
 * voor de route ("Zo gaat een rit bij ons"). Staat het blok er al, dan gebeurt er niets.
 */
function thema_citaat_over_ons() {
	if ( ! function_exists( 'get_field' ) ) {
		return 'geen acf';
	}
	$pagina = get_page_by_path( 'over-ons', OBJECT, 'page' );
	if ( ! $pagina ) {
		return 'geen pagina';
	}
	$rijen = (array) get_field( 'field_blokken', $pagina->ID, false );
	foreach ( $rijen as $rij ) {
		if ( 'citaat' === ( $rij['acf_fc_layout'] ?? '' ) ) {
			return 'staat er al';
		}
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$naam = 'robbie-en-joyce-bij-de-gele-sfeerbus';
	$alt  = 'Robbie en Joyce van den Biggelaar bij de gele sfeerbus van Lekker Geel Busje';
	$bron = THEMA_PAD . '/assets/fotoselectie/' . $naam . '.jpg';
	$foto = 0;
	if ( file_exists( $bron ) ) {
		$tijdelijk = wp_tempnam( $naam . '.jpg' );
		copy( $bron, $tijdelijk );
		$foto = media_handle_sideload( array( 'name' => $naam . '.jpg', 'tmp_name' => $tijdelijk ), 0, $alt );
		if ( is_wp_error( $foto ) ) {
			@unlink( $tijdelijk ); // phpcs:ignore
			$foto = 0;
		} else {
			update_post_meta( $foto, '_wp_attachment_image_alt', $alt );
			wp_update_post( array( 'ID' => $foto, 'post_content' => 'Foto: Jules van Iperen' ) );
			$map = function_exists( 'thema_fotoselectie_map' ) ? thema_fotoselectie_map() : 0;
			if ( $map ) {
				wp_set_object_terms( $foto, array( $map ), 'happyfiles_category' );
			}
			if ( function_exists( 'thema_webp_kopieen' ) ) {
				thema_webp_kopieen( array( $foto ) );
			}
		}
	}

	$blok = array(
		'acf_fc_layout'            => 'citaat',
		'field_citaat_foto'        => $foto ? (string) $foto : '',
		'field_citaat_citaat'      => 'Elke rit kijk ik nog even achterom. Zie ik de hele bus meezingen, dan weet ik het weer: *dit is het mooiste werk dat er is.*',
		'field_citaat_naam'        => 'Robbie van den Biggelaar',
		'field_citaat_rol'         => 'Eigenaar Lekker Geel Busje',
		'field_citaat_eyebrow'     => '',
		'field_citaat_foto_kant'   => 'links',
		'field_citaat_achtergrond' => 'standaard',
		'field_citaat_anker'       => 'robbie',
	);
	$plek = count( $rijen );
	foreach ( array_values( $rijen ) as $i => $rij ) {
		if ( 'route' === ( $rij['acf_fc_layout'] ?? '' ) ) {
			$plek = $i;
			break;
		}
	}
	$rijen = array_values( $rijen );
	array_splice( $rijen, $plek, 0, array( $blok ) );
	update_field( 'field_blokken', $rijen, $pagina->ID );
	clean_post_cache( $pagina->ID );
	return array( 'foto' => (int) $foto, 'plek' => $plek );
}

/**
 * Nieuw ruimtesysteem: handmatige ruimte-instellingen die de oude, te grote witruimte compenseerden,
 * terug naar Standaard. De hero houdt zijn instelling. Geeft terug wat er veranderd is.
 */
function thema_ruimte_standaard() {
	$veranderd = array();
	foreach ( get_posts( array( 'post_type' => array( 'page', 'gelegenheid', 'post' ), 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids' ) ) as $id ) {
		$layouts = (array) get_post_meta( $id, 'blokken', true );
		foreach ( $layouts as $i => $layout ) {
			if ( 'hero' === $layout ) {
				continue;
			}
			foreach ( array( 'boven', 'onder' ) as $kant ) {
				$sleutel = "blokken_{$i}_ruimte_{$kant}";
				$waarde  = get_post_meta( $id, $sleutel, true );
				if ( $waarde && 'normaal' !== $waarde ) {
					update_post_meta( $id, $sleutel, 'normaal' );
					$veranderd[] = get_post_field( 'post_name', $id ) . ':' . $i . ':' . $layout . ':' . $kant . '=' . $waarde;
				}
			}
		}
		clean_post_cache( $id );
	}
	return $veranderd;
}

/**
 * Op de offertepagina leidt het tekstblok Zo werkt het de stappen in: die twee horen dicht op elkaar.
 */
function thema_ruimte_offerte_intro() {
	$pagina = get_page_by_path( 'offerte-aanvragen', OBJECT, 'page' );
	if ( ! $pagina ) {
		return 'geen pagina';
	}
	$layouts = (array) get_post_meta( $pagina->ID, 'blokken', true );
	foreach ( $layouts as $i => $layout ) {
		if ( 'tekst' === $layout && 'voordelen' === ( $layouts[ $i + 1 ] ?? '' ) ) {
			update_post_meta( $pagina->ID, "blokken_{$i}_ruimte_onder", 'klein' );
			update_post_meta( $pagina->ID, 'blokken_' . ( $i + 1 ) . '_ruimte_boven', 'klein' );
			clean_post_cache( $pagina->ID );
			return array( 'tekst' => $i, 'voordelen' => $i + 1 );
		}
	}
	return 'niet gevonden';
}

/**
 * De reactietijd is van 2 werkdagen naar 1 werkdag gegaan: opgeslagen teksten in blokken,
 * berichten, thema-instellingen en de bevestiging van het offerteformulier meenemen.
 */
function thema_een_werkdag_tekst( $waarde ) {
	if ( is_array( $waarde ) ) {
		return array_map( 'thema_een_werkdag_tekst', $waarde );
	}
	if ( ! is_string( $waarde ) ) {
		return $waarde;
	}
	return str_replace(
		array( 'innen 2 werkdagen', ' in 2 werkdagen', '>in 2 werkdagen' ),
		array( 'innen 1 werkdag', ' binnen 1 werkdag', '>binnen 1 werkdag' ),
		$waarde
	);
}

function thema_een_werkdag() {
	global $wpdb;
	$uitkomst = array( 'meta' => 0, 'berichten' => 0, 'opties' => 0, 'formulieren' => 0 );
	$zoek     = '%' . $wpdb->esc_like( '2 werkdagen' ) . '%';

	$rijen = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE %s", $zoek ) );
	foreach ( $rijen as $rij ) {
		$oud   = maybe_unserialize( $rij->meta_value );
		$nieuw = thema_een_werkdag_tekst( $oud );
		if ( $nieuw !== $oud ) {
			$wpdb->update( $wpdb->postmeta, array( 'meta_value' => maybe_serialize( $nieuw ) ), array( 'meta_id' => $rij->meta_id ) );
			clean_post_cache( $rij->post_id );
			$uitkomst['meta']++;
		}
	}

	$rijen = $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_content LIKE %s OR post_excerpt LIKE %s", $zoek, $zoek ) );
	foreach ( $rijen as $rij ) {
		$wpdb->update(
			$wpdb->posts,
			array( 'post_content' => thema_een_werkdag_tekst( $rij->post_content ), 'post_excerpt' => thema_een_werkdag_tekst( $rij->post_excerpt ) ),
			array( 'ID' => $rij->ID )
		);
		clean_post_cache( $rij->ID );
		$uitkomst['berichten']++;
	}

	$namen = $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_value LIKE %s", $zoek ) );
	foreach ( $namen as $naam ) {
		$oud   = get_option( $naam );
		$nieuw = thema_een_werkdag_tekst( $oud );
		if ( $nieuw !== $oud ) {
			update_option( $naam, $nieuw );
			$uitkomst['opties']++;
		}
	}

	if ( class_exists( 'GFAPI' ) ) {
		foreach ( GFAPI::get_forms() as $form ) {
			$nieuw = thema_een_werkdag_tekst( $form );
			if ( $nieuw !== $form ) {
				GFAPI::update_form( $nieuw );
				$uitkomst['formulieren']++;
			}
		}
	}
	return $uitkomst;
}

/**
 * Uitroltaak geen-voetbal-v1: voetbalwedstrijd is een verboden woord (we willen geen hooligans aantrekken).
 * Vervangt de bekende zinnen in metavelden, berichten en opties, en meldt wat er daarna nog over is.
 */
function thema_geen_voetbal_tekst( $waarde ) {
	if ( is_array( $waarde ) ) {
		return array_map( 'thema_geen_voetbal_tekst', $waarde );
	}
	if ( ! is_string( $waarde ) ) {
		return $waarde;
	}
	return str_replace(
		array(
			'tot een voetbalwedstrijd in Oostenrijk aan toe',
			'Soms naar een voetbalwedstrijd in Oostenrijk.',
			'Zelfs een voetbalwedstrijd in Oostenrijk was geen brug te ver.',
			'<li><strong>Samen naar een wedstrijd:</strong> voetbal, ijshockey of darts, met een feestrit heen en terug.</li>',
		),
		array(
			'tot in Oostenrijk aan toe',
			'Soms helemaal naar Oostenrijk.',
			'Zelfs een rit naar Oostenrijk was geen brug te ver.',
			'<li><strong>Samen naar een show:</strong> een concert, musical of comedyavond, met een feestrit heen en terug.</li>',
		),
		$waarde
	);
}

function thema_geen_voetbal() {
	global $wpdb;
	$uit  = array( 'meta' => 0, 'berichten' => 0, 'opties' => 0, 'over' => array() );
	$zoek = '%voetbal%';

	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE %s", $zoek ) ) as $rij ) {
		$oud   = maybe_unserialize( $rij->meta_value );
		$nieuw = thema_geen_voetbal_tekst( $oud );
		if ( $nieuw !== $oud ) {
			$wpdb->update( $wpdb->postmeta, array( 'meta_value' => maybe_serialize( $nieuw ) ), array( 'meta_id' => $rij->meta_id ) );
			clean_post_cache( $rij->post_id );
			$uit['meta']++;
		}
	}
	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_content LIKE %s OR post_excerpt LIKE %s", $zoek, $zoek ) ) as $rij ) {
		$wpdb->update(
			$wpdb->posts,
			array( 'post_content' => thema_geen_voetbal_tekst( $rij->post_content ), 'post_excerpt' => thema_geen_voetbal_tekst( $rij->post_excerpt ) ),
			array( 'ID' => $rij->ID )
		);
		clean_post_cache( $rij->ID );
		$uit['berichten']++;
	}
	foreach ( $wpdb->get_col( $wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_value LIKE %s", $zoek ) ) as $naam ) {
		$oud   = get_option( $naam );
		$nieuw = thema_geen_voetbal_tekst( $oud );
		if ( $nieuw !== $oud ) {
			update_option( $naam, $nieuw );
			$uit['opties']++;
		}
	}
	/* Wat er na vervangen nog over is, voor de controle. */
	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT post_id, meta_key FROM {$wpdb->postmeta} WHERE meta_value LIKE %s", $zoek ) ) as $rij ) {
		$uit['over'][] = 'meta ' . $rij->post_id . ' ' . $rij->meta_key;
	}
	foreach ( $wpdb->get_results( $wpdb->prepare( "SELECT ID, post_type, post_status FROM {$wpdb->posts} WHERE post_content LIKE %s OR post_title LIKE %s", $zoek, $zoek ) ) as $rij ) {
		$uit['over'][] = 'post ' . $rij->ID . ' ' . $rij->post_type . ' ' . $rij->post_status;
	}
	wp_cache_flush();
	return $uit;
}

/**
 * Uitroltaak copy-17nov-v1: geen wedstrijden of stadions in de copy, en bij de 35 personen erbij
 * dat het ook met minder kan, tegen hogere kosten per persoon.
 */
function thema_copy_17nov_tekst( $waarde ) {
	if ( is_array( $waarde ) ) {
		return array_map( 'thema_copy_17nov_tekst', $waarde );
	}
	if ( ! is_string( $waarde ) ) {
		return $waarde;
	}
	$minder = ' Met minder mensen kan het ook, alleen worden de kosten per persoon dan wat hoger.';
	if ( false === strpos( $waarde, 'Met minder mensen kan het ook' ) ) {
		$waarde = str_replace(
			array( "tot zijn recht vanaf zo'n 35 personen.", "De bus is het best vanaf zo'n 35 personen." ),
			array( "tot zijn recht vanaf zo'n 35 personen." . $minder, "De bus is het best vanaf zo'n 35 personen." . $minder ),
			$waarde
		);
	}
	return str_replace(
		array(
			'Karten, een brouwerij of een wedstrijd, en daarna gewoon door.',
			'tot een wedstrijd en een avond uit',
			'Hardstyle en hardcore op een thuiswedstrijd: Intents is in onze eigen woonplaats.',
			'Voor ons is het een thuiswedstrijd: onze bussen staan in Oisterwijk.',
			'Onze eigen thuiswedstrijd.',
		),
		array(
			'Karten, een brouwerij of een escape room, en daarna gewoon door.',
			'tot een escape room en een avond uit',
			'Hardstyle en hardcore bij ons om de hoek: Intents is in onze eigen woonplaats.',
			'Voor ons is het een feest om de hoek: onze bussen staan in Oisterwijk.',
			'Bij ons om de hoek.',
		),
		$waarde
	);
}

function thema_copy_17nov() {
	global $wpdb;
	$uit = array( 'meta' => 0, 'berichten' => 0 );
	foreach ( $wpdb->get_results( "SELECT meta_id, post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE '%wedstrijd%' OR meta_value LIKE '%35 personen%'" ) as $rij ) {
		$oud   = maybe_unserialize( $rij->meta_value );
		$nieuw = thema_copy_17nov_tekst( $oud );
		if ( $nieuw !== $oud ) {
			$wpdb->update( $wpdb->postmeta, array( 'meta_value' => maybe_serialize( $nieuw ) ), array( 'meta_id' => $rij->meta_id ) );
			clean_post_cache( $rij->post_id );
			$uit['meta']++;
		}
	}
	foreach ( $wpdb->get_results( "SELECT ID, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_content LIKE '%wedstrijd%' OR post_excerpt LIKE '%wedstrijd%' OR post_content LIKE '%35 personen%'" ) as $rij ) {
		$c = thema_copy_17nov_tekst( $rij->post_content );
		$e = thema_copy_17nov_tekst( $rij->post_excerpt );
		if ( $c !== $rij->post_content || $e !== $rij->post_excerpt ) {
			$wpdb->update( $wpdb->posts, array( 'post_content' => $c, 'post_excerpt' => $e ), array( 'ID' => $rij->ID ) );
			clean_post_cache( $rij->ID );
			$uit['berichten']++;
		}
	}
	wp_cache_flush();
	return $uit;
}

/**
 * Uitroltaak staan-mag-v1: staan tijdens de rit mag, dus de spelletjes heten niet langer "op je plek".
 */
function thema_staan_mag() {
	global $wpdb;
	$paren = array(
			array( 'gewoon op je plek in de bus speelt', 'gewoon samen in de bus speelt' ),
			array( 'Alle acht opdrachten speel je op je plek, ook tijdens de rit.', 'Alle acht opdrachten speel je gewoon in de bus, ook tijdens de rit.' ),
			array( 'Spellen die je op je plek speelt:', 'Spellen die je met de hele groep in de bus speelt:' ),
			array( 'Spelletjes die je in een groep op je plek speelt, werken het best', 'Spelletjes die je met de hele groep in de bus speelt, werken het best' ),
			array( 'Allemaal op je plek te doen.', 'Allemaal in de bus te doen.' ),
			array( 'Alles op je plek te doen en niets wat de chauffeur afleidt.', 'Alles in de bus te doen en niets wat de chauffeur afleidt.' ),
			array( 'acht opdrachten voor in de bus die je allemaal op je plek speelt', 'acht opdrachten die je allemaal samen in de bus speelt' ),
			array( 'acht opdrachten die je allemaal op je plek speelt', 'acht opdrachten die je allemaal samen in de bus speelt' )
	);
	$zoek = array_column( $paren, 0 );
	$door = array_column( $paren, 1 );
	$uit  = array( 'meta' => 0, 'berichten' => 0 );
	foreach ( $wpdb->get_results( "SELECT meta_id, post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE '%op je plek%'" ) as $rij ) {
		$oud   = maybe_unserialize( $rij->meta_value );
		$nieuw = is_string( $oud ) ? str_replace( $zoek, $door, $oud ) : $oud;
		if ( $nieuw !== $oud ) {
			$wpdb->update( $wpdb->postmeta, array( 'meta_value' => maybe_serialize( $nieuw ) ), array( 'meta_id' => $rij->meta_id ) );
			clean_post_cache( $rij->post_id );
			$uit['meta']++;
		}
	}
	foreach ( $wpdb->get_results( "SELECT ID, post_content, post_excerpt FROM {$wpdb->posts} WHERE post_content LIKE '%op je plek%' OR post_excerpt LIKE '%op je plek%'" ) as $rij ) {
		$wpdb->update( $wpdb->posts, array( 'post_content' => str_replace( $zoek, $door, $rij->post_content ), 'post_excerpt' => str_replace( $zoek, $door, $rij->post_excerpt ) ), array( 'ID' => $rij->ID ) );
		clean_post_cache( $rij->ID );
		$uit['berichten']++;
	}
	wp_cache_flush();
	return $uit;
}

/**
 * Contactformulier is alleen voor snelle vragen: kop en intro boven het formulier op de bestaande contactblokken aanpassen.
 * Alleen waar nog de oude standaardtekst staat, zelf aangepaste tekst blijft staan.
 */
function thema_contact_snelle_vraag() {
	global $wpdb;
	$vervang = array(
		'formulier_kop'   => array( 'Stuur ons een *bericht*', 'Stel je *snelle vraag*' ),
		'formulier_intro' => array( 'Vul je gegevens en je vraag in. We nemen zo snel mogelijk contact met je op.', 'Voor korte vragen over je rit, onze bussen of iets anders. We reageren binnen 1 werkdag.' ),
	);
	$uit = 0;
	foreach ( $vervang as $veld => $teksten ) {
		$uit += (int) $wpdb->query(
			$wpdb->prepare(
				"UPDATE {$wpdb->postmeta} SET meta_value = %s WHERE meta_key LIKE %s AND meta_value = %s",
				$teksten[1],
				$wpdb->esc_like( 'blokken_' ) . '%' . $wpdb->esc_like( '_' . $veld ),
				$teksten[0]
			)
		);
	}
	wp_cache_flush();
	return $uit;
}

/**
 * Google Tag Manager (container van de huidige lekkergeelbusje.nl) in de tab Scripts zetten.
 * Alleen als de velden nog leeg zijn, zodat een eigen invulling nooit overschreven wordt.
 */
function thema_google_tag_manager() {
	$id   = 'GTM-P9GRQH8';
	$head = "<!-- Google Tag Manager -->\n<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':\nnew Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],\nj=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=\n'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);\n})(window,document,'script','dataLayer','" . $id . "');</script>\n<!-- End Google Tag Manager -->";
	$body = "<!-- Google Tag Manager (noscript) -->\n<noscript><iframe src=\"https://www.googletagmanager.com/ns.html?id=" . $id . "\"\nheight=\"0\" width=\"0\" style=\"display:none;visibility:hidden\"></iframe></noscript>\n<!-- End Google Tag Manager (noscript) -->";

	$s   = get_option( THEMA_OPTIE, array() );
	$s   = is_array( $s ) ? $s : array();
	$uit = array();
	if ( empty( $s['scripts_head'] ) ) {
		$s['scripts_head'] = $head;
		$uit[]             = 'head';
	}
	if ( empty( $s['scripts_body'] ) ) {
		$s['scripts_body'] = $body;
		$uit[]             = 'body';
	}
	if ( $uit ) {
		update_option( THEMA_OPTIE, thema_opschonen( wp_parse_args( $s, thema_standaard() ) ) );
	}
	return array( 'gezet' => $uit );
}
