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

$id = $_POST['id'];
$holder = $_POST['cardholder'];
$amount = $_POST['amount'];
$desc = $_POST['description'];
$date = $_POST['date'];

if ($id && $holder && $desc && $amount && $date)
{
    $sql = "UPDATE payment SET ".
           "cardholder='$holder', amount='$amount', ".
           "description='$desc', date='$date' ".
           "WHERE transaction_id='$id';";
    
    $result = $db->query($sql);
    
    if ($db->affected_rows == 1)
    {
        echo json_encode("Successfully edited payment #".$id." information!");
    }
    else 
    {
        echo "Error: ".$db->error;
    }
}
else
{
    echo "Error: fields missing";
}