<?php

// put your code here
$page = $_GET['page'];
if (!$page)
{
    $page = 'home';
}

?>
<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        
        <title>Alsafwa Arabia</title>
        
        <link rel="stylesheet" href="css/main.css">
        
        <script src="//code.jquery.com/jquery-1.11.2.min.js"></script>

        <!-- Latest compiled and minified CSS -->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap.min.css">

        <!-- Optional theme -->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/css/bootstrap-theme.min.css">

        <!-- Latest compiled and minified JavaScript -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.2/js/bootstrap.min.js"></script>            
    </head>
    <body>
        <div class="container">
            <div class="row">
		<div class="title col-sm-12 lead text-center">Alsafwa Arabia</div>
            </div>

            <div class="row">
                <object class="menu" type="text/html" data="html/menu.html" id="menu"></object>
            </div>		

            <div class="row">
                <object class="menu" type="text/html" data="html/news.html"></object>
            </div>

            <div class="content row">
                <div class="col-sm-8">
                    <object class="article" type="text/html" data="html/<?php echo $page ?>.html"></object>
                </div>
                <div class="col-sm-4">
                    <object class="article" type="text/html" data="html/right-pan.html"></object>
                </div>
            </div>

            <div class="footer lead row text-center">
                Copy right 2015 - <a href="http://talk-vision.com/">TalkVision</a>
            </div>
        </div>
        
        <script> 
        $(function () {            
            if (sessionStorage.email) {
                console.log('found cookie');
                $('#menu').attr('data', 'html/menu-logged-in.html');
            }

            $.ajax({
                url: "web-services/who-am-i.php",
                type: "post",
                dataType: "json",
                success: function(data, textStatus, jqXHR) {
                    console.log(data);
                },
                error: function(a, textStatus, c) {
                    console.log('error', a);
                }
            });
           
        }());
        </script>
    </body>
</html>
