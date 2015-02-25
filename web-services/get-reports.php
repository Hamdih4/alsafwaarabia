<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

header('Content-type: application/json');

/** Database Charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

/** The Database Collate type. Don't change this if in doubt. */
define('DB_COLLATE', '');
  
try 
{
    $json = file_get_contents('http://www.alsafwaarabia.com/beta/js/models/reports.json');

    echo $json;
}
catch (Exception $e)
{
    echo 'Error: '.$e;
}