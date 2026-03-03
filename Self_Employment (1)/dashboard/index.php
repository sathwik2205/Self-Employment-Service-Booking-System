<?php include ('includes/connection.php'); ?>
<?php include('includes/adminheader.php');  ?>
<?php 

?>

 <div id="wrapper">
       
       <?php include 'includes/adminnav.php';?>
        <div id="page-wrapper">

            <div class="container-fluid">

                
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                            Welcome 
                            <small><?php echo $_SESSION['username']; ?></small>
                        </h1>
<?php if($_SESSION['role'] == 'Admin') {
?>
<h3 class="page-header">
                            <center> <marquee width = 70% ><font color="green" > Self Employment Service booking...</font></marquee></center>
                        </h3>
<div class="row">
<div class="col-lg-12">
        <div class="table-responsive">

<form action="" method="post">
            <table class="table table-bordered table-striped table-hover">


            <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Father Name </th>
                        <th>Date of Birth</th>
                        <th>Registred on </th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Phone No</th>
                        <th>User Name</th>
                        <th>Password</th>
                        <th>Gender</th>
                        <th>Education</th>
                        <th>Skills</th>
                        <th>Experience</th>
                        <th>Projects Done</th>
                        <th>Address</th>
                        <th>Requirment</th>
                        <th>Status</th>
                        <th>Delete</th>
                        
                    </tr>
                </thead>
                <tbody>

                 <?php

$query = "SELECT * FROM users ORDER BY registredon DESC";
$run_query = mysqli_query($conn, $query) or die(mysqli_error($conn));
if (mysqli_num_rows($run_query) > 0) {
while ($row = mysqli_fetch_array($run_query)) {
    $id = $row['id'];
    $fullname = $row['fullname'];
    $fathername = $row['fathername'];
    $dateofbirth = $row['dateofbirth'];
    $role = $row['role'];
    $email = $row['email'];
    $phoneno = $row['phoneno'];
    $username = $row['username'];
    $password = $row['password'];
    $gender = $row['gender'];
    $education = $row['education'];
    $skills = $row['skills'];
    $experience = $row['experience'];
    $projects = $row['projects'];
    $address = $row['address'];
    $requirment = $row['requirment'];
    $status = $row['status'];
   
    echo "<tr>";
    echo "<td>$id</td>";
    echo "<td> $fullname</td>";
    echo "<td>$fathername</td>";
    echo "<td>$dateofbirth</td>";
    echo "<td>$role</td>";
  
    echo "<td>$email</td>";
    echo "<td>$phoneno</td>";
    echo "<td>$username</td>";
   
    echo "<td>$password</td>";
  
    echo "<td>$gender</td>";
    echo "<td>$education</td>";
    echo "<td>$skills</td>";
    echo "<td>$experience</td>";
    echo "<td>$projects</td>";
    echo "<td>$address</td>";
    echo "<td>$requirment</td>";
   
    echo "<td>$status</td>";
    
    echo "<td><a onClick=\"javascript: return confirm('Are you sure you want to approve this note?')\"href='?approve=$id'><i class='fa fa-times' style='color: red;'></i>Approve</a></td>";

    echo "<td><a onClick=\"javascript: return confirm('Are you sure you want to delete this post?')\" href='?del=$id'><i class='fa fa-times' style='color: red;'></i>delete</a></td>";

    echo "</tr>";

}
}
?>


                </tbody>
            </table>
</form>
</div>
</div>
</div>
 <?php
 
    if (isset($_GET['del'])) {
        $note_del = mysqli_real_escape_string($conn, $_GET['del']);
        $file_uploader = $_SESSION['username'];
        $del_query = "DELETE FROM users WHERE id='$note_del'";
        $run_del_query = mysqli_query($conn, $del_query) or die (mysqli_error($conn));
        if (mysqli_affected_rows($conn) > 0) {
            echo "<script>alert('Record deleted successfully');
            window.location.href='index.php';</script>";
        }
        else {
         echo "<script>alert('error occured.try again!');</script>";   
        }
        }

         if (isset($_GET['approve'])) {
        $note_approve = mysqli_real_escape_string($conn,$_GET['approve']);
        $approve_query = "UPDATE users SET status='approved' WHERE id='$note_approve'";
        $run_approve_query = mysqli_query($conn, $approve_query) or die (mysqli_error($conn));
        if (mysqli_affected_rows($conn) > 0) {
            echo "<script>alert('Record approved successfully');
            window.location.href='index.php';</script>";
        }
        else {
         echo "<script>alert('error occured.try again!');</script>";   
        }
        }
       

?>



<?php 
}
else {
    ?>


 <h3 class="page-header">
                            <center> <marquee width = 70% ><font color="green" ><?php echo $_SESSION['role']; ?>  Self employment booking</font><font color="brown"> Service by Admin</font></marquee></center>
                        </h3>

                    </div>
                </div>
<div class="row">
<div class="col-lg-12">
        <div class="table-responsive">

<form action="" method="post">
            <table class="table table-bordered table-striped table-hover">


             <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Father Name </th>
                        <th>Date of Birth</th>
                        <th>Registred on </th>
                        <th>Role</th>
                       <!-- <th>Email</th>
                        <th>Phone No</th>
                        <th>User Name</th>
                        <th>Password</th>
                        <th>Delete</th>
                        <th>Address</th>-->
                        <th>Gender</th>
                        <th>Education</th>
                        <th>Skills</th>
                        <th>Experience</th>
                        <th>Projects Done</th>
                       
                        <th>Requirment</th>
                        <th>Status</th>
                      
                        
                    </tr>
                </thead>
                <tbody>

                 <?php
                // $currentusercourse = $_SESSION['course'];

$query = "SELECT * FROM users WHERE role = 'user' AND status = 'approved' ORDER BY registredon DESC";
$run_query = mysqli_query($conn, $query) or die(mysqli_error($conn));
if (mysqli_num_rows($run_query) > 0) {
while ($row = mysqli_fetch_array($run_query)) {
    $id = $row['id'];
    $fullname = $row['fullname'];
    $fathername = $row['fathername'];
    $dateofbirth = $row['dateofbirth'];
    $role = $row['role'];
    $gender = $row['gender'];
    $education = $row['education'];
    $skills = $row['skills'];
    $experience = $row['experience'];
    $projects = $row['projects'];
    $requirment = $row['requirment'];
   
   
    echo "<tr>";
    echo "<td>$id</td>";
    echo "<td> $fullname</td>";
    echo "<td>$fathername</td>";
    echo "<td>$dateofbirth</td>";
    echo "<td>$role</td>";
    echo "<td>$gender</td>";
    echo "<td>$education</td>";
    echo "<td>$skills</td>";
    echo "<td>$experience</td>";
    echo "<td>$projects</td>";
    echo "<td>$requirment</td>";
    echo "<td>approved by Admin</td>";
    
   

    echo "</tr>";


}
}
?>
  </tbody>
            </table>
</form>
</div>
</div>
</div>
<?php }
 
 ?>




<script src="js/jquery.js"></script>
<script src="js/bootstrap.min.js"></script>
</body>
</html>