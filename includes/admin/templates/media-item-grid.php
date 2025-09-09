<?php /* Used by views/media.js */ ?>
<script type="text/html" id="tmpl-brightcove-media-item-grid">
	<div class="attachment-preview js--select-attachment type-{{ data.type }} subtype-{{ data.subtype }} {{ data.orientation }}">
		<div class="thumbnail">
			<# if ( data.images && data.images.thumbnail && data.images.thumbnail.src ) { #>
				<img src="{{ data.images.thumbnail.src }}" class="icon" draggable="false" width="162" height="94" />
			<# } else { #>
				<# if ( data.video_ids || 'EXPLICIT' !== data.type ) { #>
					<img src="<?php echo esc_url( BRIGHTCOVE_URL . 'images/video-playlist-large.png' ); ?>" class="icon" draggable="false" width="162" height="94"  />
				<# } else { #>
					<img src="<?php echo esc_url( BRIGHTCOVE_URL . 'images/video-processing-large.png' ); ?>" class="icon" draggable="false" width="162" height="94"  />
					<div class="processing"><span></span></div>
				<# } #>
			<# } #>
			<# if ( data.duration ) { #>
				<div class="duration">
					<span>{{ data.duration }}</span>
				</div>
				<# if ( data.folder_id ) { #>
					<div class="brightcove__folder-name brightcove__folder-name-{{data.folder_id}}">
						{{ wpbc.preload.folders[data.folder_id]?.label || wpbc.preload.folders[data.folder_id]?.name }}
					</div>
				<# } #>
			<# } #>
			<# if ( data.video_ids ) { #>
				<div class="video-count">
					<# if ( 'EXPLICIT' === data.type && data.video_ids ) { #>
						<# if ( 1 === data.video_ids.length ) { #>
							<span>1 <?php esc_html_e( 'Video', 'brightcove' ); ?></span>
						<# } else { #>
							<span>{{ data.video_ids.length }} <?php esc_html_e( 'Videos', 'brightcove' ); ?></span>
						<# } #>
					<# } else { #>
						<span class="brightcove-smart-playlist"><?php esc_html_e( 'Smart', 'brightcove' ); ?></span>
					<# } #>
				</div>
			<# } #>
		</div>
		<div class="bc-info">
			<span class="bc-name">{{ data.name }}</span>
			<# if ( data.updated_at_readable ) { #>
				<span class="bc-updated">{{ data.updated_at_readable }}</span>
			<# } #>
		</div>
		<div class="media-actions">
			<button class="button media-button brightcove edit"><?php esc_html_e( 'Edit', 'brightcove' ); ?></button>
			<button class="button media-button brightcove preview"><?php esc_html_e( 'Preview', 'brightcove' ); ?></button>
		</div>
	</div>
</script>
