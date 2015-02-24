/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function cleanResponse(res) {
    // preserve newlines, etc - use valid JSON
    res = res.replace(/\\n/g, "\\n")
            .replace(/\\'/g, "\\'")
            .replace(/\\"/g, '\\"')
            .replace(/\\&/g, "\\&")
            .replace(/\\r/g, "\\r")
            .replace(/\\t/g, "\\t")
            .replace(/\\b/g, "\\b")
            .replace(/\\f/g, "\\f");
    // remove non-printable and other non-valid JSON chars
    res = res.replace(/[\u0000-\u0019]+/g,"");
    
    return res;
}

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
        email;
    
    email = sessionStorage.email;
    
    if (email) {
        data = {
            email: email
        }
    }
    
    $.ajax({
        url: report.getURL(),
        type: "post",
        dataType: "json",
        data: data,
        success: function(data, textStatus, jqXHR) {
            data = cleanResponse(data);
            var result = JSON.parse(data);
            drawTable(report, result[report.data]);
            onSuccess(report, 'Data Loaded Successfully!');
        },
        error: function(a, b, c) {
            console.log(a, b, c);
            onError(report, a.responseText);
        }
    });
}

function addRecord(report) {
    var data = {},
        field;
    
    for (var i=0; i<report.fields.length; i++) {
        field = report.fields[i];
        data[field] = $('#' + report.title + '-' + field).val();
    }

    $.ajax({
        url: report.getAddRecordURL(),
        type: "post",
        dataType: "json",
        data: data,
        success: function(data, textStatus, jqXHR) {
            onSuccess(report, data);
        },
        error: function(a, textStatus, c) {
            onError(report, a.responseText);
        }
    });
}

function deleteRecord(report, index) {
    var data = {},
        field;
    
    field = report.fields[0];
    data[field] = $('#' + report.title + field + (index + 1)).val();

    $.ajax({
        url: report.getDeleteRecordURL(),
        type: "post",
        dataType: "json",
        data: data,
        success: function(data, textStatus, jqXHR) {
            onSuccess(report, data);
        },
        error: function(a, textStatus, c) {
            onError(report, a.responseText);
        }
    });
}

function editRecord(report, index) {
    var data = {},
        field;

    for (var i=0; i<report.fields.length; i++) {
        field = report.fields[i];
        data[field] = $('#' + report.title + field + (index + 1)).val();
    }

    $.ajax({
        url: report.getEditRecordURL(),
        type: "post",
        dataType: "json",
        data: data,
        success: function(data, textStatus, jqXHR) {
            onSuccess(report, data);
        },
        error: function(a, textStatus, c) {
            onError(report, a.responseText);
        }
    });
}

function drawTable(report, data) {
    var cl = '';

    for (var i = 0; i < data.length; i++) {
        if (i % 2 === 0) {
            cl = '';
        } else {
            cl = oddRowStyle;
        }
        drawRow(report, data[i], cl, i);
    }  
}

function drawRow(report, rowData, cl, index) {
    var row,
        fields,
        editBtn,
        deleteBtn;

    row = $('<tr class="' + report.title + common.records + '"/>');
    fields = report.fields;
    editBtn = tableBuilder.buttons.edit[0] + report.title + common.edit + (index+1) + tableBuilder.buttons.edit[1];
    deleteBtn = tableBuilder.buttons.remove[0] + report.title + common.remove + (index+1) + tableBuilder.buttons.remove[1];

    $('#' + report.title + common.table).append(row);

    for (var i = 0; i<fields.length; i++) {
        row.append($("<td class='"+ cl +"'><input class='text-center' type='text' id='" +
                report.title + fields[i] + (index + 1) +
                "' placeholder='" + rowData[fields[i]] + "'></td>"));
    }

    row.append($("<td class='"+ cl +"'>" + editBtn + deleteBtn + "</td>"));
    
    $('#' + report.title + common.edit + (index + 1)).click(function () {
        var confirmed = confirm("Are you sure you want to save changes to " + report.title +
                " id =(" +  rowData[fields[0]] + ")!");
        if (confirmed) {
            editRecord(report, index);
        }
    });
    
    $('#' + report.title + common.remove + (index + 1)).click(function () {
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