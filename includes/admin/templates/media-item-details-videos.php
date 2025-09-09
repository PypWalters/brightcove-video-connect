<?php /* Used by views/media-details.js */ ?>
<script type="text/html" id="tmpl-brightcove-media-item-details-videos">
	<div class="attachment-detail js--select-attachment type-list subtype-{{ data.subtype }} {{ data.orientation }}">
		<div class="thumbnail">
			<# if ( data.images && data.images.poster && data.images.poster.src ) { #>
				<img src="{{ data.images.poster.src }}" class="detail-icon" draggable="false" width="300" height="172"  />
			<# } else { #>
				<img src="<?php echo esc_url( BRIGHTCOVE_URL . 'images/video-processing-large.png' ); ?>" class="detail-icon" draggable="false" width="300" height="172"  />
				<div class="processing"><span><?php esc_html_e( 'Processing...', 'brightcove' ); ?></span></div>
				<# } #>
			<# if ( data.duration ) { #>
				<div class="detail-duration">
					<span>{{ data.duration }}</span>
				</div>
			<# } #>
		</div>

		<div class="media-actions">
			<# if ('preview' === data.detailsMode) { #>
			<button class="button media-button brightcove back"><?php esc_html_e( 'Back', 'brightcove' ); ?></button>
			<# } else { #>
			<# if ( data.images && data.images.thumbnail && data.images.thumbnail.src ) { #>
			<button class="button media-button brightcove edit"><?php esc_html_e( 'Edit', 'brightcove' ); ?></button>
			<button class="button media-button brightcove preview"><?php esc_html_e( 'Preview', 'brightcove' ); ?></button>
			<# } else { #>
			<button class="button media-button brightcove edit" disabled><?php esc_html_e( 'Edit', 'brightcove' ); ?></button>
			<button class="button media-button brightcove preview" disabled><?php esc_html_e( 'Preview', 'brightcove' ); ?></button>
			<# } #>
			<# } #>
		</div>

		<div class="video-info">
			<span class="video-name">{{ data.name }}</span>
		</div>

		<div class="video-details">
			<span class="left-col">
				<?php esc_html_e( 'Source: ', 'brightcove' ); ?>
			</span>
			<span class="right-col">{{ data.account_name }}</span>

			<span class="left-col">
				<?php esc_html_e( 'Video ID: ', 'brightcove' ); ?>
			</span>
			<span class="right-col">{{ data.id }}</span>

			<span class="left-col">
				<?php esc_html_e( 'Video URL: ', 'brightcove' ); ?>
			</span>
			<span class="right-col">
				<a href="https://players.brightcove.net/{{data.account_id}}/default_default/index.html?videoId={{data.id}}">
					https://players.brightcove.net/{{data.account_id}}/default_default/index.html?videoId={{data.id}}
				</a>
			</span>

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
						<# if ( ! player.is_playlist ) { #>
							<option value="{{ player.id }}">{{ player.name }}</option>
						<# } #>
					<# }); #>
				</select>

				<label for="applicationid">
					<?php esc_html_e( 'Application Id: ', 'brightcove' ); ?>
				</label>
				<div class="right-col">
					<input type="text" id="applicationid" name="applicationid">
				</div>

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
				<label for="languagedetection">
					<?php esc_html_e( 'Audio Language Detection: ', 'brightcove' ); ?>
				</label>
				<div class="right-col">
					<input type="checkbox" id="languagedetection" name="language_detection">
				</div>
				<label for="pictureinpicture">
					<?php esc_html_e( 'Enable Picture in Picture: ', 'brightcove' ); ?>
				</label>
				<div class="right-col">
					<input type="checkbox" id="pictureinpicture" name="pictureinpicture">
				</div>
				<label for="embed-style-in-page">
					<?php esc_html_e( 'Embed Style: ', 'brightcove' ); ?>
				</label>
				<div class="right-col">
					<input type="radio" value="in-page" id="embed-style-in-page" checked name="embed-style"><?php esc_html_e( 'JavaScript', 'brightcove' ); ?>
					<input type="radio" value="iframe" id="embed-style-iframe" name="embed-style"><?php esc_html_e( 'iFrame', 'brightcove' ); ?>
				</div>

				<label for="sizing-responsive">
					<?php esc_html_e( 'Sizing: ', 'brightcove' ); ?>
				</label>
				<div class="right-col">
					<input type="radio" value="responsive" id="sizing-responsive" checked name="sizing"><?php esc_html_e( 'Responsive', 'brightcove' ); ?>
					<input type="radio" value="fixed" id="sizing-fixed" name="sizing"><?php esc_html_e( 'Fixed', 'brightcove' ); ?>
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
