<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

header('Content-type: application/json');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');

$email = $_POST['email'];
$message = $_POST['message'];

if ($email && $message)
{
    if (mail('support@alsafwaarabia.com', 'Question from: '.$email, $message))
    {
        if (mail($email, 'Thank you for your message!', 'We will contact you soon!')) 
        {
            echo json_encode("We received your message!");
        }
        else
        {
            echo 'We will contact you soon!';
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