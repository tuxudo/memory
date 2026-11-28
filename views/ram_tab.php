<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/memory/memory" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<h2><i class="fa fa-memory"></i> <span data-i18n="memory.clienttab_ram"></span></h2>  
<div id="ram-content"></div>

<script>
$(document).on('appReady', function(){
	$.getJSON(appUrl + '/module/memory/get_ram_data/' + serialNumber, function(data){
		// Set count of memory devices
		var skipThese = ['name'];
        var memorycapacity = 0
        var ramSections = [];

		$.each(data, function(i,d){

			// Generate rows from data
			var rows = ''
			var inforows = ''

			for (var prop in d){
				// Skip skipThese
				if(skipThese.indexOf(prop) == -1){
                    // Blank empty rows
                    if(d[prop] == '' || d[prop] == null){
                        rows = rows
                    }
                    else if(prop == 'global_ecc_state' && d[prop] == 1){
					   inforows = inforows + '<tr><th>'+i18n.t('memory.'+prop)+'</th><td>'+i18n.t('memory.ecc_enabled')+'</td></tr>';
                    }
					else if(prop == 'global_ecc_state' && d[prop] == 0){
					   inforows = inforows + '<tr><th>'+i18n.t('memory.'+prop)+'</th><td>'+i18n.t('memory.ecc_disabled')+'</td></tr>';
                    }
					else if(prop == 'global_ecc_state' && d[prop] == 2){
					   inforows = inforows + '<tr><th>'+i18n.t('memory.'+prop)+'</th><td>'+i18n.t('memory.ecc_errors')+'</td></tr>';
                    }
                    else if(prop == 'is_memory_upgradeable' && d[prop] == 1){
					   inforows = inforows + '<tr><th>'+i18n.t('memory.'+prop)+'</th><td>'+i18n.t('yes')+'</td></tr>';
                    }
                    else if(prop == 'is_memory_upgradeable' && d[prop] == 0){
					   inforows = inforows + '<tr><th>'+i18n.t('memory.'+prop)+'</th><td>'+i18n.t('no')+'</td></tr>';
                    }
                    else if(prop == 'dimm_size'){
					   rows = rows + '<tr><th>'+i18n.t('memory.'+prop)+'</th><td>'+d[prop]+'</td></tr>';
					   if(d[prop].indexOf("GB") !== -1){
					        memorycapacity = memorycapacity + +d[prop].replace(/\D/g,'');
					   }                 
                    }
                    else if(prop == 'dimm_status' && d[prop] == "empty"){
					   rows = rows + '<tr><th>'+i18n.t('memory.'+prop)+'</th><td>'+i18n.t('memory.empty')+'</td></tr>';
                    }
                    else if(prop == 'dimm_status' && d[prop] == "ok"){
					   rows = rows + '<tr><th>'+i18n.t('memory.'+prop)+'</th><td>'+i18n.t('memory.ok')+'</td></tr>';
                    }
                    else if(prop == 'dimm_status' && d[prop] == "unknown"){
					   rows = rows + '<tr><th>'+i18n.t('memory.'+prop)+'</th><td>'+i18n.t('unknown')+'</td></tr>';
                    }
                    else {
                        rows = rows + '<tr><th>'+i18n.t('memory.'+prop)+'</th><td>'+d[prop]+'</td></tr>';
					}
				}
			}
            
            ramSections.push(
                '<div style="max-width:450px;"><table class="table table-striped table-condensed"><tbody>' + inforows + '</tbody></table></div>' +
                '<h4><i class="fa fa-memory"></i> ' + d.name + '</h4>' +
                '<div style="max-width:450px;"><table class="table table-striped table-condensed"><tbody>' + rows + '</tbody></table></div>'
            );
		})

        $('#ram-cnt').text(memorycapacity+" GB");
        $('#ram-content').html(ramSections.join(''));
	});
});
</script>
