jQuery(function($) {
	$.datepicker.regional["es"] = {
        "altFormat": "dd.mm.yy",
        "closeText": "Cerrar",
        "currentText": "Hoy",
        "dateFormat": "dd.mm.yy",
        "dayNames": ["domingo", "lunes", "martes", "miércoles", "jueves", "viernes", "sábado"],
        "dayNamesMin": ["D", "L", "M", "X", "J", "V", "S"],
        "dayNamesShort": ["dom", "lun", "mar", "mié", "jue", "vie", "sáb"],
        "firstDay": 1,
        "monthNames": ["enero", "febrero", "marzo", "abril", "mayo", "junio", "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"],
        "monthNamesShort": ["ene", "feb", "mar", "abr", "may", "jun", "jul", "ago", "sep", "oct", "nov", "dic"],
        "nextText": "Siguiente",
        "prevText": "Anterior"
    };

	$.datepicker.setDefaults($.datepicker.regional["es"]);
});
