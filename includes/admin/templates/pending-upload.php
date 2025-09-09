<?php /* Used by views/upload.js */ ?>
<script type="text/html" id="tmpl-brightcove-pending-upload">
	<td>{{data.fileName}}</td>
	<td>{{data.size}}</td>
	<td>{{data.accountName}}</td>
	<td>
		<# if (data.percent > 0 || data.activeUpload) #>
			<progress value="{{data.percent}}" max="100">{{data.percent}} %</progress>
	</td>
</script>
