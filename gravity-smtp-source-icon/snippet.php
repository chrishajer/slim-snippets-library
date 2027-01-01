<?php
/**
 * Gravity SMTP // Custom Icon for an Email Source
 *
 * Gravity SMTP shows an icon next to each source in the Email Activity Digest ("Top Sending
 * Sources") and on the Dashboard. It looks for assets/images/plugin-icons/{source-slug}-92.png
 * in the Gravity SMTP plugin folder and shows a generic plug icon when that file is missing.
 *
 * This snippet copies a PNG from your Media Library into that folder. Gravity SMTP updates
 * replace the plugin folder, so the snippet copies the icon again after each update.
 *
 * Instructions:
 * 1. Go to Email Log, open an email from the plugin, and copy its Source name.
 * 2. Upload a 92 x 92 PNG icon to Media > Add New.
 * 3. Update the Configuration section at the bottom of this snippet.
 */
if ( ! class_exists( 'GSMTP_Custom_Source_Icon' ) ) {

	class GSMTP_Custom_Source_Icon {

		private $args;

		public function __construct( $args = array() ) {

			$this->args = wp_parse_args( $args, array(
				'source_name' => '',
				'icon_url'    => '',
			) );

			// Copy the icon on admin page loads and just before Gravity SMTP builds the digest.
			add_action( 'admin_init', array( $this, 'copy_icon' ) );
			add_action( 'gravitysmtp_cron_gravitysmtp_email_summary', array( $this, 'copy_icon' ), 1 );
		}

		public function copy_icon() {

			if ( ! defined( 'GF_GRAVITY_SMTP_PLUGIN_PATH' ) ) {
				return;
			}

			$slug = $this->get_slug();
			$icon = $this->get_icon_path();

			if ( ! $slug || ! $icon ) {
				return;
			}

			$dir    = trailingslashit( GF_GRAVITY_SMTP_PLUGIN_PATH ) . 'assets/images/plugin-icons/';
			$target = $dir . $slug . '-92.png';

			// Already in place and unchanged.
			if ( file_exists( $target ) && md5_file( $target ) === md5_file( $icon ) ) {
				return;
			}

			if ( is_dir( $dir ) && wp_is_writable( $dir ) ) {
				copy( $icon, $target );
			}
		}

		// The file name Gravity SMTP looks for, without "-92.png". Gravity SMTP builds it from the
		// source name with sanitize_title(), so the snippet does the same.
		private function get_slug() {

			$name = preg_replace( '/(-92)?\.png$/i', '', trim( $this->args['source_name'] ) );

			return sanitize_title( $name );
		}

		// The local path of the icon, which must be a PNG in the uploads folder.
		private function get_icon_path() {

			$uploads = wp_get_upload_dir();
			$base    = preg_replace( '#^https?:#i', '', untrailingslashit( $uploads['baseurl'] ) ) . '/';
			$url     = preg_replace( '#^https?:#i', '', strtok( trim( $this->args['icon_url'] ), '?#' ) );

			if ( 0 !== strpos( $url, $base ) ) {
				return false;
			}

			$root = realpath( $uploads['basedir'] );
			$path = realpath( $uploads['basedir'] . '/' . rawurldecode( substr( $url, strlen( $base ) ) ) );

			if ( ! $root || ! $path || 0 !== strpos( $path, $root . DIRECTORY_SEPARATOR ) ) {
				return false;
			}

			return 'image/png' === wp_get_image_mime( $path ) ? $path : false;
		}
	}
}

# Configuration

new GSMTP_Custom_Source_Icon( array(
	// Required. The source name, copied from Email Log > open an email > Source. Use the full name,
	// not the shortened one in the digest. The icon is saved as my-custom-plugin-92.png.
	'source_name' => 'My Custom Plugin',

	// Required. The URL of your 92 x 92 PNG icon (Media > open the image > Copy URL to clipboard).
	'icon_url'    => 'https://example.com/wp-content/uploads/2026/12/my-custom-plugin-icon.png',
) );
