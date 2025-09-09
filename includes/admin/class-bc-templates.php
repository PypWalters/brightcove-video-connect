<?php
/**
 * BC_Admin_Settings_Page class file.
 *
 * @package Brightcove_Video_Connect
 */

/**
 * BC_Admin_Settings_Page class
 */
class BC_Admin_Templates {

	/**
	 * Constructor method.
	 */
	public function __construct() {
		add_action( 'admin_footer', array( $this, 'add_templates' ) );
	}

	/**
	 * Adds all templates for Backbone application
	 */
	public function add_templates() {
		global $pagenow;

		// Include all template files
		$template_files = [
			'brightcove-media.php',
			'playlist-edit-video-in-playlist.php',
			'playlist-edit-video-in-library.php',
			'playlist-edit.php',
			'video-edit.php',
			'video-edit-custom-string.php',
			'video-edit-custom-enum.php',
			'video-preview.php',
			'media-modal.php',
			'uploader-container.php',
			'uploader-queued-files.php',
			'pending-upload.php',
			'pending-upload-details.php',
			'uploader-window.php',
			'uploader-inline.php',
			'media-item-grid.php',
			'media-item-list.php',
			'media-item-details-videos.php',
			'media-item-details-videoexperience.php',
			'media-item-details-playlistexperience.php',
			'media-item-details-playlists.php',
			'media-item-details-inpageexperiences.php',
			'media-toolbar.php',
			'badformat-notice.php',
			'mediatype-notice.php',
			'tooltip-notice.php',
			'variants.php'
		];

		foreach ( $template_files as $template_file ) {
			$template_path = __DIR__ . '/templates/' . $template_file;
			if ( file_exists( $template_path ) ) {
				$template_content = file_get_contents( $template_path );
				$template_slug = str_replace( '.php', '', basename( $template_file ) );
				$filtered_template = apply_filters( 'brightcove_template_' . $template_slug, $template_content );
				echo $filtered_template;
			}
		}
	}
}
