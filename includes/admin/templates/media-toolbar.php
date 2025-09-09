<?php /* Used by views/toolbar.js */ ?>
<script type="text/html" id="tmpl-brightcove-media-toolbar">
	<div class="media-toolbar-secondary">
		<label for="brightcove-media-source" class="screen-reader-text"><?php esc_html_e( 'Filter by source', 'brightcove' ); ?></label>
		<select id="brightcove-media-source" class="brightcove-media-source attachment-filters">
			<# _.each(data.accounts, function (account, hash) { #>
			<option value="{{ account.account_id }}"<# if ( data.account === account.account_id ) { #> selected="selected"<# } #> data-hash={{ hash }}>{{ account.account_name }}</option>
			<# }); #>
		</select>

		<# if (data.mediaType === 'videos' || data.mediaType === 'videoexperience') { #>
			<!-- <label for="media-attachment-date-filters" class="screen-reader-text">Filter by date</label>
			<select id="brightcove-media-dates" class="brightcove-media-dates attachment-filters">
				<option value="all">All dates</option>
				<# _.each(data.dates, function (date) { #>
					<option value="{{ date.code }}">{{ date.value }}</option>
					<# }); #>
			</select> -->

			<label for="media-attachment-tags-filters" class="screen-reader-text"><?php esc_html_e( 'Filter by tag', 'brightcove' ); ?></label>
			<select id="media-attachment-tags-filters" class="brightcove-media-tags attachment-filters">
				<option value="all"><?php esc_html_e( 'All tags', 'brightcove' ); ?></option>
				<# _.each(data.tags, function (tagName, tagId) { #>
					<option value="{{ tagId }}">{{ tagName }}</option>
				<# }); #>
			</select>

		<label for="media-attachment-folders-filters" class="screen-reader-text"><?php esc_html_e( 'Filter by folder', 'brightcove' ); ?></label>
		<select id="media-attachment-folders-filters" class="brightcove-media-folders attachment-filters">
			<option value="all"><?php esc_html_e( 'All folders', 'brightcove' ); ?></option>
			<# _.each(data.folders, function (folder, folder_id) { #>
			<option value="{{ folder_id }}" <# if ( data.folder_id === folder_id ) { #>selected<# } #>>
				{{ folder.name }}
			</option>
			<# }); #>
		</select>
		<label for="media-state-filters" class="screen-reader-text"><?php esc_html_e( 'Filter by state', 'brightcove' ); ?></label>
		<select id="media-state-filters" class="brightcove-media-state-filters attachment-filters">
			<?php $default_state = apply_filters( 'brightcove_state_filter', false ); ?>
			<option value="all"><?php esc_html_e( 'All states', 'brightcove' ); ?></option>
			<option <?php selected( $default_state, 'active' ); ?>value="active"><?php esc_html_e( 'Active', 'brightcove' ); ?></option>
			<option <?php selected( $default_state, 'inactive' ); ?> value="inactive"><?php esc_html_e( 'Inactive', 'brightcove' ); ?></option>
		</select>
		<label for="media-label-filters" class="screen-reader-text"><?php esc_html_e( 'Filter by label', 'brightcove' ); ?></label>
		<select id="media-label-filters" class="brightcove-media-labels attachment-filters">
			<option value="all"><?php esc_html_e( 'All Labels', 'brightcove' ); ?></option>
				<# _.each( data.labels, function( label, key ) { #>
				<option value="{{label}}">
				{{label}}
				</option>
				<# }); #>
		</select>
		<# }#>
		<?php if ( in_array( $pagenow, array( 'post.php', 'post-new.php' ), true ) ) : ?>
			<# if( data.mediaType === 'videoexperience' ) { #>
			<div class="notice notice-warning">
				<p>
					<?php esc_html_e( 'Please note that you can create new Experiences only from Brightcove.', 'brightcove' ); ?>
				</p>
			</div>
			<div class="notice notice-warning">
				<p>
					<?php esc_html_e( 'Leave videos unselected for default Experience behavior.', 'brightcove' ); ?>
				</p>
			</div>
			<# } #>

			<# if ( data.mediaType === 'playlistexperience' ) { #>
			<div class="notice notice-warning">
				<p>
					<?php esc_html_e( 'Please note that you can create new Experiences only from Brightcove.', 'brightcove' ); ?>
				</p>
			</div>
			<# } #>

			<# if( data.mediaType === 'playlists' ) { #>
				<div class="notice notice-warning">
					<p>
						<?php esc_html_e( 'Please note that you can create new playlists only from Brightcove.', 'brightcove' ); ?>
					</p>
				</div>
			<# } #>
		<?php endif; ?>
		<# if( data.mediaType === 'playlists' || data.mediaType === 'playlistexperience' ) { #>
			<p>
				<input type="checkbox" name="brightcove-empty-playlists" id="brightcove-empty-playlists" class="brightcove-empty-playlists attachment-filters">
				<label for="brightcove-empty-playlists"><?php esc_html_e( 'Hide Empty Playlists', 'brightcove' ); ?></label>
			</p>
		<# } #>
		<a href="#" class="button media-button button-primary button-large  delete-selected-button hidden" disabled="disabled"><?php esc_html_e( 'Delete Selected', 'brightcove' ); ?></a>
	</div>
	<# if (data.mediaType === 'videos' || data.mediaType === 'playlists') { #>
		<div class="media-toolbar-primary search-form">
			<span class="spinner"></span>
			<label for="media-search-input" class="screen-reader-text"><?php esc_html_e( 'Search Media', 'brightcove' ); ?></label>
			<input type="search" placeholder="<?php esc_attr_e( 'Search', 'brightcove' ); ?>" id="media-search-input" class="search">
			<button class="button-secondary" id="media-search"><?php esc_html_e( 'Search', 'brightcove' ); ?></button>
			<a class="brightcove-toolbar" href="#"><?php esc_html_e( 'help', 'brightcove' ); ?></a>
		</div>
	<# }#>
</script>
