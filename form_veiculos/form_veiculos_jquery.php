
function scJQGeneralAdd() {
  scLoadScInput('input:text.sc-js-input');
  scLoadScInput('input:password.sc-js-input');
  scLoadScInput('input:checkbox.sc-js-input');
  scLoadScInput('input:radio.sc-js-input');
  scLoadScInput('select.sc-js-input');
  scLoadScInput('textarea.sc-js-input');

} // scJQGeneralAdd

function scFocusField(sField) {
  var $oField = $('#id_sc_field_' + sField);

  if (0 == $oField.length) {
    $oField = $('input[name=' + sField + ']');
  }

  if (0 == $oField.length && document.F1.elements[sField]) {
    $oField = $(document.F1.elements[sField]);
  }

  if ($("#id_ac_" + sField).length > 0) {
    if ($oField.hasClass("select2-hidden-accessible")) {
      if (false == scSetFocusOnField($oField)) {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
    }
    else {
      if (false == scSetFocusOnField($oField)) {
        if (false == scSetFocusOnField($("#id_ac_" + sField))) {
          setTimeout(function() { scSetFocusOnField($("#id_ac_" + sField)); }, 500);
        }
      }
      else {
        setTimeout(function() { scSetFocusOnField($oField); }, 500);
      }
    }
  }
  else {
    setTimeout(function() { scSetFocusOnField($oField); }, 500);
  }
} // scFocusField

function scSetFocusOnField($oField) {
  if ($oField.length > 0 && $oField[0].offsetHeight > 0 && $oField[0].offsetWidth > 0 && !$oField[0].disabled) {
    $oField[0].focus();
    return true;
  }
  return false;
} // scSetFocusOnField

function scEventControl_init(iSeqRow) {
  scEventControl_data["id_car" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["placa" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["marca" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["modelo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cor" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["ano" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["km" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["renavam" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["grupo_logistica" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["frota" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["vest_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["id_car" + iSeqRow] && scEventControl_data["id_car" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["id_car" + iSeqRow] && scEventControl_data["id_car" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["placa" + iSeqRow] && scEventControl_data["placa" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["placa" + iSeqRow] && scEventControl_data["placa" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["marca" + iSeqRow] && scEventControl_data["marca" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["marca" + iSeqRow] && scEventControl_data["marca" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["modelo" + iSeqRow] && scEventControl_data["modelo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["modelo" + iSeqRow] && scEventControl_data["modelo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cor" + iSeqRow] && scEventControl_data["cor" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cor" + iSeqRow] && scEventControl_data["cor" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["ano" + iSeqRow] && scEventControl_data["ano" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["ano" + iSeqRow] && scEventControl_data["ano" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["km" + iSeqRow] && scEventControl_data["km" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["km" + iSeqRow] && scEventControl_data["km" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["renavam" + iSeqRow] && scEventControl_data["renavam" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["renavam" + iSeqRow] && scEventControl_data["renavam" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["grupo_logistica" + iSeqRow] && scEventControl_data["grupo_logistica" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["grupo_logistica" + iSeqRow] && scEventControl_data["grupo_logistica" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["frota" + iSeqRow] && scEventControl_data["frota" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["frota" + iSeqRow] && scEventControl_data["frota" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["vest_id" + iSeqRow] && scEventControl_data["vest_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["vest_id" + iSeqRow] && scEventControl_data["vest_id" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("frota" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("vest_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  scEventControl_data[fieldName]["change"] = false;
} // scEventControl_onFocus

function scEventControl_onBlur(sFieldName) {
  scEventControl_data[sFieldName]["blur"] = false;
  if (scEventControl_data[sFieldName]["change"]) {
        if (scEventControl_data[sFieldName]["original"] == $("#id_sc_field_" + sFieldName).val() || scEventControl_data[sFieldName]["calculated"] == $("#id_sc_field_" + sFieldName).val()) {
          scEventControl_data[sFieldName]["change"] = false;
        }
  }
} // scEventControl_onBlur

function scEventControl_onChange(sFieldName) {
  scEventControl_data[sFieldName]["change"] = false;
} // scEventControl_onChange

function scEventControl_onAutocomp(sFieldName) {
  scEventControl_data[sFieldName]["autocomp"] = false;
} // scEventControl_onChange

var scEventControl_data = {};

function scJQEventsAdd(iSeqRow) {
  $('#id_sc_field_id_car' + iSeqRow).bind('blur', function() { sc_form_veiculos_id_car_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_veiculos_id_car_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_veiculos_id_car_onfocus(this, iSeqRow) });
  $('#id_sc_field_placa' + iSeqRow).bind('blur', function() { sc_form_veiculos_placa_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_veiculos_placa_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_veiculos_placa_onfocus(this, iSeqRow) });
  $('#id_sc_field_modelo' + iSeqRow).bind('blur', function() { sc_form_veiculos_modelo_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_form_veiculos_modelo_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_form_veiculos_modelo_onfocus(this, iSeqRow) });
  $('#id_sc_field_grupo_logistica' + iSeqRow).bind('blur', function() { sc_form_veiculos_grupo_logistica_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_form_veiculos_grupo_logistica_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_form_veiculos_grupo_logistica_onfocus(this, iSeqRow) });
  $('#id_sc_field_km' + iSeqRow).bind('blur', function() { sc_form_veiculos_km_onblur(this, iSeqRow) })
                                .bind('change', function() { sc_form_veiculos_km_onchange(this, iSeqRow) })
                                .bind('focus', function() { sc_form_veiculos_km_onfocus(this, iSeqRow) });
  $('#id_sc_field_marca' + iSeqRow).bind('blur', function() { sc_form_veiculos_marca_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_veiculos_marca_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_veiculos_marca_onfocus(this, iSeqRow) });
  $('#id_sc_field_ano' + iSeqRow).bind('blur', function() { sc_form_veiculos_ano_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_veiculos_ano_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_veiculos_ano_onfocus(this, iSeqRow) });
  $('#id_sc_field_renavam' + iSeqRow).bind('blur', function() { sc_form_veiculos_renavam_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_veiculos_renavam_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_veiculos_renavam_onfocus(this, iSeqRow) });
  $('#id_sc_field_frota' + iSeqRow).bind('blur', function() { sc_form_veiculos_frota_onblur(this, iSeqRow) })
                                   .bind('change', function() { sc_form_veiculos_frota_onchange(this, iSeqRow) })
                                   .bind('focus', function() { sc_form_veiculos_frota_onfocus(this, iSeqRow) });
  $('#id_sc_field_vest_id' + iSeqRow).bind('blur', function() { sc_form_veiculos_vest_id_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_form_veiculos_vest_id_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_form_veiculos_vest_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_cor' + iSeqRow).bind('blur', function() { sc_form_veiculos_cor_onblur(this, iSeqRow) })
                                 .bind('change', function() { sc_form_veiculos_cor_onchange(this, iSeqRow) })
                                 .bind('focus', function() { sc_form_veiculos_cor_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_form_veiculos_id_car_onblur(oThis, iSeqRow) {
  do_ajax_form_veiculos_validate_id_car();
  scCssBlur(oThis);
}

function sc_form_veiculos_id_car_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_veiculos_id_car_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_veiculos_placa_onblur(oThis, iSeqRow) {
  do_ajax_form_veiculos_validate_placa();
  scCssBlur(oThis);
}

function sc_form_veiculos_placa_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_veiculos_placa_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_veiculos_modelo_onblur(oThis, iSeqRow) {
  do_ajax_form_veiculos_validate_modelo();
  scCssBlur(oThis);
}

function sc_form_veiculos_modelo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_veiculos_modelo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_veiculos_grupo_logistica_onblur(oThis, iSeqRow) {
  do_ajax_form_veiculos_validate_grupo_logistica();
  scCssBlur(oThis);
}

function sc_form_veiculos_grupo_logistica_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_veiculos_grupo_logistica_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_veiculos_km_onblur(oThis, iSeqRow) {
  do_ajax_form_veiculos_validate_km();
  scCssBlur(oThis);
}

function sc_form_veiculos_km_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_veiculos_km_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_veiculos_marca_onblur(oThis, iSeqRow) {
  do_ajax_form_veiculos_validate_marca();
  scCssBlur(oThis);
}

function sc_form_veiculos_marca_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_veiculos_marca_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_veiculos_ano_onblur(oThis, iSeqRow) {
  do_ajax_form_veiculos_validate_ano();
  scCssBlur(oThis);
}

function sc_form_veiculos_ano_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_veiculos_ano_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_veiculos_renavam_onblur(oThis, iSeqRow) {
  do_ajax_form_veiculos_validate_renavam();
  scCssBlur(oThis);
}

function sc_form_veiculos_renavam_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_veiculos_renavam_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_veiculos_frota_onblur(oThis, iSeqRow) {
  do_ajax_form_veiculos_validate_frota();
  scCssBlur(oThis);
}

function sc_form_veiculos_frota_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_veiculos_frota_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_veiculos_vest_id_onblur(oThis, iSeqRow) {
  do_ajax_form_veiculos_validate_vest_id();
  scCssBlur(oThis);
}

function sc_form_veiculos_vest_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_veiculos_vest_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_form_veiculos_cor_onblur(oThis, iSeqRow) {
  do_ajax_form_veiculos_validate_cor();
  scCssBlur(oThis);
}

function sc_form_veiculos_cor_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_form_veiculos_cor_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("id_car", "", status);
	displayChange_field("placa", "", status);
	displayChange_field("marca", "", status);
	displayChange_field("modelo", "", status);
	displayChange_field("cor", "", status);
	displayChange_field("ano", "", status);
	displayChange_field("km", "", status);
	displayChange_field("renavam", "", status);
	displayChange_field("grupo_logistica", "", status);
	displayChange_field("frota", "", status);
	displayChange_field("vest_id", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_id_car(row, status);
	displayChange_field_placa(row, status);
	displayChange_field_marca(row, status);
	displayChange_field_modelo(row, status);
	displayChange_field_cor(row, status);
	displayChange_field_ano(row, status);
	displayChange_field_km(row, status);
	displayChange_field_renavam(row, status);
	displayChange_field_grupo_logistica(row, status);
	displayChange_field_frota(row, status);
	displayChange_field_vest_id(row, status);
}

function displayChange_field(field, row, status) {
	if ("id_car" == field) {
		displayChange_field_id_car(row, status);
	}
	if ("placa" == field) {
		displayChange_field_placa(row, status);
	}
	if ("marca" == field) {
		displayChange_field_marca(row, status);
	}
	if ("modelo" == field) {
		displayChange_field_modelo(row, status);
	}
	if ("cor" == field) {
		displayChange_field_cor(row, status);
	}
	if ("ano" == field) {
		displayChange_field_ano(row, status);
	}
	if ("km" == field) {
		displayChange_field_km(row, status);
	}
	if ("renavam" == field) {
		displayChange_field_renavam(row, status);
	}
	if ("grupo_logistica" == field) {
		displayChange_field_grupo_logistica(row, status);
	}
	if ("frota" == field) {
		displayChange_field_frota(row, status);
	}
	if ("vest_id" == field) {
		displayChange_field_vest_id(row, status);
	}
}

function displayChange_field_id_car(row, status) {
    var fieldId;
}

function displayChange_field_placa(row, status) {
    var fieldId;
}

function displayChange_field_marca(row, status) {
    var fieldId;
}

function displayChange_field_modelo(row, status) {
    var fieldId;
}

function displayChange_field_cor(row, status) {
    var fieldId;
}

function displayChange_field_ano(row, status) {
    var fieldId;
}

function displayChange_field_km(row, status) {
    var fieldId;
}

function displayChange_field_renavam(row, status) {
    var fieldId;
}

function displayChange_field_grupo_logistica(row, status) {
    var fieldId;
}

function displayChange_field_frota(row, status) {
    var fieldId;
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_frota__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_frota" + row).select2("destroy");
		}
		scJQSelect2Add(row, "frota");
	}
}

function displayChange_field_vest_id(row, status) {
    var fieldId;
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_vest_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_vest_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "vest_id");
	}
}

function scRecreateSelect2() {
	displayChange_field_frota("all", "on");
	displayChange_field_vest_id("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_form_veiculos_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(21);
		}
	}
}
function scJQUploadAdd(iSeqRow) {
} // scJQUploadAdd

var api_cache_requests = [];
function ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, hasRun, img_before){
    setTimeout(function(){
        if(img_name == '') return;
        iSeqRow= iSeqRow !== undefined && iSeqRow !== null ? iSeqRow : '';
        var hasVar = p.indexOf('_@NM@_') > -1 || p_cache.indexOf('_@NM@_') > -1 ? true : false;

        p = p.split('_@NM@_');
        $.each(p, function(i,v){
            try{
                p[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p[i] = v;
            }
        });
        p = p.join('');

        p_cache = p_cache.split('_@NM@_');
        $.each(p_cache, function(i,v){
            try{
                p_cache[i] = $('[name='+v+iSeqRow+']').val();
            }
            catch(err){
                p_cache[i] = v;
            }
        });
        p_cache = p_cache.join('');

        img_before = img_before !== undefined ? img_before : $(t).attr('src');
        var str_key_cache = '<?php echo $this->Ini->sc_page; ?>' + img_name+field+p+p_cache;
        if(api_cache_requests[ str_key_cache ] !== undefined && api_cache_requests[ str_key_cache ] !== null){
            if(api_cache_requests[ str_key_cache ] != false){
                do_ajax_check_file(api_cache_requests[ str_key_cache ], field  ,t, iSeqRow);
            }
            return;
        }
        //scAjaxProcOn();
        $(t).attr('src', '<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif');
        api_cache_requests[ str_key_cache ] = false;
        var rs =$.ajax({
                    type: "POST",
                    url: 'index.php?script_case_init=<?php echo $this->Ini->sc_page; ?>',
                    async: true,
                    data:'nmgp_opcao=ajax_check_file&AjaxCheckImg=' + encodeURI(img_name) +'&rsargs='+ field + '&p=' + p + '&p_cache=' + p_cache,
                    success: function (rs) {
                        if(rs.indexOf('</span>') != -1){
                            rs = rs.substr(rs.indexOf('</span>') + 7);
                        }
                        if(rs.indexOf('/') != -1 && rs.indexOf('/') != 0){
                            rs = rs.substr(rs.indexOf('/'));
                        }
                        rs = sc_trim(rs);

                        // if(rs == 0 && hasVar && hasRun === undefined){
                        //     delete window.api_cache_requests[ str_key_cache ];
                        //     ajax_check_file(img_name, field  ,t, p, p_cache, iSeqRow, 1, img_before);
                        //     return;
                        // }
                        window.api_cache_requests[ str_key_cache ] = rs;
                        do_ajax_check_file(rs, field  ,t, iSeqRow)
                        if(rs == 0){
                            delete window.api_cache_requests[ str_key_cache ];

                           // $(t).attr('src',img_before);
                            do_ajax_check_file(img_before+'_@@NM@@_' + img_before, field  ,t, iSeqRow)

                        }


                    }
        });
    },100);
}

function do_ajax_check_file(rs, field  ,t, iSeqRow){
    if (rs != 0) {
        rs_split = rs.split('_@@NM@@_');
        rs_orig = rs_split[0];
        rs2 = rs_split[1];
        try{
            if(!$(t).is('img')){

                if($('#id_read_on_'+field+iSeqRow).length > 0 ){
                                    var usa_read_only = false;

                switch(field){

                }
                     if(usa_read_only && $('a',$('#id_read_on_'+field+iSeqRow)).length == 0){
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'form_veiculos')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
                     }
                }
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href', target.join(','));
                }else{
                    var target = $(t).attr('href').split(',');
                     target[1] = "'"+rs2+"'";
                     $(t).attr('href', target.join(','));
                }
            }else{
                $(t).attr('src', rs2);
                $(t).css('display', '');
                if($('#id_ajax_doc_'+field+iSeqRow+' a').length > 0){
                    var target = $('#id_ajax_doc_'+field+iSeqRow+' a').attr('href').split(',');
                    target[1] = "'"+rs2+"'";
                    $(t).attr('href', target.join(','));
                }else{
                     var t_link = $(t).parent('a');
                     var target = $(t_link).attr('href').split(',');
                     target[0] = "javascript:nm_mostra_img('"+rs_orig+"'";
                     $(t_link).attr('href', target.join(','));
                }

            }
            eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        } catch(err){
                        eval("window.var_ajax_img_"+field+iSeqRow+" = '"+rs_orig+"';");

        }
    }
   /* hasFalseCacheRequest = false;
    $.each(api_cache_requests, function(i,v){
        if(v == false){
            hasFalseCacheRequest = true;
        }
    });
    if(hasFalseCacheRequest == false){
        scAjaxProcOff();
    }*/
}

$(document).ready(function(){
});

function scJQPasswordToggleAdd(seqRow) {
  $(".sc-ui-pwd-toggle-icon" + seqRow).on("click", function() {
    var fieldName = $(this).attr("id").substr(17), fieldObj = $("#id_sc_field_" + fieldName), fieldFA = $("#id_pwd_fa_" + fieldName);
    if ("text" == fieldObj.attr("type")) {
      fieldObj.attr("type", "password");
      fieldFA.attr("class", "fa fa-eye sc-ui-pwd-eye");
    } else {
      fieldObj.attr("type", "text");
      fieldFA.attr("class", "fa fa-eye-slash sc-ui-pwd-eye");
    }
  });
} // scJQPasswordToggleAdd

function scJQSelect2Add(seqRow, specificField) {
  if (null == specificField || "frota" == specificField) {
    scJQSelect2Add_frota(seqRow);
  }
  if (null == specificField || "vest_id" == specificField) {
    scJQSelect2Add_vest_id(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_frota(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_frota_obj" : "#id_sc_field_frota" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_frota_obj',
      dropdownCssClass: 'css_frota_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add

function scJQSelect2Add_vest_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_vest_id_obj" : "#id_sc_field_vest_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_vest_id_obj',
      dropdownCssClass: 'css_vest_id_obj',
      language: {
        noResults: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
        },
        searching: function() {
          return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
        }
      }
    }
  );
} // scJQSelect2Add


function scJQElementsAdd(iLine) {
  scJQEventsAdd(iLine);
  scEventControl_init(iLine);
  scJQUploadAdd(iLine);
  scJQPasswordToggleAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_frota) { displayChange_field_frota(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_vest_id) { displayChange_field_vest_id(iLine, "on"); } }, 150);
} // scJQElementsAdd

function scGetFileExtension(fileName)
{
    fileNameParts = fileName.split(".");

    if (1 === fileNameParts.length || (2 === fileNameParts.length && "" == fileNameParts[0])) {
        return "";
    }

    return fileNameParts.pop().toLowerCase();
}

function scFormatExtensionSizeErrorMsg(errorMsg)
{
    var msgInfo = errorMsg.split("||"), returnMsg = "";

    if ("err_size" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_size'] ?>. <?php echo $this->Ini->Nm_lang['lang_errm_file_size_extension'] ?>".replace("{SC_EXTENSION}", msgInfo[1]).replace("{SC_LIMIT}", msgInfo[2]);
    } else if ("err_extension" == msgInfo[0]) {
        returnMsg = "<?php echo $this->Ini->Nm_lang['lang_errm_file_invl'] ?>";
    }

    return returnMsg;
}

