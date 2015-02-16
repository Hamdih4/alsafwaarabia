/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

var user = {
    email: 'admin@alsafwaarabia.com',
    type: 'admin'
};

var common = {
    container: '-container',
    table: '-table',
    close: '-close-btn',
    open: '-open-btn',
    new: '-new-btn',
    save: '-save-btn',
    edit: '-edit-btn',
    remove: '-remove-btn',
    input: '-input',
    records: '-records',
    error: '-error',
    success: '-success'
}

var courses = {
  title: 'Courses',
  titleIcon: 'glyphicon-book',
  getURL: function () {
    return '../web-services/courses.php?email='+user.email+'&type='+user.type;
  },
  getAddRecordURL: function () {
    return '../web-services/add-course.php';
  },
  getDeleteRecordURL: function () {
    return '../web-services/delete-course.php';
  },
  getEditRecordURL: function () {
    return '../web-services/edit-course.php';
  },
  data: 'courses',
  cols: ['Course ID', 'Title', 'Description'],
  fields: ['id', 'title', 'description']
};

var payments = {
  title: 'Payments',
  titleIcon: 'glyphicon-usd',
  getURL: function () {
    return '../web-services/payments.php?email='+user.email+'&type='+user.type;
  },
  getAddRecordURL: function () {
    return '../web-services/add-payment.php';
  },
  getDeleteRecordURL: function () {
    return '../web-services/delete-payment.php';
  },
  getEditRecordURL: function () {
    return '../web-services/edit-payment.php';
  },  
  data: 'payments',
  cols: ['Transaction ID', 'Cardholder', 'Amount', 'Description', 'Date'],
  fields: ['transaction_id', 'cardholder', 'amount', 'description', 'date']
};

var users = {
  title: 'Users',
  titleIcon: 'glyphicon-user',
  getURL: function () {
      return '../web-services/users.php?email='+user.email+'&type='+user.type;
  },
  getAddRecordURL: function () {
    return '../web-services/add-user.php';
  },
  getDeleteRecordURL: function () {
    return '../web-services/delete-user.php';
  },
  getEditRecordURL: function () {
    return '../web-services/edit-user.php';
  },  
  data: 'users',
  cols: ['User ID', 'Email', 'Password', 'Type'],
  fields: ['id', 'email', 'password', 'type']
};