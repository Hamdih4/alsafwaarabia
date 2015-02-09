<div class="span7">
    <div class="row">
        <div class="span7">
            <div class="page-header lead header">Classes</div>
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
    if ($type == 'student')
    {
        $sql =  "SELECT * FROM class WHERE ".
                "student_id IN (SELECT id FROM user WHERE email='$email');";        
        
        $result = $db->query($sql);
        
        if ($db->affected_rows == 1)
        {            
?>
                <table class="table table-bordered">
                    <tr>
                        <th class="short">#</th>
                        <th>Course</th>
                        <th>Teacher</th>
                        <th>Student</th>
                        <th>Time</th>
                    </tr>
<?php
            while ($record = $result->fetch_object())
            {
?>
                    <tr>
                        <td class="short"><?php echo $record->id; ?></td>
                        <td>
                            <?php
                                $sql =  "SELECT * FROM course ".
                                        "WHERE id='$record->course_id';";        
                                $result = $db->query($sql);
                                $cRecord = $result->fetch_object();
                                echo $cRecord->title;
                            ?>
                        </td>
                        <td>
                            <?php
                                $sql =  "SELECT * FROM user, profile ".
                                        "WHERE user.id=profile.user_id and ".
                                        "user.id='$record->teacher_id'";
                                $result = $db->query($sql);
                                $tRecord = $result->fetch_object();
                                echo $tRecord->first_name.' '.$tRecord->last_name;
                            ?>
                        </td>
                        <td>
                            <?php
                                $sql =  "SELECT * FROM user, profile ".
                                        "WHERE user.id=profile.user_id and ".
                                        "user.id='$record->student_id'";
                                $result = $db->query($sql);
                                $tRecord = $result->fetch_object();
                                echo $tRecord->first_name.' '.$tRecord->last_name;
                            ?>
                        </td> 
                        <td><?php echo $record->time; ?></td>   
                    </tr>
<?php
            }
        }
    }
}
?>
                </table>                  
                
                <div class="space"></div>
                <div class="separator"></div> 
                <div class="separator"></div>
                <div class="space"></div>                    
            </div>        
            <div class="muted footer">May 31, 2014</div>
        </div>
    </div>
</div>