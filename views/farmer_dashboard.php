<!DOCTYPE html>
<html>
<head>
  <title>Farmer Dashboard</title>
  <link rel="stylesheet" href="../css/farmer_dashboard.css">
</head>
<body>
<div class="header">
  <span>Farmer Dashboard</span>
  <button class="logout-btn" onclick="location.href='../controllers/FarmerController.php?action=logout'">Logout</button>
</div>

<div class="container">
  <div class="sidebar">
    <a href="FarmerController.php?action=history_page">Rent Tool History</a>
    <a href="FarmerController.php?action=orders_page">Order History</a>
  </div>

  <div class="main">
    <h2>Welcome, Farmer</h2>
    <div class="cards">
      <div class="card">
        <h3>Marketplace</h3>
        <button onclick="location.href='FarmerController.php?action=marketplace'">Go to Marketplace</button>
      </div>
      <div class="card">
        <h3>Upload Crops</h3>
        <button onclick="location.href='FarmerController.php?action=upload_crops_page'">Upload Now</button>
      </div>
      <div class="card">
        <h3>View Orders</h3>
        <button onclick="location.href='FarmerController.php?action=orders_page'">View Orders</button>
      </div>
      <div class="card">
        <h3>Rent Tools</h3>
        <button onclick="location.href='FarmerController.php?action=rent_tools_page'">Rent Tools</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>