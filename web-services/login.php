<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

header('Content-type: application/json');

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

define('COOKIE_EXPIRATION', time()+60*60*24);

$db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

$email = $_POST['email'];
$password = $_POST['password'];

if ($email && $password) {
    
    $result = $db->query("SELECT * FROM user WHERE email='$email'");
    
    if ($result->num_rows == 1) 
    {
        $record = $result->fetch_object();        
        if ($record->password == $password)
        {
            $data = '{"successfull": ["Logged in successfully!"]}';
            echo json_encode($data);
        }
        else
        {
            echo "username or password error!";
        }
    }
} else {
    echo "Error: Missing fields!";
}
?>