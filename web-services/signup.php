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

$f_name = $_POST['first_name'];
$l_name = $_POST['last_name'];
$email = $_POST['email'];
$password = $_POST['password'];
$phone = $_POST['phone'];
$skype = $_POST['skype'];
$residence = $_POST['residence'];
$origin = $_POST['origin'];
$program = $_POST['program'];
$age = $_POST['age'];
$birth = $_POST['birth'];
$start = $_POST['start'];
$sex = $_POST['sex'];

if ($email && $password && $f_name && $phone && $origin &&
    $residence && $birth && $sex && $skype && $age)
{
    $result = $db->query("INSERT INTO user (email, password, type) VALUES ('$email','$password','student')");

    if ($db->affected_rows == 1) 
    {    
        $user_id = $db->insert_id;
        
        $sql = "INSERT INTO profile (".
               "user_id,first_name,last_name,phone,origin_country,".
               "residence_country,program,dob,start_date,".
               "sex,skype_id) VALUES (".
               "'$user_id','$f_name','$l_name','$phone','$origin',".
               "'$residence','$program','$birth','$start',".
               "'$sex','$skype')";
        
        $result = $db->query($sql);
        
        if ($db->affected_rows == 1)
        {
            mail('registrar@alsafwaarabia.com', 'Welcome '.$f_name.'!',
                'You have new signee! '.$f_name.' '.$l_name.' '.$email);
            
            mail($email, 'Thank you for signing up with us!', 'Congrats! You have just got free lesson with Alsafwa Arabia.');
            
            echo json_encode('Successfully Registered!');
        }
        else
        {
            echo 'Error: DB';
        }
    }
    else
    {
        echo 'Error: DB';
    }
}
else 
{
    echo 'Error: Missing information!';
}
