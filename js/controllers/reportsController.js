/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function setupReport(report) {
    var modes;
    
    modes = {
        close: function () {
            $('#' + report.container).hide();
            $('#' + report.buttons.close).hide();
            $('#' + report.input).hide();
            $('#' + report.alert).hide();
            $('#' + report.success).hide();
            
            $('#' + report.buttons.new).show();
            $('#' + report.buttons.open).show();
        },
        open: function () {
            $('#' + report.buttons.open).hide();
            $('#' + report.buttons.new).hide();
            $('#' + report.input).hide();

            $('#' + report.buttons.close).show();
            $('#' + report.container).show();
            $('.' + report.records).show();
        },
        new: function () {
            $('#' + report.buttons.new).hide();
            $('#' + report.buttons.open).hide();
            $('#' + report.container).show();
            $('#' + report.input).show();
            $('#' + report.buttons.close).show();

            $('.' + report.records).hide();            
        },
        save: function () {
            addRecord(report);
        }
    };
    
    modes.close();
    
    $('#' + report.buttons.open).click(modes.open);
    $('#' + report.buttons.close).click(modes.close);
    $('#' + report.buttons.new).click(modes.new);
    $('#' + report.buttons.save).click(modes.save);
}

function loadReport(report) {
    $.ajax({
        url: report.getURL(),
        type: "post",
        dataType: "json",
        success: function(data, textStatus, jqXHR) {
            var result = JSON.parse(data);
            drawTable(report, result[report.data]);
        },
        error: function(a, b, c) {
            console.log(a, b, c);
        }
    });
}

function addRecord(report) {
    $.ajax({
        url: report.getAddRecordURL(),
        type: "post",
        dataType: "json",
        success: function(data, textStatus, jqXHR) {
            onSuccess(report, data);
        },
        error: function(a, textStatus, c) {
            console.log(a);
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

    row = $('<tr class="' + report.records + '"/>');
    fields = report.fields;
    editBtn = tableBuilder.buttons.edit[0] + (i+1) + tableBuilder.buttons.edit[1];
    deleteBtn = tableBuilder.buttons.remove[0] + (i+1) + tableBuilder.buttons.remove[1];

    $('#' + report.table).append(row);

    for (var i = 0; i<fields.length; i++) {
        row.append($("<td class='"+ cl +"'>" + rowData[fields[i]] + "</td>"));
    }

    row.append($("<td class='"+ cl +"'>" + editBtn + deleteBtn + "</td>"));
}

function buildReport(report) {
    setupReport(report);
    loadReport(report);
}

function onSuccess(report, data) {
    $('#' + report.success).show();
    $('#' + report.success).text(data);
    
    $('#' + report.success).fadeOut(3000);
}

function onError(report, data) {
    $('#' + report.alert).show();
    $('#' + report.alert).text(data);

    $('#' + report.alert).fadeOut(3000);
}