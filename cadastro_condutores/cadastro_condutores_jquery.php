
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
  scEventControl_data["cond_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_status" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_nome" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_cargo" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_rg" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_rg_orgao" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_cpf" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_matricula" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["supe_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_email" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["dire_id" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_local_trabalho" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_cnh_numero" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_cnh_registro" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_cnh_categoria" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
  scEventControl_data["cond_cnh_validade" + iSeqRow] = {"blur": false, "change": false, "autocomp": false, "original": "", "calculated": ""};
}

function scEventControl_active(iSeqRow) {
  if (scEventControl_data["cond_id" + iSeqRow] && scEventControl_data["cond_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_id" + iSeqRow] && scEventControl_data["cond_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_status" + iSeqRow] && scEventControl_data["cond_status" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_status" + iSeqRow] && scEventControl_data["cond_status" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_nome" + iSeqRow] && scEventControl_data["cond_nome" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_nome" + iSeqRow] && scEventControl_data["cond_nome" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_cargo" + iSeqRow] && scEventControl_data["cond_cargo" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_cargo" + iSeqRow] && scEventControl_data["cond_cargo" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_rg" + iSeqRow] && scEventControl_data["cond_rg" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_rg" + iSeqRow] && scEventControl_data["cond_rg" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_rg_orgao" + iSeqRow] && scEventControl_data["cond_rg_orgao" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_rg_orgao" + iSeqRow] && scEventControl_data["cond_rg_orgao" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_cpf" + iSeqRow] && scEventControl_data["cond_cpf" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_cpf" + iSeqRow] && scEventControl_data["cond_cpf" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_matricula" + iSeqRow] && scEventControl_data["cond_matricula" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_matricula" + iSeqRow] && scEventControl_data["cond_matricula" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["supe_id" + iSeqRow] && scEventControl_data["supe_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["supe_id" + iSeqRow] && scEventControl_data["supe_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_email" + iSeqRow] && scEventControl_data["cond_email" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_email" + iSeqRow] && scEventControl_data["cond_email" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["dire_id" + iSeqRow] && scEventControl_data["dire_id" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["dire_id" + iSeqRow] && scEventControl_data["dire_id" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_local_trabalho" + iSeqRow] && scEventControl_data["cond_local_trabalho" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_local_trabalho" + iSeqRow] && scEventControl_data["cond_local_trabalho" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_cnh_numero" + iSeqRow] && scEventControl_data["cond_cnh_numero" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_cnh_numero" + iSeqRow] && scEventControl_data["cond_cnh_numero" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_cnh_registro" + iSeqRow] && scEventControl_data["cond_cnh_registro" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_cnh_registro" + iSeqRow] && scEventControl_data["cond_cnh_registro" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_cnh_categoria" + iSeqRow] && scEventControl_data["cond_cnh_categoria" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_cnh_categoria" + iSeqRow] && scEventControl_data["cond_cnh_categoria" + iSeqRow]["change"]) {
    return true;
  }
  if (scEventControl_data["cond_cnh_validade" + iSeqRow] && scEventControl_data["cond_cnh_validade" + iSeqRow]["blur"]) {
    return true;
  }
  if (scEventControl_data["cond_cnh_validade" + iSeqRow] && scEventControl_data["cond_cnh_validade" + iSeqRow]["change"]) {
    return true;
  }
  return false;
} // scEventControl_active

function scEventControl_onFocus(oField, iSeq) {
  var fieldId, fieldName;
  fieldId = $(oField).attr("id");
  fieldName = fieldId.substr(12);
  scEventControl_data[fieldName]["blur"] = true;
  if ("cond_status" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("supe_id" + iSeq == fieldName) {
    scEventControl_data[fieldName]["blur"] = false;
  }
  if ("dire_id" + iSeq == fieldName) {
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
  $('#id_sc_field_cond_id' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_id_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_cadastro_condutores_cond_id_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_cadastro_condutores_cond_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_nome' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_nome_onblur(this, iSeqRow) })
                                       .bind('change', function() { sc_cadastro_condutores_cond_nome_onchange(this, iSeqRow) })
                                       .bind('focus', function() { sc_cadastro_condutores_cond_nome_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_matricula' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_matricula_onblur(this, iSeqRow) })
                                            .bind('change', function() { sc_cadastro_condutores_cond_matricula_onchange(this, iSeqRow) })
                                            .bind('focus', function() { sc_cadastro_condutores_cond_matricula_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_rg' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_rg_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_cadastro_condutores_cond_rg_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_cadastro_condutores_cond_rg_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_rg_orgao' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_rg_orgao_onblur(this, iSeqRow) })
                                           .bind('change', function() { sc_cadastro_condutores_cond_rg_orgao_onchange(this, iSeqRow) })
                                           .bind('focus', function() { sc_cadastro_condutores_cond_rg_orgao_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_cpf' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_cpf_onblur(this, iSeqRow) })
                                      .bind('change', function() { sc_cadastro_condutores_cond_cpf_onchange(this, iSeqRow) })
                                      .bind('focus', function() { sc_cadastro_condutores_cond_cpf_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_cargo' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_cargo_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_cadastro_condutores_cond_cargo_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_cadastro_condutores_cond_cargo_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_email' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_email_onblur(this, iSeqRow) })
                                        .bind('change', function() { sc_cadastro_condutores_cond_email_onchange(this, iSeqRow) })
                                        .bind('focus', function() { sc_cadastro_condutores_cond_email_onfocus(this, iSeqRow) });
  $('#id_sc_field_dire_id' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_dire_id_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_cadastro_condutores_dire_id_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_cadastro_condutores_dire_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_local_trabalho' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_local_trabalho_onblur(this, iSeqRow) })
                                                 .bind('change', function() { sc_cadastro_condutores_cond_local_trabalho_onchange(this, iSeqRow) })
                                                 .bind('focus', function() { sc_cadastro_condutores_cond_local_trabalho_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_cnh_numero' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_cnh_numero_onblur(this, iSeqRow) })
                                             .bind('change', function() { sc_cadastro_condutores_cond_cnh_numero_onchange(this, iSeqRow) })
                                             .bind('focus', function() { sc_cadastro_condutores_cond_cnh_numero_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_cnh_categoria' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_cnh_categoria_onblur(this, iSeqRow) })
                                                .bind('change', function() { sc_cadastro_condutores_cond_cnh_categoria_onchange(this, iSeqRow) })
                                                .bind('focus', function() { sc_cadastro_condutores_cond_cnh_categoria_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_cnh_registro' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_cnh_registro_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_cadastro_condutores_cond_cnh_registro_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_cadastro_condutores_cond_cnh_registro_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_cnh_validade' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_cnh_validade_onblur(this, iSeqRow) })
                                               .bind('change', function() { sc_cadastro_condutores_cond_cnh_validade_onchange(this, iSeqRow) })
                                               .bind('focus', function() { sc_cadastro_condutores_cond_cnh_validade_onfocus(this, iSeqRow) });
  $('#id_sc_field_supe_id' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_supe_id_onblur(this, iSeqRow) })
                                     .bind('change', function() { sc_cadastro_condutores_supe_id_onchange(this, iSeqRow) })
                                     .bind('focus', function() { sc_cadastro_condutores_supe_id_onfocus(this, iSeqRow) });
  $('#id_sc_field_cond_status' + iSeqRow).bind('blur', function() { sc_cadastro_condutores_cond_status_onblur(this, iSeqRow) })
                                         .bind('change', function() { sc_cadastro_condutores_cond_status_onchange(this, iSeqRow) })
                                         .bind('focus', function() { sc_cadastro_condutores_cond_status_onfocus(this, iSeqRow) });
  $('#id_sc_field_user_id_user' + iSeqRow).bind('change', function() { sc_cadastro_condutores_user_id_user_onchange(this, iSeqRow) });
  $('.sc-ui-checkbox-cond_cnh_categoria' + iSeqRow).on('click', function() { scMarkFormAsChanged(); });
} // scJQEventsAdd

function sc_cadastro_condutores_cond_id_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_id();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_nome_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_nome();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_nome_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_nome_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_matricula_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_matricula();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_matricula_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_matricula_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_rg_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_rg();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_rg_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_rg_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_rg_orgao_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_rg_orgao();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_rg_orgao_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_rg_orgao_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_cpf_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_cpf();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_cpf_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_cpf_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_cargo_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_cargo();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_cargo_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_cargo_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_email_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_email();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_email_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_email_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_dire_id_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_dire_id();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_dire_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_dire_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_local_trabalho_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_local_trabalho();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_local_trabalho_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_local_trabalho_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_cnh_numero_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_cnh_numero();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_cnh_numero_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_cnh_numero_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_cnh_categoria_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_cnh_categoria();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_cnh_categoria_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_cnh_categoria_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_cnh_registro_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_cnh_registro();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_cnh_registro_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_cnh_registro_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_cnh_validade_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_cnh_validade();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_cnh_validade_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_cnh_validade_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_supe_id_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_supe_id();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_supe_id_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_supe_id_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_cond_status_onblur(oThis, iSeqRow) {
  do_ajax_cadastro_condutores_validate_cond_status();
  scCssBlur(oThis);
}

function sc_cadastro_condutores_cond_status_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function sc_cadastro_condutores_cond_status_onfocus(oThis, iSeqRow) {
  scEventControl_onFocus(oThis, iSeqRow);
  scCssFocus(oThis);
}

function sc_cadastro_condutores_user_id_user_onchange(oThis, iSeqRow) {
  scMarkFormAsChanged();
}

function displayChange_block(block, status) {
	if ("0" == block) {
		displayChange_block_0(status);
	}
	if ("1" == block) {
		displayChange_block_1(status);
	}
}

function displayChange_block_0(status) {
	displayChange_field("cond_id", "", status);
	displayChange_field("cond_status", "", status);
	displayChange_field("cond_nome", "", status);
	displayChange_field("cond_cargo", "", status);
	displayChange_field("cond_rg", "", status);
	displayChange_field("cond_rg_orgao", "", status);
	displayChange_field("cond_cpf", "", status);
	displayChange_field("cond_matricula", "", status);
	displayChange_field("supe_id", "", status);
	displayChange_field("cond_email", "", status);
	displayChange_field("dire_id", "", status);
	displayChange_field("cond_local_trabalho", "", status);
}

function displayChange_block_1(status) {
	displayChange_field("cond_cnh_numero", "", status);
	displayChange_field("cond_cnh_registro", "", status);
	displayChange_field("cond_cnh_categoria", "", status);
	displayChange_field("cond_cnh_validade", "", status);
}

function displayChange_row(row, status) {
	displayChange_field_cond_id(row, status);
	displayChange_field_cond_status(row, status);
	displayChange_field_cond_nome(row, status);
	displayChange_field_cond_cargo(row, status);
	displayChange_field_cond_rg(row, status);
	displayChange_field_cond_rg_orgao(row, status);
	displayChange_field_cond_cpf(row, status);
	displayChange_field_cond_matricula(row, status);
	displayChange_field_supe_id(row, status);
	displayChange_field_cond_email(row, status);
	displayChange_field_dire_id(row, status);
	displayChange_field_cond_local_trabalho(row, status);
	displayChange_field_cond_cnh_numero(row, status);
	displayChange_field_cond_cnh_registro(row, status);
	displayChange_field_cond_cnh_categoria(row, status);
	displayChange_field_cond_cnh_validade(row, status);
}

function displayChange_field(field, row, status) {
	if ("cond_id" == field) {
		displayChange_field_cond_id(row, status);
	}
	if ("cond_status" == field) {
		displayChange_field_cond_status(row, status);
	}
	if ("cond_nome" == field) {
		displayChange_field_cond_nome(row, status);
	}
	if ("cond_cargo" == field) {
		displayChange_field_cond_cargo(row, status);
	}
	if ("cond_rg" == field) {
		displayChange_field_cond_rg(row, status);
	}
	if ("cond_rg_orgao" == field) {
		displayChange_field_cond_rg_orgao(row, status);
	}
	if ("cond_cpf" == field) {
		displayChange_field_cond_cpf(row, status);
	}
	if ("cond_matricula" == field) {
		displayChange_field_cond_matricula(row, status);
	}
	if ("supe_id" == field) {
		displayChange_field_supe_id(row, status);
	}
	if ("cond_email" == field) {
		displayChange_field_cond_email(row, status);
	}
	if ("dire_id" == field) {
		displayChange_field_dire_id(row, status);
	}
	if ("cond_local_trabalho" == field) {
		displayChange_field_cond_local_trabalho(row, status);
	}
	if ("cond_cnh_numero" == field) {
		displayChange_field_cond_cnh_numero(row, status);
	}
	if ("cond_cnh_registro" == field) {
		displayChange_field_cond_cnh_registro(row, status);
	}
	if ("cond_cnh_categoria" == field) {
		displayChange_field_cond_cnh_categoria(row, status);
	}
	if ("cond_cnh_validade" == field) {
		displayChange_field_cond_cnh_validade(row, status);
	}
}

function displayChange_field_cond_id(row, status) {
    var fieldId;
}

function displayChange_field_cond_status(row, status) {
    var fieldId;
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_cond_status__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_cond_status" + row).select2("destroy");
		}
		scJQSelect2Add(row, "cond_status");
	}
}

function displayChange_field_cond_nome(row, status) {
    var fieldId;
}

function displayChange_field_cond_cargo(row, status) {
    var fieldId;
}

function displayChange_field_cond_rg(row, status) {
    var fieldId;
}

function displayChange_field_cond_rg_orgao(row, status) {
    var fieldId;
}

function displayChange_field_cond_cpf(row, status) {
    var fieldId;
}

function displayChange_field_cond_matricula(row, status) {
    var fieldId;
}

function displayChange_field_supe_id(row, status) {
    var fieldId;
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_supe_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_supe_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "supe_id");
	}
}

function displayChange_field_cond_email(row, status) {
    var fieldId;
}

function displayChange_field_dire_id(row, status) {
    var fieldId;
	if ("on" == status) {
		if ("all" == row) {
			var fieldList = $(".css_dire_id__obj");
			for (var i = 0; i < fieldList.length; i++) {
				$($(fieldList[i]).attr("id")).select2("destroy");
			}
		}
		else {
			$("#id_sc_field_dire_id" + row).select2("destroy");
		}
		scJQSelect2Add(row, "dire_id");
	}
}

function displayChange_field_cond_local_trabalho(row, status) {
    var fieldId;
}

function displayChange_field_cond_cnh_numero(row, status) {
    var fieldId;
}

function displayChange_field_cond_cnh_registro(row, status) {
    var fieldId;
}

function displayChange_field_cond_cnh_categoria(row, status) {
    var fieldId;
}

function displayChange_field_cond_cnh_validade(row, status) {
    var fieldId;
}

function scRecreateSelect2() {
	displayChange_field_cond_status("all", "on");
	displayChange_field_supe_id("all", "on");
	displayChange_field_dire_id("all", "on");
}
function scResetPagesDisplay() {
	$(".sc-form-page").show();
}

function scHidePage(pageNo) {
	$("#id_cadastro_condutores_form" + pageNo).hide();
}

function scCheckNoPageSelected() {
	if (!$(".sc-form-page").filter(".scTabActive").filter(":visible").length) {
		var inactiveTabs = $(".sc-form-page").filter(".scTabInactive").filter(":visible");
		if (inactiveTabs.length) {
			var tabNo = $(inactiveTabs[0]).attr("id").substr(27);
		}
	}
}
var sc_jq_calendar_value = {};

function scJQCalendarAdd(iSeqRow) {
  $("#id_sc_field_cond_cnh_validade" + iSeqRow).datepicker({
    beforeShow: function(input, inst) {
      var $oField = $(this),
          aParts  = $oField.val().split(" "),
          sTime   = "";
      sc_jq_calendar_value["#id_sc_field_cond_cnh_validade" + iSeqRow] = $oField.val();
    },
    onClose: function(dateText, inst) {
      do_ajax_cadastro_condutores_validate_cond_cnh_validade(iSeqRow);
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
    dateFormat: "<?php echo $this->jqueryCalendarDtFormat("" . str_replace(array('/', 'aaaa', $_SESSION['scriptcase']['reg_conf']['date_sep']), array('', 'yyyy', ''), $this->field_config['cond_cnh_validade']['date_format']) . "", "" . $_SESSION['scriptcase']['reg_conf']['date_sep'] . ""); ?>",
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
                         $(t).html("<a href=\"javascript:nm_mostra_doc('0', '"+rs2+"', 'cadastro_condutores')\">"+$('#id_read_on_'+field+iSeqRow).text()+"</a>");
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
  if (null == specificField || "cond_status" == specificField) {
    scJQSelect2Add_cond_status(seqRow);
  }
  if (null == specificField || "supe_id" == specificField) {
    scJQSelect2Add_supe_id(seqRow);
  }
  if (null == specificField || "dire_id" == specificField) {
    scJQSelect2Add_dire_id(seqRow);
  }
} // scJQSelect2Add

function scJQSelect2Add_cond_status(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_cond_status_obj" : "#id_sc_field_cond_status" + seqRow;
  $(elemSelector).select2(
    {
      minimumResultsForSearch: Infinity,
      containerCssClass: 'css_cond_status_obj',
      dropdownCssClass: 'css_cond_status_obj',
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

function scJQSelect2Add_supe_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_supe_id_obj" : "#id_sc_field_supe_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_supe_id_obj',
      dropdownCssClass: 'css_supe_id_obj',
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

function scJQSelect2Add_dire_id(seqRow) {
  var elemSelector = "all" == seqRow ? ".css_dire_id_obj" : "#id_sc_field_dire_id" + seqRow;
  $(elemSelector).select2(
    {
      containerCssClass: 'css_dire_id_obj',
      dropdownCssClass: 'css_dire_id_obj',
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
  setTimeout(function () { if ('function' == typeof displayChange_field_cond_status) { displayChange_field_cond_status(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_supe_id) { displayChange_field_supe_id(iLine, "on"); } }, 150);
  setTimeout(function () { if ('function' == typeof displayChange_field_dire_id) { displayChange_field_dire_id(iLine, "on"); } }, 150);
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

