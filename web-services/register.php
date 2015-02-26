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

$db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

$email = $_POST['email'];
$password = $_POST['password'];
$type = 'student';

if ($email && $password)
{
    if (mail('registrar@alsafwaarabia.com', 'Registering new user', 'User '.$email.' registered'))
    {
        if (mail($email, 'Thank you for your registration', 'Please Sign up and get a free lesson today')) 
        {
            $sql = "INSERT INTO user (".
                   "email, password, type) VALUES ('$email','$password','$type')";

            $result = $db->query($sql);

            if ($db->affected_rows == 1)
            {
                echo json_encode("Successfully Registered!");
            }
            else 
            {
                echo "Error: ".$db->error;
            }
        }
        else
        {
            echo 'Please try again later!';
        }
    }
    else
    {
        echo 'Please try again later!';
    }
}
else
{
    echo 'Please enter valid email or password!';
}
