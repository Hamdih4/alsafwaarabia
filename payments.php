<div class="span7">
    <div class="row">
        <div class="span7">
            <div class="page-header lead header">Make a payment</div>
            <div class="content">
<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
$email = $_COOKIE['email'];
$type = $_COOKIE['type'];

if ($email && $type == 'student')
{
    $sql = "SELECT * FROM user, profile WHERE ".
           "user.id=profile.user_id and user.email='$email';";

    $result = $db->query($sql);
    
    if ($db->affected_rows == 0)
    {
        $result = "DB error: ".$db->error;
    }
    else
    {
        $record = $result->fetch_object();
        $fees = $record->fees;
        
        $sql = "SELECT * FROM payment WHERE ".
               "user_id='$record->user_id' ORDER BY ".
               "date DESC LIMIT 1";

        $result = $db->query($sql);
        
        if ($db->affected_rows == 1)
        {
            $record = $result->fetch_object();
            
?>
                <div class="lead">Your monthly payment <?php echo $fees; ?></div>
                <div class="lead">Last payment was made on: <?php echo $record->date; ?></div>
<?php
        }
    }
}
?>
                <form action="https://www.paypal.com/cgi-bin/webscr" method="post" target="_top">
                    <input type="hidden" name="cmd" value="_s-xclick">
                    <input type="hidden" name="hosted_button_id" value="DRJ37RUYV3PXL">
                    <input type="image" src="http://www.alsafwaarabia.com/beta/img/pay-now-btn.png" border="0" name="submit" alt="PayPal - The safer, easier way to pay online!">
                    <img alt="" border="0" src="https://www.paypalobjects.com/en_US/i/scr/pixel.gif" width="1" height="1">
                </form>
            <div class="muted footer">May 24, 2014</div>
        </div>
    </div>
</div>