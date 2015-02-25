/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

var AA = AA || {};

(function () {
    
    var model;

    function load(report) {
        buildReportView(report);
        buildReport(report);
    }
    
    function showError(err) {
        $('error-box').show();
        $('error-box').text(err);
        $('error-box').fadeIn('slow');
    }
    
    function loadModel(done) {
        
        function success(data) {
            model = data;
            done();
        }
        
        AA.ajax.get('../web-services/get-reports.php', success, showError);
    }
    
    function getModel() {
        return model;
    }
    
    // ******* Builder ******* //
    
    function createButton(id, name, icon, type) {
        return  '<button id="' + id +
                '" type="button" class="btn btn-' + type + '" aria-label="Left Align">' +
                        '<span class="glyphicon glyphicon ' + icon +
                        '" aria-hidden="true"> ' + name + '</span>' +
                '</button>';
    }
    
    function createHeader(headers) {
        var result = '';
        
        for (var i=0; i < headers.length; i++) {
            result += '<th class="text-center info" data-radio="true">' + headers[i] + '</th>';
        }
        
        if ('admin' === AA.app.getType()) {
            result += '<th class="text-center info" data-field="Modify" data-radio="true">Edit</th>';
        }
        
        return result;
    }
    
    function getOddRowStyle() {
        return 'active';
    }
    
    function createRow(cl) {
        return '<tr class="' + cl + '"/>';
    }
    
    function createCell(cl, content) {
        return "<td class='"+ cl +"'>" + content+ "</td>";
    }
    
    function createInput(id, value) {
        return '<input class="text-center" type="text" id="' +
               id +  '" value="' + value + '">';
    }
    
    function createText(id, value) {
        return '<label class="text-center" id="' +
               id +  '">' + value + '</label>';
    }
    
    function createOption(id, value) {
        return '<option class="text-center" id="' +
               id +  '" value="' + value + '">' + value + '</option>';
    }

    function createList(cl) {
        return '<select class="' + cl + '"/>';
    }
    
    function createTime(id, value) {
        return '<input class="text-center" type="time" id="' +
               id +  '" value="' + value + '">';
    }
    
    function createDate(id, value) {
        return '<input class="text-center" type="date" id="' +
               id +  '" value="' + value + '">';
    }
    
    function createNumber(id, value) {
        return '<input class="text-center" type="number" id="' +
               id +  '" value="' + value + '">';
    }
    
    AA.report = {
        load: load,
        getModel: getModel,
        loadModel: loadModel,
        builder: {
            createHeader: createHeader,
            createButton: createButton,
            getOddRowStyle: getOddRowStyle,
            createRow: createRow,
            createCell: createCell,
            createInput: createInput,
            createText: createText,
            createOption: createOption,
            createList: createList,
            createTime: createTime,
            createDate: createDate,
            createNumber: createNumber
        }
    };
    
}());