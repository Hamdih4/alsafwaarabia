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

$id = $_POST['id'];
$course = $_POST['course_id'];
$student = $_POST['student-id'];
$teacher = $_POST['teacher-id'];
$time = $_POST['time'];

if ($course && $student && $teacher && $time)
{
    $sql = "INSERT INTO class (course_id, student_id, teacher_id, time) VALUES".
           " ('$course','$student','$teacher','$time')";
    
    $result = $db->query($sql);
    
    if ($db->affected_rows == 1)
    {
        echo "Successfully added new course!";
    }
    else 
    {
        echo "Course Error: ".$db->error;
    }
}
else
{
    echo "Error: fields missing";
}