/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

var AA = AA || {};

(function () {
    function get(url, success, error) {
        console.log('fetching data from ' + url);
        
        $.ajax({
            url: url,
            type: "get",
            dataType: "json",
            success: function(data, textStatus, jqXHR) {
                success(data);
            },
            error: function(a, textStatus, c) {
                error(a);
            }
        });
    }
    
    function post(url, data, success, error) {
        console.log('fetching data from ' + url);
        
        $.ajax({
            url: url,
            type: "post",
            dataType: "json",
            data: data,
            success: function(data, textStatus, jqXHR) {
                success(data);
            },
            error: function(a, textStatus, c) {
                error(a);
            }
        });
    }
    
    function getFormData(title, fields, index) {
        var data = {},
            ind = parseInt(index, 10) + 1;
        
        for (var i=0; i < fields.length; i++) {
            if (ind === 0) {
                data[fields[i]] = $('#' + title + '-' + fields[i]).val();
            } else {
                data[fields[i]] = $('#' + title + fields[i] + ind).val();
            }
        }
        
        return data;
    }
    
    function getEmailFormData() {
        var email,
            data = {};
                
        email = sessionStorage.email;
        
        if (email) {
            data = {
                email: email
            };
        }
        
        return data;
    }
    
    AA.ajax = {
        get: get,
        post: post,
        getFormData: getFormData,
        getEmailFormData: getEmailFormData
    };
    
}());

(function () {
    function clean(str) {
        // preserve newlines, etc - use valid JSON
        str = str.replace(/\\n/g, "\\n")
                .replace(/\\'/g, "\\'")
                .replace(/\\"/g, '\\"')
                .replace(/\\&/g, "\\&")
                .replace(/\\r/g, "\\r")
                .replace(/\\t/g, "\\t")
                .replace(/\\b/g, "\\b")
                .replace(/\\f/g, "\\f");
        // remove non-printable and other non-valid JSON chars
        str = str.replace(/[\u0000-\u0019]+/g,"");

        return str;
    }
    
    AA.json = {
        clean: clean
    };
    
}());
    
(function () {
    var config,
        type;
        
    function error(err) {
        $('error-box').show();
        $('error-box').text(err);
        $('error-box').fadeIn('slow');
    }   
    
    function loadConfig(done) {
        function success(data) {
            config = data;
            done();
        }
        
        AA.ajax.get('../web-services/get-config.php', success, error);
    }
    
    function getConfig() {
        return config;
    }
    
    function loadType(done) {
        var data = AA.ajax.getEmailFormData();
        
        function success(data) {
            type = data;
            done();
        }

        AA.ajax.post('../web-services/who-am-i.php', data, success, error);
    }
    
    function getType() {
        return type;
    }
    
    function getEmail() {
        return sessionStorage.email;
    }
        
    AA.app = {
        loadConfig: loadConfig,
        getConfig: getConfig,
        loadType: loadType,
        getEmail: getEmail,
        getType: getType
    };
    
}());