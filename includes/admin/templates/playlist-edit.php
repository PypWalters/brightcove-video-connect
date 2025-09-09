<?php /* Used by views/playlist-edit.js */ ?>
<script type="text/html" id="tmpl-brightcove-playlist-edit">
	<div class="settings">
		<label class="playlist-name">
			<span class="name"><?php esc_html_e( 'Playlist Name', 'brightcove' ); ?></span>
			<input type="text" class="brightcove-name" value="{{data.name}}" />
			<a href="#" class="button button-primary button-large media-button brightcove playlist-back"><?php esc_html_e( 'Back', 'brightcove' ); ?></a>
			<span class="spinner is-active"></span>
		</label>
	</div>

	<div class="playlist-videos-list">
		<h2><?php esc_html_e( 'Playlist videos', 'brightcove' ); ?></h2>
		<ul class="existing-videos"></ul>
	</div>

	<div class="playlist-add-videos-list">
		<h2><?php esc_html_e( 'Video search', 'brightcove' ); ?></h2>
		<ul class="library-videos"></ul>
	</div>
</script>
