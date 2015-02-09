<META HTTP-EQUIV="Content-Type"  CONTENT="text/html; CHARSET=iso-8859-6">

<?php
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

define('DB_NAME', 'hamdih4_alsafwa');

/** MySQL database username */
define('DB_USER', 'hamdih4_admin');

/** MySQL database password */
define('DB_PASSWORD', 'QAr7%O~CJF0f');

/** MySQL hostname */
define('DB_HOST', 'localhost');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

$db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

define('ADMIN_USER', 'alsafwa-admin');

define('ADMIN_PASSWORD', 'fu/b25lM');

define('COOKIE_EXPIRATION', time()+60*60*24);

define('HOME_PAGE', 'http://www.alsafwaarabia.com/beta/index.php');

define('INDEX_PAGE', '/beta/index.php');

define('ADMIN_EMAIL', 'admin@alsafwaarabia.com');

define('INFO_EMAIL', 'info@alsafwaarabia.com');

?>

<script src="js/libs/jquery/jquery.js"></script>
<script src="js/libs/bootstrap/js/bootstrap.min.js"></script>

<link rel="stylesheet" href="js/libs/bootstrap/css/bootstrap.min.css">
<link rel="stylesheet" href="js/libs/bootstrap/css/bootstrap-responsive.min.css">
<link rel="stylesheet" href="css/main.css">

<script type="text/javascript">
    var AA = {
        redirect: function(pMessage, pURL) {        
            var body = document.getElementById("content");
            body.innerHTML = pMessage +
                            "<p>" +
                            "The page will be redirected in 3 seconds...";
            window.setTimeout(function() {
                if (pURL || pURL === "") {
                    window.location = "<?php echo INDEX_PAGE; ?>";
                }
                else {
                    window.location = "<?php echo INDEX_PAGE; ?>?ref="+pURL;
                }
            }, 3000);
        }
    } || AA;
</script>

