<div class="span7">
    <div class="row">
        <div class="span7">
            <div class="page-header lead header">All Payments</div>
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
        $result = $db->query("SELECT * FROM user WHERE email='$email'");

        if ($result->num_rows == 1) 
        {
            $record = $result->fetch_object();
            $id = $record->id;
            
            $result = $db->query("SELECT * FROM payment");
                       
?>
                <table class="table table-bordered">
                    <tr>
                        <th>#</th>
                        <th style="display:none;">Student</th>
                        <th style="display:none;">Course</th>
                        <th>Cardholder</th>
                        <th style="width:60px">Amount</th>
                        <th>Desc</th>
                        <th style="width:80px">Date</th>
                        <th>Action</th>
                    </tr>            
<?php
            while ($record = $result->fetch_object())
            {
?>
                    <tr>
                        <td title="<?php echo $record->transaction_id ?>">
                            <?php 
                                echo substr($record->transaction_id, 0, 3)."..."; 
                            ?>
                        </td>
                        <td style="display:none;"><?php echo $record->user_id; ?></td>
                        <td style="display:none;"><?php echo $record->course_id; ?></td>
                        <td><?php echo $record->cardholder; ?></td>
                        <td><?php echo $record->amount; ?></td>
                        <td><?php echo $record->description; ?></td>
                        <td><?php echo $record->date; ?></td>                        
                        <td>
                            <button title="EDIT" class="payment-edit-button">
                                <div class="icon-pencil" ></div>
                            </button>
                        </td>
                    </tr>
<?php                
            }
        }
?>
                </table>                  
                
                <div class="space"></div>
                <div class="separator"></div> 
                <div class="separator"></div>
                <div class="space"></div>
                <div class="page-header lead header">Add Payment</div>
                
                <form class="form-horizontal" action="web-services/add-payment.php" method="POST">
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Transaction id</label>
                    <div class="controls">
                      <input type="text" id="inputEmail" name="transaction-id" placeholder="Paypal Transaction id">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputCourse">Course</label>
                    <div class="controls">
                    <select id="inputCourse" name="course-id">
                        <option value="...">
                        <?php 
                            $result = $db->query("SELECT * FROM course, class WHERE course.id = class.course_id");
                            while ($record = $result->fetch_object())
                            {
                        ?>
                        <option value="<?php echo $record->id; ?>">
                            <?php echo $record->title ?>
                        </option>
                        <?php
                            }
                        ?>
                    </select>
                    </div>
                  </div>                    
                  <div class="control-group">
                    <label class="control-label" for="inputStudent">Student</label>
                    <div class="controls">
                    <select id="inputStudent" name="course-id">
                        <option value="...">
                        <?php 
                            $result = $db->query("SELECT * FROM user, profile WHERE user.id = profile.user_id and user.type = 'student'");
                            while ($record = $result->fetch_object())
                            {
                        ?>
                        <option value="<?php echo $record->id; ?>">
                            <?php echo $record->first_name.' '.$record->last_name ?>
                        </option>
                        <?php
                            }
                        ?>
                    </select>
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputEmail">Email</label>
                    <div class="controls">
                      <input type="email" id="inputEmail" name="email" placeholder="Email">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputCardholder">Card holder name</label>
                    <div class="controls">
                      <input type="text" id="inputCardholder" name="cardholder" placeholder="Name as on card">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputAmount">Amount</label>
                    <div class="controls">
                      <input type="text" id="inputAmount" name="amount" placeholder="$000.00">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputDescription">Description</label>
                    <div class="controls">
                      <input type="text" id="inputDescription" name="description" placeholder="Description">
                    </div>
                  </div>
                  <div class="control-group">
                    <label class="control-label" for="inputPayment">Date of payment</label>
                    <div class="controls">
                      <input type="date" id="inputPayment" name="date">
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
}
?>
            <div class="muted footer">May 24, 2014</div>
        </div>
    </div>
</div>    
    
<div id="payment-edit" class="modal hide fade">
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
      <h4>Edit Payment</h4>
    </div>
    <div class="modal-body">
        <form class="form-horizontal" action="web-services/edit-payment.php" method="POST">
          <div class="control-group">
            <label class="control-label" for="id">ID</label>
            <div class="controls">
                <input type="text" id="id" name="id" readonly>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="course">Course</label>
            <div class="controls">
              <select id="student" name="course-id">
                <?php 
                    $result = $db->query("SELECT * FROM course, class WHERE course.id = class.course_id");
                    while ($record = $result->fetch_object())
                    {
                ?>
                <option value="<?php echo $record->id; ?>">
                    <?php echo $record->title ?>
                </option>
                <?php
                    }
                ?>               
              </select>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="student">Student</label>
            <div class="controls">
              <select id="student" name="student-id">
                <?php
                    $result = $db->query("SELECT * FROM user, profile WHERE user.id = profile.user_id and user.type = 'student'");
                    while ($record = $result->fetch_object())
                    {
                ?>
                <option value="<?php echo $record->id; ?>">
                    <?php echo $record->first_name.' '.$record->last_name ?>
                </option>                  
                <?php
                    }
                ?>
              </select>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="cardholder">Cardholder</label>
            <div class="controls">
              <input type="text" id="cardholder" name="cardholder">
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="amount">Amount</label>
            <div class="controls">
              <input type="text" id="amount" name="amount">
            </div>
          </div>                
          <div class="control-group">
            <label class="control-label" for="description">Description</label>
            <div class="controls">
               <textarea type="text" id="description" name="description"></textarea>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label" for="date">Date</label>
            <div class="controls">
              <input type="date" id="date" name="date">
            </div>
          </div>              
          <div class="control-group">
            <div class="controls">
              <button type="submit" class="btn">Save</button>
            </div>
          </div>
        </form>
    </div>
</div>
    
    <script type="text/javascript">
        $(function() {
            $("#payment-edit").modal('hide');
            $(".payment-edit-button").click(function() {
                $("#payment-edit").modal('show');
                var row = $(this).parent().parent().children();
                
                $(".modal-header h4").html("Edit Payment: #"+$(row[0]).html());
                
                $("#id").val($(row[0]).html());
                $("#id").parent().parent().hide();
                
                $("#course option").each(function(index, value) {
                    if ($.trim($(this).html()) === $(row[1]).html()) {
                        $(this).attr('selected', 'selected');
                    }
                });
                $("#student option").each(function(index, value) {
                    if ($.trim($(this).html()) === $(row[2]).html()) {
                        $(this).attr('selected', 'selected');
                    }
                });
                $("#cardholder").val($(row[3]).html());
                $("#amount").val($(row[4]).html());
                $("#description").val($(row[5]).html());
                $("#date").val($(row[6]).html());
            });
    
        });
    </script>