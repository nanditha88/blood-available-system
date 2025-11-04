<?php
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Blood Banking System</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blood Supplier Management</title>
    <link rel="stylesheet" href="stylesearch.css">
  
</head>
<body> 
    
 
  

    <header>
        <h1>Blood Supplier Management<br> System</h1>
    </header>
    <div class="container">
        <form method="post">
            <h2>search for Blood</h2>           
            <label for="bloodGroup">Blood Group:</label>
            <select name="search">
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="AB+">AB+</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
            </select>

            
            <label>no of bags</label>
            <input type="number" name="bag">

            <button type="submit" name="submit" >Submit</button>
        </form>
        <div class="con my-5">
            <table class="table">
                <?php
                if(isset($_POST['submit']))
                {
                    $search=$_POST['search'];
                    $sql="Select * from `donertable1`where bgroup='$search'";
                    $result=mysqli_query($con,$sql);
                    if($result)
                    {
                        if(mysqli_num_rows($result)>0){
                            echo '<thead>
                            <tr>
                            <th> sno</th>
                               <th>Name</th>
                                <th>blood group</th>
                                <th>quantity</th>
                                </tr>
                                </thead>
                                ';
                               while( $row=mysqli_fetch_assoc($result)){
                                echo '<tbody>
                                <tr>
                                  <td>'.$row['id'].'</td>
                                   <td><a href = "searchhname.php">'.$row['hname'].'</a></td>
                                    <td>'.$row['bgroup'].'</td>
                                    <td>'.$row['bags'].'</td>

                                </tr>
                                <tbody>
                                ';
                            }

                        }
                        else{
                            echo '<h2>data not found</h2>';
                        }
                    }
                   
                }
                ?>
              
              
                </table>
                </div>

</div>   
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
