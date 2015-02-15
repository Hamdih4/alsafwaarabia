/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

var oddRowStyle = 'active';

var tableBuilder = {
    buttons: {
        edit: ['<button id="edit-btn-',
            '" type="button" class="btn btn-default" aria-label="Left Align">'+
            '<span class="glyphicon glyphicon glyphicon-edit" aria-hidden="true"> </span></button>'
        ],
        remove: ['<button id="remove-btn-',
            '" type="button" class="btn btn-default" aria-label="Left Align">'+
            '<span class="glyphicon glyphicon glyphicon-remove" aria-hidden="true"> </span></button>'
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
        fields += '<td><input type="text" name="' + report.fields[i] + '" class="form-control" form="' + report.title + '-form"></td>';
    }
        
    view =  '<div class="panel panel-primary">' +
                '<div class="panel-heading lead">' + report.title + '</div>' +
                '<div class="panel-body text-center">' +
                    '<button id="' + report.buttons.open + '" type="button" class="btn btn-default" aria-label="Left Align">' +
                        '<span class="glyphicon glyphicon ' + report.titleIcon +
                        '" aria-hidden="true"> ' + report.title + '</span>' +
                    '</button>' +

                    '<button id="' + report.buttons.new + '" type="button" class="btn btn-default" aria-label="Left Align">' +
                        '<span class="glyphicon glyphicon glyphicon-plus" aria-hidden="true"> New</span>' +
                    '</button>' +

                    '<div id="' + report.alert + '" class="alert alert-danger"></div>' +
                    '<div id="' + report.success + '" class="alert alert-success"></div>' +
                        
                    '<div class="table-responsive" id="' + report.container + '">' +
                        '<table id="' + report.table + '" class="table table-bordered" data-height="299" data-show-refresh="true" data-show-toggle="true" data-show-columns="true" data-search="true" data-select-item-name="toolbar1">' +
                            '<thead>' +
                            '<tr>' +
                                cols +
                                '<th class="text-center info" data-field="Modify" data-radio="true">Edit</th>' +
                            '</tr>' +
                            '</thead>' +
                            '<tr id="' + report.input + '">' +
//                                '<form id="' + report.title + '-form" action="../web-services/add-course.php" method="post" autocomplete="on" />' +
                                fields +
                                '<td class="text-center info" data-field="Modify" data-radio="true">' +
                                    '<button type="button" class="btn btn-default" aria-label="Left Align" id="' + report.buttons.save + '">' +
                                        '<span class="glyphicon glyphicon glyphicon-save" aria-hidden="true"> Save</span>' +
                                    '</button>' +
                                '</td>' +
                                //'</form>' +
                            '</tr>' +
                        '</table>' +
                    '</div>'+

                    '<button id="' + report.buttons.close + '" type="button" class="btn btn-default" aria-label="Left Align">' +
                        '<span class="glyphicon glyphicon glyphicon-remove" aria-hidden="true"> Close</span>' +
                    '</button>' +

                '</div>' +
            '</div>';
    
    $('body').append(view);
}