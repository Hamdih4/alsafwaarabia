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

$email = $_POST['email'];

if ($email) 
{
    $result = $db->query("SELECT * FROM user where email='$email'");
    $record = $result->fetch_object();
    
    $type = $record->type;
    
    if ($type == 'student')
    {
        $result = $db->query(
            "SELECT * FROM class, user, profile, course ".
            "WHERE user.id=class.teacher_id ".
            "AND user.id=profile.user_id ".
            "AND course.id=class.course_id"  
        );
        
        if ($result->num_rows > 0)
        {
            $counter = 0;
            $data = '{"classes": [';
            
            while ($record = $result->fetch_object())
            { 
                $data .= '{"id":"'.$record->id.
                        '","course":"'.$record->title.
                        '","teacher":"'.$record->first_name.' '.$record->last_name.
                        '","student":"'.$record->student_id.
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
        else
        {
            echo 'Error: DB error!';
        }
    }
    else if ($type == 'teacher')
    {        
        $result = $db->query(
            "SELECT * FROM class, user, profile, course ".
            "WHERE user.id=class.student_id ".
            "AND user.id=profile.user_id ".
            "AND course.id=class.course_id"  
        );
        
        if ($result->num_rows > 0)
        {
            $counter = 0;
            $data = '{"classes": [';
            
            while ($record = $result->fetch_object())
            { 
                $data .= '{"id":"'.$record->id.
                        '","course":"'.$record->title.
                        '","teacher":"'.$record->teacher_id.
                        '","student":"'.$record->first_name.' '.$record->last_name.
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
        else
        {
            echo 'Error: DB error!';
        }
    }
    else if ($type == 'admin')
    {
        $result = $db->query("SELECT * FROM class");

        if ($result->num_rows > 0)
        {
            $counter = 0;
            $data = '{"classes": [';
            while ($record = $result->fetch_object())
            {    
                $temp = $db->query("SELECT * FROM profile WHERE user_id='$record->teacher_id'");
                $teacher = $temp->fetch_object();
                $teacher_name = $teacher->first_name.' '.$teacher->last_name;
                
                $temp = $db->query("SELECT * FROM profile WHERE user_id='$record->student_id'");
                $student = $temp->fetch_object();
                $student_name = $student->first_name.' '.$student->last_name;
                
                $temp = $db->query("SELECT * FROM course WHERE id='$record->course_id'");
                $course = $temp->fetch_object();
                $course_name = $course->title;
                
                $data .= '{"id":"'.$record->id.
                        '","course":"'.$course_name.
                        '","teacher":"'.$teacher_name.
                        '","student":"'.$student_name.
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
        else
        {
            echo 'Error: DB error!';
        }
    }
} else {
    echo "Error: fields missing";
}
?>

