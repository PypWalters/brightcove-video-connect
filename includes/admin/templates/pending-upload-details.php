<?php /* Used by views/upload-details.js */ ?>
<script type="text/html" id="tmpl-brightcove-pending-upload-details">
	<# if (data.uploaded) {
		var disabled = ' disabled';
		var readOnly = ' readonly';
		} #>
	<div class="settings">
	<label class="file-name setting">
		<span class="name"><?php esc_html_e( 'File Name', 'brightcove' ); ?></span>
		<span>{{data.fileName}}</span>
	</label>
	<label class="video-name setting">
		<span class="name"><?php esc_html_e( 'Name', 'brightcove' ); ?></span>
		<input type="text" class="brightcove-name" value="{{data.fileName}}"{{readOnly}} />
	</label>
	<label class="tags setting">
		<span class="name"><?php esc_html_e( 'Tags', 'brightcove' ); ?></span>
		<input type="text" class="brightcove-tags" value="{{data.tags}}"{{readOnly}} />
	</label>
	<label class="account setting">
		<span class="name"><?php esc_html_e( 'Source', 'brightcove' ); ?></span>
		<select id="brightcove-media-source" class="brightcove-media-source"{{disabled}}>
			<# _.each(data.accounts, function (account, hash) {
				if (account.client_id === data.accounts[data.account].client_id) {
					var selected = ' selected';
				} #>

				<option value="{{ hash }}"{{selected}}>{{ account.account_name }}</option>
			<# }); #>
		</select>
	</label>
	</div>
</script>
