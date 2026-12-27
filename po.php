<?php
// db connection
include "db.php";

// insert sql
if( isset( $_POST['i_submit'] ) ){

  $category = $_POST['c_category'];
  $category = $_POST['c_category'];
  $category = $_POST['c_category'];
  $category = $_POST['c_category'];
  $category = $_POST['c_category'];

  $c_insertsql = "INSERT INTO category(fields) VALUES ( '$category' )";

  if( $conn -> query($c_insertsql) ){
    $result = "<h2 class='text-success'>Data inserted successfully</h2>";
  }else{
    die( $conn -> error );
  }

}

?>