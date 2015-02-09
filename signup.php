<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$email = $_POST['email'];
$password = $_POST['password'];


if ($email && $password) 
{
    include "web-config.php";
    
    $result = $db->query("INSERT INTO user (email, password, type) VALUES ('$email','$password','student')");

    if ($db->affected_rows == 1) 
    {    
        $user_id = $db->insert_id;
        $f_name = $_POST['first-name'];
        $l_name = $_POST['last-name'];
        $phone = $_POST['phone'];
        $o_country = $_POST['origin-country'];
        $r_country = $_POST['residence-country'];
        $program = $_POST['program'];
        $dob = $_POST['dob'];
        $time = $_POST['time'];
        $s_date = $_POST['start-date'];
        $sex = $_POST['sex'];
        $skype = $_POST['skype'];
        $zone = $_POST['time-zone'];
        
        $sql = "INSERT INTO profile (".
               "user_id,first_name,last_name,phone,origin_country,".
               "residence_country,program,dob,time,start_date,".
               "sex,skype_id,time_zone) VALUES (".
               "'$user_id','$f_name','$l_name','$phone','$o_country',".
               "'$r_country','$program','$dob','$time','$s_date',".
               "'$sex','$skype','$zone')";
        $result = $db->query($sql);
        
        if ($db->affected_rows == 1)
        {        
?>
            <div class="span7">
                <div class="row">
                    User Successfully Added. Click here to go to Home Page!
                </div>
                <button onclick="document.location.href='index.php'">Home</button>
            </div>
<?php
        }
        else
        {
?>
            <div class="span7">
                <div class="row">
                    Error creating profile: <?php echo $db->error; ?>. Click here to go to Home Page!
                </div>
                <button onclick="document.location.href='index.php'">Home</button>
            </div>
<?php            
        }
    }
    else 
    {
?>
        <div class="span7">
            <div class="row">
                Error adding user: <?php echo $db->error; ?>. Click here to go to Home Page!
            </div>
            <button onclick="document.location.href='index.php'">Home</button>
        </div>
<?php
    }
}
else 
{
    
?>
<div class="span7">
    <div class="row">
        <div class="span7">
            <div class="page-header lead header">Sign Up</div>
            <div class="content">
                <form class="form-horizontal" action="signup.php" method="POST">
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">First Name</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="first-name" placeholder="First Name">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Last Name</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="last-name" placeholder="Last Name">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Phone</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="phone" placeholder="Phone">
                    </div>
                  </div>                    
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Email</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="email" placeholder="Email">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputPassword">Password</label>
                    <div class="controls">
                      <input type="password" id="inputPassword" name="password" placeholder="Password">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Country of origin</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="origin-country" placeholder="Original Country">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Country of residence</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="residence-country" placeholder="Resident Country">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Selected Program</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="program" placeholder="Selected Program">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Date of Birth</label>
                    <div class="controls">
                      <input type="date" id="inputEmail" name="dob" placeholder="Date of Birth">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Preferred class time</label>
                    <div class="controls">
                      <input type="time" id="inputEmail" name="time" placeholder="Class time">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Preferred start date</label>
                    <div class="controls">
                      <input type="date" id="inputEmail" name="start-date" placeholder="Class time">
                    </div>
                  </div>                    
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Gender</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="sex" placeholder="Date of Birth">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Skype id</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="skype" placeholder="Class time">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Time zone</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="time-zone" placeholder="Class time">
                    </div>
                  </div>                     
                  <div class="control-group">
                    <div class="controls">
                      <button type="submit" class="btn">Sign up</button>
                    </div>
                  </div>
                </form>
            <div class="muted footer">May 26, 2014</div>
        </div>
    </div>
</div>
<?php
}
?>