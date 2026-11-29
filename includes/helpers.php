<?php
/**
 * Options, sanitisation and small formatting helpers.
 *
 * @package IF_Reviews
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The option name everything is stored under: one array, one row in
 * wp_options, easy to export/import.
 */
define( 'IF_REVIEWS_OPTION_KEY', 'if_reviews_options' );

/**
 * Default settings.
 *
 * Appearance defaults match the original 1.x design exactly, so sites
 * upgrading see no visual change until they open the settings page.
 *
 * @return array
 */
function if_reviews_default_options() {

	return array(
		// Appearance.
		'accent_color'       => '#f5a623',
		'card_bg_color'      => '#ffffff',
		'border_color'       => '#d6d6d6',
		'border_radius'      => 14,
		'text_color'         => '#4b5563',
		'meta_color'         => '#6b7280',
		// Card colours for the Dark scheme, and for dark devices with
		// "Light or dark, following the visitor's device".
		'dark_card_bg_color' => '#1c1c1c',
		'dark_border_color'  => '#333333',
		'dark_text_color'    => '#e8e8e8',
		'dark_meta_color'    => '#a6a6a6',
		// Blank = the same as the light accent / star colour.
		'dark_accent_color'  => '',
		'dark_star_color'    => '',
		// "Match my theme": how to tell the theme is in dark mode, as CSS
		// selectors for an ancestor of the reviews. Empty = the device setting.
		'theme_dark_selector' => '[data-color-mode*="dark"], [data-theme="dark"], .dark-mode, .is-dark-theme, .dark',
		'avatar_colors'      => '4285f4,34a853,ea4335,fbbc04',
		// Blank = the accent colour.
		'star_color'         => '',
		// Layout.
		'summary_position'   => 'top',
		'summary_align'      => 'start',
		'card_align'         => 'start',
		'avatar_shape'       => 'circle',
		// New sites follow the theme; sites updated from older versions keep
		// "light" (see if_reviews_upgrade()).
		'color_scheme'       => 'theme',
		'card_style'         => 'shadow',
		'hover_lift'         => 0,
		'density'            => 'comfortable',
		'text_size'          => 'default',

		// Display (defaults for the shortcode; each can be overridden
		// per shortcode with an attribute of the same name).
		'show_header'       => 1,
		'header_title'      => '',
		'show_source_icons' => 1,
		'layout'            => 'grid',
		'columns'           => 3,
		'limit'             => 0,
		'show_more'         => 1,
		'order'             => 'newest',
		// 0 = always show full text; otherwise characters before "Read more".
		'excerpt_length'    => 0,
		'show_review_links' => 1,
		'show_date'         => 1,
		'show_source_badge' => 1,
		// "Imported from Google" under reviews synced from Google.
		'show_import_label' => 0,
		// Seconds between automatic carousel moves; 0 = off.
		'carousel_autoplay' => 0,

		// "Leave us a review" buttons. Off by default; one row per platform.
		'cta_enabled' => 0,
		'cta_heading' => '',
		'cta_new_tab' => 1,
		'cta_links'   => array(),

		// Data.
		'delete_on_uninstall' => 0,
	);
}

/**
 * Current settings merged with defaults, so fields added in later
 * versions always have a sane fallback.
 *
 * @return array
 */
function if_reviews_get_options() {

	$saved = get_option( IF_REVIEWS_OPTION_KEY, null );

	// Store the defaults once, autoloaded, so sites that never saved the
	// settings do not pay an extra database query on every page view.
	if ( null === $saved ) {
		add_option( IF_REVIEWS_OPTION_KEY, if_reviews_default_options() );
		$saved = array();
	}

	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, if_reviews_default_options() );
}

/**
 * Layouts the shortcode understands.
 *
 * @return array<string, string> slug => label
 */
function if_reviews_get_layouts() {

	return array(
		'grid'     => __( 'Grid', 'if-reviews' ),
		'list'     => __( 'List', 'if-reviews' ),
		'carousel' => __( 'Carousel', 'if-reviews' ),
	);
}

/**
 * Sort orders the shortcode understands.
 *
 * @return array<string, string> slug => label
 */
function if_reviews_get_orders() {

	return array(
		'newest'  => __( 'Newest first', 'if-reviews' ),
		'oldest'  => __( 'Oldest first', 'if-reviews' ),
		'highest' => __( 'Highest rating first', 'if-reviews' ),
		'random'  => __( 'Random', 'if-reviews' ),
	);
}

/**
 * Normalise a checkbox / shortcode boolean.
 *
 * Accepts 1/0, true/false, "yes"/"no", "on"/"off".
 *
 * @param mixed $value Raw value.
 * @return int 1 or 0
 */
function if_reviews_to_bool( $value ) {

	if ( is_bool( $value ) ) {
		return $value ? 1 : 0;
	}

	$value = strtolower( trim( (string) $value ) );

	return in_array( $value, array( '1', 'true', 'yes', 'on' ), true ) ? 1 : 0;
}

/**
 * Sanitise settings on save (Settings API callback).
 *
 * @param mixed $input Raw submitted values.
 * @return array
 */
function if_reviews_sanitize_options( $input ) {

	$defaults = if_reviews_default_options();
	$output   = array();
	$input    = is_array( $input ) ? $input : array();

	/* Appearance ------------------------------------------------ */

	$color_fields = array( 'accent_color', 'card_bg_color', 'border_color', 'text_color', 'meta_color', 'dark_card_bg_color', 'dark_border_color', 'dark_text_color', 'dark_meta_color' );

	foreach ( $color_fields as $field ) {

		$value = isset( $input[ $field ] ) ? sanitize_hex_color( $input[ $field ] ) : '';

		$output[ $field ] = $value ? $value : $defaults[ $field ];
	}

	// Optional colours: blank falls back to another setting.
	foreach ( array( 'star_color', 'dark_accent_color', 'dark_star_color' ) as $field ) {
		$output[ $field ] = isset( $input[ $field ] ) && sanitize_hex_color( $input[ $field ] ) ? sanitize_hex_color( $input[ $field ] ) : '';
	}

	$output['theme_dark_selector'] = isset( $input['theme_dark_selector'] )
		? if_reviews_sanitize_selector( $input['theme_dark_selector'] )
		: $defaults['theme_dark_selector'];

	foreach ( if_reviews_style_choices() as $field => $choices ) {
		$output[ $field ] = ( isset( $input[ $field ] ) && array_key_exists( $input[ $field ], $choices ) ) ? $input[ $field ] : $defaults[ $field ];
	}

	$output['hover_lift'] = isset( $input['hover_lift'] ) ? if_reviews_to_bool( $input['hover_lift'] ) : 0;

	$output['border_radius'] = isset( $input['border_radius'] )
		? max( 0, min( 60, absint( $input['border_radius'] ) ) )
		: $defaults['border_radius'];

	// Avatar colours. The settings screen submits one field per swatch
	// (avatar_colors_list[]); older code and the CSV of settings may still
	// send the comma-separated string. Both are stored as the string.
	$avatar_colors = array();
	$raw_colors    = array();

	if ( isset( $input['avatar_colors_list'] ) && is_array( $input['avatar_colors_list'] ) ) {
		$raw_colors = $input['avatar_colors_list'];
	} elseif ( ! empty( $input['avatar_colors'] ) ) {
		$raw_colors = explode( ',', (string) $input['avatar_colors'] );
	}

	foreach ( $raw_colors as $hex ) {

		$hex = sanitize_hex_color( '#' . ltrim( trim( (string) $hex ), '#' ) );

		if ( $hex ) {
			$avatar_colors[] = ltrim( $hex, '#' );
		}
	}

	$output['avatar_colors'] = ! empty( $avatar_colors )
		? implode( ',', $avatar_colors )
		: $defaults['avatar_colors'];

	/* Display --------------------------------------------------- */

	// Checkboxes are absent from $input when unchecked.
	$output['show_header']       = isset( $input['show_header'] ) ? if_reviews_to_bool( $input['show_header'] ) : 0;
	$output['show_source_icons'] = isset( $input['show_source_icons'] ) ? if_reviews_to_bool( $input['show_source_icons'] ) : 0;
	$output['show_more']         = isset( $input['show_more'] ) ? if_reviews_to_bool( $input['show_more'] ) : 0;

	$output['header_title'] = isset( $input['header_title'] )
		? sanitize_text_field( $input['header_title'] )
		: '';

	$output['layout'] = ( isset( $input['layout'] ) && array_key_exists( $input['layout'], if_reviews_get_layouts() ) )
		? $input['layout']
		: $defaults['layout'];

	$output['order'] = ( isset( $input['order'] ) && array_key_exists( $input['order'], if_reviews_get_orders() ) )
		? $input['order']
		: $defaults['order'];

	// "Highest rating first" with a hard cut-off would show only the best
	// reviews, so that order always keeps "Show more" (see the settings).
	if ( 'highest' === $output['order'] ) {
		$output['show_more'] = 1;
	}

	$output['columns'] = isset( $input['columns'] )
		? max( 1, min( 4, absint( $input['columns'] ) ) )
		: $defaults['columns'];

	$output['limit'] = isset( $input['limit'] )
		? max( 0, min( 500, absint( $input['limit'] ) ) )
		: $defaults['limit'];

	$output['excerpt_length'] = isset( $input['excerpt_length'] )
		? max( 0, min( 5000, absint( $input['excerpt_length'] ) ) )
		: $defaults['excerpt_length'];

	// Anything under 40 characters would be silly; treat it as "off".
	if ( $output['excerpt_length'] > 0 && $output['excerpt_length'] < 40 ) {
		$output['excerpt_length'] = 0;
	}

	$output['show_review_links'] = isset( $input['show_review_links'] ) ? if_reviews_to_bool( $input['show_review_links'] ) : 0;
	$output['show_date']         = isset( $input['show_date'] ) ? if_reviews_to_bool( $input['show_date'] ) : 0;
	$output['show_source_badge'] = isset( $input['show_source_badge'] ) ? if_reviews_to_bool( $input['show_source_badge'] ) : 0;
	$output['show_import_label'] = isset( $input['show_import_label'] ) ? if_reviews_to_bool( $input['show_import_label'] ) : 0;

	$output['carousel_autoplay'] = isset( $input['carousel_autoplay'] )
		? max( 0, min( 60, absint( $input['carousel_autoplay'] ) ) )
		: 0;

	/* "Leave us a review" buttons -------------------------------- */

	$output['cta_enabled'] = isset( $input['cta_enabled'] ) ? if_reviews_to_bool( $input['cta_enabled'] ) : 0;
	$output['cta_new_tab'] = isset( $input['cta_new_tab'] ) ? if_reviews_to_bool( $input['cta_new_tab'] ) : 0;
	$output['cta_heading'] = isset( $input['cta_heading'] ) ? sanitize_text_field( $input['cta_heading'] ) : '';

	$links = array();

	if ( ! empty( $input['cta_links'] ) && is_array( $input['cta_links'] ) ) {

		$sources = if_reviews_get_sources();

		foreach ( $input['cta_links'] as $key => $row ) {

			$key = sanitize_key( $key );

			if ( 'direct' === $key || ! isset( $sources[ $key ] ) || ! is_array( $row ) ) {
				continue;
			}

			$url  = if_reviews_sanitize_url( isset( $row['url'] ) ? $row['url'] : '' );
			$text = sanitize_text_field( isset( $row['text'] ) ? $row['text'] : '' );

			if ( '' === $url && '' === $text ) {
				continue;
			}

			$links[ $key ] = array(
				'url'  => $url,
				'text' => $text,
			);
		}
	}

	$output['cta_links'] = $links;

	/* Data ------------------------------------------------------ */

	$output['delete_on_uninstall'] = isset( $input['delete_on_uninstall'] ) ? if_reviews_to_bool( $input['delete_on_uninstall'] ) : 0;

	return $output;
}

/**
 * Darken a hex colour by a fraction. Used to build a two-tone gradient
 * from a single avatar colour.
 *
 * @param string $hex     Hex colour, with or without '#'.
 * @param float  $percent 0..1 amount to darken.
 * @return string Hex colour with '#'.
 */
function if_reviews_darken_hex( $hex, $percent ) {

	$hex = ltrim( (string) $hex, '#' );

	if ( strlen( $hex ) === 3 ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( strlen( $hex ) !== 6 || ! ctype_xdigit( $hex ) ) {
		return '#000000';
	}

	$rgb = array_map( 'hexdec', str_split( $hex, 2 ) );

	foreach ( $rgb as &$channel ) {
		$channel = (int) max( 0, min( 255, round( $channel * ( 1 - $percent ) ) ) );
	}
	unset( $channel );

	return '#' . implode(
		'',
		array_map(
			function ( $c ) {
				return str_pad( dechex( $c ), 2, '0', STR_PAD_LEFT );
			},
			$rgb
		)
	);
}

/**
 * Pick white or dark text for a given background colour, based on
 * perceived brightness.
 *
 * @param string $hex Hex colour, with or without '#'.
 * @return string
 */
function if_reviews_contrast_text( $hex ) {

	$hex = ltrim( (string) $hex, '#' );

	if ( strlen( $hex ) === 3 ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	if ( strlen( $hex ) !== 6 || ! ctype_xdigit( $hex ) ) {
		return '#ffffff';
	}

	list( $r, $g, $b ) = array_map( 'hexdec', str_split( $hex, 2 ) );

	$brightness = ( ( $r * 299 ) + ( $g * 587 ) + ( $b * 114 ) ) / 1000;

	return $brightness > 150 ? '#3f3f3f' : '#ffffff';
}

/**
 * Generate reviewer initials from a name.
 *
 *   Alex T    -> AT
 *   Sam Lee   -> SL
 *   Jo        -> JO
 *
 * @param string $name Reviewer name.
 * @return string
 */
function if_reviews_get_initials( $name ) {

	$name = trim( (string) $name );

	if ( '' === $name ) {
		return '';
	}

	$words = preg_split( '/\s+/u', $name );

	if ( count( $words ) === 1 ) {
		return if_reviews_strtoupper( mb_substr( $words[0], 0, 2 ) );
	}

	$first = $words[0];
	$last  = $words[ count( $words ) - 1 ];

	return if_reviews_strtoupper( mb_substr( $first, 0, 1 ) . mb_substr( $last, 0, 1 ) );
}

/**
 * Format a stored Y-m-d review date for display ("August 2026").
 *
 * @param string $date Stored date string.
 * @return string
 */
function if_reviews_format_date( $date ) {

	$date = trim( (string) $date );

	if ( '' === $date ) {
		return '';
	}

	$dt = date_create_immutable_from_format( '!Y-m-d', $date, wp_timezone() );

	if ( ! $dt ) {
		return $date;
	}

	/**
	 * Filter the PHP date format used for review dates.
	 *
	 * @param string $format Default 'F Y' (e.g. "August 2026").
	 */
	$format = apply_filters( 'if_reviews_date_format', 'F Y' );

	return wp_date( $format, $dt->getTimestamp(), wp_timezone() );
}

/**
 * The avatar palette from settings as a list of validated hex colours
 * (without '#').
 *
 * @param array|null $options Plugin options (loaded if omitted).
 * @return string[]
 */
function if_reviews_get_avatar_colors( $options = null ) {

	if ( null === $options ) {
		$options = if_reviews_get_options();
	}

	$colors = array();

	foreach ( explode( ',', (string) $options['avatar_colors'] ) as $hex ) {

		$hex = ltrim( trim( $hex ), '#' );

		if ( ctype_xdigit( $hex ) && in_array( strlen( $hex ), array( 3, 6 ), true ) ) {
			$colors[] = $hex;
		}
	}

	return $colors;
}

/**
 * Pick a palette index from the reviewer's name, so the same person always
 * gets the same avatar colour wherever their review appears.
 *
 * @param string $seed  Reviewer name.
 * @param int    $count Number of palette entries.
 * @return int 0-based index.
 */
function if_reviews_avatar_index( $seed, $count ) {

	$count = (int) $count;

	if ( $count < 1 ) {
		return 0;
	}

	$hash = crc32( if_reviews_strtolower( trim( (string) $seed ) ) );

	// crc32() is signed on 32-bit PHP builds.
	return (int) ( abs( $hash ) % $count );
}

/**
 * Assign an avatar colour index to each review in display order.
 *
 * Every review starts from its name-based colour, so people keep the same
 * colour across pages. When that colour was used by one of the cards
 * immediately before it (as many as there are grid columns), the review
 * moves to the next colour instead, so neighbouring avatars never match
 * while the palette has enough colours.
 *
 * @param array[] $reviews Review arrays in display order.
 * @param array   $options Plugin options.
 * @param int     $window  How many preceding cards count as neighbours.
 * @return array<int, int> Review ID => palette index.
 */
function if_reviews_assign_avatar_colors( $reviews, $options, $window = 1 ) {

	$count    = count( if_reviews_get_avatar_colors( $options ) );
	$window   = max( 1, (int) $window );
	$recent   = array();
	$assigned = array();

	foreach ( $reviews as $review ) {

		$index = if_reviews_avatar_index( $review['name'], $count );

		if ( $count > 1 ) {
			$tries = 0;
			while ( in_array( $index, $recent, true ) && $tries < $count ) {
				$index = ( $index + 1 ) % $count;
				$tries++;
			}
		}

		$assigned[ $review['id'] ] = $index;

		$recent[] = $index;

		if ( count( $recent ) > $window ) {
			array_shift( $recent );
		}
	}

	return $assigned;
}

/**
 * The only reasons a review may be kept off the website. Each applies
 * whatever the rating: a review is never hidden for being negative (see
 * the US FTC rule on consumer reviews, 16 CFR 465.7, and the Australian
 * and UK equivalents). Visitors are told how many are not shown, and why.
 *
 * @return array<string, string> reason => label
 */
function if_reviews_hide_reasons() {
	return array(
		'spam'      => __( 'Spam or fake', 'if-reviews' ),
		'abusive'   => __( 'Abusive or offensive', 'if-reviews' ),
		'personal'  => __( 'Contains personal information', 'if-reviews' ),
		'unrelated' => __( 'Not about this business', 'if-reviews' ),
		'duplicate' => __( 'Duplicate', 'if-reviews' ),
	);
}

/**
 * Reviews hidden before 3.0.0, when no reason was needed, keep this reason
 * until someone chooses a real one. It can't be chosen for new hiding.
 */
define( 'IF_REVIEWS_REASON_NEEDED', 'reason_needed' );

/**
 * Why a review is hidden: a key of if_reviews_hide_reasons(), the
 * "reason needed" marker, or '' when the review is shown.
 *
 * @param int $post_id Review.
 * @return string
 */
function if_reviews_hidden_reason( $post_id ) {

	$display = get_post_meta( $post_id, '_if_display_on_website', true );

	// Reviews created before the setting existed are shown.
	if ( '' === $display || '1' === $display ) {
		return '';
	}

	$reason = (string) get_post_meta( $post_id, '_if_hidden_reason', true );

	return isset( if_reviews_hide_reasons()[ $reason ] ) ? $reason : IF_REVIEWS_REASON_NEEDED;
}

/**
 * Show a review, or hide it for one of the allowed reasons.
 *
 * @param int    $post_id Review.
 * @param string $reason  '' to show; a key of if_reviews_hide_reasons() to hide.
 * @return bool False (and nothing changed) for any other reason.
 */
function if_reviews_set_visibility( $post_id, $reason ) {

	if ( '' === $reason ) {
		update_post_meta( $post_id, '_if_display_on_website', '1' );
		delete_post_meta( $post_id, '_if_hidden_reason' );
		return true;
	}

	if ( ! isset( if_reviews_hide_reasons()[ $reason ] ) ) {
		return false;
	}

	update_post_meta( $post_id, '_if_hidden_reason', $reason );
	update_post_meta( $post_id, '_if_display_on_website', '0' );
	return true;
}

/**
 * Label for a hidden reason, including the "reason needed" marker.
 *
 * @param string $reason Reason key.
 * @return string
 */
function if_reviews_hidden_reason_label( $reason ) {
	$reasons = if_reviews_hide_reasons();

	if ( isset( $reasons[ $reason ] ) ) {
		return $reasons[ $reason ];
	}

	return __( 'Reason needed', 'if-reviews' );
}

/**
 * Split review text for "Read more": the first part ends on a word
 * boundary near $length characters; the rest is revealed on demand.
 *
 * @param string $text   Full text.
 * @param int    $length Characters to show initially (0 = never split).
 * @return array{0:string,1:string} [visible, remainder]; remainder '' when not split.
 */
function if_reviews_split_text( $text, $length ) {

	$text   = (string) $text;
	$length = (int) $length;

	// Don't bother splitting when the remainder would be tiny.
	if ( $length <= 0 || mb_strlen( $text ) <= $length + 40 ) {
		return array( $text, '' );
	}

	$cut = $length;

	// Walk back to the last whitespace, but not past half the length.
	$slice = mb_substr( $text, 0, $length );

	if ( preg_match( '/^(.*)\s\S*$/su', $slice, $m ) && mb_strlen( $m[1] ) >= $length / 2 ) {
		$cut = mb_strlen( $m[1] );
	}

	return array(
		rtrim( mb_substr( $text, 0, $cut ) ),
		mb_substr( $text, $cut ),
	);
}

/**
 * Validate and normalise a review URL. Only http(s) is accepted.
 *
 * @param string $url Raw URL.
 * @return string Clean URL or ''.
 */
function if_reviews_sanitize_url( $url ) {

	$url = esc_url_raw( trim( (string) $url ), array( 'http', 'https' ) );

	return $url ? $url : '';
}

/**
 * Asset version string: file modification time when available so
 * browsers pick up changes immediately, else the plugin version.
 *
 * @param string $relative_path Path relative to the plugin root.
 * @return string
 */
function if_reviews_asset_version( $relative_path ) {

	$path = IF_REVIEWS_PATH . ltrim( $relative_path, '/' );

	return file_exists( $path ) ? (string) filemtime( $path ) : IF_REVIEWS_VERSION;
}

/* ------------------------------------------------------------------
 * Multibyte-safe string helpers
 *
 * WordPress polyfills mb_substr() and mb_strlen() only; these work on
 * servers without PHP's mbstring extension too.
 * ---------------------------------------------------------------- */

/**
 * Upper-case a string.
 *
 * @param string $value Text.
 * @return string
 */
function if_reviews_strtoupper( $value ) {
	return function_exists( 'mb_strtoupper' ) ? mb_strtoupper( (string) $value, 'UTF-8' ) : strtoupper( (string) $value );
}

/**
 * Lower-case a string.
 *
 * @param string $value Text.
 * @return string
 */
function if_reviews_strtolower( $value ) {
	return function_exists( 'mb_strtolower' ) ? mb_strtolower( (string) $value, 'UTF-8' ) : strtolower( (string) $value );
}

/**
 * Whether one string contains another.
 *
 * @param string $haystack Text to search.
 * @param string $needle   Text to find.
 * @return bool
 */
function if_reviews_str_contains( $haystack, $needle ) {
	return false !== strpos( (string) $haystack, (string) $needle );
}

/* ------------------------------------------------------------------
 * Long-running work (imports, Google syncs)
 * ---------------------------------------------------------------- */

/**
 * Prepare for a request that writes many reviews: defer category counts,
 * and allow more time and memory where the host permits it.
 */
function if_reviews_begin_bulk() {
	wp_defer_term_counting( true );
	wp_raise_memory_limit( 'admin' );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 300 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged, Squiz.PHP.DiscouragedFunctions.Discouraged -- only for CSV imports and Google syncs of thousands of reviews; hosts may disable it, hence the @.
	}
}

/**
 * Finish bulk work: recount categories once.
 */
function if_reviews_end_bulk() {
	wp_defer_term_counting( false );
}

/* ------------------------------------------------------------------
 * Appearance options
 * ---------------------------------------------------------------- */

/**
 * The choice-type appearance settings and their allowed values.
 *
 * @return array<string, array<string, string>> setting => [ value => label ]
 */
function if_reviews_style_choices() {
	return array(
		'color_scheme' => array(
			'theme' => __( 'Match my theme (recommended)', 'if-reviews' ),
			'light' => __( 'Light', 'if-reviews' ),
			'dark'  => __( 'Dark', 'if-reviews' ),
			'auto'  => __( "Light or dark, following the visitor's device", 'if-reviews' ),
		),
		'card_style'   => array(
			'shadow'   => __( 'Soft shadow', 'if-reviews' ),
			'outlined' => __( 'Outlined', 'if-reviews' ),
			'flat'     => __( 'Flat (no border or shadow)', 'if-reviews' ),
			'minimal'  => __( 'Minimal (dividers, no cards)', 'if-reviews' ),
		),
		'density'      => array(
			'compact'     => __( 'Compact', 'if-reviews' ),
			'comfortable' => __( 'Comfortable', 'if-reviews' ),
			'spacious'    => __( 'Spacious', 'if-reviews' ),
		),
		'text_size'    => array(
			'small'   => __( 'Small', 'if-reviews' ),
			'default' => __( 'Default', 'if-reviews' ),
			'large'   => __( 'Large', 'if-reviews' ),
		),
		'summary_position' => array(
			'top'    => __( 'Above the reviews', 'if-reviews' ),
			'bottom' => __( 'Below the reviews', 'if-reviews' ),
			'left'   => __( 'Left of the reviews', 'if-reviews' ),
			'right'  => __( 'Right of the reviews', 'if-reviews' ),
		),
		'summary_align'    => array(
			'start'  => __( 'Left', 'if-reviews' ),
			'center' => __( 'Centre', 'if-reviews' ),
			'end'    => __( 'Right', 'if-reviews' ),
		),
		'card_align'       => array(
			'start'  => __( 'Left', 'if-reviews' ),
			'center' => __( 'Centre', 'if-reviews' ),
			'end'    => __( 'Right', 'if-reviews' ),
		),
		'avatar_shape'     => array(
			'circle'  => __( 'Circle', 'if-reviews' ),
			'rounded' => __( 'Rounded square', 'if-reviews' ),
			'square'  => __( 'Square', 'if-reviews' ),
			'none'    => __( 'No avatar', 'if-reviews' ),
		),
	);
}

/**
 * One appearance setting for a widget: its override when valid, else the
 * saved setting, else the default.
 *
 * @param array  $options   Plugin options.
 * @param array  $overrides Per-widget values; '' = use the setting.
 * @param string $field     Key from if_reviews_style_choices().
 * @return string
 */
function if_reviews_style_value( $options, $overrides, $field ) {

	$choices = if_reviews_style_choices();
	$value   = isset( $overrides[ $field ] ) && '' !== $overrides[ $field ] ? $overrides[ $field ] : $options[ $field ];

	if ( ! array_key_exists( $value, $choices[ $field ] ) ) {
		$value = array_key_exists( $options[ $field ], $choices[ $field ] ) ? $options[ $field ] : if_reviews_default_options()[ $field ];
	}

	return $value;
}

/**
 * Keep a list of CSS selectors safe to print inside a stylesheet: only
 * the characters selectors need, nothing that could end the rule or the
 * <style> element.
 *
 * @param string $value Raw selectors, comma-separated.
 * @return string
 */
function if_reviews_sanitize_selector( $value ) {

	$value = preg_replace( '/[^A-Za-z0-9_\-\.\#\[\]=\"\'\*\^\$\|~:,() ]/', '', (string) $value );

	return trim( preg_replace( '/\s+/', ' ', substr( $value, 0, 500 ) ) );
}

/**
 * Wrapper classes for the appearance settings, with optional per-widget
 * overrides (shortcode attributes or block options).
 *
 * @param array $options   Plugin options.
 * @param array $overrides Any of color_scheme, card_style, density; '' = use the setting.
 * @return string[]
 */
function if_reviews_style_classes( $options, $overrides = array() ) {

	$classes = array();
	$prefix  = array(
		'color_scheme'     => array( 'if-scheme-', 'light' ),
		'card_style'       => array( 'if-card-', 'shadow' ),
		'density'          => array( 'if-density-', 'comfortable' ),
		'text_size'        => array( 'if-text-', 'default' ),
		'summary_position' => array( 'if-summary-', 'top' ),
		'summary_align'    => array( 'if-summary-align-', 'start' ),
		'card_align'       => array( 'if-align-', 'start' ),
		'avatar_shape'     => array( 'if-avatar-shape-', 'circle' ),
	);

	foreach ( $prefix as $field => $info ) {
		$value = if_reviews_style_value( $options, $overrides, $field );

		// The defaults need no class: the base stylesheet is the default look.
		if ( $value !== $info[1] ) {
			$classes[] = $info[0] . $value;
		}
	}

	if ( ! empty( $options['hover_lift'] ) ) {
		$classes[] = 'if-hover-lift';
	}

	return $classes;
}

/**
 * WCAG contrast ratio between two hex colours (1 to 21).
 *
 * @param string $a Hex colour.
 * @param string $b Hex colour.
 * @return float
 */
function if_reviews_contrast_ratio( $a, $b ) {

	$luminance = function ( $hex ) {
		$hex = ltrim( (string) $hex, '#' );
		if ( 3 === strlen( $hex ) ) {
			$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
		}
		if ( 6 !== strlen( $hex ) || ! ctype_xdigit( $hex ) ) {
			return 1.0;
		}
		$channels = array();
		foreach ( array( 0, 2, 4 ) as $i ) {
			$c          = hexdec( substr( $hex, $i, 2 ) ) / 255;
			$channels[] = $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
		}
		return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
	};

	$la = $luminance( $a );
	$lb = $luminance( $b );

	return ( max( $la, $lb ) + 0.05 ) / ( min( $la, $lb ) + 0.05 );
}

/**
 * One-off changes when the plugin is updated.
 *
 * 2.7.0 made "Match my theme" the default colour scheme. Sites that already
 * existed keep the look they had: their settings get "light" if they have
 * no colour scheme saved yet.
 */
function if_reviews_upgrade() {

	if ( IF_REVIEWS_VERSION === get_option( 'if_reviews_version' ) ) {
		return;
	}

	$saved = get_option( IF_REVIEWS_OPTION_KEY, null );

	// 3.0.0: hiding needs a reason, and the automatic rating filter is gone.
	if_reviews_mark_reasonless_hidden();
	if ( is_array( $saved ) && ! empty( $saved['min_rating'] ) ) {
		update_option( 'if_reviews_rating_filter_removed', (int) $saved['min_rating'], false );
		unset( $saved['min_rating'] );
		update_option( IF_REVIEWS_OPTION_KEY, $saved );
	}

	if ( is_array( $saved ) && ! isset( $saved['color_scheme'] ) ) {
		$saved['color_scheme'] = 'light';
		update_option( IF_REVIEWS_OPTION_KEY, $saved );
	} elseif ( null === $saved && get_posts( array( 'post_type' => 'if_review', 'post_status' => 'any', 'posts_per_page' => 1, 'fields' => 'ids', 'no_found_rows' => true ) ) ) {
		// Never saved the settings, but has reviews: an existing site on the defaults.
		add_option( IF_REVIEWS_OPTION_KEY, array_merge( if_reviews_default_options(), array( 'color_scheme' => 'light' ) ) );
	}
}
add_action( 'init', 'if_reviews_upgrade', 4 );

/**
 * Give reviews hidden without a reason the "reason needed" marker, so the
 * Reviews list and the page can say so. Safe to run any number of times.
 *
 * @return int Number marked.
 */
function if_reviews_mark_reasonless_hidden() {

	$ids = get_posts(
		array(
			'post_type'      => 'if_review',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query -- runs once per version update.
				array(
					'key'   => '_if_display_on_website',
					'value' => '0',
				),
			),
		)
	);

	$marked = 0;
	foreach ( $ids as $id ) {
		$reason = (string) get_post_meta( $id, '_if_hidden_reason', true );
		if ( ! isset( if_reviews_hide_reasons()[ $reason ] ) && IF_REVIEWS_REASON_NEEDED !== $reason ) {
			update_post_meta( $id, '_if_hidden_reason', IF_REVIEWS_REASON_NEEDED );
			$marked++;
		}
	}

	return $marked;
}

/**
 * Colours from the theme's palette (block themes and classic themes that
 * register an editor palette), as hex values for the colour pickers.
 *
 * @return string[]
 */
function if_reviews_theme_palette() {

	if ( ! function_exists( 'wp_get_global_settings' ) ) {
		return array();
	}

	$palette = wp_get_global_settings( array( 'color', 'palette' ) );
	$entries = isset( $palette['theme'] ) && is_array( $palette['theme'] ) ? $palette['theme'] : array();
	$colours = array();

	foreach ( $entries as $entry ) {
		// Some themes give "var(--x, #hex)"; keep the hex part.
		if ( isset( $entry['color'] ) && preg_match( '/#(?:[0-9a-f]{6}|[0-9a-f]{3})\b/i', (string) $entry['color'], $m ) ) {
			$colours[] = strtolower( $m[0] );
		}
	}

	return array_slice( array_values( array_unique( $colours ) ), 0, 12 );
}

/**
 * Small script for the plugin's admin screens:
 *  - forms with class "if-reviews-once" (sync, apply, CSV import) send
 *    once: a second click while the page is still loading is ignored, so
 *    a slow action can't run twice;
 *  - forms with class "if-reviews-confirm" ask their data-confirm question
 *    first (instead of an inline onsubmit handler).
 */
function if_reviews_print_form_guard() {

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only picks the screen.
	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';

	if ( 0 !== strpos( $page, 'if-reviews' ) ) {
		return;
	}
	?>
	<script>
	( function () {
		document.addEventListener( 'submit', function ( event ) {
			var form = event.target;
			if ( form.classList.contains( 'if-reviews-confirm' ) && ! window.confirm( form.getAttribute( 'data-confirm' ) ) ) {
				event.preventDefault();
				return;
			}
			if ( ! form.classList.contains( 'if-reviews-once' ) ) {
				return;
			}
			if ( form.getAttribute( 'data-busy' ) ) {
				event.preventDefault();
				return;
			}
			// Another handler (validation) may have stopped this submit.
			window.setTimeout( function () {
				if ( event.defaultPrevented ) {
					return;
				}
				form.setAttribute( 'data-busy', '1' );
				Array.prototype.forEach.call( form.querySelectorAll( '[type="submit"]' ), function ( button ) {
					// Not the disabled attribute: the clicked button's value must still be sent.
					button.classList.add( 'disabled' );
					button.setAttribute( 'aria-disabled', 'true' );
				} );
			} );
		} );
		// Coming back to the page from the browser's history: ready again.
		window.addEventListener( 'pageshow', function ( event ) {
			if ( event.persisted ) {
				Array.prototype.forEach.call( document.querySelectorAll( 'form[data-busy]' ), function ( form ) {
					form.removeAttribute( 'data-busy' );
					Array.prototype.forEach.call( form.querySelectorAll( '[type="submit"]' ), function ( button ) {
						button.classList.remove( 'disabled' );
						button.removeAttribute( 'aria-disabled' );
					} );
				} );
			}
		} );
	} )();
	</script>
	<?php
}
add_action( 'admin_footer', 'if_reviews_print_form_guard' );
