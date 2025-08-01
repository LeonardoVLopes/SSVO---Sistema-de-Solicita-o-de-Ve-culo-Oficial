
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
  scEventControl_data["origem" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["destino" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hr_partida" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["hr_chegada" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["odometro_ini" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["odometro_final" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["km_abastecimento" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["acompanhante" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["observacoes" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["origem" + iSeqRow] && scEventControl_data["origem" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["origem" + iSeqRow] && scEventControl_data["origem" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["destino" + iSeqRow] && scEventControl_data["destino" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["destino" + iSeqRow] && scEventControl_data["destino" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hr_partida" + iSeqRow] && scEventControl_data["hr_partida" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hr_partida" + iSeqRow] && scEventControl_data["hr_partida" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["hr_chegada" + iSeqRow] && scEventControl_data["hr_chegada" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["hr_chegada" + iSeqRow] && scEventControl_data["hr_chegada" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["odometro_ini" + iSeqRow] && scEventControl_data["odometro_ini" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["odometro_ini" + iSeqRow] && scEventControl_data["odometro_ini" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["odometro_final" + iSeqRow] && scEventControl_data["odometro_final" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["odometro_final" + iSeqRow] && scEventControl_data["odometro_final" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["km_abastecimento" + iSeqRow] && scEventControl_data["km_abastecimento" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["km_abastecimento" + iSeqRow] && scEventControl_data["km_abastecimento" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["acompanhante" + iSeqRow] && scEventControl_data["acompanhante" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["acompanhante" + iSeqRow] && scEventControl_data["acompanhante" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["observacoes" + iSeqRow] && scEventControl_data["observacoes" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["observacoes" + iSeqRow] && scEventControl_data["observacoes" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("id_cond" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("id_solicitacao" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("id_car" + iSeq == fieldName) {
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
  $('#id_sc_field_id_pdv' + iSeqRow).bind('change', function() { sc_frm_pdv_id_pdv_onchange(this, iSeqRow) });
  $('#id_sc_field_id_cond' + iSeqRow).bind('change', function() { sc_frm_pdv_id_cond_onchange(this, iSeqRow) });
  $('#id_sc_field_id_solicitacao' + iSeqRow).bind('change', function() { sc_frm_pdv_id_solicitacao_onchange(this, iSeqRow) });
  $('#id_sc_field_id_car' + iSeqRow).bind('change', function() { sc_frm_pdv_id_car_onchange(this, iSeqRow) });
  $('#id_sc_field_hr_partida' + iSeqRow).bind('blur', function() { sc_frm_pdv_hr_partida_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_frm_pdv_hr_partida_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_frm_pdv_hr_partida_onfocus(this, iSeqRow) });
  $('#id_sc_field_hr_partida_hora' + iSeqRow).bind('blur', function() { sc_frm_pdv_hr_partida_hora_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_frm_pdv_hr_partida_hora_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_frm_pdv_hr_partida_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_hr_chegada' + iSeqRow).bind('blur', function() { sc_frm_pdv_hr_chegada_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_frm_pdv_hr_chegada_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_frm_pdv_hr_chegada_onfocus(this, iSeqRow) });
  $('#id_sc_field_hr_chegada_hora' + iSeqRow).bind('blur', function() { sc_frm_pdv_hr_chegada_hora_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_frm_pdv_hr_chegada_hora_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_frm_pdv_hr_chegada_hora_onfocus(this, iSeqRow) });
  $('#id_sc_field_odometro_ini' + iSeqRow).bind('blur', function() { sc_frm_pdv_odometro_ini_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_frm_pdv_odometro_ini_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_frm_pdv_odometro_ini_onfocus(this, iSeqRow) });
  $('#id_sc_field_odometro_final' + iSeqRow).bind('blur', function() { sc_frm_pdv_odometro_final_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_frm_pdv_odometro_final_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_frm_pdv_odometro_final_onfocus(this, iSeqRow) });
  $('#id_sc_field_km_abastecimento' + iSeqRow).bind('blur', function() { sc_frm_pdv_km_abastecimento_onblur(this, iSeqRow) })
                                              .bind('change', function() { sc_frm_pdv_km_abastecimento_onchange(this, iSeqRow) })
                                              .bind('focus', function() { sc_frm_pdv_km_abastecimento_onfocus(this, iSeqRow) });
  $('#id_sc_field_origem' + iSeqRow).bind('blur', function() { sc_frm_pdv_origem_onblur(this, iSeqRow) })
                                    .bind('change', function() { sc_frm_pdv_origem_onchange(this, iSeqRow) })
                                    .bind('focus', function() { sc_frm_pdv_origem_onfocus(this, iSeqRow) });
  $('#id_sc_field_destino' + iSeqRow).bind('blur', function() { sc_frm_pdv_destino_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_frm_pdv_destino_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_frm_pdv_destino_onfocus(this, iSeqRow) });
  $('#id_sc_field_acompanhante' + iSeqRow).bind('blur', function() { sc_frm_pdv_acompanhante_onblur(this, iSeqRow) })
                                          .bind('change', function() { sc_frm_pdv_acompanhante_onchange(this, iSeqRow) })
                                          .bind('focus', function() { sc_frm_pdv_acompanhante_onfocus(this, iSeqRow) });
  $('#id_sc_field_data_registro' + iSeqRow).bind('change', function() { sc_frm_pdv_data_registro_onchange(this, iSeqRow) });
  $('#id_sc_field_observacoes' + iSeqRow).bind('blur', function() { sc_frm_pdv_observacoes_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_frm_pdv_observacoes_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_frm_pdv_observacoes_onfocus(this, iSeqRow) });
} // scJQEventsAdd

function sc_frm_pdv_id_pdv_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_id_cond_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_id_solicitacao_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_id_car_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_hr_partida_onblur(oThis, iSeqRow) {
  do_ajax_frm_pdv_validate_hr_partida();
  scCssBlur(oThis);
}

function sc_frm_pdv_hr_partida_hora_onblur(oThis, iSeqRow) {
  do_ajax_frm_pdv_validate_hr_partida();
  scCssBlur(oThis);
}

function sc_frm_pdv_hr_partida_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_hr_partida_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_hr_partida_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_pdv_hr_partida_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_pdv_hr_chegada_onblur(oThis, iSeqRow) {
  do_ajax_frm_pdv_validate_hr_chegada();
  scCssBlur(oThis);
}

function sc_frm_pdv_hr_chegada_hora_onblur(oThis, iSeqRow) {
  do_ajax_frm_pdv_validate_hr_chegada();
  scCssBlur(oThis);
}

function sc_frm_pdv_hr_chegada_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_hr_chegada_hora_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_hr_chegada_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_pdv_hr_chegada_hora_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_pdv_odometro_ini_onblur(oThis, iSeqRow) {
  do_ajax_frm_pdv_validate_odometro_ini();
  scCssBlur(oThis);
}

function sc_frm_pdv_odometro_ini_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_odometro_ini_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_pdv_odometro_final_onblur(oThis, iSeqRow) {
  do_ajax_frm_pdv_validate_odometro_final();
  scCssBlur(oThis);
}

function sc_frm_pdv_odometro_final_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_odometro_final_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_pdv_km_abastecimento_onblur(oThis, iSeqRow) {
  do_ajax_frm_pdv_validate_km_abastecimento();
  scCssBlur(oThis);
}

function sc_frm_pdv_km_abastecimento_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_km_abastecimento_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_pdv_origem_onblur(oThis, iSeqRow) {
  do_ajax_frm_pdv_validate_origem();
  scCssBlur(oThis);
}

function sc_frm_pdv_origem_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_origem_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_pdv_destino_onblur(oThis, iSeqRow) {
  do_ajax_frm_pdv_validate_destino();
  scCssBlur(oThis);
}

function sc_frm_pdv_destino_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_destino_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_pdv_acompanhante_onblur(oThis, iSeqRow) {
  do_ajax_frm_pdv_validate_acompanhante();
  scCssBlur(oThis);
}

function sc_frm_pdv_acompanhante_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_acompanhante_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_frm_pdv_data_registro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_observacoes_onblur(oThis, iSeqRow) {
  do_ajax_frm_pdv_validate_observacoes();
  scCssBlur(oThis);
}

function sc_frm_pdv_observacoes_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_frm_pdv_observacoes_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
	if ("1" == block) {
		displayChange_block_1(status);
	}
	if ("2" == block) {
		displayChange_block_2(status);
	}
	if ("3" == block) {
		displayChange_block_3(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("origem", "", status);
	displayChange_field("destino", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("hr_partida", "", status);
	displayChange_field("hr_chegada", "", status);
}

function displayChange_block_2(status) {
	displayChange_field("odometro_ini", "", status);
	displayChange_field("odometro_final", "", status);
}

function displayChange_block_3(status) {
	displayChange_field("km_abastecimento", "", status);
	displayChange_field("acompanhante", "", status);
	displayChange_field("observacoes", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_origem(row, status);
	displayChange_field_destino(row, status);
	displayChange_field_hr_partida(row, status);
	displayChange_field_hr_chegada(row, status);
	displayChange_field_odometro_ini(row, status);
	displayChange_field_odometro_final(row, status);
	displayChange_field_km_abastecimento(row, status);
	displayChange_field_acompanhante(row, status);
	displayChange_field_observacoes(row, status);
}

function displayChange_field(field, row, status) {
	if ("origem" == field) {
		displayChange_field_origem(row, status);
	}
	if ("destino" == field) {
		displayChange_field_destino(row, status);
	}
	if ("hr_partida" == field) {
		displayChange_field_hr_partida(row, status);
	}
	if ("hr_chegada" == field) {
		displayChange_field_hr_chegada(row, status);
	}
	if ("odometro_ini" == field) {
		displayChange_field_odometro_ini(row, status);
	}
	if ("odometro_final" == field) {
		displayChange_field_odometro_final(row, status);
	}
	if ("km_abastecimento" == field) {
		displayChange_field_km_abastecimento(row, status);
	}
	if ("acompanhante" == field) {
		displayChange_field_acompanhante(row, status);
	}
	if ("observacoes" == field) {
		displayChange_field_observacoes(row, status);
	}
}

function displayChange_field_origem(row, status) {
    var fieldId;
}

function displayChange_field_destino(row, status) {
    var fieldId;
}

function displayChange_field_hr_partida(row, status) {
    var fieldId;
}

function displayChange_field_hr_chegada(row, status) {
    var fieldId;
}

function displayChange_field_odometro_ini(row, status) {
    var fieldId;
}

function displayChange_field_odometro_final(row, status) {
    var fieldId;
}

function displayChange_field_km_abastecimento(row, status) {
    var fieldId;
}

function displayChange_field_acompanhante(row, status) {
    var fieldId;
}

function displayChange_field_observacoes(row, status) {
    var fieldId;
}

function scRecreateSelect2() {
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_frm_pdv_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(15);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_data_registro" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_data_registro" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_frm_pdv_validate_data_registro(iSeqRow);
    },
    showWeek: true,
    numberOfMonths: 1,
    changeMonth: true,
    changeYear: true,
    yearRange: 'c-5:c+5',
    dayNames: ["<?php        echo html_entity_decode($this->Ini->Nm_lang['lang_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);        ?>"],
    dayNamesMin: ["<?php     echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_sund'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_mond'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_tued'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_wend'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_thud'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_frid'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_substr_days_satd'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    monthNames: ["<?php      echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_janu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_febr"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_marc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_apri"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_mayy"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_june"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_july"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_augu"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_sept"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_octo"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_nove"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>","<?php echo html_entity_decode($this->Ini->Nm_lang["lang_mnth_dece"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);      ?>"],
    monthNamesShort: ["<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_janu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_febr'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_marc'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_apri'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_mayy'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_june'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_july'], ENT_COMPAT, $_SESSION['scriptcase']['charset']);   ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_augu'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_sept'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_octo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_nove'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>","<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_mnth_dece'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"],
    weekHeader: "<?php echo html_entity_decode($this->Ini->Nm_lang['lang_shrt_days_sem'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>",
    firstDay: <?php echo $this->jqueryCalendarWeekInit("" . $_SESSION['scriptcase']['reg_conf']['date_week_ini'] . ""); ?>,
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['data_registro']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
    showOtherMonths: true,
    showOn: "button",
<?php
$miniCalendarIcon   = $this->jqueryIconFile('calendar');
$miniCalendarFA     = $this->jqueryFAFile('calendar');
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('' != $miniCalendarIcon) {
?>
    buttonImage: "<?php echo $miniCalendarIcon; ?>",
    buttonImageOnly: true,
<?php
}
elseif ('' != $miniCalendarFA) {
?>
    buttonText: "<?php echo $miniCalendarFA; ?>",
<?php
}
elseif ('' != $miniCalendarButton[0]) {
?>
    buttonText: "<?php echo $miniCalendarButton[0]; ?>",
<?php
}
?>
    currentText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_per_today"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
    closeText: "<?php  echo html_entity_decode($this->Ini->Nm_lang["lang_btns_mess_clse"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]);       ?>",
  });
} // scJQCalendarAdd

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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'frm_pdv')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "id_cond" == specificField) {
    scJQSelect2Add_id_cond(seqRow);
  }
  if (null == specificField || "id_solicitacao" == specificField) {
    scJQSelect2Add_id_solicitacao(seqRow);
  }
  if (null == specificField || "id_car" == specificField) {
    scJQSelect2Add_id_car(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_id_cond(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_id_cond_obj" : "#id_sc_field_id_cond" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_id_cond_obj',
      dropdownCssClass: 'css_id_cond_obj',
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

function scJQSelect2Add_id_solicitacao(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_id_solicitacao_obj" : "#id_sc_field_id_solicitacao" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_id_solicitacao_obj',
      dropdownCssClass: 'css_id_solicitacao_obj',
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

function scJQSelect2Add_id_car(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_id_car_obj" : "#id_sc_field_id_car" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_id_car_obj',
      dropdownCssClass: 'css_id_car_obj',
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
  scJQCalendarAdd(iLine);
  scJQUploadAdd(iLine);
  scJQPasswordToggleAdd(iLine);
  scJQSelect2Add(iLine);
  setTimeout(function () { if ('function' == typeof displayChange_field_id_cond) { displayChange_field_id_cond(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_id_solicitacao) { displayChange_field_id_solicitacao(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_id_car) { displayChange_field_id_car(iLine, "on"); } }, 150);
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

