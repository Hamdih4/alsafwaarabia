<div class="span7">
    <div class="row">
        <div class="span7">
            <div class="page-header lead header">Users</div>
            <div class="content">
<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$email = $_COOKIE['email'];
$type = $_COOKIE['type'];

if ($email) 
{
    if ($type == 'admin')
    {
        $sql = "SELECT * FROM  user, profile ".
               "WHERE user.id = profile.user_id";
        $result = $db->query($sql);

        if ($result->num_rows > 0) 
        {
?>
                <table class="table table-bordered">
                    <tr>
                        <th>#</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Name</th>
                        <th>Country</th>
                        <th>Joined</th>
                        <th>Skype</th>
                        <th>Time Zone</th>
                    </tr>            
<?php
            while ($record = $result->fetch_object())
            {
?>
                    <tr>
                        <td><?php echo $record->id; ?></td>
                        <td><?php echo $record->email; ?></td>
                        <td><?php echo $record->type; ?></td>
                        <td>
                            <?php echo $record->first_name.' '.$record->last_name; ?>
                        </td>
                        <td><?php echo $record->residence_country ?></td>
                        <td><?php echo $record->start_date; ?></td>
                        <td><?php echo $record->skype_id; ?></td>
                        <td><?php echo $record->time_zone; ?></td>
                    </tr>
<?php                
            }
        }
?>
                </table>
<?php
    }
}
?>
            <div class="muted footer">May 26, 2014</div>
        </div>
    </div>
</div>