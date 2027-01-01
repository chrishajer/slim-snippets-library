<?php
/**
 * Gravity Forms // Page name merge tags
 *
 * Adds two merge tags for multi-page forms:
 *
 * {source_page_name}  The name of the page the visitor just left.
 * {current_page_name} The name of the page the visitor is going to.
 *
 * They're the named versions of Gravity Forms' {source_page_number} and {current_page_number},
 * made for the Google Analytics Add-On's pagination event parameters, so a report can show
 * "Contact details" instead of "2". The names come from the form's Page Names setting: in the form
 * editor, click the Start Paging field at the top of the form.
 *
 * The tags only mean something while a visitor moves between pages, because the page numbers come
 * from that page change. Anywhere else, such as a notification sent after the form is submitted,
 * they're empty. On a form with one page, they're always empty.
 *
 * {current_page_name} is empty when the visitor submits the form from the last page, because there's
 * no next page. When Next or Previous skips a page hidden by conditional logic, it names the page the
 * visitor actually lands on.
 *
 * No configuration needed: activate the snippet and use the merge tags.
 */
add_filter( 'gform_replace_merge_tags', 'slim_page_name_merge_tags', 10, 7 );

function slim_page_name_merge_tags( $text, $form, $entry, $url_encode, $esc_html, $nl2br, $format ) {

	if ( false === strpos( $text, '{source_page_name}' ) && false === strpos( $text, '{current_page_name}' ) ) {
		return $text;
	}

	// Page names, in page order. Only multi-page forms have them.
	$names = rgars( $form, 'pagination/pages' );
	if ( ! is_array( $names ) || ! class_exists( 'GFFormDisplay' ) ) {
		return str_replace( array( '{source_page_name}', '{current_page_name}' ), '', $text );
	}

	$form_id = (int) rgar( $form, 'id' );

	// Use the page numbers Gravity Forms used for this page change. It stores them while it processes
	// the submission, before gform_post_paging runs. Otherwise, work them out from the submitted form data.
	$submission = rgar( GFFormDisplay::$submission, $form_id );
	$source     = isset( $submission['source_page_number'] ) ? (int) $submission['source_page_number'] : GFFormDisplay::get_source_page( $form_id );
	$current    = isset( $submission['page_number'] )
		? (int) $submission['page_number']
		: (int) GFFormDisplay::get_target_page( $form, $source, GFForms::post( 'gform_field_values' ) );

	// Page numbers start at 1. Page 0 means the form is being submitted from the last page.
	$name_of = function ( $page ) use ( $names ) {
		return ( $page > 0 && isset( $names[ $page - 1 ] ) ) ? (string) $names[ $page - 1 ] : '';
	};

	return str_replace(
		array( '{source_page_name}', '{current_page_name}' ),
		array(
			GFCommon::format_variable_value( $name_of( $source ), $url_encode, $esc_html, $format, $nl2br ),
			GFCommon::format_variable_value( $name_of( $current ), $url_encode, $esc_html, $format, $nl2br ),
		),
		$text
	);
}
