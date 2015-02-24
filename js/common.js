/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

if (undefined === AA) {
    AA = {};
}

(function () {
    function get(url, success, error) {
        $.ajax({
            url: url,
            type: "post",
            dataType: "json",
            success: function(data, textStatus, jqXHR) {
                success(data);
            },
            error: function(a, textStatus, c) {
                error(a);
            }
        });
    }
    
    AA.ajax = {
        get: get
    }
}());