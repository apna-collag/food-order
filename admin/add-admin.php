<?php
include ('partials/menu.php');
?>
<div class="main-content">
  <div class="wrapper">
    <h1>
      Add Admin
    </h1>
    <br>
    <br>
    <?php
    if (isset($_SESSION['add'])) //Checking whether the session is set or not
    {
      echo $_SESSION['add'];//Display the Session mEssage if Set
      unset($_SESSION['add']);//Remove Session Message
      }
    ?>
    <form action="" method="POST">
      <table class="tbl-30">
        <tr>
          <td>Full Name:</td>
          <td><input type="text" name="full_name" placeholder="Enter Your Name"></td>
        </tr>
        <tr>
          <td>Username:</td>
          <td><input type="text" name="username" placeholder="Your Username"></td>
        </tr>
        <tr>
          <td>Password: </td>
          <td><input type="password" name="password" placeholder="Your Password"></td>
        </tr>
        <td colspan='2'>
          <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
        </td>
      </table>
    </form>
  </div>
</div>



<?php
include('partials/footer.php');
?>

<?php
//process the value from form and save it into database
//check whether the submit button is clicked or not 
if (isset($_POST["submit"]))
{
  // Button CLicked
  // echo "Button Clicked";
  // Get the data from out of form
   $full_name = $_POST["full_name"];
   $username= $_POST["username"];
   $password= md5($_POST["password"]);//password encryption with md5

  //2.SQL Qury to save data into data into database
    $sql = " INSERT INTO tbl_admin SET
    full_name = '$full_name',
    username = '$username',
    pass = '$password'
    ";
    //3.eXECUTING QUERY AND SAVING DATA INTO DATABASE
    $res = mysqli_query($conn,$sql) or die (mysqli_error($conn));
    //4.Check whether the (Query is Executed) data is inserted or not and display appropriate message
    if ($res==TRUE)
      {
        //Data Inserted
        // echo "Data Inserted";
        // Create a Session Variable to Display Message
        $_SESSION['add'] = "Admin Added Successfully";
        // Redirect it to Manage Admin 
        header("location:".SITEURL.'admin/manage-admin.php');
        }
      else
        {
          // Failed to Insert Data
          // echo "Failed to Insert Data";
          // Create a Session Variable to Display Message
        $_SESSION['add'] = "Failed to Add Admin";
        // Redirect it to Add Admin 
        header("location:".SITEURL.'admin/add-admin.php');
        }
    
    }
    
?>