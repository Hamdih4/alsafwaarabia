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

$title = $_POST['title'];
$desc = $_POST['description'];
$student = $_POST['student-id'];
$teacher = $_POST['teacher-id'];
$time = $_POST['time'];

if ($title && $desc && $time)
{
    $sql = "INSERT INTO course (".
           "title, description) VALUES ('$title','$desc')";
    
    $result = $db->query($sql);
    
    if ($db->affected_rows == 1)
    {
        echo "Successfully added new course!";
    }
    else 
    {
        echo "Course Error: ".$db->error;
    }
    
    if ($student && $teacher) {
        $sql = "INSERT INTO class (".
               "course_id, teacher_id, student_id, time) ".
               "VALUES (".
               "'$db->insert_id','$teacher','$student','$time')";

        $result = $db->query($sql);

        if ($db->affected_rows == 1)
        {
            echo "Successfully added new class!";
        }
        else 
        {
            echo "Class Error: ".$db->error;
        }
    }
}
else
{
    echo "Error: fields missing";
}