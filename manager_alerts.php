<?php
session_start();
if(!isset($_SESSION['loginid'])){ header('location:manager_login.php');}

$con = new mysqli('127.0.0.1','root','','charusat_bank', 3307);

if(isset($_GET['block'])) {
    $id = intval($_GET['block']);
    $con->query("UPDATE useraccounts SET account_status='Blocked' WHERE id=$id");
}
if(isset($_GET['unblock'])) {
    $id = intval($_GET['unblock']);
    $con->query("UPDATE useraccounts SET account_status='Active' WHERE id=$id");
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
   <head>
      <meta charset="utf-8">
      <title>Fraud Alerts - Charusat Bank</title>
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
            <li><a href="manager_kyc.php">KYC Verification</a></li>
            <li><a href="manager_alerts.php" class="active">Fraud Alerts</a></li>
            <li><a href="logout.php">Logout</a></li>
         </ul>
      </nav>

<div class="card-body">
<h1 style="text-align:center; color:#CC3300;" >Fraud & Failed Transaction Alerts</h1>
              <div class="table-responsive mt-4">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0" >
                  <thead>
                    <tr class="bg-danger text-white">
                      <th>Alert Type</th>
                      <th>Transaction ID</th>
                      <th>User ID</th>
                      <th>Amount</th>
                      <th>Date</th>
                      <th>Status</th>
                      <th>Account Action</th>
                    </tr>
                  </thead>
				  <tbody>
          <?php
      // Detect fraud: any debit or credit over 50000
      $fraud_query = $con->query("
        SELECT t.*, u.account_status 
        FROM transaction t 
        LEFT JOIN useraccounts u ON t.userid = u.id 
        WHERE t.debit > 50000 OR t.credit > 50000 OR t.status='Failed'
        ORDER BY t.date DESC
      ");
      if ($fraud_query && $fraud_query->num_rows > 0)
      {
        while ($row = $fraud_query->fetch_assoc())
        {
          $amount = $row['debit'] > 0 ? $row['debit'] : $row['credit'];
          $alert_type = ($row['status'] == 'Failed') ? 'Failed Transaction' : 'High Value Transfer';
    ?>
      <tr>
        <td><strong><?php echo $alert_type; ?></strong></td>
        <td><?php echo $row['transactionId'] ?></td>
        <td><?php echo $row['userid'] ?></td>
        <td>Rs. <?php echo $amount ?></td>
        <td><?php echo $row['date'] ?></td>
        <td>
          <?php if($row['account_status'] == 'Blocked') { ?>
            <span class="badge badge-danger">Blocked</span>
          <?php } else { ?>
            <span class="badge badge-success">Active</span>
          <?php } ?>
        </td>
        <td>
          <?php if($row['account_status'] == 'Blocked') { ?>
            <a href="manager_alerts.php?unblock=<?php echo $row['userid'] ?>" class='btn btn-warning btn-sm'>Unblock Account</a>
          <?php } else { ?>
            <a href="manager_alerts.php?block=<?php echo $row['userid'] ?>" class='btn btn-danger btn-sm'>Block Account</a>
          <?php } ?>
        </td>
      </tr>
      <?php
        }
      } else {
        echo "<tr><td colspan='7' class='text-center'>No active fraud alerts.</td></tr>";
      }
     ?>
  </tbody> 
                </table>
              </div>
            </div>
</body>
</html>
