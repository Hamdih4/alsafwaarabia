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
    $id = $record->id;
    
    if ($type == 'admin')
    {
        $result = $db->query("SELECT * FROM payment");

        if ($result->num_rows > 0)
        {   
            $counter = 0;
            $data = '{"payments": [';
            while ($record = $result->fetch_object())
            {
                $data .= '{"transaction_id":"'.$record->transaction_id.
                        '","cardholder":"'.$record->cardholder.
                        '","amount":"'.$record->amount.
                        '","description":"'.$record->description.
                        '","date":"'.$record->date.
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
    else if ($type == 'student')
    {
        echo 'Error: No results found!';
    }
    else if ($type == 'teacher')
    {
        echo 'Error: No results found!';
    }
}
else
{
    echo 'Error: Missing information!';
}
?>

