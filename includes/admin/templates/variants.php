<?php /* Used by views/video-edit.js */ ?>
<script type="text/html" id="tmpl-brightcove-variants">
	<div class="brightcove-variant-details">
		<label class="setting variants">
			<span class="name"><?php esc_html_e( 'Variant', 'brightcove' ); ?></span>
			<select class="brightcove-variant">
				<option value="none">None</option>
				<# _.each(data.variantList, function (variant) { #>
				<option value="{{ variant.language }}" <# if ( variant.language === data.valueSelected ) { #>selected<# } #>>
					{{ variant.language }}
				</option>
				<# }); #>
			</select>
		</label>
		<label class="setting video-name">
			<span class="name"><?php esc_html_e( 'Name', 'brightcove' ); ?></span>
			<input type="text" class="brightcove-name" maxlength="255" value="{{data.name}}" />
			<p class="description"><?php esc_html_e( 'The name is limited to 255 characters.', 'brightcove' ); ?></p>
		</label>
		<label class="setting short-description">
			<span class="name"><?php esc_html_e( 'Description', 'brightcove' ); ?></span>
			<textarea class="brightcove-description" maxlength="250">{{data.description}}</textarea>
			<p class="description"><?php esc_html_e( 'The description is limited to 250 characters.', 'brightcove' ); ?></p>
		</label>
		<label class="setting long-description">
			<span class="name"><?php esc_html_e( 'Long Description', 'brightcove' ); ?></span>
			<textarea class="brightcove-long-description" maxlength="5000">{{data.long_description}}</textarea>
			<p class="description"><?php esc_html_e( 'The long description is limited to 5,000 characters.', 'brightcove' ); ?></p>
		</label>
		<div id="brightcove-custom-fields"></div>
		<div class="brightcove brightcove-buttons">
			<span class="more-actions">
			<span class="spinner hidden"></span>
			<?php
			$screen      = get_current_screen();
			$parent_base = $screen->parent_base;

			if ( 'brightcove' === $parent_base ) {
				?>
				<a href="#" class="button button-secondary button-large media-button brightcove back"><?php esc_html_e( 'Back', 'brightcove' ); ?></a>
				<a href="#" class="button button-primary button-large media-button brightcove save-sync"><?php esc_html_e( 'Save and Sync Changes', 'brightcove' ); ?></a>
			<?php } ?>
		</span>
		</div>
	</div>
</script>
