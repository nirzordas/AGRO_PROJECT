<!DOCTYPE html>
<html>
<head>
  <title>My Orders</title>
  <link rel="stylesheet" href="../css/farmer_orders.css"> 
</head>
<body>

<div class="header">
  <span>My Orders</span>
  <button onclick="location.href='FarmerController.php?action=dashboard'">Back</button>
</div>

<div class="container">
  <h2>Orders Received</h2>

  <?php if (empty($orders)): ?>
      <div class="card">
          <p>No orders found yet.</p>
      </div>
  <?php else: ?>
      <div class="cards">
        <?php foreach ($orders as $order): ?>
        <div class="order-card" style="background:white; padding:15px; margin:10px; border-radius:8px; box-shadow:0 2px 5px rgba(0,0,0,0.1);">
            <p><strong>Order ID:</strong> #<?php echo $order['orderId']; ?></p>
            <p><strong>Crop:</strong> <?php echo $order['cropsName']; ?></p>
            <p><strong>Price:</strong> ৳<?php echo $order['price']; ?></p>
            <p><strong>Date:</strong> <?php echo $order['order_date']; ?></p>
        </div>
        <?php endforeach; ?>
      </div>
  <?php endif; ?>

</div>
</body>
</html>