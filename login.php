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
    
    $result = $db->query("SELECT * FROM user WHERE email='$email'");
    
    if ($result->num_rows == 1) 
    {
        $record = $result->fetch_object();        
        if ($record->password == $password)
        {
?>
            <script type="text/javascript">
                document.cookie="email=<?php echo $_POST['email']; ?>; expires=<?php echo COOKIE_EXPIRATION; ?>";
                document.cookie="type=<?php echo $record->type; ?>; expires=<?php echo COOKIE_EXPIRATION; ?>";
            </script>
            
<!--            <div class="span7">
                <div class="row">
                    Logged in Successfully. Click here to go to Home Page!
                </div>
                <button onclick="document.location.href='index.php'">Home</button>
            </div>            -->
            <div id="content"></div>
            <script type="text/javascript">
                AA.redirect("Logged in Successfully!","");
            </script>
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
}
else
{
?>
<div class="span7">
    <div class="row">
        <div class="span7">
            <div class="page-header lead header">Login</div>
            <div class="content">
                <form class="form-horizontal" action="login.php" method="POST">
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
                    <div class="controls">
                      <label class="checkbox">
                        <input type="checkbox"> Remember me
                      </label>
                      <button type="submit" class="btn">Sign in</button>
                    </div>
                  </div>
                </form>
            <div class="muted footer">May 24, 2014</div>
        </div>
    </div>
</div>
<?php
}
?>