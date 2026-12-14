/**
* Arie Nugraha 2009
* this file need jQuery library
* library to works
*
* Form related functions
*/

/* function to fill select list with AJAX */
var ajaxFillSelect = function(str_handler_file, str_table_name, str_table_fields, str_container_ID) {
    var additionalParams = '';
    if (arguments[4] != undefined) {
        additionalParams = '&keywords=' + arguments[4];
    }

    // fill the select list
    jQuery.ajax({ url: str_handler_file, type: 'POST',
        data: 'tableName=' + str_table_name + '&tableFields=' + str_table_fields + additionalParams,
        success: function(ajaxRespond) { $('#'+str_container_ID).html(ajaxRespond); } });
}

/* AJAX check ID */
var ajaxCheckID = function(str_handler_file, str_table_name, str_ID_fields, str_container_ID, str_input_obj_ID) {
    var inputEl = $('#'+str_input_obj_ID);
    var inputVal = inputEl.val();
    if (inputVal) {
        additionalParams = '&id=' + inputVal;
    } else {
        $('#'+str_container_ID).html('<strong style="color: #f00;">Please supply valid ID!</strong>');
        inputEl.css('background-color','#fc0');
        return;
    }
    // fill the select list
    jQuery.ajax({url: str_handler_file, type: 'POST',
        data: 'tableName=' + str_table_name + '&tableFields=' + str_ID_fields + additionalParams,
        success: function(ajaxRespond) { $('#'+str_container_ID).html(ajaxRespond); } });
}

/* Javasript function to check or uncheck all checkbox element */
var checkAll = function(strFormID, boolUncheck) {
    var formObj = $('#'+strFormID);
    // get all checkbox element
    var chkBoxs = formObj.find('input[type=checkbox]');

    if (!boolUncheck) {
        // check all these checkbox
        chkBoxs.trigger('click');
    } else {
        // check all these checkbox
        chkBoxs.trigger('click');
    }
}

/* function to collect checkbox data and submit form */
var chboxFormSubmit = function(strFormID, strMessage) {
    var formObj = $('#'+strFormID);
    // get all checkbox element
    var chkBoxs = formObj.find('input[type=checkbox]:checked');

    if (chkBoxs.length < 1) {
        alert('No Data Selected!');
        return;
    } else {
        var confirmMsg;
        if (arguments[1] != undefined) {
            confirmMsg = arguments[1];
        } else { confirmMsg = 'Are You SURE to do this action?'; }
        var isConfirm = confirm(confirmMsg);
        if (isConfirm) {
            // submit the form
            formObj[0].submit();
        }
    }
}

/* function to serialize all checkbox element in form */
var serializeChbox = function(strParentID) {
    var serialized = '';
    $('#'+strParentID).find('input[type=checkbox]').each(function() {
        var cbData = this.value;
        if (cbData) { serialized += 'itemID[]='+cbData+'&'; }
    })
    return serialized;
}

/* form submit confirmation */
var confSubmit = function(strFormID, strMsg) {
    strMsg = strMsg.replace(/\'/i, "\'");
    var yesno = confirm(strMsg);
    if (yesno) { $('#'+strFormID).submit(); }
}

/* AJAX drop down autocomplete for OPAC advanced search. */
var jsonToList = function(strURL, strElmntID, strAddParams) {
    var listObj = jQuery('#' + strElmntID + 'List');
    jQuery.ajax({
        url: strURL,
        type: 'POST',
        data: strAddParams,
        dataType: 'json',
        cache: false,
        success: function(ajaxRespond) {
            listObj.empty();
            if (!jQuery.isArray(ajaxRespond) || ajaxRespond.length < 1) {
                listObj.hide();
                return;
            }
            jQuery.each(ajaxRespond, function(index, value) {
                var item = jQuery('<li>');
                var link = jQuery('<button type="button" class="DDlink">').text(value);
                link.on('click', function() {
                    setInputValue(strElmntID, value);
                });
                item.append(link);
                listObj.append(item);
            });
            listObj.show();
        },
        error: function() {
            listObj.empty().hide();
        }
    });
};

/* Set selected autocomplete value. */
var setInputValue = function(strElmntID, strValue) {
    jQuery('#' + strElmntID).val(strValue);
    jQuery('#' + strElmntID + 'List').hide().empty();
};

/* Request and display matching author/subject suggestions. */
var showDropDown = function(strURL, strElmntID, strAddParams) {
    var inputObj = jQuery('#' + strElmntID);
    var inputVal = inputObj.val().replace(/<[^<]+>/g, '');
    var listObj = jQuery('#' + strElmntID + 'List');
    if (inputVal.length < 2) {
        listObj.hide().empty();
        return;
    }

    var inputOffset = inputObj.offset();
    listObj.css({
        position: 'absolute',
        left: inputOffset.left + 'px',
        top: (inputOffset.top + inputObj.outerHeight()) + 'px',
        width: inputObj.outerWidth() + 'px'
    }).empty().append(jQuery('<li>').text('Searching…')).show();

    jsonToList(strURL, strElmntID,
        'inputSearchVal=' + encodeURIComponent(inputVal) + '&' + strAddParams);
};
