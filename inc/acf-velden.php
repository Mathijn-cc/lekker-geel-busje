<?php
/**
 * ACF-velden: flexibele blokken volgens het homepage-ontwerp, en de velden van een gelegenheid.
 */

defined( 'ABSPATH' ) || exit;

function thema_veld( $prefix, $naam, $label, $type, $extra = array() ) {
	return array_merge( array(
		'key'   => 'field_' . $prefix . '_' . $naam,
		'name'  => $naam,
		'label' => $label,
		'type'  => $type,
	), $extra );
}

function thema_tab( $prefix, $label ) {
	return array(
		'key'       => 'field_' . $prefix . '_tab_' . sanitize_key( $label ),
		'label'     => $label,
		'name'      => '',
		'type'      => 'tab',
		'placement' => 'top',
	);
}

/**
 * Alleen tonen bij deze hero-stijlen. "Uit instellingen" toont alles, omdat de stijl dan pas op de site bekend is.
 */
function thema_hero_alleen( $stijlen ) {
	$regels = array();
	foreach ( array_merge( array( 'standaard' ), $stijlen ) as $stijl ) {
		$regels[] = array( array( 'field' => 'field_hero_stijl', 'operator' => '==', 'value' => $stijl ) );
	}
	return array( 'conditional_logic' => $regels );
}

function thema_breed( $breedte ) {
	return array( 'wrapper' => array( 'width' => $breedte ) );
}

const THEMA_ACCENT_UITLEG = 'Zet *sterretjes* om woorden voor de accentletter. Nieuwe regel: typ &lt;br&gt;.';

/**
 * Standaard achtergrond per blok. Blokken zonder vermelding krijgen geen keuze.
 */
function thema_blok_achtergronden() {
	return array(
		'offerte'      => 'geel',
		'over_ons'     => 'standaard',
		'aan_boord'    => 'standaard',
		'voordelen'    => 'standaard',
		'gelegenheden' => 'paars',
		'werkgebied'   => 'standaard',
		'prijs'        => 'standaard',
		'reviews'      => 'geel',
		'video'        => 'paars',
		'faq'          => 'standaard',
		'agenda'       => 'standaard',
		'tekst'        => 'standaard',
		'formulier'    => 'standaard',
		'gebied'       => 'standaard',
		'route'        => 'standaard',
		'tips'         => 'standaard',
		'feiten'       => 'standaard',
		'opdrachten'   => 'paars',
		'artikelen'    => 'standaard',
		'checklist'    => 'standaard',
		'citaat'       => 'standaard',
		'stoelen'      => 'standaard',
		'playlist'     => 'paars',
	);
}

/**
 * Tabs Weergave en Geavanceerd, voor elk blok hetzelfde.
 */
function thema_extra_velden( $p, $standaard = '', $weergave = array() ) {
	$velden        = array();
	$achtergronden = thema_blok_achtergronden();

	$met_knop = in_array( $p, array( 'hero', 'over_ons', 'voordelen', 'prijs', 'faq', 'agenda', 'slot_cta', 'lopende_band' ), true );
	$met_kop  = in_array( $p, thema_blokken_met_kop_uitlijning(), true );

	if ( $weergave || $met_knop || $met_kop || isset( $achtergronden[ $p ] ) ) {
		$velden[] = thema_tab( $p, 'Weergave' );
		$velden   = array_merge( $velden, $weergave );
		if ( $met_kop ) {
			$velden[] = thema_veld( $p, 'kop_uitlijning', 'Kop uitlijnen', 'button_group', array(
				'choices'       => array( 'links' => 'Links', 'midden' => 'In het midden' ),
				'default_value' => 'links',
				'instructions'  => 'Label, kop en intro boven het blok links of in het midden.',
			) );
		}
		if ( $met_knop ) {
			$velden[] = thema_veld( $p, 'knop_vorm', 'Knopvorm', 'button_group', array_merge( thema_breed( 50 ), array(
				'choices'       => array( 'standaard' => 'Zoals ontworpen', 'rond' => 'Rond met pijl', 'schuin' => 'Schuin' ),
				'default_value' => 'standaard',
				'instructions'  => 'Staat in de thema-instellingen alles op rond, dan wordt een schuine knop een pil.',
			) ) );
			$velden[] = thema_veld( $p, 'knop_kleur', 'Knopkleur', 'button_group', array_merge( thema_breed( 50 ), array(
				'choices'       => array( 'geel' => 'Geel (standaard)', 'paars' => 'Paars', 'wit' => 'Wit' ),
				'default_value' => 'geel',
				'wrapper'       => array( 'width' => 50, 'class' => 'kleurkeuze knopkleur' ),
			) ) );
		}
		if ( isset( $achtergronden[ $p ] ) ) {
			$velden[] = thema_veld( $p, 'achtergrond', 'Achtergrond', 'button_group', array(
				'choices'       => array( 'standaard' => 'Standaard', 'geel' => 'Geel', 'paars' => 'Paars', 'gedeeld' => '50/50' ),
				'default_value' => $achtergronden[ $p ],
				'instructions'  => 'Standaard is de achtergrondkleur uit de thema-instellingen. 50/50 verdeelt het blok in twee kleuren met een harde overgang.',
				'wrapper'       => array( 'class' => 'kleurkeuze' ),
			) );
			$gedeeld  = array( 'conditional_logic' => array( array( array( 'field' => 'field_' . $p . '_achtergrond', 'operator' => '==', 'value' => 'gedeeld' ) ) ) );
			$kleuren  = thema_deel_kleuren();
			$velden[] = thema_veld( $p, 'achtergrond_1', 'Eerste helft', 'button_group', array_merge( $gedeeld, array(
				'choices'       => $kleuren,
				'default_value' => 'paars',
				'instructions'  => 'Boven of links. De tekst volgt deze kleur.',
				'wrapper'       => array( 'width' => 33, 'class' => 'kleurkeuze alleen-bolletjes' ),
			) ) );
			$velden[] = thema_veld( $p, 'achtergrond_2', 'Tweede helft', 'button_group', array_merge( $gedeeld, array(
				'choices'       => $kleuren,
				'default_value' => 'standaard',
				'instructions'  => 'Onder of rechts.',
				'wrapper'       => array( 'width' => 33, 'class' => 'kleurkeuze alleen-bolletjes' ),
			) ) );
			$velden[] = thema_veld( $p, 'achtergrond_richting', 'Verdeling', 'button_group', array_merge( $gedeeld, array(
				'choices'       => array( 'boven' => 'Boven / onder', 'links' => 'Links / rechts' ),
				'default_value' => 'boven',
				'instructions'  => 'Op mobiel altijd boven en onder.',
				'wrapper'       => array( 'width' => 34 ),
			) ) );
		}
	}

	$velden[] = thema_tab( $p, 'Geavanceerd' );
	if ( 'hero' === $p ) {
		$velden[] = thema_veld( $p, 'ruimte_onder', 'Ruimte onder', 'button_group', array(
			'choices'       => array( 'normaal' => 'Standaard', 'groot' => 'Meer', 'extra' => 'Veel' ),
			'default_value' => 'normaal',
			'instructions'  => 'Extra lucht tussen de hero en het volgende blok.',
		) );
	}
	if ( ! in_array( $p, array( 'hero', 'brede_foto' ), true ) ) {
		$ruimte   = array( 'groot' => 'Meer', 'normaal' => 'Standaard', 'klein' => 'Klein', 'geen' => 'Geen' );
		$velden[] = thema_veld( $p, 'ruimte_boven', 'Ruimte boven', 'button_group', array_merge( thema_breed( 50 ), array( 'choices' => $ruimte, 'default_value' => 'normaal' ) ) );
		$velden[] = thema_veld( $p, 'ruimte_onder', 'Ruimte onder', 'button_group', array_merge( thema_breed( 50 ), array( 'choices' => $ruimte, 'default_value' => 'normaal', 'instructions' => 'De witruimte tussen twee blokken is de ruimte onder het ene plus de ruimte boven het volgende. Kies bij beide Klein of Geen om ze dichter op elkaar te zetten.' ) ) );
	}
	$velden[] = thema_veld( $p, 'kopniveau', 'Kopniveau', 'button_group', array(
		'choices'       => array( 'auto' => 'Automatisch', 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3' ),
		'default_value' => 'auto',
		'instructions'  => 'Alleen voor Google en schermlezers, de grootte blijft gelijk. Automatisch: H1 als dit het eerste blok is, anders H2. Gebruik één H1 per pagina.',
	) );
	$velden[] = thema_veld( $p, 'anker', 'Anker-ID', 'text', array(
		'instructions'  => 'Voor links naar dit blok, bijvoorbeeld uit het menu (#' . ( $standaard ?: 'voorbeeld' ) . ').',
		'prepend'       => '#',
		'default_value' => $standaard,
	) );
	return $velden;
}

function thema_layout( $naam, $label, $velden ) {
	return array(
		'key'        => 'layout_' . $naam,
		'name'       => $naam,
		'label'      => $label,
		'display'    => 'block',
		'sub_fields' => $velden,
	);
}

function thema_layouts() {
	$l = array();

	// Hero.
	$p   = 'hero';
	$l[] = thema_layout( $p, 'Hero (opening)', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'kop_1', 'Kop regel 1', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'Partybus' ) ) ),
		thema_veld( $p, 'kop_2', 'Kop regel 2', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'huren in', 'instructions' => 'Leeg laten mag: dan valt de regel weg.' ) ) ),
		thema_veld( $p, 'kop_google', 'Kop voor Google', 'text', array( 'instructions' => 'Optioneel. De vaste H1 die Google en schermlezers lezen, bijv. Partybus huren in Brabant. De wisselende kop blijft zichtbaar.' ) ),
		thema_veld( $p, 'plaatsen', 'Wisselende plaatsen', 'textarea', array( 'rows' => 4, 'instructions' => 'Eén per regel. Ze wisselen elkaar af in het gele label. Leeg laten voor een vaste kop.' ) ),
		thema_veld( $p, 'sub_1', 'Subkop', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'Jouw feest begint' ) ) ),
		thema_veld( $p, 'sub_2', 'Subkop schuin', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'in de bus!' ) ) ),
		thema_veld( $p, 'knop', 'Knop', 'link', array_merge( thema_breed( 50 ), array( 'instructions' => 'Leeg: Plan je feestje, naar de offerte.' ) ) ),
		thema_veld( $p, 'knop_tonen', 'Knop tonen', 'true_false', array_merge( thema_breed( 25 ), array( 'ui' => 1, 'default_value' => 1, 'instructions' => 'Uit: geen knop in de hero, bijvoorbeeld op Over ons.' ) ) ),
		thema_veld( $p, 'toon_score', 'Google-score tonen', 'true_false', array_merge( thema_breed( 50 ), array( 'ui' => 1, 'default_value' => 1 ) ) ),
		thema_tab( $p, 'Beelden' ),
		thema_veld( $p, 'stijl', 'Hero-stijl', 'button_group', array(
			'choices'       => array( 'standaard' => 'Uit instellingen', 'foto' => 'Fotobreed', 'collage' => 'Collage', 'bento' => 'Bento', 'klassiek' => 'Klassiek', 'fotorol' => 'Fotorol' ),
			'default_value' => 'standaard',
		) ),
		thema_veld( $p, 'fotos', 'Wisselende foto\'s', 'gallery', array_merge( thema_hero_alleen( array( 'foto', 'collage', 'klassiek', 'fotorol' ) ), array( 'return_format' => 'id', 'preview_size' => 'thumbnail', 'instructions' => 'Fotobreed: schuiven achter de kop, drie werkt het best. Collage: subtiel op de achtergrond. Klassiek: vloeien een voor een in elkaar over (maximaal zes). Fotorol: als waaier van fotokaarten onder de kop, maximaal vijf (oneven staat mooist).' ) ) ),
		thema_veld( $p, 'beeld', 'Hoofdbeeld', 'image', array_merge( thema_breed( 50 ), thema_hero_alleen( array( 'bento', 'klassiek', 'fotorol', 'foto' ) ), array( 'return_format' => 'id', 'preview_size' => 'medium', 'instructions' => 'Bento: de grote fototegel. Klassiek, Fotorol en Fotobreed: alleen gebruikt als er geen wisselende foto\'s zijn.' ) ) ),
		thema_veld( $p, 'extra', 'Extra beelden', 'gallery', array_merge( thema_breed( 50 ), thema_hero_alleen( array( 'collage', 'bento' ) ), array( 'return_format' => 'id', 'preview_size' => 'thumbnail', 'instructions' => 'Collage: vier zwevende foto\'s. Bento: de kleine fototegel.' ) ) ),
		thema_veld( $p, 'bento_klein', 'Bento: roze tegel klein', 'text', array_merge( thema_breed( 33 ), thema_hero_alleen( array( 'bento' ) ), array( 'default_value' => 'Chauffeur en gastvrouwke' ) ) ),
		thema_veld( $p, 'bento_groot', 'Bento: roze tegel groot', 'text', array_merge( thema_breed( 33 ), thema_hero_alleen( array( 'bento' ) ), array( 'default_value' => 'Tot 88 personen' ) ) ),
		thema_veld( $p, 'bento_link', 'Bento: link roze tegel', 'link', array_merge( thema_breed( 34 ), thema_hero_alleen( array( 'bento' ) ) ) ),
	), thema_extra_velden( $p, 'top', array(
		thema_veld( $p, 'vorm', 'Vorm bij Fotobreed', 'button_group', array_merge( thema_hero_alleen( array( 'foto' ) ), array(
			'choices'       => array( 'auto' => 'Automatisch', 'breed' => 'Rand tot rand', 'kaart' => 'Kaart met ronde hoeken' ),
			'default_value' => 'auto',
			'instructions'  => 'Automatisch: rand tot rand op de homepage, als kaart met ronde hoeken op subpagina\'s (zoals bij een gelegenheid).',
		) ) ),
		thema_veld( $p, 'hoogte', 'Hoogte', 'button_group', array(
			'choices'       => array( 'auto' => 'Automatisch', 'vol' => 'Volle hoogte', 'compact' => 'Compact' ),
			'default_value' => 'auto',
			'instructions'  => 'Automatisch: volle hoogte op de homepage, compact op alle andere pagina\'s. Compact maakt ook de kop kleiner.',
		) ),
	) ) ) );

	// Offerte.
	$p   = 'offerte';
	$l[] = thema_layout( $p, 'Offerte als zin', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'label', 'Label', 'text', array_merge( thema_breed( 40 ), array( 'default_value' => 'Duurt nog geen minuut' ) ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 60 ), array( 'default_value' => 'Waar gaat jullie *feestje* naartoe?', 'instructions' => THEMA_ACCENT_UITLEG ) ) ),
		thema_veld( $p, 'zin_1', 'Zin voor datum', 'text', array_merge( thema_breed( 25 ), array( 'default_value' => 'Op' ) ) ),
		thema_veld( $p, 'zin_2', 'Zin voor aantal', 'text', array_merge( thema_breed( 25 ), array( 'default_value' => 'gaan we met' ) ) ),
		thema_veld( $p, 'zin_3', 'Zin voor plaats', 'text', array_merge( thema_breed( 25 ), array( 'default_value' => 'personen van' ) ) ),
		thema_veld( $p, 'zin_4', 'Zin voor bestemming', 'text', array_merge( thema_breed( 25 ), array( 'default_value' => 'naar' ) ) ),
		thema_veld( $p, 'ph_van', 'Plaatshouder plaats', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'jullie plaats' ) ) ),
		thema_veld( $p, 'ph_naar', 'Plaatshouder bestemming', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'de bestemming' ) ) ),
		thema_veld( $p, 'ph_personen', 'Plaatshouder aantal personen', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'aantal' ) ) ),
		thema_veld( $p, 'zekerheden', 'Zekerheden', 'textarea', array_merge( thema_breed( 50 ), array( 'rows' => 4, 'default_value' => "Vrijblijvend\nBinnen 1 werkdag een prijs\nAll-in, geen verrassingen" ) ) ),
		thema_veld( $p, 'knop_open', 'Knop op het compacte blok', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'Vraag direct je prijs aan' ) ) ),
		thema_veld( $p, 'knop_verder', 'Knop in het formulier', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'Ga verder' ) ) ),
		thema_veld( $p, 'naar_waarde', 'Bestemming alvast invullen', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => 'Bijv. Tilburg op de pagina over Tilburg. Leeg: de bezoeker vult zelf in.' ) ) ),
		thema_veld( $p, 'open', 'Direct de vragen tonen', 'true_false', array_merge( thema_breed( 50 ), array( 'ui' => 1, 'ui_on_text' => 'Direct', 'ui_off_text' => 'Vervaagd', 'instructions' => 'Uit: de vragen staan eerst vervaagd in beeld met een knop erop. Aan: de vragen zijn meteen in te vullen.' ) ) ),
	), thema_extra_velden( $p, 'offerte' ) ) );

	// Lopende band.
	$p   = 'lopende_band';
	$l[] = thema_layout( $p, 'Lopende band', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'items', 'Punten', 'textarea', array( 'rows' => 4, 'instructions' => 'Eén per regel. Om en om in kop- en accentletter. Met *sterretjes* kies je zelf welk deel in de accentletter staat.', 'default_value' => "Offerte binnen 1 werkdag\nVolle bak gezelligheid\nAll-in, geen verrassingen\n5,0 op Google" ) ),
		thema_veld( $p, 'knop', 'Knop onder de band', 'link', array( 'instructions' => 'Bijvoorbeeld naar de huisregels. Leeg = geen knop.' ) ),
	), thema_extra_velden( $p, '', array(
		thema_veld( $p, 'variant', 'Variant', 'button_group', array(
			'choices'       => array( 'paars' => 'Paarse band', 'subtiel' => 'Subtiel, zonder achtergrond' ),
			'default_value' => 'paars',
			'instructions'  => 'Subtiel: grote zachte letters zonder achtergrond, om een pagina rustig op te delen.',
		) ),
		thema_veld( $p, 'tekstkleur', 'Tekstkleur', 'button_group', array(
			'choices'           => array( 'subtiel' => 'Subtiel, zacht paars', 'kleurrijk' => 'Kleurrijk, paars en roze' ),
			'default_value'     => 'subtiel',
			'conditional_logic' => array( array( array( 'field' => 'field_lopende_band_variant', 'operator' => '==', 'value' => 'subtiel' ) ) ),
		) ),
		thema_veld( $p, 'beweging', 'Beweging', 'button_group', array_merge( thema_breed( 50 ), array(
			'choices'       => array( 'vanzelf' => 'Loopt vanzelf', 'scroll' => 'Beweegt mee met scrollen' ),
			'default_value' => 'vanzelf',
		) ) ),
		thema_veld( $p, 'rijen', 'Aantal rijen', 'button_group', array_merge( thema_breed( 50 ), array(
			'choices'       => array( '1' => '1', '2' => '2', '3' => '3' ),
			'default_value' => '1',
			'instructions'  => 'Rijen onder elkaar bewegen om en om de andere kant op.',
		) ) ),
		thema_veld( $p, 'schuin', 'Schuin zetten', 'range', array(
			'min'           => -8,
			'max'           => 8,
			'step'          => .5,
			'default_value' => 0,
			'append'        => 'graden',
			'instructions'  => '0 is recht. Een paar graden geeft al een speels effect.',
		) ),
	) ) ) );

	// Over ons.
	$p   = 'over_ons';
	$l[] = thema_layout( $p, 'Tekst + fotostapel', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'Over ons' ) ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG, 'default_value' => 'Busje in, *sfeertje aan!*' ) ) ),
		thema_veld( $p, 'tekst_1', 'Alinea 1', 'textarea', array( 'rows' => 3 ) ),
		thema_veld( $p, 'tekst_2', 'Alinea 2', 'textarea', array( 'rows' => 3 ) ),
		thema_veld( $p, 'knop', 'Knop', 'link' ),
		thema_tab( $p, 'Beelden' ),
		thema_veld( $p, 'beelden', 'Drie foto\'s', 'gallery', array( 'return_format' => 'id', 'preview_size' => 'thumbnail', 'max' => 3, 'instructions' => 'De eerste is groot, de andere twee staan schuin eronder.' ) ),
	), thema_extra_velden( $p, 'overons' ) ) );

	// Brede foto.
	$p   = 'brede_foto';
	$l[] = thema_layout( $p, 'Foto schermbreed', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'beeld', 'Foto', 'image', array_merge( thema_breed( 50 ), array( 'return_format' => 'id', 'preview_size' => 'medium' ) ) ),
		thema_veld( $p, 'hoogte', 'Hoogte', 'button_group', array_merge( thema_breed( 25 ), array( 'choices' => array( 'normaal' => 'Normaal', 'hoog' => 'Hoog' ), 'default_value' => 'normaal' ) ) ),
		thema_veld( $p, 'focus', 'Focuspunt', 'text', array_merge( thema_breed( 25 ), array( 'default_value' => 'center 40%', 'instructions' => 'Bijvoorbeeld center 40%.' ) ) ),
	), thema_extra_velden( $p ) ) );

	// Fotoslider.
	$p   = 'fotoslider';
	$l[] = thema_layout( $p, 'Fotoslider schermbreed', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'fotos', 'Foto\'s', 'gallery', array( 'return_format' => 'id', 'preview_size' => 'thumbnail', 'min' => 2, 'instructions' => 'Minimaal twee. Liggende foto\'s werken het best. Sleep om de volgorde te veranderen.' ) ),
		thema_veld( $p, 'bijschriften', 'Bijschriften tonen', 'true_false', array( 'ui' => 1, 'instructions' => 'Gebruikt het bijschrift uit de mediabibliotheek. Zonder bijschrift blijft de foto leeg.' ) ),
	), thema_extra_velden( $p, '', array(
		thema_veld( $p, 'vorm', 'Vorm', 'button_group', array_merge( thema_breed( 50 ), array(
			'choices'       => array( 'kaart' => 'Ronde hoeken met rand', 'breed' => 'Rand tot rand' ),
			'default_value' => 'kaart',
		) ) ),
		thema_veld( $p, 'hoogte', 'Hoogte', 'button_group', array_merge( thema_breed( 50 ), array(
			'choices'       => array( 'laag' => 'Laag', 'normaal' => 'Normaal', 'hoog' => 'Hoog' ),
			'default_value' => 'normaal',
		) ) ),
		thema_veld( $p, 'automatisch', 'Automatisch doorlopen', 'true_false', array_merge( thema_breed( 50 ), array( 'ui' => 1, 'default_value' => 1, 'instructions' => 'Pauzeert als je met de muis op de slider staat of hem bedient.' ) ) ),
		thema_veld( $p, 'interval', 'Wisselt elke', 'number', array_merge( thema_breed( 50 ), array( 'default_value' => 6, 'min' => 3, 'max' => 20, 'append' => 'seconden' ) ) ),
	) ) ) );

	// Aan boord.
	$p   = 'aan_boord';
	$l[] = thema_layout( $p, 'Intro: kop + tekst', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'Aan boord van onze bussen' ) ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG . ' Het accent is hier roze.' ) ) ),
		thema_veld( $p, 'tekst', 'Tekst', 'textarea', array( 'rows' => 3 ) ),
		thema_veld( $p, 'plaatsing', 'Plaatsing tekst', 'button_group', array(
			'choices'       => array( 'boven' => 'Naast de kop, bovenaan', 'onder' => 'Naast de kop, onderaan', 'eronder' => 'Onder de kop' ),
			'default_value' => 'boven',
		) ),
	), thema_extra_velden( $p, 'bussen' ) ) );

	// Voordelen.
	$p   = 'voordelen';
	$l[] = thema_layout( $p, 'Voordelen + foto', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'items', 'Voordelen', 'repeater', array(
			'layout'       => 'block',
			'collapsed'    => 'field_voordelen_item_titel',
			'max'          => 8,
			'button_label' => 'Voordeel toevoegen',
			'sub_fields'   => array(
				thema_veld( 'voordelen_item', 'titel', 'Titel', 'text', thema_breed( 60 ) ),
				thema_veld( 'voordelen_item', 'beeld', 'Foto', 'image', array_merge( thema_breed( 40 ), array( 'return_format' => 'id', 'preview_size' => 'thumbnail' ) ) ),
				thema_veld( 'voordelen_item', 'icoon', 'Icoon', 'select', array( 'choices' => thema_icoon_keuzes(), 'wrapper' => array( 'class' => 'icoonveld' ) ) ),
				thema_veld( 'voordelen_item', 'tekst', 'Tekst', 'textarea', array( 'rows' => 2 ) ),
				thema_veld( 'voordelen_item', 'kleur', 'Achtergrond (alleen bij Bento)', 'button_group', array(
					'choices'       => array( 'auto' => 'Automatisch', 'paars' => 'Paars', 'geel' => 'Geel', 'zand' => 'Zand', 'wit' => 'Wit', 'roze' => 'Roze' ),
					'default_value' => 'auto',
					'instructions'  => 'De tekstkleur past zich vanzelf aan. Met een foto ligt er een paarse waas over de foto en is de tekst licht.',
					'wrapper'       => array( 'class' => 'kleurkeuze' ),
				) ),
			),
		) ),
		thema_veld( $p, 'knop', 'Knop eronder', 'link' ),
	), thema_extra_velden( $p, '', array(
		thema_veld( $p, 'weergave', 'Weergave', 'button_group', array(
			'choices'       => array( 'tabs' => 'Tabs met wisselende foto', 'tegels' => 'Tegels met foto en tekst', 'bento' => 'Bento-raster' ),
			'default_value' => 'tabs',
			'instructions'  => 'Tegels: alle voordelen tegelijk in beeld, elk met eigen foto en tekst. Bento: de eerste is een grote fototegel met de tekst erover, de rest zijn kleine tegels in paars, zand en geel. Geef je een kleine tegel een foto, dan wordt het een fototegel met waas. Vijf voordelen vult het raster precies.',
		) ),
		thema_veld( $p, 'foto_kant', 'Foto staat', 'button_group', array(
			'choices'           => array( 'links' => 'Links, tabs rechts', 'rechts' => 'Rechts, tabs links' ),
			'default_value'     => 'links',
			'instructions'      => 'Alleen op desktop. Op mobiel staat de foto altijd boven de tabs.',
			'conditional_logic' => array( array( array( 'field' => 'field_voordelen_weergave', 'operator' => '==', 'value' => 'tabs' ) ) ),
		) ),
	) ) ) );

	// Gelegenheden.
	$p   = 'gelegenheden';
	$l[] = thema_layout( $p, 'Gelegenheden (kaarten)', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'kop', 'Kop', 'textarea', array( 'rows' => 2, 'new_lines' => '', 'instructions' => THEMA_ACCENT_UITLEG . ' Enter = nieuwe regel.', 'default_value' => "Wat is jouw reden\n*voor een feestje?*" ) ),
		thema_veld( $p, 'weergave', 'Weergave', 'button_group', array_merge( thema_breed( 50 ), array( 'choices' => array( 'schuiven' => 'Schuift mee met scrollen', 'raster' => 'Raster' ), 'default_value' => 'schuiven' ) ) ),
		thema_veld( $p, 'keuze', 'Welke gelegenheden', 'relationship', array_merge( thema_breed( 50 ), array( 'post_type' => array( 'gelegenheid' ), 'filters' => array( 'search' ), 'return_format' => 'id', 'instructions' => 'Leeg = alle, in de ingestelde volgorde.' ) ) ),
	), thema_extra_velden( $p, 'gelegenheden' ) ) );

	// Werkgebied.
	$p   = 'werkgebied';
	$l[] = thema_layout( $p, 'Werkgebied + kaart', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => THEMA_ACCENT_UITLEG, 'default_value' => 'We komen *overal!*' ) ) ),
		thema_veld( $p, 'legenda', 'Label op de kaart', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'Thuisbasis Oisterwijk' ) ) ),
		thema_veld( $p, 'tekst', 'Tekst', 'textarea', array( 'rows' => 3 ) ),
		thema_veld( $p, 'steden', 'Plaatsen', 'textarea', array( 'rows' => 6, 'instructions' => 'Eén per regel, als: Plaats | reistijd. De thuisbasis zet je bovenaan.' ) ),
	), thema_extra_velden( $p ) ) );

	// Prijs.
	$p   = 'prijs';
	$l[] = thema_layout( $p, 'Prijsopbouw', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => THEMA_ACCENT_UITLEG, 'default_value' => 'Waar hangt de prijs *vanaf?*' ) ) ),
		thema_veld( $p, 'knop', 'Knop', 'link', thema_breed( 50 ) ),
		thema_veld( $p, 'tekst', 'Tekst', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'factoren_label', 'Label factoren', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'Je prijs hangt af van' ) ) ),
		thema_veld( $p, 'inbegrepen_label', 'Label inbegrepen', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'Inbegrepen' ) ) ),
		thema_veld( $p, 'factoren', 'Prijsfactoren (max 4)', 'textarea', array_merge( thema_breed( 50 ), array( 'rows' => 4 ) ) ),
		thema_veld( $p, 'inbegrepen', 'Altijd inbegrepen', 'textarea', array_merge( thema_breed( 50 ), array( 'rows' => 4 ) ) ),
		thema_veld( $p, 'uitkomst', 'Uitkomst', 'text', array( 'default_value' => 'Eén vaste all-in prijs, binnen 1 werkdag' ) ),
		thema_veld( $p, 'stijl', 'Stijl', 'button_group', array( 'choices' => array( 'standaard' => 'Uit instellingen', 'kaartje' => 'Prijskaartje', 'lijst' => 'Lijst', 'tegels' => 'Tegels' ), 'default_value' => 'standaard' ) ),
	), thema_extra_velden( $p, 'prijzen' ) ) );

	// Reviews.
	$p   = 'reviews';
	$l[] = thema_layout( $p, 'Reviews', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => THEMA_ACCENT_UITLEG, 'default_value' => 'Deze *sfeergangers* gingen je voor' ) ) ),
		thema_veld( $p, 'bron_uitleg', 'Waar komen de reviews vandaan?', 'message', array( 'message' => 'De reviews en de score komen altijd uit Trustindex: de carrousel en de rating-knop staan in Thema > Reviews. Hier kies je alleen de kop en de weergave.' ) ),
	), thema_extra_velden( $p, 'reviews', array(
		thema_veld( $p, 'weergave', 'Weergave', 'button_group', array(
			'choices'       => array( 'groot' => 'Groot', 'compact' => 'Compact, twee kolommen' ),
			'default_value' => 'groot',
			'instructions'  => 'Compact: kop en score links, de Trustindex-carrousel rechts. Neemt ongeveer de helft minder hoogte in.',
		) ),
	) ) ) );

	// Video.
	$p   = 'video';
	$l[] = thema_layout( $p, 'Video', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'poster', 'Posterbeeld', 'image', array_merge( thema_breed( 34 ), array( 'return_format' => 'id', 'preview_size' => 'medium' ) ) ),
		thema_veld( $p, 'bestand', 'Video (mp4)', 'file', array_merge( thema_breed( 33 ), array( 'return_format' => 'url', 'mime_types' => 'mp4,webm' ) ) ),
		thema_veld( $p, 'embed', 'Of YouTube/Vimeo', 'oembed', thema_breed( 33 ) ),
	), thema_extra_velden( $p, 'video', array(
		thema_veld( $p, 'breedte', 'Breedte', 'button_group', array_merge( thema_breed( 50 ), array(
			'choices'       => array( 'smal' => 'Smal kader', 'kader' => 'Breed kader', 'vol' => 'Rand tot rand' ),
			'default_value' => 'kader',
			'instructions'  => 'Breed kader: bijna schermbreed met ronde hoeken, klapt open tijdens scrollen.',
		) ) ),
		thema_veld( $p, 'hoogte', 'Hoogte', 'button_group', array_merge( thema_breed( 50 ), array(
			'choices'       => array( 'standaard' => 'Standaard', 'laag' => 'Laag', 'hoog' => 'Hoog', 'scherm' => 'Schermvullend' ),
			'default_value' => 'standaard',
			'instructions'  => 'De video vult het vlak altijd helemaal, ook als hij een andere verhouding heeft.',
		) ) ),
		thema_veld( $p, 'autoplay', 'Automatisch afspelen', 'true_false', array_merge( thema_breed( 50 ), array(
			'ui'           => 1,
			'instructions' => 'Speelt zonder geluid en herhaalt, zonder afspeelknop. Werkt het best met een korte mp4.',
		) ) ),
	) ) ) );

	// FAQ.
	$p   = 'faq';
	$l[] = thema_layout( $p, 'Veelgestelde vragen', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => THEMA_ACCENT_UITLEG, 'default_value' => 'Vragen voordat je *instapt*' ) ) ),
		thema_veld( $p, 'knop', 'Knop', 'link', array_merge( thema_breed( 50 ), array( 'instructions' => 'Leeg = belknop met het telefoonnummer.' ) ) ),
		thema_veld( $p, 'tekst', 'Tekst', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'vragen', 'Vragen', 'repeater', array(
			'layout'       => 'block',
			'collapsed'    => 'field_faq_vraag_vraag',
			'button_label' => 'Vraag toevoegen',
			'sub_fields'   => array(
				thema_veld( 'faq_vraag', 'vraag', 'Vraag', 'text' ),
				thema_veld( 'faq_vraag', 'antwoord', 'Antwoord', 'textarea', array( 'rows' => 3 ) ),
			),
		) ),
		thema_veld( $p, 'schema', 'FAQ-schema voor Google', 'true_false', array( 'ui' => 1, 'default_value' => 1 ) ),
	), thema_extra_velden( $p, 'faq' ) ) );

	// Agenda.
	$p   = 'agenda';
	$l[] = thema_layout( $p, 'Agenda (evenementen)', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'Agenda' ) ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG, 'default_value' => 'Hoogtepunten *op de agenda*' ) ) ),
		thema_veld( $p, 'tekst', 'Tekst', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'knop', 'Knop', 'link', array( 'instructions' => 'Bijvoorbeeld naar de offerte. Leeg = geen knop.' ) ),
		thema_veld( $p, 'items', 'Evenementen', 'repeater', array(
			'layout'       => 'block',
			'collapsed'    => 'field_agenda_item_titel',
			'button_label' => 'Evenement toevoegen',
			'instructions' => 'Houd het kort: drie tot zes hoogtepunten. Ze staan automatisch op datum.',
			'sub_fields'   => array(
				thema_veld( 'agenda_item', 'titel', 'Naam', 'text', thema_breed( 50 ) ),
				thema_veld( 'agenda_item', 'plek', 'Waar', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => 'Bijvoorbeeld: Centrum of 013 Poppodium.' ) ) ),
				thema_veld( 'agenda_item', 'start', 'Begindatum', 'date_picker', array_merge( thema_breed( 25 ), array( 'display_format' => 'j F Y', 'return_format' => 'Ymd', 'first_day' => 1 ) ) ),
				thema_veld( 'agenda_item', 'eind', 'Einddatum', 'date_picker', array_merge( thema_breed( 25 ), array( 'display_format' => 'j F Y', 'return_format' => 'Ymd', 'first_day' => 1, 'instructions' => 'Alleen bij meerdere dagen.' ) ) ),
				thema_veld( 'agenda_item', 'datum_tekst', 'Of datum als tekst', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => 'Vervangt de datumregel, bijvoorbeeld: Elk jaar in juli. Zonder begindatum blijft het evenement altijd staan.' ) ) ),
				thema_veld( 'agenda_item', 'tekst', 'Korte omschrijving', 'textarea', array( 'rows' => 2 ) ),
				thema_veld( 'agenda_item', 'link', 'Link naar de officiële site', 'link', array( 'instructions' => 'Een link naar een andere site opent vanzelf in een nieuw tabblad. Leeg = geen link.' ) ),
			),
		) ),
		thema_veld( $p, 'verlopen_verbergen', 'Voorbije evenementen verbergen', 'true_false', array( 'ui' => 1, 'default_value' => 1, 'instructions' => 'Een evenement verdwijnt de dag na de (eind)datum. Zet de datum van volgend jaar erin om het terug te halen. Staat er niets meer, dan valt het hele blok weg.' ) ),
	), thema_extra_velden( $p, 'agenda' ) ) );

	// Feiten.
	$p   = 'feiten';
	$l[] = thema_layout( $p, 'Feiten: in het kort', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'In het kort' ) ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG, 'default_value' => 'Lekker Geel Busje *in het kort*' ) ) ),
		thema_veld( $p, 'tekst', 'Tekst', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'rijen', 'Feiten', 'repeater', array(
			'layout'       => 'table',
			'collapsed'    => 'field_feiten_rij_label',
			'button_label' => 'Feit toevoegen',
			'instructions' => 'Korte, feitelijke regels. Google en AI-assistenten lezen dit als de vaste gegevens van het bedrijf. Zonder icoon kiest het thema er zelf een. Het eerste feit wordt uitgelicht in paars.',
			'sub_fields'   => array(
				thema_veld( 'feiten_rij', 'icoon', 'Icoon', 'select', array_merge( thema_breed( 20 ), array( 'choices' => thema_icoon_keuzes(), 'allow_null' => 1, 'wrapper' => array( 'width' => 20, 'class' => 'icoonveld' ) ) ) ),
				thema_veld( 'feiten_rij', 'label', 'Onderwerp', 'text', thema_breed( 25 ) ),
				thema_veld( 'feiten_rij', 'waarde', 'Gegeven', 'text', thema_breed( 55 ) ),
			),
		) ),
	), thema_extra_velden( $p, 'in-het-kort' ) ) );

	// Slot-CTA.
	$p   = 'slot_cta';
	$l[] = thema_layout( $p, 'Afsluiter met knop', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'Ook een lekker' ) ) ),
		thema_veld( $p, 'pil', 'Kop in paars label', 'text', array_merge( thema_breed( 50 ), array( 'default_value' => 'fijn feestje?' ) ) ),
		thema_veld( $p, 'tekst', 'Tekst', 'text' ),
		thema_veld( $p, 'knop', 'Knop', 'link' ),
	), thema_extra_velden( $p, 'contact' ) ) );

	// Tekst.
	$p   = 'tekst';
	$l[] = thema_layout( $p, 'Tekst (vrij)', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', thema_breed( 35 ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG ) ) ),
		thema_veld( $p, 'tekst', 'Tekst', 'wysiwyg', array( 'tabs' => 'all', 'toolbar' => 'full', 'media_upload' => 1 ) ),
		thema_veld( $p, 'breedte', 'Breedte', 'button_group', array( 'choices' => array( 'smal' => 'Smal', 'breed' => 'Breed', 'twee' => 'Kop links, tekst rechts' ), 'default_value' => 'smal' ) ),
	), thema_extra_velden( $p ) ) );

	// Formulier.
	$p   = 'formulier';
	$l[] = thema_layout( $p, 'Formulier', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'kop', 'Kop', 'text', array( 'instructions' => THEMA_ACCENT_UITLEG ) ),
		thema_veld( $p, 'intro', 'Intro', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'formulier', 'Gravity Forms formulier', 'select', array( 'choices' => array(), 'allow_null' => 1 ) ),
	), thema_extra_velden( $p, 'formulier' ) ) );

	// Contact.
	$p   = 'contact';
	$l[] = thema_layout( $p, 'Contact (gegevens + formulier)', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'Contact' ) ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'default_value' => 'Neem *contact* met ons op', 'instructions' => THEMA_ACCENT_UITLEG ) ) ),
		thema_veld( $p, 'intro', 'Intro', 'textarea', array( 'rows' => 2, 'default_value' => 'Een vraag over een rit, onze bussen of iets heel anders? Bel, mail of stuur een bericht. We reageren binnen 1 werkdag, meestal sneller.' ) ),
		thema_veld( $p, 'toon_offerte', 'Offerteregel tonen', 'true_false', array_merge( thema_breed( 20 ), array( 'ui' => 1, 'default_value' => 1 ) ) ),
		thema_veld( $p, 'offerte_tekst', 'Offerteregel', 'text', array_merge( thema_breed( 40 ), array( 'default_value' => 'Liever meteen een prijs?' ) ) ),
		thema_veld( $p, 'offerte_knop', 'Linktekst', 'text', array_merge( thema_breed( 40 ), array( 'default_value' => 'Vraag direct een offerte aan', 'instructions' => 'Gaat naar de offertelink uit de thema-instellingen.' ) ) ),
		thema_tab( $p, 'Kaarten' ),
		thema_veld( $p, 'kaarten_uitleg', 'Waar komen de gegevens vandaan?', 'message', array( 'message' => 'Telefoonnummer, e-mailadres en WhatsApp-nummer komen uit Thema > Algemeen > Contact. Pas ze daar aan, dan veranderen ze overal tegelijk.' ) ),
		thema_veld( $p, 'bellen_label', 'Label bellen', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'Bel ons' ) ) ),
		thema_veld( $p, 'bellen_uitleg', 'Uitleg bellen', 'text', array_merge( thema_breed( 65 ), array( 'default_value' => 'Ook voor een snelle vraag over je rit' ) ) ),
		thema_veld( $p, 'mailen_label', 'Label mailen', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'Mail ons' ) ) ),
		thema_veld( $p, 'mailen_uitleg', 'Uitleg mailen', 'text', array_merge( thema_breed( 65 ), array( 'default_value' => 'Antwoord binnen 1 werkdag' ) ) ),
		thema_veld( $p, 'toon_whatsapp', 'WhatsApp-kaart tonen', 'true_false', array( 'ui' => 1, 'default_value' => 1, 'instructions' => 'Verschijnt alleen als er een WhatsApp-nummer in de thema-instellingen staat.' ) ),
		thema_veld( $p, 'whatsapp_label', 'Label WhatsApp', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'App ons' ) ) ),
		thema_veld( $p, 'whatsapp_uitleg', 'Uitleg WhatsApp', 'text', array_merge( thema_breed( 65 ), array( 'default_value' => 'Snel even schakelen via WhatsApp' ) ) ),
		thema_tab( $p, 'Formulier' ),
		thema_veld( $p, 'formulier', 'Gravity Forms formulier', 'select', array( 'choices' => array(), 'allow_null' => 1, 'instructions' => 'Leeg: de gegevens staan dan naast elkaar over de volle breedte.' ) ),
		thema_veld( $p, 'gesprek', 'Formulier vraag voor vraag', 'true_false', array_merge( thema_breed( 25 ), array( 'ui' => 1, 'default_value' => 1, 'instructions' => 'Eén vraag per scherm, met een voortgangsbalk. Het Gravity Forms formulier verstuurt op de achtergrond, dus meldingen en inzendingen blijven gelijk.' ) ) ),
		thema_veld( $p, 'toon_wissel', 'Offertebalk in het formulier', 'true_false', array_merge( thema_breed( 25 ), array( 'ui' => 1, 'default_value' => 1, 'instructions' => 'Balk bovenin het formulier met een link naar het offerteformulier. Niet bij het formulier als gesprek: daar zit de offerte al in de eerste keuze.' ) ) ),
		thema_veld( $p, 'wissel_kop', 'Offertebalk: vetgedrukt', 'text', array_merge( thema_breed( 25 ), array( 'default_value' => 'Alleen voor snelle vragen.' ) ) ),
		thema_veld( $p, 'wissel_tekst', 'Offertebalk: tekst', 'text', array_merge( thema_breed( 30 ), array( 'default_value' => 'Wil je een prijs voor een rit? Daar is het offerteformulier voor.' ) ) ),
		thema_veld( $p, 'wissel_knop', 'Offertebalk: knop', 'text', array_merge( thema_breed( 20 ), array( 'default_value' => 'Offerte aanvragen' ) ) ),
		thema_veld( $p, 'direct_titel', 'Titel blok direct contact (zijbalk)', 'text', array( 'default_value' => 'Liever direct contact?' ) ),
		thema_tab( $p, 'Gegevens' ),
		thema_veld( $p, 'gegevens_uitleg', 'Waar komen de gegevens vandaan?', 'message', array( 'message' => 'Adres, socials, KvK- en btw-nummer komen uit Thema > Algemeen en Thema > Footer. Hier kies je alleen wat je toont.' ) ),
		thema_veld( $p, 'toon_adres', 'Adres tonen', 'true_false', array_merge( thema_breed( 25 ), array( 'ui' => 1, 'default_value' => 1 ) ) ),
		thema_veld( $p, 'toon_route', 'Link Plan je route', 'true_false', array_merge( thema_breed( 25 ), array( 'ui' => 1, 'default_value' => 1 ) ) ),
		thema_veld( $p, 'toon_socials', 'Socials tonen', 'true_false', array_merge( thema_breed( 25 ), array( 'ui' => 1, 'default_value' => 1 ) ) ),
		thema_veld( $p, 'toon_bedrijf', 'Bedrijfsgegevens tonen', 'true_false', array_merge( thema_breed( 25 ), array( 'ui' => 1, 'default_value' => 1 ) ) ),
	), thema_extra_velden( $p, 'contact' ) ) );

	// Gebied.
	$p   = 'gebied';
	$l[] = thema_layout( $p, 'Gebied: plekken op een route', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', array_merge( thema_breed( 35 ), array( 'instructions' => 'Bijvoorbeeld Stappen of Eten en borrelen.' ) ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG ) ) ),
		thema_veld( $p, 'tekst', 'Tekst', 'textarea', array( 'rows' => 4, 'new_lines' => '', 'instructions' => 'Lege regel = nieuwe alinea.' ) ),
		thema_veld( $p, 'plekken', 'Plekken', 'repeater', array(
			'layout'       => 'block',
			'collapsed'    => 'field_gebied_plek_naam',
			'button_label' => 'Plek toevoegen',
			'instructions' => 'De plekken krijgen een nummer als haltes op een route. Twee tot vier per gebied staat het mooist.',
			'sub_fields'   => array(
				thema_veld( 'gebied_plek', 'naam', 'Naam', 'text', thema_breed( 50 ) ),
				thema_veld( 'gebied_plek', 'soort', 'Soort', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => 'Bijvoorbeeld Bruin café of Borrelbar.' ) ) ),
				thema_veld( 'gebied_plek', 'tekst', 'Korte tekst', 'textarea', array( 'rows' => 2 ) ),
				thema_veld( 'gebied_plek', 'adres', 'Adres', 'text', thema_breed( 50 ) ),
				thema_veld( 'gebied_plek', 'link', 'Website', 'url', thema_breed( 50 ) ),
			),
		) ),
	), thema_extra_velden( $p, '' ) ) );

	// Tips.
	$p   = 'tips';
	$l[] = thema_layout( $p, 'Tips: kaarten met link', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', thema_breed( 35 ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG ) ) ),
		thema_veld( $p, 'intro', 'Intro', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'items', 'Tips', 'repeater', array(
			'layout'       => 'block',
			'collapsed'    => 'field_tips_item_titel',
			'button_label' => 'Tip toevoegen',
			'sub_fields'   => array(
				thema_veld( 'tips_item', 'titel', 'Titel', 'text', thema_breed( 50 ) ),
				thema_veld( 'tips_item', 'soort', 'Soort', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => 'Bijvoorbeeld Proeverij of Concertzaal.' ) ) ),
				thema_veld( 'tips_item', 'beeld', 'Foto', 'image', array_merge( thema_breed( 30 ), array( 'return_format' => 'id', 'preview_size' => 'thumbnail' ) ) ),
				thema_veld( 'tips_item', 'tijdelijk', 'Tijdelijke foto', 'true_false', array_merge( thema_breed( 20 ), array( 'ui' => 1 ) ) ),
				thema_veld( 'tips_item', 'tekst', 'Tekst', 'textarea', array_merge( thema_breed( 50 ), array( 'rows' => 3 ) ) ),
				thema_veld( 'tips_item', 'info', 'Praktisch', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => 'Korte regel, zoals adres, reistijd of duur.' ) ) ),
				thema_veld( 'tips_item', 'link', 'Website', 'url', thema_breed( 25 ) ),
				thema_veld( 'tips_item', 'linktekst', 'Linktekst', 'text', array_merge( thema_breed( 25 ), array( 'default_value' => 'Bekijk website' ) ) ),
			),
		) ),
	), thema_extra_velden( $p, '', array(
		thema_veld( $p, 'kolommen', 'Kolommen', 'button_group', array( 'choices' => array( '2' => '2', '3' => '3' ), 'default_value' => '3' ) ),
	) ) ) );

	// Route.
	$p   = 'route';
	$l[] = thema_layout( $p, 'Route: zo ziet je dag eruit', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', thema_breed( 35 ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG ) ) ),
		thema_veld( $p, 'intro', 'Intro', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'stappen', 'Stappen', 'repeater', array(
			'layout'       => 'block',
			'min'          => 2,
			'max'          => 6,
			'collapsed'    => 'field_route_stap_titel',
			'button_label' => 'Stap toevoegen',
			'instructions' => 'Drie tot vijf stappen werkt het best. De bus rijdt mee over de route als je scrolt.',
			'sub_fields'   => array(
				thema_veld( 'route_stap', 'tijd', 'Tijd', 'text', array_merge( thema_breed( 20 ), array( 'instructions' => 'Bijv. 17:00 of Middag.' ) ) ),
				thema_veld( 'route_stap', 'icoon', 'Icoon', 'select', array_merge( thema_breed( 30 ), array( 'choices' => thema_icoon_keuzes(), 'default_value' => 'bus' ) ) ),
				thema_veld( 'route_stap', 'titel', 'Titel', 'text', thema_breed( 50 ) ),
				thema_veld( 'route_stap', 'tekst', 'Tekst', 'textarea', array( 'rows' => 3, 'new_lines' => '' ) ),
			),
		) ),
		thema_veld( $p, 'slot', 'Tekst onder de route', 'wysiwyg', array( 'tabs' => 'all', 'toolbar' => 'basic', 'media_upload' => 0 ) ),
		thema_veld( $p, 'knop', 'Knop', 'link' ),
	), thema_extra_velden( $p ) ) );

	// Opdrachten.
	$p   = 'opdrachten';
	$l[] = thema_layout( $p, 'Opdrachten: genummerde kaarten', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', thema_breed( 35 ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG ) ) ),
		thema_veld( $p, 'intro', 'Intro', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'items', 'Opdrachten', 'repeater', array(
			'layout'       => 'block',
			'collapsed'    => 'field_opdrachten_item_titel',
			'button_label' => 'Opdracht toevoegen',
			'instructions' => 'Vier, zes of acht werkt het best. Ze krijgen vanzelf een nummer.',
			'sub_fields'   => array(
				thema_veld( 'opdrachten_item', 'titel', 'Titel', 'text', thema_breed( 60 ) ),
				thema_veld( 'opdrachten_item', 'soort', 'Label', 'text', array_merge( thema_breed( 40 ), array( 'instructions' => 'Bijvoorbeeld Quiz of Muziek.' ) ) ),
				thema_veld( 'opdrachten_item', 'tekst', 'Tekst', 'textarea', array( 'rows' => 3 ) ),
			),
		) ),
		thema_veld( $p, 'noot', 'Regel onder de kaarten', 'text', array( 'instructions' => 'Bijvoorbeeld een afspraak over veiligheid. Leeg = geen regel.' ) ),
	), thema_extra_velden( $p, 'opdrachten' ) ) );

	// Artikelen.
	$p   = 'artikelen';
	$l[] = thema_layout( $p, 'Artikelen van de blog', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'Uit de blog' ) ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG ) ) ),
		thema_veld( $p, 'intro', 'Intro', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'keuze', 'Welke artikelen', 'relationship', array_merge( thema_breed( 50 ), array( 'post_type' => array( 'post' ), 'filters' => array( 'search', 'taxonomy' ), 'return_format' => 'id', 'max' => 6, 'instructions' => 'Leeg = de nieuwste uit het onderwerp hiernaast.' ) ) ),
		thema_veld( $p, 'onderwerp', 'Onderwerp', 'taxonomy', array_merge( thema_breed( 25 ), array( 'taxonomy' => 'category', 'field_type' => 'select', 'allow_null' => 1, 'return_format' => 'id', 'add_term' => 0, 'save_terms' => 0, 'load_terms' => 0 ) ) ),
		thema_veld( $p, 'aantal', 'Aantal', 'number', array_merge( thema_breed( 25 ), array( 'default_value' => 3, 'min' => 1, 'max' => 6 ) ) ),
		thema_veld( $p, 'knop', 'Knop', 'link', array( 'instructions' => 'Leeg = Alle artikelen, naar de blog.' ) ),
	), thema_extra_velden( $p, 'artikelen' ) ) );

	// Playlist.
	$p   = 'playlist';
	$l[] = thema_layout( $p, 'Playlist (Spotify)', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'Alvast in de stemming' ) ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG, 'default_value' => 'Zet *het busgeluid* alvast aan' ) ) ),
		thema_veld( $p, 'tekst', 'Tekst', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'spotify', 'Spotify-link', 'url', array_merge( thema_breed( 50 ), array( 'instructions' => 'De deellink van de playlist, bijv. https://open.spotify.com/playlist/... Spotify laadt pas na een klik op play.' ) ) ),
		thema_veld( $p, 'titel', 'Tekst op de speler', 'text', array_merge( thema_breed( 25 ), array( 'default_value' => 'Druk op play' ) ) ),
		thema_veld( $p, 'knop', 'Linktekst', 'text', array_merge( thema_breed( 25 ), array( 'default_value' => 'Open in Spotify' ) ) ),
		thema_veld( $p, 'nummers', 'Nummers in de kijker', 'textarea', array( 'rows' => 6, 'instructions' => 'Eén per regel: Artiest | Titel. Vijf tot acht werkt het best. Zonder Spotify-link staat alleen deze lijst er.' ) ),
	), thema_extra_velden( $p, 'playlist' ) ) );

	// Checklist.
	$p   = 'checklist';
	$l[] = thema_layout( $p, 'Checklist om af te vinken', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'Checklist' ) ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG ) ) ),
		thema_veld( $p, 'intro', 'Intro', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'items', 'Punten', 'repeater', array(
			'layout'       => 'table',
			'collapsed'    => 'field_checklist_item_taak',
			'button_label' => 'Punt toevoegen',
			'instructions' => 'Bezoekers kunnen de punten afvinken; de vinkjes blijven op hun eigen apparaat bewaard. Met een link wordt het punt uitgelicht.',
			'sub_fields'   => array(
				thema_veld( 'checklist_item', 'wanneer', 'Wanneer', 'text', array_merge( thema_breed( 25 ), array( 'instructions' => 'Bijv. Zo snel mogelijk.' ) ) ),
				thema_veld( 'checklist_item', 'taak', 'Taak', 'text', thema_breed( 45 ) ),
				thema_veld( 'checklist_item', 'link', 'Link', 'link', thema_breed( 30 ) ),
			),
		) ),
		thema_veld( $p, 'knop', 'Knop', 'link' ),
	), thema_extra_velden( $p, 'checklist' ) ) );

	// Citaat.
	$p   = 'citaat';
	$l[] = thema_layout( $p, 'Foto + quote', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'foto', 'Foto', 'image', array_merge( thema_breed( 35 ), array( 'return_format' => 'id', 'preview_size' => 'medium' ) ) ),
		thema_veld( $p, 'citaat', 'Quote', 'textarea', array_merge( thema_breed( 65 ), array( 'rows' => 4, 'instructions' => 'Zonder aanhalingstekens, die zet het thema er zelf bij. ' . THEMA_ACCENT_UITLEG ) ) ),
		thema_veld( $p, 'naam', 'Naam', 'text', thema_breed( 35 ) ),
		thema_veld( $p, 'rol', 'Functie of rol', 'text', array_merge( thema_breed( 35 ), array( 'instructions' => 'Bijv. Eigenaar Lekker Geel Busje.' ) ) ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', array_merge( thema_breed( 30 ), array( 'instructions' => 'Mag leeg blijven.' ) ) ),
	), thema_extra_velden( $p, 'citaat', array(
		thema_veld( $p, 'foto_kant', 'Foto staat', 'button_group', array(
			'choices'       => array( 'links' => 'Links', 'rechts' => 'Rechts' ),
			'default_value' => 'links',
		) ),
	) ) ) );

	// Stoelen (losse stoelen in de bus, zie inc/stoelverkoop.php).
	$p   = 'stoelen';
	$l[] = thema_layout( $p, 'Stoelen verkopen (ticketformulier)', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', array_merge( thema_breed( 35 ), array( 'default_value' => 'Stoel reserveren' ) ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 65 ), array( 'instructions' => THEMA_ACCENT_UITLEG, 'default_value' => 'Pak je *stoel*' ) ) ),
		thema_veld( $p, 'intro', 'Intro', 'textarea', array( 'rows' => 2 ) ),
		thema_veld( $p, 'punten', 'Zekerheden', 'textarea', array( 'rows' => 3, 'instructions' => 'Eén per regel, met een vinkje onder de kop. Bijvoorbeeld: Heen en terug voor € 25.' ) ),
		thema_tab( $p, 'Ritten' ),
		thema_veld( $p, 'evenement', 'Evenement', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => 'Staat op het ticket en in de mails.' ) ) ),
		thema_veld( $p, 'bestemming', 'Bestemming', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => 'Bijvoorbeeld: Rotterdam Ahoy.' ) ) ),
		thema_veld( $p, 'prijs', 'Standaardprijs per stoel (heen en terug)', 'number', array_merge( thema_breed( 25 ), array( 'default_value' => 25, 'min' => 0, 'step' => 0.5, 'prepend' => '€', 'instructions' => 'Een opstapplek met een eigen prijs gaat voor.' ) ) ),
		thema_veld( $p, 'max_per_boeking', 'Maximaal per aanmelding', 'number', array_merge( thema_breed( 25 ), array( 'default_value' => 0, 'min' => 0, 'instructions' => '0 = geen maximum, alleen de vrije stoelen tellen.' ) ) ),
		thema_veld( $p, 'krap_vanaf', 'Aantal vrij tonen vanaf', 'number', array_merge( thema_breed( 25 ), array( 'default_value' => 15, 'min' => 0, 'instructions' => 'Zijn er minder stoelen vrij, dan staat er "Nog 12 stoelen". Daarboven: "Stoelen vrij".' ) ) ),
		thema_veld( $p, 'sluit_dagen', 'Aanmelden sluit', 'number', array_merge( thema_breed( 25 ), array( 'default_value' => 1, 'min' => 0, 'append' => 'dag(en) voor de rit', 'instructions' => '0 = tot en met de dag zelf.' ) ) ),
		thema_veld( $p, 'ritten', 'Ritten', 'repeater', array(
			'layout'       => 'table',
			'collapsed'    => 'field_stoelen_rit_datum',
			'button_label' => 'Rit toevoegen',
			'instructions' => 'Eén rij per avond. Voorbije ritten verdwijnen vanzelf. Een rit is automatisch vol als alle stoelen bezet zijn; geannuleerde boekingen komen weer vrij.',
			'sub_fields'   => array(
				thema_veld( 'stoelen_rit', 'datum', 'Datum', 'date_picker', array_merge( thema_breed( 22 ), array( 'display_format' => 'j F Y', 'return_format' => 'Ymd', 'first_day' => 1 ) ) ),
				thema_veld( 'stoelen_rit', 'label', 'Extra regel', 'text', array_merge( thema_breed( 26 ), array( 'instructions' => 'Mag leeg blijven.' ) ) ),
				thema_veld( 'stoelen_rit', 'stoelen', 'Stoelen', 'number', array_merge( thema_breed( 14 ), array( 'default_value' => 50, 'min' => 0 ) ) ),
				thema_veld( 'stoelen_rit', 'minimum', 'Rijdt vanaf', 'number', array_merge( thema_breed( 14 ), array( 'default_value' => 25, 'min' => 0, 'instructions' => 'Bij dit aantal staat er "Rijdt zeker".' ) ) ),
				thema_veld( 'stoelen_rit', 'status', 'Status', 'select', array_merge( thema_breed( 24 ), array( 'choices' => array( 'open' => 'Open', 'vol' => 'Vol', 'gesloten' => 'Gesloten' ), 'default_value' => 'open' ) ) ),
			),
		) ),
		thema_veld( $p, 'opstapplekken', 'Opstapplekken', 'repeater', array(
			'layout'       => 'table',
			'collapsed'    => 'field_stoelen_plek_plaats',
			'button_label' => 'Opstapplek toevoegen',
			'instructions' => 'In de volgorde van de route. Verander de plaatsnaam niet meer als er al boekingen zijn.',
			'sub_fields'   => array(
				thema_veld( 'stoelen_plek', 'plaats', 'Plaats', 'text', thema_breed( 18 ) ),
				thema_veld( 'stoelen_plek', 'plek', 'Opstapplek', 'text', array_merge( thema_breed( 34 ), array( 'instructions' => 'Waar precies, bijvoorbeeld Station, Belcrumzijde.' ) ) ),
				thema_veld( 'stoelen_plek', 'heen', 'Vertrek', 'text', array_merge( thema_breed( 16 ), array( 'placeholder' => '17:15' ) ) ),
				thema_veld( 'stoelen_plek', 'terug', 'Terug rond', 'text', array_merge( thema_breed( 16 ), array( 'placeholder' => '01:30' ) ) ),
				thema_veld( 'stoelen_plek', 'prijs', 'Prijs', 'number', array_merge( thema_breed( 16 ), array( 'min' => 0, 'step' => 0.5, 'prepend' => '€', 'instructions' => 'Leeg: standaardprijs.' ) ) ),
			),
		) ),
		thema_veld( $p, 'terugreis', 'Uitleg terugreis', 'text', array( 'instructions' => 'Onder de opstapplekken. Bijvoorbeeld hoe laat de bus terug vertrekt.' ) ),
		thema_tab( $p, 'Aanmelden' ),
		thema_veld( $p, 'akkoord', 'Tekst bij het vinkje', 'text', array( 'instructions' => 'Een link mag: &lt;a href="/huisregels/"&gt;huisregels&lt;/a&gt;.' ) ),
		thema_veld( $p, 'betaalnoot', 'Noot onder de knop', 'text', array( 'default_value' => 'Nu nog niets betalen. Je krijgt binnen 1 werkdag een Tikkie, na betaling staat je stoel vast.' ) ),
		thema_veld( $p, 'na_aanmelden', 'Zo gaat het verder', 'textarea', array( 'rows' => 4, 'instructions' => 'Eén stap per regel. Staat in de bevestiging op de site en in de mail.' ) ),
		thema_veld( $p, 'ontvanger', 'Meldingen naar', 'email', array_merge( thema_breed( 50 ), array( 'instructions' => 'Leeg: het e-mailadres uit de thema-instellingen.' ) ) ),
		thema_veld( $p, 'leeg', 'Tekst zonder open ritten', 'text', thema_breed( 50 ) ),
	), thema_extra_velden( $p, 'stoelen' ) ) );

	// Uitgelicht (banner voor een actie, zoals de bus naar Vrienden van Amstel LIVE).
	$p   = 'uitgelicht';
	$l[] = thema_layout( $p, 'Uitgelicht (banner)', array_merge( array(
		thema_tab( $p, 'Inhoud' ),
		thema_veld( $p, 'eyebrow', 'Label', 'text', thema_breed( 50 ) ),
		thema_veld( $p, 'kop', 'Kop', 'text', array_merge( thema_breed( 50 ), array( 'instructions' => THEMA_ACCENT_UITLEG ) ) ),
		thema_veld( $p, 'tekst', 'Tekst', 'textarea', array( 'rows' => 3 ) ),
		thema_veld( $p, 'punten', 'Punten', 'textarea', array_merge( thema_breed( 50 ), array( 'rows' => 4, 'instructions' => 'Eén per regel, met een vinkje ervoor.' ) ) ),
		thema_veld( $p, 'knop', 'Knop', 'link', thema_breed( 50 ) ),
		thema_veld( $p, 'beeld', 'Foto', 'image', array_merge( thema_breed( 50 ), array( 'return_format' => 'id', 'preview_size' => 'medium' ) ) ),
		thema_veld( $p, 'sticker_klein', 'Sticker klein', 'text', array_merge( thema_breed( 25 ), array( 'instructions' => 'Bijv. vanaf' ) ) ),
		thema_veld( $p, 'sticker_groot', 'Sticker groot', 'text', array_merge( thema_breed( 25 ), array( 'instructions' => 'Bijv. € 25. Leeg: geen sticker.' ) ) ),
		thema_veld( $p, 'tonen_tot', 'Tonen tot en met', 'date_picker', array_merge( thema_breed( 50 ), array( 'display_format' => 'j F Y', 'return_format' => 'Ymd', 'first_day' => 1, 'instructions' => 'Daarna verdwijnt de banner vanzelf. Leeg: altijd tonen.' ) ) ),
	), thema_extra_velden( $p ) ) );

	return $l;
}

function thema_formulier_keuzes( $veld ) {
	$veld['choices'] = array();
	if ( class_exists( 'GFAPI' ) ) {
		foreach ( GFAPI::get_forms() as $form ) {
			$veld['choices'][ $form['id'] ] = $form['title'];
		}
	}
	return $veld;
}
add_filter( 'acf/load_field/key=field_formulier_formulier', 'thema_formulier_keuzes' );
add_filter( 'acf/load_field/key=field_contact_formulier', 'thema_formulier_keuzes' );

add_action( 'acf/include_fields', function () {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'             => 'group_blokken',
		'title'           => 'Paginablokken',
		'fields'          => array(
			array(
				'key'          => 'field_blokken',
				'label'        => 'Blokken',
				'name'         => 'blokken',
				'type'         => 'flexible_content',
				'button_label' => 'Blok toevoegen',
				'layouts'      => thema_layouts(),
			),
		),
		'location'        => array(
			array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ) ),
			array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'gelegenheid' ) ),
			array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ),
		),
		'menu_order'      => 10,
		'position'        => 'normal',
		'style'           => 'seamless',
		'label_placement' => 'top',
		'show_in_rest'    => 1,
	) );

	acf_add_local_field_group( array(
		'key'        => 'group_gelegenheid',
		'title'      => 'Gelegenheid',
		'fields'     => array(
			thema_veld( 'gel', 'ondertitel', 'Ondertitel', 'text', array( 'instructions' => 'Korte zin op de kaart en in de kop van de pagina.' ) ),
			thema_veld( 'gel', 'tekst', 'Tekst', 'wysiwyg', array( 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0, 'instructions' => 'Wat maakt de rit bijzonder, wat regelen we, waar rijden we vaak heen.' ) ),
			thema_veld( 'gel', 'voordelen', 'Voordelen', 'repeater', array(
				'layout'       => 'table',
				'max'          => 3,
				'button_label' => 'Voordeel toevoegen',
				'sub_fields'   => array(
					thema_veld( 'gel_voordeel', 'titel', 'Titel', 'text', thema_breed( 35 ) ),
					thema_veld( 'gel_voordeel', 'tekst', 'Tekst', 'textarea', array_merge( thema_breed( 65 ), array( 'rows' => 2 ) ) ),
				),
			) ),
		),
		'location'   => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'gelegenheid' ) ) ),
		'menu_order' => 0,
		'position'   => 'acf_after_title',
		'style'      => 'default',
	) );
} );
