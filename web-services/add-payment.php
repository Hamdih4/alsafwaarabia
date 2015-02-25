<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

header('Content-type: application/json');

//include "../web-config.php";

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

$txn = $_POST['id'];
$holder = $_POST['cardholder'];
$amount = $_POST['amount'];
$desc = $_POST['description'];
$date = $_POST['date'];

if ($txn && $holder && $amount && $desc && $date)
{
    $sql = "INSERT INTO payment (".
           "transaction_id,".
           "cardholder, amount, description, date) VALUES (".
           "'$txn','$holder','$amount','$desc','$date')";
    
    $result = $db->query($sql);
    
    if ($db->affected_rows == 1)
    {
        echo json_encode("Successfully added new payment!");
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