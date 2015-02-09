<div class="span7">
    <div class="row">
        <div class="span7">
            <div class="page-header lead header">Courses</div>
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
        
    }
    else if ($type == 'teacher')
    {
        
    }
    else if ($type == 'admin')
    {
            
        $result = $db->query("SELECT * FROM course, class WHERE course.id = class.course_id");

        
        if ($result->num_rows > 0)
        {
?>
                <table class="table table-bordered">
                    <tr>
                        <th class="short">#</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Student</th>
                        <th>Teacher</th>
                        <th>Time</th>
                    </tr>            
<?php
            while ($record = $result->fetch_object())
            {
?>
                    <tr>
                        <td class="short"><?php echo $record->id; ?></td>
                        <td><?php echo $record->title; ?></td>
                        <td><?php echo $record->description; ?></td>
                        <td><?php echo $record->student_id; ?></td> 
                        <td><?php echo $record->teacher_id; ?></td>   
                        <td><?php echo $record->time; ?></td>   
                    </tr>
<?php                
            }

?>
                </table>                  
                
                <div class="space"></div>
                <div class="separator"></div> 
                <div class="separator"></div>
                <div class="space"></div>
                
<?php
        }
    }
?>
                <div>Add Course</div>                
                <form class="form-horizontal" action="web-services/add-course.php" method="POST">
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Course title</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="title">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputPassword">Description</label>
                    <div class="controls">
                      <input type="text" id="inputPassword" name="description">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputPassword">Teacher</label>
                    <div class="controls">
                      <input type="text" id="inputPassword" name="teacher-id">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputPassword">Student</label>
                    <div class="controls">
                      <input type="text" id="inputPassword" name="student-id">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputPassword">Time</label>
                    <div class="controls">
                      <input type="time" id="inputPassword" name="time">
                    </div>
                  </div>                    
                  <div class="control-group">
                    <div class="controls">
                      <button type="submit" class="btn">Save</button>
                    </div>
                  </div>
                </form>
<?php
}
?>
            <div class="muted footer">May 24, 2014</div>
        </div>
    </div>
</div>