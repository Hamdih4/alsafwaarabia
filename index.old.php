<?php include "web-config.php" ?>

<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Alsafwa Arabia</title>
    </head>
    <body>
        


        <?php 
            $page = $_GET['ref'];
            if (!$page)
            {
                $page = 'home';
            }
            else if ($page == 'logout')
            {
                $page = 'home';
?>
                <script type="text/javascript">
                    document.cookie = "email=; expires=Thu, 01 Jan 1970 00:00:00 GMT";
                    document.cookie = "type=; expires=Thu, 01 Jan 1970 00:00:00 GMT";
                    document.location.href = "<?php echo HOME_PAGE; ?>";
                </script>
<?php        
            }
        ?>
        <div class="row page-container">
            <div class="span12">
                <div class="row" style="background-image: url(img/panel-back.png); background-repeat: repeat-y;">
                    <?php
                        if ($_COOKIE["type"] == 'student')
                        {
                            include 'menu-student.php';
                        }
                        else if ($_COOKIE["type"] == 'teacher') 
                        {
                            include 'menu-teacher.php';
                        }
                        else if ($_COOKIE["type"] == 'admin') 
                        {                            
                            include 'menu-admin.php';
                        }
                        else
                        {                            
                            include 'menu.php';
                        }
                    ?>
                    <?php include $page.'.php' ?>
                </div> 
            </div>
        </div>
        
<!--        <div class="row">
            <div class="span12">
                <div class="row">
                    <div class="span4" style="background-color: green;margin:0">aaaa</div>
                    <div class="span2" style="background-color: gray;margin:0">bbbb</div>
                    <div class="span6" style="background-color: red;margin:0">cccc</div>
                </div>
            </div>
        </div>
-->
        <!--<footer class="text-center">Copyrights reserved 2014</footer>-->
        


    </body>
</html>