<script type="text/html" id="tmpl-brightcove-video-edit-custom-enum">
	<label class="setting custom">
		<span class="name">{{data.display_name}}</span>
		<select class="brightcove-custom-enum" data-id="{{data.id}}">
			<# _.each(data.enum_values, function (value, index) {
				if (value === data.value) {
				var selected = ' selected';
				} #>

				<option value="{{value}}"{{selected}}>{{value}}</option>
				<# }); #>
		</select>
	</label>
</script>
