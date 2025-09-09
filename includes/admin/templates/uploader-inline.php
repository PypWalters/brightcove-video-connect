<?php /* Used by views/upload-video-manager.js */ ?>
<script type="text/html" id="tmpl-brightcove-uploader-inline">
	<div class="uploader-inline-content">
		<?php if ( is_multisite() && ! is_upload_space_available() ) : ?>
			<h3 class="upload-instructions"><?php esc_html_e( 'Upload Limit Exceeded', 'brightcove' ); ?></h3>
		<?php else : ?>
			<div class="upload-ui">
				<h3 class="upload-instructions drop-instructions"><?php esc_html_e( 'Drop files anywhere to upload', 'brightcove' ); ?></h3>
				<p class="upload-instructions drop-instructions"><?php esc_html_x( 'or', 'Uploader: Drop files here - or - Select Files', 'brightcove' ); ?></p>
				<a href="#" id="brightcove-select-files-button" class="browser button button-hero"><?php esc_html_e( 'Select Files', 'brightcove' ); ?></a>
			</div>

			<div class="upload-inline-status"></div>

			<div class="post-upload-ui">
				<?php
				$max_upload_size = wp_max_upload_size();
				if ( ! $max_upload_size ) {
					$max_upload_size = 0;
				}
				?>

				<p class="max-upload-size">
				<?php
				printf( esc_html__( 'Maximum upload file size: ', 'brightcove' ) . esc_html( size_format( $max_upload_size ) ) . '.' );
				?>
				<br>
				<?php
				esc_html_e( 'Please reference the readme.txt file of this plugin for further information on upload file size limits.', 'brightcove' );
				?>
				</p>

			</div>
		<?php endif; ?>
	</div>
</script>
