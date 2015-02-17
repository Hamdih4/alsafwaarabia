/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

var oddRowStyle = 'active';

var tableBuilder = {
    buttons: {
        edit: ['<div class="btn-group" role="group"><button id="',
            '" type="button" class="btn btn-primary"  aria-label="Left Align">'+
            '<span class="glyphicon glyphicon glyphicon-edit" aria-hidden="true"> </span></button>'
        ],
        remove: ['<button id="',
            '" type="button" class="btn btn-danger" aria-label="Left Align">'+
            '<span class="glyphicon glyphicon glyphicon-remove" aria-hidden="true"> </span></button></div>'
        ]
    }
};

function buildReportView (report) {
    
    var cols,
        fields,
        view;
    
    cols = '';
    fields = '';
    
    for (var i=0; i < report.cols.length; i++) {
        cols += '<th class="text-center info" data-field="' + report.fields[i] + '" data-radio="true">' + report.cols[i] + '</th>';
        fields += '<td><input type="text" id="' + report.title + '-' + report.fields[i] + '"  class="form-control"></td>';
    }
        
    view =  
        '<div class="panel panel-primary">' +
            '<div class="panel-heading lead">' + report.title + '</div>' +
            '<div class="panel-body text-center">' +

                '<div class="row btn-group" role="group">' +
                
                    '<button id="' + report.title + common.open + '" type="button" class="btn btn-default" aria-label="Left Align">' +
                        '<span class="glyphicon glyphicon ' + report.titleIcon +
                        '" aria-hidden="true"> ' + report.title + '</span>' +
                    '</button>' +

                    '<button id="' + report.title + common.new + '" type="button" class="btn btn-warning" aria-label="Left Align">' +
                        '<span class="glyphicon glyphicon glyphicon-plus" aria-hidden="true"> New</span>' +
                    '</button>' +
                
                '</div>' +
                
                '<div class="row">&nbsp;</div>' +
                
                '<div id="' + report.title + common.error + '" class="alert alert-danger"></div>' +
                '<div id="' + report.title + common.success + '" class="alert alert-success"></div>' +

                '<div class="table-responsive" id="' + report.title + common.container + '">' +
                    '<table id="' + report.title + common.table + '" class="table table-bordered" data-height="299" data-show-refresh="true" data-show-toggle="true" data-show-columns="true" data-search="true" data-select-item-name="toolbar1">' +
                        '<thead>' +
                        '<tr>' +
                            cols +
                            '<th class="text-center info" data-field="Modify" data-radio="true">Edit</th>' +
                        '</tr>' +
                        '</thead>' +
                        '<tr id="' + report.title + common.input + '">' +
                            fields +
                            '<td class="text-center info" data-field="Modify" data-radio="true">' +
                                '<button type="button" class="btn btn-success" aria-label="Left Align" id="' + report.title + common.save + '">' +
                                    '<span class="glyphicon glyphicon glyphicon-save" aria-hidden="true"> Save</span>' +
                                '</button>' +
                            '</td>' +
                        '</tr>' +
                    '</table>' +
                '</div>'+
                
                '<div class="row btn-group" role="group" id="' + report.title + common.menu + '">' +
                
                    '<button id="' + report.title + common.close + '" type="button" class="btn btn-default" aria-label="Left Align">' +
                        '<span class="glyphicon glyphicon glyphicon-remove" aria-hidden="true"> Close</span>' +
                    '</button>' +

                    '<button id="' + report.title + common.left + '" type="button" class="btn btn-warning" aria-label="Left Align">' +
                        '<span class="glyphicon glyphicon glyphicon-triangle-left" aria-hidden="true"> </span>' +
                    '</button>' +

                    '<button id="' + report.title + common.first + '" type="button" class="btn btn-default" aria-label="Left Align">' +
                        '1' +
                    '</button>' +

                    '<button id="' + report.title + common.last + '" type="button" class="btn btn-default" aria-label="Left Align">' +
                        '2' +
                    '</button>' +

                    '<button id="' + report.title + common.right + '" type="button" class="btn btn-warning" aria-label="Left Align">' +
                        '<span class="glyphicon glyphicon glyphicon-triangle-right" aria-hidden="true"> </span>' +
                    '</button>' +
                
                    '<button id="' + report.title + common.refresh + '" type="button" class="btn btn-primary" aria-label="Left Align">' +
                        '<span class="glyphicon glyphicon glyphicon-refresh" aria-hidden="true"> </span>' +
                    '</button>' +
                
                '</div>' +

            '</div>' +
        '</div>';
    
    $('body').append(view);
}