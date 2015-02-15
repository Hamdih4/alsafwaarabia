<?php

header('Content-type: application/json');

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

$email = $_GET['email'];
$type = $_GET['type'];

//$email = $_COOKIE['email'];
//$type = $_COOKIE['type'];

if ($email) 
{
    if ($type == 'student')
    {
        
    }
    else if ($type == 'teacher')
    {
        
    }
    else if ($type == 'admin')
    {
        $result = $db->query("SELECT * FROM course, class WHERE course.id = class.course_id");

        if ($result->num_rows > 0)
        {
            $counter = 0;
            $data = '{"courses": [';
            while ($record = $result->fetch_object())
            {
                $data .= '{"id":"'.$record->id.
                        '","title":"'.$record->title.
                        '","description":"'.$record->description.
                        '","student_id":"'.$record->student_id.
                        '","teacher_id":"'.$record->teacher_id.
                        '","time":"'.$record->time.
                    '"}';

                if ($counter != $result->num_rows - 1) {
                    $data .= ',';
                }
                
                $counter++;                
            }
            
            $data .= ']}';
                        
            echo json_encode($data);
        }
    }
}
?>

