/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

var user = {
    email: 'admin@alsafwaarabia.com',
    type: 'admin'
};

var courses = {
  container: 'courses-container',
  table: 'courses-table',
  title: 'Courses',
  titleIcon: 'glyphicon-book',
  buttons: {
    close: 'courses-close-btn',
    open: 'courses-btn',
    new: 'new-course-btn',
    save: 'save-courses-btn'
  },
  getURL: function () {
    return '../web-services/courses.php?email='+user.email+'&type='+user.type;
  },
  getAddRecordURL: function () {
    return '../web-services/add-course.php';
  },
  data: 'courses',
  input: 'courses-input',
  records: 'courses-records',
  alert: 'courses-alert',
  success: 'courses-success',
  cols: ['Course ID', 'Title', 'Description', 'Time'],
  fields: ['id', 'title', 'description', 'time']
};

var payments = {
  container: 'payments-container',
  table: 'payments-table',
  title: 'Payments',
  titleIcon: 'glyphicon-usd',
  buttons: {
    close: 'payments-close-btn',
    open: 'payments-btn',
    new: 'new-payment-btn',
    save: 'save-payments-btn'
  },
  getURL: function () {
    return '../web-services/payments.php?email='+user.email+'&type='+user.type;
  },
  getAddRecordURL: function () {
    return '../web-services/add-payment.php';
  },  
  data: 'payments',
  input: 'payments-input',
  records: 'payments-records', 
  alert: 'payments-alert',
  success: 'payments-success',
  cols: ['Transaction ID', 'Cardholder', 'Amount', 'Date'],
  fields: ['id', 'cardholder', 'amount', 'date']
};

var users = {
  container: 'users-container',
  table: 'users-table',
  title: 'Users',
  titleIcon: 'glyphicon-user',
  buttons: {
    close: 'users-close-btn',
    open: 'users-btn',
    new: 'new-user-btn',
    save: 'save-user-btn'
  },
  getURL: function () {
      return '../web-services/users.php?email='+user.email+'&type='+user.type;
  },
  getAddRecordURL: function () {
    return '../web-services/add-user.php';
  },   
  data: 'users',
  input: 'users-input',
  records: 'users-records',
  alert: 'users-alert',
  success: 'users-success',
  cols: ['User ID', 'Email', 'Password', 'Type'],
  fields: ['id', 'email', 'password', 'type']
};