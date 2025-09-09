<?php /* Used by views/playlist-edit.js */ ?>
<script type="text/html" id="tmpl-brightcove-playlist-edit-video-in-library">
	<li class="attachment brightcove">
		<div class=" js--select-attachment type- subtype- ">
			<div class="thumbnail">
				<# if ( data.images && data.images.thumbnail && data.images.thumbnail.src ) { #>
					<img src="{{data.images.thumbnail.src}}" width="162" height="94">
				<# } else { #>
					<img src="<?php echo esc_url( BRIGHTCOVE_URL . 'images/video-processing-large.png' ); ?>" width="162" height="94">
					<span><?php esc_html_e( 'Processing...', 'brightcove' ); ?></span>
					<# } #>
				<div class="duration">
					<span>{{data.duration}}</span>
				</div>
			</div>
			<div class="bc-info">
				<span class="bc-name">{{data.name}}</span>
				<span class="bc-updated">{{data.updated_at_readable}}</span>
				<span class="row-actions"><span class="add-to-playlist"><a href="#" class="button action"><?php esc_html_e( 'Add to playlist', 'brightcove' ); ?></a></span></span>
			</div>
		</div>
	</li>
</script>
