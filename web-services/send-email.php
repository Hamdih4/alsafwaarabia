<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

include "../web-config.php";

$email = $_POST["email"];
$subject = $_POST["subject"];
$message = $_POST["message"];

$result = "";

if ($email)
{
    $headers  = 'MIME-Version: 1.0' . "\r\n".
                'Content-type: text/html; charset=iso-8859-1' . "\r\n".
                'From: '.$email . "\r\n".
                'Cc: '. ADMIN_EMAIL . "\r\n";
    
    $result = mail ( INFO_EMAIL , $subject , $message, $headers );

    if ($result) 
    {
        echo "Message sent successfully!";
        
        $sql = "INSERT INTO inbox (".
               "subject, to, from, message) VALUES ".
               "('$subject','".INFO_EMAIL."','$email','$message')";

        $result = $db->query($sql);
        
        if ($db->affected_rows == 1)
        {
            $result = "Successfully added to admin's inbox!";
        }
        else 
        {
            $result = "DB Error: ".$db->error;
        }        
    }
    else
    {
        $result = "Error sending message, please try again later!";
    }
}
else
{
    $result = "Error: fields missing";
}

?>

<div id="content"></div>
<script type="text/javascript">
    (function() {
        AA.redirect("<?php echo $result; ?>","");
    })
</script>