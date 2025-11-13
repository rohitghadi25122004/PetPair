<?php
session_start();
@include("./components/header2.php");
include "config/database.php";
if(!isset($_SESSION["user"])){
  header("Location:login.php");
}
 if($_SESSION["Role_id"]==1){
    $_SESSION["status"]=2;
    header("Location:login.php");
}
?>

<?php 
  $count_qry = mysqli_query($conn, "select count(uid) as cnt from users where Role_id=2 or Role_id=3 group by(Role_id);");
  $seller_data = mysqli_fetch_assoc($count_qry);
  $buyer_data = mysqli_fetch_assoc($count_qry);
?>
<head>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);
      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['Task', 'Hours per Day'],
          ['Buyers', <?php echo $seller_data['cnt']; ?>],
          ['Seller', <?php echo $buyer_data['cnt']; ?>]
        ]);

        var options = {
          title: 'Total users:',
          pieHole: 0.4,
        };

        var chart = new google.visualization.PieChart(document.getElementById('donutchart'));
        chart.draw(data, options);
      }
    </script>
<style>
    .links .rounded:hover {
      background-color: #F25025 !important;
      color: #fff !important;
    }
    .card {
      transition: background-color 0.3s, color 0.3s;
    }
    .card:hover {
      background-color: #F25025 !important;
      color: #fff !important;
    }
    .card:hover a {
      color: #fff !important;
    }
    .file-drop-area {
      position: relative;
      background-color: #fff;
      display: flex;
      align-items: center;
      width: 450px;
      max-width: 100%;
      padding: 25px;
      border: 1px dashed rgba(255, 255, 255, 0.4);
      border-radius: 3px;
      transition: 0.2s;
    }
    .choose-file-button {
      flex-shrink: 0;
      background-color: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 255, 255, 0.1);
      border-radius: 3px;
      padding: 8px 15px;
      margin-right: 10px;
      font-size: 12px;
      text-transform: uppercase;
    }
    .file-message {
      font-size: small;
      font-weight: 300;
      line-height: 1.4;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .file-input {
      position: absolute;
      left: 0;
      top: 0;
      height: 100%;
      width: 100%;
      cursor: pointer;
      opacity: 0;
    }
    .mt-100 {
      margin-top: 100px;
    }
</style>
</head>
<body>
  <!-- main section-->
  <div class="container p-3 rounded shadow mt-3">
    <p class="text-end w-100 h2 text-warning pe-5 me-5">
      User Analysis    
    </p>
    <div id="donutchart" style="width: 900px; height: 400px;"></div>
  </div>

  <!--Photos-->
  <div class="container p-3 mt-4">
    <div class="row row-cols-1 row-cols-md-3 g-4">
      <div class="col">
        <div class="card bg-warning h-100">
          <div class="card-body">
            <a href="pets_review.php" class="h4 text-dark text-decoration-none">Review Pets</a>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card bg-warning h-100">
          <div class="card-body">
            <a href="accessory_review.php" class="h4 text-dark text-decoration-none">Review Accessories</a>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card bg-warning h-100">
          <div class="card-body">
            <a href="food_reviw.php" class="h4 text-dark text-decoration-none">Review Food</a>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card bg-warning h-100">
          <div class="card-body">
            <a href="order.php" class="h4 text-dark text-decoration-none">View Orders</a>
          </div>
        </div>
      </div>
      
      <div class="col">
        <div class="card bg-warning h-100">
          <div class="card-body">
            <a href="adding_filter.php" class="h4 text-dark text-decoration-none">Adding Filter</a>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card bg-warning h-100">
          <div class="card-body">
            <a href="user_listing.php" class="h4 text-dark text-decoration-none">User Listing</a>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card bg-warning h-100">
          <div class="card-body">
            <a href="seller_listing.php" class="h4 text-dark text-decoration-none">Seller Listing</a>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
