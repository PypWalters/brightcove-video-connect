<?php /* Used by views/media.js */ ?>
<script type="text/html" id="tmpl-brightcove-media-item-list">
	<li class="attachment-preview js--select-attachment type-list subtype-{{ data.subtype }} {{ data.orientation }}">
			{{ data.name }}
			<# if ( data.duration ) { #>
				{{ data.duration }}
			<# } #>
			<# if ( data.updated_at ) { #>
					<em>{{ data.updated_at }}</em>
			<# } #>
	</li>
</script>
