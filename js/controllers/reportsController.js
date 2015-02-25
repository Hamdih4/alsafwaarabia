/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function setupReport(report) {
    var modes;
    
    modes = {
        close: function () {
            $('#' + report.title + common.container).hide();
            $('#' + report.title + common.menu).hide();
            $('#' + report.title + common.input).hide();
            $('#' + report.title + common.error).hide();
            $('#' + report.title + common.success).hide();
            
            $('#' + report.title + common.new).show();
            $('#' + report.title + common.open).show();
        },
        open: function () {
            $('#' + report.title + common.open).hide();
            $('#' + report.title + common.new).hide();
            $('#' + report.title + common.input).hide();

            $('#' + report.title + common.menu).show();
            $('#' + report.title + common.container).show();
            $('.' + report.title + common.records).show();
        },
        new: function () {
            $('#' + report.title + common.new).hide();
            $('#' + report.title + common.open).hide();
            $('#' + report.title + common.container).show();
            $('#' + report.title + common.input).show();
            $('#' + report.title + common.menu).show();

            $('.' + report.title + common.records).hide();            
        },
        save: function () {
            addRecord(report);
        },
        refresh: function () {
            $('.' + report.title + common.records).remove();
            loadReport(report);
        }
    };
    
    modes.close();
    
    $('#' + report.title + common.open).click(modes.open);
    $('#' + report.title + common.close).click(modes.close);
    $('#' + report.title + common.new).click(modes.new);
    $('#' + report.title + common.save).click(modes.save);
    $('#' + report.title + common.refresh).click(modes.refresh);
}

function loadReport(report) {
    var data,
        email,
        url;
    
    email = sessionStorage.email;
    
    if (email) {
        data = {
            email: email
        };
    }
    
    url = "../web-services/" + report.data + ".php";
  
    function success(data, textStatus, jqXHR) {
        data = AA.json.clean(data);
        var result = JSON.parse(data);
        drawTable(report, result[report.data]);
        onSuccess(report, 'Data Loaded Successfully!');
    }
    
    function error(err) {
        onError(report, err.responseText);
    }
  
    AA.ajax.post(url, data, success, error);
}

function addRecord(report) {
    var data = {},
        title;
    
    data = AA.ajax.getFormData(report.title, report.fields, -1);
    
    title = report.data.substring(0, report.data.length - 1);
                
    function success(data) {
        onSuccess(report, data);
    }
    
    function error(err) {
        onError(report, err.responseText);
    }

    AA.ajax.post('../web-services/add-' + title + '.php', data, success, error);
}

function deleteRecord(report, index) {
    var data = {},
        id,
        title;
    
    id = report.fields[0];
    data[id] = $('#' + report.title + id + (index + 1)).val();

    title = report.data.substring(0, report.data.length - 1);

    function success(data) {
        onSuccess(report, data);
    }
    
    function error(err) {
        onError(report, err.responseText);
    }

    AA.ajax.post('../web-services/delete-' + title + '.php', data, success, error);
}

function editRecord(report, index) {
    var data = {},
        title;

    data = AA.ajax.getFormData(report.title, report.fields, index);
    
    title = report.data.substring(0, report.data.length - 1);
    
    function success(data) {
        onSuccess(report, data);
    }
    
    function error(err) {
        onError(report, err.responseText);
    }
    
    AA.ajax.post('../web-services/edit-' + title + '.php', data, success, error);
}

function drawTable(report, data) {
    var cl = '';

    for (var i = 0; i < data.length; i++) {
        if (i % 2 === 0) {
            cl = '';
        } else {
            cl = AA.report.builder.getOddRowStyle();
        }
        drawRow(report, data[i], cl, i);
    }  
}

function drawRow(report, rowData, cl, index) {
    var row,
        fields,
        editBtn = '',
        deleteBtn = '',
        editBtnId,
        deleteBtnId;

    editBtnId = report.title + common.edit + (index+1);
    deleteBtnId = report.title + common.remove + (index+1);

    row = $(AA.report.builder.createRow(report.title + common.records));
    fields = report.fields;

    editBtn = AA.report.builder.createButton(editBtnId, '', 'glyphicon-edit', 'primary');
    deleteBtn = AA.report.builder.createButton(deleteBtnId, '', 'glyphicon-remove', 'danger');
    
    $('#' + report.title + common.table).append(row);

    for (var i = 0; i<fields.length; i++) {
        var input = AA.report.builder.createInput(report.title + fields[i] + (index + 1), rowData[fields[i]]);
        var cell = AA.report.builder.createCell(cl, input);
        row.append($(cell));
    }

    if ('admin' === AA.app.getType()) {
        row.append($(AA.report.builder.createCell(cl, editBtn + deleteBtn)));
    }

    $('#' + editBtnId).click(function () {
        var confirmed = confirm("Are you sure you want to save changes to " + report.title +
                " id =(" +  rowData[fields[0]] + ")!");
        if (confirmed) {
            editRecord(report, index);
        }
    });
    
    $('#' + deleteBtnId).click(function () {
        var confirmed = confirm("Are you sure you want to delete from " + report.title +
                " id =(" +  rowData[fields[0]] + ")!");
        if (confirmed) {
            deleteRecord(report, index);
        }
    });
}

function buildReport(report) {
    setupReport(report);
    loadReport(report);
}

function onSuccess(report, data) {
    $('#' + report.title + common.success).show();
    $('#' + report.title + common.success).text(data);
    
    setTimeout(function () {
        $('#' + report.title + common.success).fadeOut(3000);
    }, 3000);
}

function onError(report, data) {
    $('#' + report.title + common.error).show();
    $('#' + report.title + common.error).text(data);
    
    setTimeout(function () {
        $('#' + report.title + common.error).fadeOut(3000);
    }, 3000);        
}