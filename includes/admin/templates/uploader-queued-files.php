<?php /* Used by views/upload-video-manager.js */ ?>
<script type="text/html" id="tmpl-brightcove-uploader-queued-files">
	<div class="brightcove-messages"></div>
	<div class="brightcove-upload-queued-files">
		<div class="pending-uploads">
			<table class="wp-list-table widefat">
				<thead>
					<tr>
					<th><?php esc_html_e( 'File Name', 'brightcove' ); ?></th>
					<th><?php esc_html_e( 'Size', 'brightcove' ); ?></th>
					<th><?php esc_html_e( 'Source', 'brightcove' ); ?></th>
					<th><?php esc_html_e( 'Progress', 'brightcove' ); ?></th>
					</tr>
				</thead>
				<tbody class="brightcove-pending-uploads">
				</tbody>
			</table>
			<br>
			<button class="brightcove-start-upload button action button-primary button-large"><?php esc_html_e( 'Start Upload', 'brightcove' ); ?></button>
		</div>
	</div>
</script>
