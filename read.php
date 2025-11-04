<?php
include 'connect.php';

?>
<html>
<head>
  <title>Blood Supplier Management</title>
  <link rel="stylesheet" href="supplier1.css">
</head>

<body>
  <div id="main">
    <table>
      <div id="A+">
        <th>Sino</th>
        <th>Name</th>
        <th>BloodGroup</th>
        <th>Quantity</th>
        
      </div>
      <tbody>
        <?php
        $sql="Select * from `donertable1`";
        $result=mysqli_query($con,$sql);
        while($row=mysqli_fetch_assoc($result))
        {
            $id=$row['id'];
            $hname= $row['hname'];
            $bgroup= $row['bgroup'];
            $bags= $row['bags'];
            echo '
               <tr>
          <td>'.$id.'</td>
          <td>'.$hname.'</td>
          <td>'.$bgroup.'</td>
          <td>'.$bags.'</td>
        </tr>
        ';
        }
        
        

        ?>
     
      </tbody>
    </table>

  </div>
</body>
</html>

