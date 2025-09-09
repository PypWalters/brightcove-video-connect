<?php /* Admin notice */ ?>
<script type="text/html" id="tmpl-brightcove-badformat-notice">
	<div class="notice error badformat is-dismissible">
		<p>{{ wpbc.str_badformat }} <a href="{{ wpbc.badformat_link }}"><?php esc_html_e( 'the Brightcove Documentation page.', 'brightcove' ); ?></a></p>
		<button type="button" class="badformat notice-dismiss"><span class="screen-reader-text"><?php esc_html_e( 'Dismiss this notice.', 'brightcove' ); ?></span></button>
	</div>
</script>
