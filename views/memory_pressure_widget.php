<div class="col-lg-4 col-md-6">
	<div class="panel panel-default" id="memory-pressure-widget">
		<div class="panel-heading" data-toggle="tooltip" data-placement="top" data-container="body" title="Clients by memory pressure. Green &lt; 50%, orange 50–79%, red 80%+.">
			<h3 class="panel-title"><i class="fa fa-area-chart"></i>
			    <span data-i18n="memory.memorypressure"></span>
			    <list-link data-url="/show/listing/memory/memory"></list-link>
			</h3>
		</div>
		<div class="list-group scroll-box"></div>
	</div><!-- /panel -->
</div><!-- /col -->

<script>
$(document).on('appReady', function() {
	$('#memory-pressure-widget [data-toggle="tooltip"]').tooltip({
		placement: 'top',
		container: 'body'
	});
});

$(document).on('appUpdate', function(e, lang) {
	
	var box = $('#memory-pressure-widget div.scroll-box');

	function asPercent(value) {
		var n = parseInt(value, 10);
		return isNaN(n) ? 0 : n;
	}

	// Match memory listing/tab: success &lt; 50, warning 50–79, danger 80+.
	// Use badge.alert-* so theme overrides (Bootswatch/custom) apply.
	function pressureBadgeClass(pressure) {
		if (pressure >= 80) {
			return 'alert-danger';
		}
		if (pressure >= 50) {
			return 'alert-warning';
		}
		return 'alert-success';
	}
	
	$.getJSON( appUrl + '/module/memory/memory_pressure_widget', function( data ) {
		
		box.empty();
		if(data.length){
			$.each(data, function(i,d){
				var pressure = asPercent(d.memorypressure);
				var $badge = $('<span>')
					.addClass('badge pull-right ' + pressureBadgeClass(pressure))
					.text(pressure + '%');

				box.append(
					$('<a>')
						.attr('href', appUrl + '/show/listing/memory/memory/#' + mr.listingPhraseHash(d.computer_name || ''))
						.addClass('list-group-item')
						.text(String(d.computer_name || ''))
						.append($badge)
				);
			});
		}
		else{
			box.append('<span class="list-group-item">'+i18n.t('no_data')+'</span>');
		}
	});
});	
</script>
