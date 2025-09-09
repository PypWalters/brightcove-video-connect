<?php /* Used by views/media-details.js */ ?>
<script type="text/html" id="tmpl-brightcove-media-item-details-playlists">
	<div class="attachment-detail js--select-attachment type-list subtype-{{ data.subtype }} {{ data.orientation }}">
		<div class="thumbnail">
			<# if ( data.images && data.images.poster && data.images.poster.src ) { #>
				<img src="{{ data.images.poster.src }}" class="detail-icon" draggable="false" width="300" height="172" />
			<# } else { #>
				<img src="<?php echo esc_url( BRIGHTCOVE_URL . 'images/video-playlist-large.png' ); ?>" class="detail-icon" draggable="false" width="300" height="172"  />
			<# } #>
			<# if ( data.video_ids ) { #>
				<div class="detail-video-count">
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

		<# if ('EXPLICIT' === data.type) { #>
		<div class="media-actions clear">
			<a href="#" class="button media-button brightcove edit"><?php esc_html_e( 'Edit', 'brightcove' ); ?></a>
		</div>
		<# } #>

		<div class="playlist-info">
			<span class="playlist-name">{{ data.name }}</span>
		</div>

		<div class="playlist-details">
			<span class="left-col">
				<?php esc_html_e( 'Playlist ID: ', 'brightcove' ); ?>
			</span>
			<span class="data">{{ data.id }}</span>

			<span class="left-col"><?php esc_html_e( 'Account Name: ', 'brightcove' ); ?></span><span class="right-col">{{ data.account_name }}</span>
			<span class="left-col"><?php esc_html_e( 'Created At: ', 'brightcove' ); ?></span><span class="right-col">{{ data.created_at_readable }}</span>
			<span class="left-col"><?php esc_html_e( 'Updated At: ', 'brightcove' ); ?></span><span class="right-col">{{ data.updated_at_readable }}</span>
			<span class="left-col"><?php esc_html_e( 'Playlist Type: ', 'brightcove' ); ?></span><span class="right-col">{{ data.type }}</span>

			<?php
			$screen      = get_current_screen();
			$parent_base = $screen->parent_base;

			if ( 'edit' === $parent_base ) :
				?>

				<label for="video-player">
					<?php esc_html_e( 'Video Player: ', 'brightcove' ); ?>
				</label>
				<select name="video-player" id="video-player" class="right-col">
					<# _.each( wpbc.players[data.account_id], function ( player ) { #>
						<# if ( player.is_playlist ) { #>
							<option value="{{ player.id }}">{{ player.name }}</option>
						<# } #>
					<# }); #>
				</select>

				<label for="autoplay">
					<?php esc_html_e( 'Autoplay: ', 'brightcove' ); ?>
				</label>
				<div class="right-col">
					<input type="checkbox" id="autoplay" name="autoplay">
				</div>

				<label for="mute">
					<?php esc_html_e( 'Mute: ', 'brightcove' ); ?>
				</label>
				<div class="right-col">
					<input type="checkbox" id="mute" name="mute">
				</div>

				<label for="playsinline">
					<?php esc_html_e( 'Plays in line: ', 'brightcove' ); ?>
				</label>
				<div class="right-col">
					<input type="checkbox" id="playsinline" name="playsinline">
				</div>

				<label>
					<?php esc_html_e( 'Embed Style: ', 'brightcove' ); ?>
				</label>
				<div class="right-col">
					<input type="radio" value="iframe" name="embed-style"><?php esc_html_e( 'iFrame', 'brightcove' ); ?>
				</div>

				<label>
					&nbsp;
				</label>
				<div class="right-col">
					<input type="radio" value="in-page-horizontal" name="embed-style"><?php esc_html_e( 'JavaScript Horizontal', 'brightcove' ); ?>
				</div>

				<label>
					&nbsp;
				</label>
				<div class="right-col">
					<input type="radio" value="in-page-vertical" checked name="embed-style"><?php esc_html_e( 'JavaScript Vertical', 'brightcove' ); ?>
				</div>

				<label for="sizing-responsive">
					<?php esc_html_e( 'Sizing: ', 'brightcove' ); ?>
				</label>
				<div class="right-col">
					<input type="radio" value="responsive" id="sizing-responsive" disabled="true" name="sizing"><?php esc_html_e( 'Responsive', 'brightcove' ); ?>
					<input type="radio" value="fixed" id="sizing-fixed" checked disabled="true" name="sizing"><?php esc_html_e( 'Fixed', 'brightcove' ); ?>
				</div>

				<label for="aspect-ratio">
					<?php esc_html_e( 'Aspect Ratio: ', 'brightcove' ); ?>
				</label>
				<select class="right-col" name="aspect-ratio" id="aspect-ratio">
					<option value="16:9">16:9</option>
					<option value="4:3">4:3</option>
					<option value="custom"><?php esc_html_e( 'Custom', 'brightcove' ); ?></option>
				</select>

				<label for="width">
					<?php esc_html_e( 'Width: ', 'brightcove' ); ?>
				</label>
				<input type="number" name="width" id="width" size="5" value="<?php echo intval( get_option( 'bc_default_player_width', 640 ) ); ?>" class="right-col">

				<label for="height">
					<?php esc_html_e( 'Height: ', 'brightcove' ); ?>
				</label>
				<input type="number" name="height" id="height" class="right-col" value="360" size="5" readonly>

				<label for="generate-shortcode">
					<?php esc_html_e( 'Shortcode', 'brightcove' ); ?>
				</label>
				<select name="generate-shortcode" id="generate-shortcode" class="right-col">
					<option value="autogenerate"><?php esc_html_e( 'Auto generate', 'brightcove' ); ?></option>
					<option value="manual"><?php esc_html_e( 'Manual', 'brightcove' ); ?></option>
				</select>

				<textarea class="clear" name="shortcode" id="shortcode" cols="40" rows="8" readonly></textarea>

			<?php endif; ?>
		</div>
	</div>
</script>
