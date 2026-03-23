<?php
//inlcude constants.php file here
include ('../config/constants.php');

// 1. Get The ID of admin to be deleted
 $id = $_GET['id'];
// 2. Create SQL Query to delete Admin
$sql = "DELETE FROM tbl_admin where id = $id";

//Execute the Query
$res = mysqli_query($conn,$sql);

//Check whether the query executed successfully or not
if ($res == true)
  {
    // Query Executed Successfuly and Admin Deleted
    // echo "Admin Deleted";
    //Create a Session variable to display message 
    $_SESSION['delete']  = "Admin Deleted Successfully";
    //Redirect To Manage Dmin Page
  header('localhost:'.SITEURL.)
    }
  else
    {
      //Failed to Delete Admin
      echo "Failed To Delete Admin";
    }

// 3. Redirect to Manage Admin Page with message (success/)
?>