<?php
include('partials/menu.php');
?>

<!-- main content starts -->
 <div class="main-content"> 
  <div class="wrapper">
  <h1>Manage Admin</h1>
  <br>
  <br>
  <?php
  if(isset($_SESSION['add']))
    {
      echo $_SESSION['add'];//Displaying Session Me ssage
      unset($_SESSION['add']);//Removing Session Message
    }
  ?>
  <br>
  <br>
  <!-- Button to Add Admin -->
  <a href="add-admin.php" class="btn-primary">Add Admin</a>
  <br>
  <br>

  <table class="tbl-full">
    <tr>
      <th>S.N</th>
      <th>Full Name</th>
      <th>Username</th>
      <th>Actions</th>
    </tr>
    <?php
    // Query to get all admin
    $sql = "SELECT * from tbl_admin";
    // Execute the Query
    $res = mysqli_query($conn,$sql);
    //Check Whether the Query is Executed or not
    if ($res == TRUE)
      {
        //Count Roes to Check whether we data in databse or not
        $count = mysqli_num_rows($res); //Function to get all the rows in databse
        
        $sn = 1; //Create a Value And Asign the Value
        //Check the num of rows
        if ($count>0)
          {
            //We have data in database
            while($rows = mysqli_fetch_assoc($res))
              {
                //Using While loop to get all the data from database
                //And while loop will execute as long as we have data in database

                //Get individual Data
                {
                  $id = $rows['id'];
                  $full_name = $rows['full_name'];
                  $username = $rows['username'];

                  // Display the Value in our table
                }?>
                <tr>
                <td><?php echo $sn++; ?> . </td>
                <td><?php
                echo $full_name
                ?>
                </td>
                <td><?php echo
                $username
                ?></td>
                <td>
                  <a href="#" class="btn-secondary">Update Admin</a>
                  <a href="<?php echo SITEURL; ?>admin/delete-admin.php?id=<?php echo $id;?>" class="btn-danger">Delete Admin</a>
                </td>
                </tr>
                <?php
              }
            }
          else
            {
              //We Do not have data in Database
            }
        }
    ?>
  </table>
</div>
</div>
<!-- main content ends -->

<?php
include ('partials/footer.php');
?>