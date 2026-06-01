<?php
session_start();
if(!isset($_SESSION['loginid'])){ header('location:manager_login.php');}

$con = new mysqli('127.0.0.1','root','','charusat_bank', 3307);

if(isset($_GET['approve'])) {
    $id = intval($_GET['approve']);
    $con->query("UPDATE useraccounts SET kyc_status='Approved' WHERE id=$id");
}
if(isset($_GET['reject'])) {
    $id = intval($_GET['reject']);
    $con->query("UPDATE useraccounts SET kyc_status='Rejected' WHERE id=$id");
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
   <head>
      <meta charset="utf-8">
      <title>KYC Verification - Charusat Bank</title>
    <link href="images/charusat_symbol.jpg" rel="icon">
   <link href="images/charusat_symbol.jpg" rel="apple-touch-icon">

	<link rel="stylesheet" type="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="style.scss"/>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
   </head>
   <body>
      <nav>
         <div class="logo" >
         <img src="images/charusat_symbol.jpg" width="45" alt="" class="logo-img">
         Charusat Bank
         </div>
        <style> 
        .logo-img{ margin-bottom: -9px; }
    @import url('https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap');
*{ margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; } 
nav{ display: flex; height: 80px; width: 100%; background: #1b1b1b; align-items: center; justify-content: space-between; padding: 0 50px 0 100px; flex-wrap: wrap; }
nav .logo { color: #fff; font-size: 29px; font-weight: 600; margin-left: -24px; }
nav ul{ display: flex; flex-wrap: wrap; list-style: none; }
nav ul li{ margin: 0 5px; }
.logo-img { margin-bottom: 6px; }
nav ul li a{ color: #f2f2f2; text-decoration: none; font-size: 18px; font-weight: 500; padding: 8px 15px; border-radius: 5px; letter-spacing: 1px; transition: all 0.3s ease; }
nav ul li a.active, nav ul li a:hover{ color: #111; background: #fff; }
nav .menu-btn i{ color: #fff; font-size: 22px; cursor: pointer; display: none; }
input[type="checkbox"]{ display: none; }
        </style>
         <ul>
            <li><a href="manager_home.php">Home</a></li>
            <li><a href="manager_accounts.php">Accounts</a></li>
            <li><a href="addnewaccount.php">Add new Account</a></li>
            <li><a href="manager_kyc.php" class="active">KYC Verification</a></li>
            <li><a href="manager_alerts.php">Fraud Alerts</a></li>
            <li><a href="logout.php">Logout</a></li>
         </ul>
      </nav>

<div class="card-body">
<h1 style="text-align:center; color:#CC3300;" >KYC Verification</h1>
              <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" >
                  <thead>
                    <tr>
                      <th>Id</th>
					            <th>Profile Picture</th>
                      <th>Holder Name</th>
                      <th>Account No.</th>
                      <th>Aadhaar</th>
                      <th>KYC Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
				  <tbody>
          <?php
      $i=0;
      $array = $con->query("select * from useraccounts where kyc_status='Pending'");
      if ($array && $array->num_rows > 0)
      {
        while ($row = $array->fetch_assoc())
        {$i++;
    ?>
      <tr>
        <th scope="row"><?php echo $i ?></th>
        <td><center> <img src="<?php echo "images/".$row['profile'];?>" width="80px" height="80px" alt="image"></center></td>
        <td><?php echo $row['name'] ?></td>
        <td><?php echo $row['accountno'] ?></td>
        <td><?php echo $row['aadhaar'] ?></td>
        <td><span class="badge badge-warning"><?php echo $row['kyc_status'] ?></span></td>
        <td>
          <a href="manager_kyc.php?approve=<?php echo $row['id'] ?>" class='btn btn-success btn-sm'>Approve</a>
          <a href="manager_kyc.php?reject=<?php echo $row['id'] ?>" class='btn btn-danger btn-sm'>Reject</a>
        </td>
      </tr>
      <?php
        }
      } else {
        echo "<tr><td colspan='7' class='text-center'>No pending KYC requests.</td></tr>";
      }
     ?>
  </tbody> 
                </table>
              </div>
            </div>
</body>
</html>
