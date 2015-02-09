<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

include "../web-config.php";

$txn = $_POST['transaction-id'];
$std = $_POST['student-id'];
$course = $_POST['course-id'];
$email = $_POST['email'];
$holder = $_POST['cardholder'];
$amount = $_POST['amount'];
$desc = $_POST['description'];
$date = $_POST['date'];

if ($txn && $std && $course && $amount && $email && $date)
{
    $sql = "INSERT INTO payment (".
           "transaction_id, user_id, course_id, email,".
           "cardholder, amount, description, date) VALUES (".
           "'$txn','$std','$course','$email',".
           "'$holder','$amount','$desc','$date')";
    
    $result = $db->query($sql);
    
    if ($db->affected_rows == 1)
    {
        echo "Successfully added new payment!";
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