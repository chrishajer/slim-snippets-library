<?php
/**
 * Page load time
 *
 * Shows how long the current page took to load in the visitor's browser, for example "⚡️ 1.234s".
 *
 * What it measures: from the moment the browser started loading the page until the chosen point
 * (see 'metric' below), using the browser's Navigation Timing API. That includes the network, the
 * server, and, for 'load', every image, script and stylesheet. It's what the visitor waited for,
 * not how long WordPress took to build the page. A page served from a cache shows the cached
 * page's load time.
 *
 * Where it appears:
 * - wherever you put the [slim_load_time] shortcode (a post, a page, a widget or a template)
 * - as a small fixed label in a corner of every front-end page, if 'badge' is true
 * - in the admin toolbar on front-end pages, if 'toolbar' is true
 *
 * Instructions: update the Configuration section at the bottom of this snippet.
 */
if ( ! class_exists( 'Slim_Load_Time' ) ) {

	class Slim_Load_Time {

		private $args;

		// Set when the shortcode runs on this page.
		private $used = false;

		public function __construct( $args = array() ) {

			$this->args = wp_parse_args( $args, array(
				'show_to'  => 'manage_options',
				'badge'    => false,
				'corner'   => 'bottom-right',
				'toolbar'  => false,
				'metric'   => 'load',
				'unit'     => 's',
				'decimals' => 3,
				'prefix'   => '⚡️ ',
				'style'    => 'font-size:10px;color:#767676;font-family:monospace;white-space:nowrap;',
			) );

			// Unknown values fall back to the defaults, so a typo can't break the page.
			$allowed = array(
				'corner' => array( 'bottom-right', 'bottom-left', 'top-right', 'top-left' ),
				'metric' => array( 'load', 'dom', 'ttfb' ),
				'unit'   => array( 's', 'ms' ),
			);
			foreach ( $allowed as $key => $values ) {
				if ( ! in_array( $this->args[ $key ], $values, true ) ) {
					$this->args[ $key ] = $values[0];
				}
			}
			$this->args['decimals'] = min( 6, absint( $this->args['decimals'] ) );

			add_shortcode( 'slim_load_time', array( $this, 'shortcode' ) );
			add_action( 'admin_bar_menu', array( $this, 'toolbar' ), 999 );
			add_action( 'wp_footer', array( $this, 'footer' ), 100 );
		}

		// Whether the current visitor may see the load time.
		private function can_see() {
			$who = (string) $this->args['show_to'];
			if ( 'everyone' === $who ) {
				return true;
			}
			if ( 'logged_in' === $who ) {
				return is_user_logged_in();
			}
			return current_user_can( $who );
		}

		// An empty label. The script fills in every .slim-load-time element after the page loads.
		private function label( $class = '', $style = '' ) {
			$base  = rtrim( trim( (string) $this->args['style'] ), ';' );
			$style = ( '' !== $base && '' !== $style ) ? $base . ';' . $style : $base . $style;
			return '<span class="slim-load-time' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '"'
				. ( '' !== $style ? ' style="' . esc_attr( $style ) . '"' : '' ) . '></span>';
		}

		public function shortcode() {
			if ( ! $this->can_see() ) {
				return '';
			}
			$this->used = true;
			return $this->label();
		}

		// Front-end pages only: the toolbar keeps its own look, so the 'style' setting isn't used here.
		public function toolbar( $wp_admin_bar ) {
			if ( ! $this->args['toolbar'] || is_admin() || ! $this->can_see() ) {
				return;
			}
			$wp_admin_bar->add_node( array(
				'id'    => 'slim-load-time',
				'title' => '<span class="slim-load-time"></span>',
				'meta'  => array( 'title' => 'Page load time' ),
			) );
		}

		public function footer() {
			if ( ! $this->can_see() ) {
				return;
			}

			if ( $this->args['badge'] ) {
				list( $y, $x ) = explode( '-', $this->args['corner'] );
				// Top corners move down below the admin toolbar when it's showing.
				$offset = 'top' === $y ? 'calc(8px + var(--wp-admin--admin-bar--height, 0px))' : '8px';
				echo $this->label( 'slim-load-time-badge', "position:fixed;{$y}:{$offset};{$x}:8px;z-index:99999;background:#fff;padding:2px 6px;border-radius:3px;" ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in label().
			}

			// The toolbar renders after this, at wp_footer priority 1000, so it's checked here by its settings.
			$toolbar = $this->args['toolbar'] && is_admin_bar_showing();
			if ( ! $this->used && ! $this->args['badge'] && ! $toolbar ) {
				return; // Nothing on this page shows the time, so no script.
			}

			$settings = wp_json_encode( array(
				'metric'   => $this->args['metric'],
				'unit'     => $this->args['unit'],
				'decimals' => $this->args['decimals'],
				'prefix'   => (string) $this->args['prefix'],
			) );

			wp_print_inline_script_tag( "( function ( s ) {
	function show() {
		var nav = window.performance && performance.getEntriesByType ? performance.getEntriesByType( 'navigation' )[0] : null;
		if ( ! nav ) {
			return; // Older browsers: the label stays empty.
		}
		var end = 'dom' === s.metric ? nav.domContentLoadedEventEnd : ( 'ttfb' === s.metric ? nav.responseStart : nav.loadEventEnd );
		if ( ! end ) {
			return;
		}
		var text = s.prefix + ( 'ms' === s.unit ? Math.round( end ) + 'ms' : ( end / 1000 ).toFixed( s.decimals ) + 's' );
		document.querySelectorAll( '.slim-load-time' ).forEach( function ( el ) {
			el.textContent = text;
		} );
	}
	// loadEventEnd is only set after the load event has finished, so wait one more tick.
	if ( 'complete' === document.readyState ) {
		setTimeout( show, 0 );
	} else {
		window.addEventListener( 'load', function () {
			setTimeout( show, 0 );
		} );
	}
} )( {$settings} );" );
		}
	}
}

# Configuration

new Slim_Load_Time( array(
	// WHO sees it: 'everyone', 'logged_in', or a capability such as 'manage_options'
	// (administrators only). Visitors who can't see it don't get the script either.
	'show_to'  => 'manage_options',

	// WHERE, besides the [slim_load_time] shortcode:
	// true puts a small fixed label on every front-end page, no shortcode needed.
	'badge'    => false,
	// Corner for that label: 'bottom-right', 'bottom-left', 'top-right' or 'top-left'.
	'corner'   => 'bottom-right',
	// true adds the time to the admin toolbar on front-end pages.
	'toolbar'  => false,

	// WHAT to time, up to:
	// 'load' = everything loaded (images, scripts and styles)
	// 'dom'  = the HTML is read and ready (DOMContentLoaded), before images finish
	// 'ttfb' = the first byte from the server arrived (time to first byte)
	'metric'   => 'load',

	// HOW it reads: 's' for seconds (1.234s) or 'ms' for milliseconds (1234ms).
	'unit'     => 's',
	// Decimal places when 'unit' is 's'.
	'decimals' => 3,
	// Text before the number. Use '' for none.
	'prefix'   => '⚡️ ',

	// HOW it looks: inline CSS for the label. Use '' to style the .slim-load-time class in your
	// theme's CSS instead. #767676 on white is the lightest grey that meets WCAG AA contrast (4.5:1).
	'style'    => 'font-size:10px;color:#767676;font-family:monospace;white-space:nowrap;',
) );
