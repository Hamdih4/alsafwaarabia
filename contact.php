<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
//$email = $_POST["email"];
//$subject = $_POST["subject"];
//$message = $_POST["message"];
//$showContact = false;
//
//if ($email && $message) 
//{
//    $result = mail ( MAIN_INBOX , $subject , $message );
//
//    if ($result) 
//    {
//        echo "Message sent successfully!";
//    }
//    else
//    {
//        echo "Error sending message, please try again later!";
//        $showContact = true;
//    }
//}
//else
//{
//    $showContact = true;
//}
//
//if ($showContact)
//{
?>
        <div class="span7">
            <div class="row">
                <div class="span7">
                    <div class="page-header lead header">Contact Us</div>
                    <div class="content">
                        <form class="form-horizontal" action="web-services/send-email.php" method="POST">
                          <div class="control-group">
                            <label class="control-label" for="subject">Subject</label>
                            <div class="controls">
                              <input type="text" id="subject" name="subject" placeholder="Message title">
                            </div>
                          </div>                    
                          <div class="control-group">
                            <label class="control-label" for="email">Email</label>
                            <div class="controls">
                              <input type="email" id="email" name="email" placeholder="Your email">
                            </div>
                          </div>
                          <div class="control-group">
                            <label class="control-label" for="message">Message</label>
                            <div class="controls">
                                <textarea type="text" id="message" name="message" placeholder="Your message here..."></textarea>
                            </div>
                          </div>
                          <div class="control-group">
                            <div class="controls">
                              <button type="submit" class="btn">Send</button>
                            </div>
                          </div>
                        </form>                
                    </div>
                    <div class="muted footer">May 31, 2014</div>
                </div>
            </div>
        </div>
<?php
//}
?>