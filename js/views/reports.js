/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

function buildReportView (report) {
    
    var fields = '',
        view,
        add = '';
    
    for (var i=0; i < report.records.length; i++) {
        fields += '<td><input type="text" id="' + report.title + '-' + report.records[i] + '"  class="form-control"></td>';
    }
    
    if ('admin' === AA.app.getType()) {
       add =  AA.report.builder.createButton(report.title + common.new, 'New', 'glyphicon-plus', 'warning');
    }
        
    view =  
        '<div class="panel panel-primary">' +
            '<div class="panel-heading lead">' + report.title + '</div>' +
            '<div class="panel-body text-center">' +

                '<div class="row btn-group" role="group">' +
                    AA.report.builder.createButton(report.title + common.open, report.title, report.icon, 'default') +
                    add +
                '</div>' +
                
                '<div class="row">&nbsp;</div>' +
                
                '<div id="' + report.title + common.error + '" class="alert alert-danger"></div>' +
                '<div id="' + report.title + common.success + '" class="alert alert-success"></div>' +

                '<div class="table-responsive" id="' + report.title + common.container + '">' +
                    '<table id="' + report.title + common.table + '" class="table table-bordered">' +
                        '<thead>' +
                            '<tr>' +
                                AA.report.builder.createHeader(report.fields) +
                            '</tr>' +
                        '</thead>' +
                        '<tr id="' + report.title + common.input + '">' +
                            fields +
                            '<td class="text-center info" data-field="Modify" data-radio="true">' +
                                AA.report.builder.createButton(report.title + common.save, 'Save', 'glyphicon-save', 'success') +
                            '</td>' +
                        '</tr>' +
                    '</table>' +
                '</div>'+
                
                '<div class="row btn-group" role="group" id="' + report.title + common.menu + '">' +
                    
                    AA.report.builder.createButton(report.title + common.close, 'Close', 'glyphicon-remove', 'default') +
                    
                    AA.report.builder.createButton(report.title + common.left, '', 'glyphicon-triangle-left', 'warning') +

                    AA.report.builder.createButton(report.title + common.first, '1', '', 'default') +

                    AA.report.builder.createButton(report.title + common.last, '2', '', 'default') +
                    
                    AA.report.builder.createButton(report.title + common.right, '', 'glyphicon-triangle-right', 'warning') +
                
                    AA.report.builder.createButton(report.title + common.refresh, '', 'glyphicon-refresh', 'primary') +

                '</div>' +

            '</div>' +
        '</div>';
    
    $('body').append(view);
}