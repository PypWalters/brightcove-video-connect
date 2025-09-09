<?php /* Used by views/media-manager.js */ ?>
<script type="text/html" id="tmpl-brightcove-media">
	<?php if ( 'admin.php' === $pagenow ) : ?>
		<div class="brightcove brightcove-notices">
			<# if( data.mediaType === 'playlists' ) { #>
				<div class="notice notice-warning">
					<p>
						<?php esc_html_e( 'Please note that you can create new playlists only from Brightcove.', 'brightcove' ); ?>
					</p>
				</div>
			<# } #>
		</div>
	<?php endif; ?>
	<div id="brightcove-media-frame-router" class="brightcove media-frame-router">
	</div>
	<div class="brightcove-message message hidden"></div>
	<div id="brightcove-media-frame-content" class="brightcove media-frame-content">
		<span id="js-media-loading" class="spinner"></span>
	</div>
	<div class="brightcove media-frame-menu hidden"></div>
	<div class="brightcove media-frame-details"></div>
	<div class="brightcove media-frame-toolbar"></div>
	<div class="brightcove media-frame-uploader"></div>
	<div class="brightcove-uploader"></div>
</script>
