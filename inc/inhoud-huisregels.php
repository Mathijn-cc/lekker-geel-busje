<?php
/**
 * Huisregels (december 2026): de pagina /huisregels/, gebaseerd op de gedragsregels uit de algemene voorwaarden
 * van de oude site (artikel 2 tot en met 4). De gordelplicht (artikel 2.5) staat er bewust niet in: staan tijdens
 * de rit mag. Uitroltaken huisregels-v1 tot en met v3. Twee bento-blokken van vijf tegels: het veld staat maximaal acht tegels toe en met een grote plus vier kleine is het raster op desktop precies vol.
 *
 * De pagina wordt alleen gevuld als er nog de plaatshouder "[Tekst voor huisregels volgt.]" staat,
 * zodat een tekst die in WordPress is geschreven blijft staan.
 */

defined( 'ABSPATH' ) || exit;

function thema_plaats_huisregels() {
	if ( ! function_exists( 'update_field' ) ) {
		return 'geen ACF';
	}
	$pagina = get_page_by_path( 'huisregels' );
	if ( ! $pagina ) {
		return 'pagina niet gevonden';
	}
	$id = (int) $pagina->ID;

	/* Alleen de plaatshouder vervangen, of de eigen eerdere versie (v1) bijwerken. */
	$bestaand = (array) get_field( 'blokken', $id, false );
	$van_ons  = 'Huisregels' === (string) get_post_meta( $id, 'blokken_0_kop_1', true );
	foreach ( $van_ons ? array() : $bestaand as $i => $blok ) {
		if ( 'tekst' !== ( $blok['acf_fc_layout'] ?? '' ) ) {
			return 'niet aangepast (pagina heeft al eigen blokken)';
		}
		$tekst = (string) get_post_meta( $id, 'blokken_' . $i . '_tekst', true );
		if ( '' !== trim( wp_strip_all_tags( $tekst ) ) && false === strpos( $tekst, '[Tekst voor' ) ) {
			return 'niet aangepast (eigen tekst)';
		}
	}

	$b = array();
	foreach ( array(
		'gastvrouw-verwelkomt-gasten-bij-de-bus',
		'gastvrouw-schenkt-drankje-aan-de-bar',
		'proosten-in-het-gangpad-van-de-bus',
		'gasten-lachen-aan-tafel-in-sfeerbus',
		'feest-met-armen-omhoog-in-de-bus',
	) as $naam ) {
		$b[ $naam ] = function_exists( 'thema_beeld_op_naam' ) ? thema_beeld_op_naam( $naam ) : 0;
	}

	$voorwaarden = get_page_by_path( 'algemene-voorwaarden' );
	$voorwaarden = $voorwaarden ? get_permalink( $voorwaarden ) : home_url( '/algemene-voorwaarden/' );

	$vragen = array(
		array( 'Mag je drinken in de bus?', 'Ja. Aan boord is gekoelde drank te koop, die bestel je bij het gastvrouwke. Eigen eten en drinken meenemen mag niet.' ),
		array( 'Mag je roken of vapen in de bus?', 'Nee, dat doet alleen de rookmachine. Wordt er toch gerookt, dan rekenen we € 250 per keer en mag de chauffeur de rit direct beëindigen, zonder terugbetaling.' ),
		array( 'Wat als iemand misselijk wordt?', 'Meld het meteen bij de chauffeur of het gastvrouwke. Voor braken in de bus rekenen we € 150 per keer, per persoon. Vinden we pas na de rit vervuiling, dan sturen we de kosten achteraf.' ),
		array( 'Wat gebeurt er als iemand zich niet aan de huisregels houdt?', 'De chauffeur en het gastvrouwke hebben het laatste woord. Wie zich niet aan de huisregels houdt, kan van de rit worden uitgesloten. Bij roken, drugs, misbruik van de noodvoorzieningen of op het dak klimmen kan de rit direct stoppen, zonder terugbetaling.' ),
	);
	$faq           = thema_blok_faq();
	$faq['kop']    = 'Vragen over de *huisregels*';
	$faq['vragen'] = array_map( fn( $v ) => array( 'vraag' => $v[0], 'antwoord' => $v[1] ), $vragen );

	update_field( 'field_blokken', array(
		array(
			'acf_fc_layout' => 'hero',
			'kop_1'         => 'Huisregels',
			'kop_2'         => 'in de bus',
			'plaatsen'      => '',
			'sub_1'         => 'Zo houden we het',
			'sub_2'         => 'voor iedereen leuk!',
			'knop'          => '',
			'knop_tonen'    => 0,
			'toon_score'    => 0,
			'stijl'         => 'klassiek',
			'fotos'         => array_values( array_filter( array( $b['gastvrouw-verwelkomt-gasten-bij-de-bus'], $b['proosten-in-het-gangpad-van-de-bus'], $b['gastvrouw-schenkt-drankje-aan-de-bar'] ) ) ),
			'hoogte'        => 'compact',
			'anker'         => 'top',
		),
		array(
			'acf_fc_layout' => 'aan_boord',
			'eyebrow'       => 'Even de afspraken',
			'kop'           => 'Feest? *Graag.* Gedoe? *Liever niet.*',
			'tekst'         => 'Een feestje in de bus moet vooral gezellig blijven, voor jullie, voor de chauffeur en voor het gastvrouwke. Daarom hebben we een paar afspraken. Ze zijn simpel, en ze staan ook in onze algemene voorwaarden.',
			'achtergrond'   => 'standaard',
			'anker'         => 'afspraken',
		),
		array(
			'acf_fc_layout' => 'voordelen',
			'weergave'      => 'bento',
			'items'         => array(
				array( 'titel' => 'Respect voor bus, personeel en elkaar', 'icoon' => 'hart', 'beeld' => $b['gasten-lachen-aan-tafel-in-sfeerbus'], 'tekst' => 'Agressief of asociaal gedrag tegenover de chauffeur, het gastvrouwke, andere passagiers of mensen buiten de bus accepteren we niet. De chauffeur mag dan iemand weigeren of de rit stoppen.' ),
				array( 'titel' => 'Roken doet alleen de rookmachine', 'icoon' => 'maan', 'beeld' => 0, 'tekst' => 'Roken en vapen mag niet in de bus. Gebeurt het toch, dan rekenen we € 250 per keer en mag de chauffeur de rit direct beëindigen, zonder terugbetaling. Schade door roken komt voor rekening van wie het veroorzaakt.' ),
				array( 'titel' => 'Drinken mag, eigen drank niet', 'icoon' => 'glas', 'beeld' => 0, 'tekst' => 'Aan boord is gekoelde drank te koop, die bestel je bij het gastvrouwke. Drankjes zitten niet in de ritprijs. Eigen eten of drinken meenemen mag niet: daarvoor rekenen we € 250.' ),
				array( 'titel' => 'Drugs blijven thuis', 'icoon' => 'schild', 'beeld' => 0, 'tekst' => 'Drugs hebben, gebruiken of verhandelen in of rond de bus is verboden. Zien we het, dan stopt de rit direct en krijg je niets terug.' ),
				array( 'titel' => 'Toch misselijk?', 'icoon' => 'beker', 'beeld' => 0, 'tekst' => 'Meld het meteen bij de chauffeur of het gastvrouwke. Voor braken in de bus rekenen we € 150 per keer, per persoon. Vinden we pas na de rit vervuiling, dan sturen we de kosten achteraf.' ),
			),
			'knop'          => '',
			'achtergrond'   => 'standaard',
			'anker'         => 'regels',
		),
		array(
			'acf_fc_layout' => 'lopende_band',
			'items'         => "De enige die binnen mag roken, is *de rookmachine*\nGeen eigen drank, *wij hebben een koeling vol*\nArmen binnen, *handen in de lucht*\nHet dak is *voor de bus, niet voor jou*\nRespect voor iedereen. *Anders mag je naar huis lopen*",
			'knop'          => '',
			'variant'       => 'paars',
			'beweging'      => 'vanzelf',
			'rijen'         => '1',
			'schuin'        => -2,
			'anker'         => '',
		),
		array(
			'acf_fc_layout' => 'aan_boord',
			'eyebrow'       => 'Veilig onderweg',
			'kop'           => 'Handen in de lucht, *armen binnen*',
			'tekst'         => 'Dansen, zingen, proosten: het mag allemaal. Zolang het veilig blijft voor iedereen in en om de bus.',
			'achtergrond'   => 'standaard',
			'anker'         => 'veilig',
		),
		array(
			'acf_fc_layout' => 'voordelen',
			'weergave'      => 'bento',
			'items'         => array(
				array( 'titel' => 'Armen binnen, handen in de lucht', 'icoon' => 'feest', 'beeld' => $b['feest-met-armen-omhoog-in-de-bus'], 'tekst' => 'Geen armen, hoofden of spullen uit de bus, en niet staan, liggen of hangen op de stoelen. Anders kan de chauffeur je uit de bus zetten of de rit stoppen.' ),
				array( 'titel' => 'Nooduitgang is voor noodgevallen', 'icoon' => 'bus', 'beeld' => 0, 'tekst' => 'Nooddeuren, noodluiken en andere veiligheidsvoorzieningen gebruik je alleen als het echt nodig is. Bij misbruik stopt de rit direct.' ),
				array( 'titel' => 'Het dak is van de bus', 'icoon' => 'schild', 'beeld' => 0, 'tekst' => 'Op het dak klimmen, bijvoorbeeld via een noodluik, is altijd verboden. Dan stopt de rit direct.' ),
				array( 'titel' => 'Afval in de bak', 'icoon' => 'vonk', 'beeld' => 0, 'tekst' => 'Gebruik de afvalbakken in de bus. Rommel achterlaten zien we als onbehoorlijk gedrag.' ),
				array( 'titel' => 'Het laatste woord', 'icoon' => 'hart', 'beeld' => 0, 'tekst' => 'De chauffeur en het gastvrouwke zorgen voor de veiligheid aan boord en beslissen. Wie zich niet aan de huisregels houdt, kan van de rit worden uitgesloten.' ),
			),
			'knop'          => '',
			'achtergrond'   => 'standaard',
			'anker'         => 'veiligheid',
		),
		array(
			'acf_fc_layout' => 'tekst',
			'eyebrow'       => 'Officieel',
			'kop'           => 'Liever de *kleine lettertjes?*',
			'tekst'         => '<p>Deze huisregels horen bij onze <a href="' . esc_url( $voorwaarden ) . '">algemene voorwaarden</a>. Daar lees je alles nog eens in de officiële bewoording.</p>',
			'breedte'       => 'smal',
			'anker'         => 'voorwaarden',
		),
		$faq,
		thema_blok_slot(),
	), $id );
	clean_post_cache( $id );
	return $id;
}
