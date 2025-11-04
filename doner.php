<?php
include 'connect.php';
if(isset($_POST['submit']))
{
   $hname=$_POST['hname'];
   $bgroup=$_POST['blood'];
   $npack=$_POST['bag'];
   
   $sql="insert into `donertable1` (hname,bgroup,bags) values ('$hname','$bgroup','$npack')";

   $result=mysqli_query($con,$sql);
   if($result){
    header('location:read.php');
   }
   else{
    die(mysqli_error($con));
   }


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Blood Banking System</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Supplier Management</title>
    <link rel="stylesheet" href="style1.css">
   
 
</head>
<body>
   
    <header>
        <h1>Blood Supplier Management<br> System</h1>
    </header>
    <div class="container">
        <form method="post">
            <h2>Register Patient</h2>           
            <label>Name:</label>
            <input type="text"  name="hname">
            <label for="bloodGroup">Blood Group:</label>
            <select name="blood">
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="AB+">AB+</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
            </select>
            <label >number of bags:</label>
            <input type="number"  required name="bag">


            <!-- <label for="contact">Contact:</label>
            <input type="tel" id="contact" required>

            <label for="address">Address:</label>
            <input type="text" id="address" required> -->

            <button type="submit" name="submit" >Submit</button>
        </form>

        <div id="patientList">
            <h2>Patients</h2>
            <ul id="patients"></ul>
        </div>
    </div>
    <div class="container my-5">
        <table class="table">
</table>

    </div>
    <script src="script1.js"></script>
</body>
</html>
