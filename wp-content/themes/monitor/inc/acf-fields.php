<?php
/**
 * ACF field groups, registered in code so they travel with the theme.
 *
 * Site-wide content lives on a per-language options page, so SR and EN each
 * hold their own copy. Page-specific content is attached to page templates.
 *
 * @package Monitor
 */

defined( 'ABSPATH' ) || exit;

/**
 * Language codes the options pages are created for.
 *
 * @return string[]
 */
function monitor_languages() {
	if ( function_exists( 'pll_languages_list' ) ) {
		$list = pll_languages_list( array( 'fields' => 'slug' ) );
		if ( ! empty( $list ) ) {
			return $list;
		}
	}
	return array( 'sr' );
}

/**
 * Reads a site-wide field for the current language, falling back to Serbian.
 *
 * @param string $name    Field name.
 * @param mixed  $default Value when the field is empty.
 * @return mixed
 */
function monitor_option( $name, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $name, 'options_' . monitor_lang() );
	if ( null === $value || '' === $value || array() === $value ) {
		$value = get_field( $name, 'options_sr' );
	}
	return ( null === $value || '' === $value ) ? $default : $value;
}

/**
 * Reads a field from a post, safe when ACF is not loaded.
 *
 * @param string   $name    Field name.
 * @param int|null $post_id Post id.
 * @param mixed    $default Value when the field is empty.
 * @return mixed
 */
function monitor_field( $name, $post_id = null, $default = '' ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $name, $post_id );
	return ( null === $value || '' === $value ) ? $default : $value;
}

/**
 * Registers one options page per language.
 */
function monitor_acf_options_pages() {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	$parent = acf_add_options_page(
		array(
			'page_title' => __( 'Sadržaj sajta', 'monitor' ),
			'menu_title' => __( 'Sadržaj sajta', 'monitor' ),
			'menu_slug'  => 'monitor-content',
			'capability' => 'edit_theme_options',
			'redirect'   => true,
			'icon_url'   => 'dashicons-admin-site-alt3',
			'position'   => 59,
		)
	);

	$names = array(
		'sr' => 'Srpski',
		'en' => 'English',
	);

	foreach ( monitor_languages() as $lang ) {
		acf_add_options_sub_page(
			array(
				'page_title'  => sprintf( 'Sadržaj — %s', isset( $names[ $lang ] ) ? $names[ $lang ] : strtoupper( $lang ) ),
				'menu_title'  => isset( $names[ $lang ] ) ? $names[ $lang ] : strtoupper( $lang ),
				'menu_slug'   => 'monitor-content-' . $lang,
				'parent_slug' => 'monitor-content',
				'capability'  => 'edit_theme_options',
				'post_id'     => 'options_' . $lang,
			)
		);
	}
}
add_action( 'acf/init', 'monitor_acf_options_pages' );

/**
 * Registers the field groups.
 */
function monitor_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	$option_locations = array();
	foreach ( monitor_languages() as $lang ) {
		$option_locations[] = array(
			array(
				'param'    => 'options_page',
				'operator' => '==',
				'value'    => 'monitor-content-' . $lang,
			),
		);
	}

	/* ---- Site-wide content, per language -------------------------------- */
	acf_add_local_field_group(
		array(
			'key'      => 'group_monitor_site',
			'title'    => __( 'Sadržaj sajta', 'monitor' ),
			'location' => $option_locations,
			'fields'   => array(
				array(
					'key'   => 'field_monitor_tab_home',
					'label' => __( 'Naslovna', 'monitor' ),
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_monitor_hero_post',
					'name'         => 'hero_post',
					'label'        => __( 'Izdvojena vest', 'monitor' ),
					'instructions' => __( 'Ostavite prazno da se prikaže najnovija vest.', 'monitor' ),
					'type'         => 'post_object',
					'post_type'    => array( 'post' ),
					'return_format' => 'id',
					'ui'           => 1,
					'allow_null'   => 1,
				),
				array(
					'key'           => 'field_monitor_news_intro',
					'name'          => 'news_intro',
					'label'         => __( 'Uvod uz sekciju vesti', 'monitor' ),
					'type'          => 'text',
				),
				array(
					'key'   => 'field_monitor_tab_highlight',
					'label' => __( 'Sekcija: izjava', 'monitor' ),
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_monitor_hl_eyebrow',
					'name'         => 'highlight_eyebrow',
					'label'        => __( 'Nadnaslov', 'monitor' ),
					'instructions' => __( 'Blok se prikazuje u bočnoj koloni na naslovnoj. Ostavite naslov prazan da se ne prikazuje.', 'monitor' ),
					'type'         => 'text',
				),
				array(
					'key'   => 'field_monitor_hl_title',
					'name'  => 'highlight_title',
					'label' => __( 'Naslov', 'monitor' ),
					'type'  => 'text',
				),
				array(
					'key'   => 'field_monitor_hl_text',
					'name'  => 'highlight_text',
					'label' => __( 'Tekst', 'monitor' ),
					'type'  => 'textarea',
					'rows'  => 4,
				),
				array(
					'key'           => 'field_monitor_hl_image',
					'name'          => 'highlight_image',
					'label'         => __( 'Slika', 'monitor' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),
				array(
					'key'   => 'field_monitor_hl_url',
					'name'  => 'highlight_url',
					'label' => __( 'Link', 'monitor' ),
					'type'  => 'url',
				),
				array(
					'key'   => 'field_monitor_hl_label',
					'name'  => 'highlight_label',
					'label' => __( 'Tekst linka', 'monitor' ),
					'type'  => 'text',
				),
				array(
					'key'   => 'field_monitor_tab_mission',
					'label' => __( 'Misija', 'monitor' ),
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_monitor_mission_title',
					'name'  => 'mission_title',
					'label' => __( 'Naslov sekcije', 'monitor' ),
					'type'  => 'text',
				),
				array(
					'key'   => 'field_monitor_mission_text',
					'name'  => 'mission_text',
					'label' => __( 'Tekst misije', 'monitor' ),
					'type'  => 'textarea',
					'rows'  => 4,
				),
				array(
					'key'           => 'field_monitor_mission_image',
					'name'          => 'mission_image',
					'label'         => __( 'Fotografija uz misiju', 'monitor' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),
				array(
					'key'   => 'field_monitor_mission_caption',
					'name'  => 'mission_caption',
					'label' => __( 'Potpis ispod fotografije', 'monitor' ),
					'type'  => 'text',
				),
				array(
					'key'          => 'field_monitor_stats',
					'name'         => 'stats',
					'label'        => __( 'Brojke', 'monitor' ),
					'instructions' => __( 'Prikazuju se u redu ispod teksta misije. Najbolje četiri.', 'monitor' ),
					'type'         => 'repeater',
					'layout'       => 'table',
					'max'          => 4,
					'button_label' => __( 'Dodaj brojku', 'monitor' ),
					'sub_fields'   => array(
						array(
							'key'   => 'field_monitor_stat_value',
							'name'  => 'value',
							'label' => __( 'Broj', 'monitor' ),
							'type'  => 'text',
						),
						array(
							'key'   => 'field_monitor_stat_label',
							'name'  => 'label',
							'label' => __( 'Opis', 'monitor' ),
							'type'  => 'text',
						),
					),
				),
				array(
					'key'   => 'field_monitor_tab_areas',
					'label' => __( 'Sekcija: oblasti rada', 'monitor' ),
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_monitor_areas_title',
					'name'  => 'areas_title',
					'label' => __( 'Naslov', 'monitor' ),
					'type'  => 'text',
				),
				array(
					'key'   => 'field_monitor_areas_text',
					'name'  => 'areas_text',
					'label' => __( 'Tekst', 'monitor' ),
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'           => 'field_monitor_areas_image',
					'name'          => 'areas_image',
					'label'         => __( 'Fotografija', 'monitor' ),
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),
				array(
					'key'          => 'field_monitor_areas_list',
					'name'         => 'areas_list',
					'label'        => __( 'Oblasti', 'monitor' ),
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => __( 'Dodaj oblast', 'monitor' ),
					'sub_fields'   => array(
						array(
							'key'   => 'field_monitor_areas_item',
							'name'  => 'area',
							'label' => __( 'Naziv', 'monitor' ),
							'type'  => 'text',
						),
					),
				),
				array(
					'key'   => 'field_monitor_tab_contact',
					'label' => __( 'Kontakt i podnožje', 'monitor' ),
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_monitor_footer_about',
					'name'  => 'footer_about',
					'label' => __( 'Tekst u podnožju', 'monitor' ),
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'   => 'field_monitor_address',
					'name'  => 'address',
					'label' => __( 'Sedište', 'monitor' ),
					'type'  => 'text',
				),
				array(
					'key'          => 'field_monitor_opt_contact_form',
					'name'         => 'contact_form_id',
					'label'        => __( 'Kontakt obrazac', 'monitor' ),
					'type'         => 'select',
					'choices'      => array(),
					'allow_null'   => 1,
					'instructions' => __( 'Obrazac iz Gravity Forms za stranicu Kontakt. Bez izbora prikazuje se ugrađena forma teme.', 'monitor' ),
				),
				array(
					'key'   => 'field_monitor_email',
					'name'  => 'email',
					'label' => __( 'E-mail za prijem poruka', 'monitor' ),
					'type'  => 'email',
				),
				array(
					'key'   => 'field_monitor_phone',
					'name'  => 'phone',
					'label' => __( 'Telefon', 'monitor' ),
					'type'  => 'text',
				),
				array(
					'key'          => 'field_monitor_social',
					'name'         => 'social',
					'label'        => __( 'Društvene mreže', 'monitor' ),
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => __( 'Dodaj mrežu', 'monitor' ),
					'sub_fields'   => array(
						array(
							'key'   => 'field_monitor_social_label',
							'name'  => 'label',
							'label' => __( 'Naziv', 'monitor' ),
							'type'  => 'text',
						),
						array(
							'key'   => 'field_monitor_social_url',
							'name'  => 'url',
							'label' => 'URL',
							'type'  => 'url',
						),
					),
				),
				array(
					'key'   => 'field_monitor_tab_seo',
					'label' => 'SEO',
					'type'  => 'tab',
				),
				array(
					'key'          => 'field_monitor_org_name',
					'name'         => 'org_name',
					'label'        => __( 'Zvanični naziv organizacije', 'monitor' ),
					'instructions' => __( 'Koristi se u strukturiranim podacima za Google.', 'monitor' ),
					'type'         => 'text',
				),
				array(
					'key'   => 'field_monitor_default_share',
					'name'  => 'default_share_image',
					'label' => __( 'Podrazumevana slika za deljenje', 'monitor' ),
					'type'  => 'image',
					'return_format' => 'id',
					'preview_size'  => 'medium',
				),
			),
		)
	);

	/* ---- About page ------------------------------------------------------ */
	acf_add_local_field_group(
		array(
			'key'      => 'group_monitor_about',
			'title'    => __( 'Stranica: O nama', 'monitor' ),
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'templates/page-o-nama.php',
					),
				),
			),
			'fields'   => array(
				array(
					'key'           => 'field_monitor_about_eyebrow',
					'name'          => 'eyebrow',
					'label'         => __( 'Nadnaslov', 'monitor' ),
					'type'          => 'text',
					'default_value' => 'Misija udruženja',
				),
				array(
					'key'   => 'field_monitor_about_lead',
					'name'  => 'lead',
					'label' => __( 'Kratak uvod ispod naslova', 'monitor' ),
					'type'  => 'text',
				),
				array(
					'key'          => 'field_monitor_about_body',
					'name'         => 'body',
					'label'        => __( 'Glavni tekst', 'monitor' ),
					'instructions' => __( 'Ako je prazno, prikazuje se sadržaj stranice.', 'monitor' ),
					'type'         => 'wysiwyg',
					'media_upload' => 0,
					'tabs'         => 'visual',
				),
				array(
					'key'          => 'field_monitor_about_areas',
					'name'         => 'areas',
					'label'        => __( 'Oblasti rada', 'monitor' ),
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => __( 'Dodaj oblast', 'monitor' ),
					'sub_fields'   => array(
						array(
							'key'   => 'field_monitor_about_area',
							'name'  => 'area',
							'label' => __( 'Naziv', 'monitor' ),
							'type'  => 'text',
						),
					),
				),
				array(
					'key'   => 'field_monitor_about_quote',
					'name'  => 'pullquote',
					'label' => __( 'Istaknuti citat', 'monitor' ),
					'type'  => 'textarea',
					'rows'  => 3,
				),
			),
		)
	);

	/* ---- Contact page ---------------------------------------------------- */
	acf_add_local_field_group(
		array(
			'key'      => 'group_monitor_contact',
			'title'    => __( 'Stranica: Kontakt', 'monitor' ),
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'templates/page-kontakt.php',
					),
				),
			),
			'fields'   => array(
				array(
					'key'           => 'field_monitor_contact_eyebrow',
					'name'          => 'eyebrow',
					'label'         => __( 'Nadnaslov', 'monitor' ),
					'type'          => 'text',
					'default_value' => 'Sedište',
				),
				array(
					'key'   => 'field_monitor_contact_lead',
					'name'  => 'lead',
					'label' => __( 'Tekst pored forme', 'monitor' ),
					'type'  => 'textarea',
					'rows'  => 3,
				),
				array(
					'key'          => 'field_monitor_contact_to',
					'name'         => 'send_to',
					'label'        => __( 'Primalac poruka', 'monitor' ),
					'instructions' => __( 'Ako je prazno, koristi se e-mail iz Sadržaja sajta.', 'monitor' ),
					'type'         => 'email',
				),
			),
		)
	);

	/* ---- Per-post extras ------------------------------------------------- */
	acf_add_local_field_group(
		array(
			'key'      => 'group_monitor_post',
			'title'    => __( 'Dodaci uz vest', 'monitor' ),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'post',
					),
				),
			),
			'fields'   => array(
				array(
					'key'          => 'field_monitor_post_summary',
					'name'         => 'summary',
					'label'        => __( 'Kratak opis za listu i deljenje', 'monitor' ),
					'instructions' => __( 'Ako je prazno, uzima se početak teksta.', 'monitor' ),
					'type'         => 'textarea',
					'rows'         => 3,
					'maxlength'    => 200,
				),
				array(
					'key'   => 'field_monitor_post_caption',
					'name'  => 'image_caption',
					'label' => __( 'Potpis ispod glavne slike', 'monitor' ),
					'type'  => 'text',
				),
			),
		)
	);

	/* ---- Call for applications ------------------------------------------- */
	acf_add_local_field_group(
		array(
			'key'      => 'group_monitor_call',
			'title'    => __( 'Stranica: Prijava za trening', 'monitor' ),
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'templates/page-prijava.php',
					),
				),
			),
			'fields'   => array(
				array(
					'key'           => 'field_monitor_call_status',
					'name'          => 'call_status',
					'label'         => __( 'Status poziva', 'monitor' ),
					'type'          => 'select',
					'choices'       => array(
						'closed' => __( 'Zatvoren — ništa se ne prikazuje na sajtu', 'monitor' ),
						'open'   => __( 'Otvoren — obrazac je vidljiv i prijave se primaju', 'monitor' ),
					),
					'default_value' => 'closed',
					'return_format' => 'value',
					'instructions'  => __( 'Dok je zatvoren, stranica ne stoji u sitemapu, ne indeksira se i nigde se ne pojavljuje najava.', 'monitor' ),
				),
				array(
					'key'          => 'field_monitor_call_form',
					'name'         => 'form_id',
					'label'        => __( 'Obrazac za prijavu', 'monitor' ),
					'type'         => 'select',
					'choices'      => array(),
					'allow_null'   => 1,
					'instructions' => __( 'Obrazac iz Gravity Forms koji se prikazuje kada je poziv otvoren.', 'monitor' ),
				),
				array(
					'key'           => 'field_monitor_call_deadline',
					'name'          => 'deadline',
					'label'         => __( 'Rok za prijavu', 'monitor' ),
					'type'          => 'date_picker',
					'display_format'=> 'j. F Y.',
					'return_format' => 'Ymd',
					'instructions'  => __( 'Kada rok prođe, obrazac se sam zatvara, i bez menjanja statusa.', 'monitor' ),
				),
				array(
					'key'           => 'field_monitor_call_announce',
					'name'          => 'announce',
					'label'         => __( 'Najava u vrhu sajta', 'monitor' ),
					'type'          => 'true_false',
					'ui'            => 1,
					'default_value' => 1,
					'instructions'  => __( 'Prikazuje traku sa pozivom na svim stranicama, dok je poziv otvoren.', 'monitor' ),
				),
				array(
					'key'          => 'field_monitor_call_summary',
					'name'         => 'summary',
					'label'        => __( 'Tekst najave', 'monitor' ),
					'type'         => 'text',
					'instructions' => __( 'Kratka rečenica za traku u vrhu. Ako je ostavite praznu, koristi se naslov stranice.', 'monitor' ),
				),
				array(
					'key'          => 'field_monitor_call_eyebrow',
					'name'         => 'eyebrow',
					'label'        => __( 'Nadnaslov', 'monitor' ),
					'type'         => 'text',
				),
				array(
					'key'          => 'field_monitor_call_lead',
					'name'         => 'lead',
					'label'        => __( 'Kratak uvod ispod naslova', 'monitor' ),
					'type'         => 'text',
				),
				array(
					'key'          => 'field_monitor_call_closed',
					'name'         => 'closed_notice',
					'label'        => __( 'Poruka kada prijave nisu otvorene', 'monitor' ),
					'type'         => 'textarea',
					'rows'         => 2,
					'instructions' => __( 'Ostavite praznu za podrazumevanu poruku.', 'monitor' ),
				),
			),
		)
	);
}
add_action( 'acf/init', 'monitor_acf_fields' );

/**
 * Fills the form picker with whatever forms Gravity Forms currently holds.
 *
 * Done at load time rather than stored, so a form added later shows up without
 * anyone touching the theme.
 *
 * @param array $field The form_id field.
 * @return array
 */
function monitor_acf_form_choices( $field ) {
	$field['choices'] = array();

	if ( ! class_exists( 'GFAPI' ) ) {
		return $field;
	}

	foreach ( GFAPI::get_forms( null ) as $form ) {
		$field['choices'][ $form['id'] ] = sprintf(
			/* translators: 1: form title, 2: form ID. */
			__( '%1$s (#%2$d)', 'monitor' ),
			$form['title'],
			$form['id']
		);
	}

	return $field;
}
add_filter( 'acf/load_field/key=field_monitor_call_form', 'monitor_acf_form_choices' );
add_filter( 'acf/load_field/key=field_monitor_opt_contact_form', 'monitor_acf_form_choices' );

/**
 * Keeps ACF's own field-group UI out of the way: the groups are defined in
 * code, so editing them in the admin would be lost on the next deploy.
 */
function monitor_acf_hide_ui( $show ) {
	return defined( 'WP_DEBUG' ) && WP_DEBUG ? $show : false;
}
add_filter( 'acf/settings/show_admin', 'monitor_acf_hide_ui' );
