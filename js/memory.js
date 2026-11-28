var formatMemoryDimmStatus = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        value = col.text();
    value = value == 'empty' ? i18n.t('memory.empty') :
    value = value == 'ok' ? i18n.t('memory.ok') :
    (value === 'unknown' ? i18n.t('unknown') : '');
    col.html(value);
}

// Preserve PHP listing search: typing a memory column name (e.g. dimm_ecc_errors) sets that column to > 0
var memoryColumnSearchFilter = function(colNumber, d){
    if (!d.search.value) {
        return;
    }
    $.each(d.columns, function(index, item){
        if (item.name == 'memory.' + d.search.value) {
            d.columns[index].search.value = '> 0';
        }
    });
}
