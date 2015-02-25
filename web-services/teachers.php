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

$email = $_POST['email'];

if ($email) 
{
    
    $result = $db->query(
        "SELECT * " .
        "FROM profile " .
        "INNER JOIN user " .
        "ON user.id=profile.user_id " .
        "AND user.type='teacher'"
    );
    
    if ($result->num_rows > 0)
    {   
        $counter = 0;
        $data = '{"teachers": [';
        while ($record = $result->fetch_object())
        {
            $data .= '{"name":"'.$record->first_name.' '.$record->last_name.
                    '","email":"'.$record->email.
                    '","skype":"'.$record->skype_id.
                    '","phone":"'.$record->phone.
                '"}';

            if ($counter != $result->num_rows - 1) {
                $data .= ',';
            }

            $counter++;
        }

        $data .= ']}';

        echo json_encode($data);
    }
    else {
        echo 'Error: DB Error!';
    }
}
else
{
    echo 'Error: Missing information!';
}
