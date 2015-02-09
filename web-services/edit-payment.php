<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

include "../web-config.php";

$id = $_POST['id'];
$course = $_POST['course-id'];
$std = $_POST['student-id'];
$holder = $_POST['cardholder'];
$amount = $_POST['amount'];
$desc = $_POST['description'];
$date = $_POST['date'];

if ($id && $std && $course && $amount && $date)
{
    $sql = "UPDATE payment SET ".
           "course_id='$course', user_id='$std', ".
           "cardholder='$holder', amount='$amount', ".
           "description='$desc', date='$date' ".
           "WHERE transaction_id='$id';";
    
    $result = $db->query($sql);
    
    if ($db->affected_rows == 1)
    {
        echo "Successfully edited payment #".$id." information!";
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