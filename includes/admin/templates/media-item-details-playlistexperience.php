<?php /* Used by views/media-details.js */ ?>
<script type="text/html" id="tmpl-brightcove-media-item-details-playlistexperience">
	<div class="attachment-detail js--select-attachment type-list subtype-{{ data.subtype }} {{ data.orientation }}">
		<div class="video-details experience-details">
			<span class="left-col">
				<?php esc_html_e( 'Source: ', 'brightcove' ); ?>
			</span>
			<span class="right-col">{{ data.account_name }}</span>

			<span class="left-col">
				<?php esc_html_e( 'Playlist ID: ', 'brightcove' ); ?>
			</span>
			<textarea class="clear" cols="40" rows="1" readonly>{{ data.id }}</textarea>

			<?php
			$screen      = get_current_screen();
			$parent_base = $screen->parent_base;

			if ( 'edit' === $parent_base ) :
				?>

				<label for="video-player" class="experiencelabel">
					<?php esc_html_e( 'Experience Player: ', 'brightcove' ); ?>
				</label>
				<div class="clear">
					<select name="video-player" id="video-player" class="experienceplayer">
						<# if ( 'undefined' !== typeof wpbc.experiences[data.account_id] ){ #>
							<# _.each( wpbc.experiences[data.account_id].items, function ( experience ) { #>
							<option value="{{ experience.id }}">{{ experience.name }}</option>
							<# }); #>
						<# } #>
					</select>
				</div>

				<label for="embed-style-in-page">
					<?php esc_html_e( 'Embed Style: ', 'brightcove' ); ?>
				</label>
				<div class="right-col">
					<input type="radio" value="in-page" id="embed-style-in-page" checked name="embed-style"><?php esc_html_e( 'JavaScript', 'brightcove' ); ?>
					<input type="radio" value="iframe" id="embed-style-iframe" name="embed-style"><?php esc_html_e( 'iFrame', 'brightcove' ); ?>
				</div>

				<label for="sizing-responsive" class="embed-sizing-div">
					<?php esc_html_e( 'Sizing: ', 'brightcove' ); ?>
				</label>
				<div class="right-col embed-sizing-div">
					<input type="radio" value="responsive" id="sizing-responsive" checked name="sizing"><?php esc_html_e( 'Responsive', 'brightcove' ); ?>
					<input type="radio" value="fixed" id="sizing-fixed" name="sizing"><?php esc_html_e( 'Fixed', 'brightcove' ); ?>
				</div>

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
