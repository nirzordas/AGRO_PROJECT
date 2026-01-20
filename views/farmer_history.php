<!DOCTYPE html>
<html>
<head>
    <title>Rent History</title>
    <link rel="stylesheet" href="../css/farmer_orders.css"> </head>
<body>

<div class="header">
    <span>My Rental History</span>
    <button onclick="location.href='FarmerController.php?action=dashboard'">Back</button>
</div>

<div class="container">
    <h2>Tools I Have Rented</h2>

    <?php if (empty($history)): ?>
        <p>You haven't rented any tools yet.</p>
    <?php else: ?>
        <div class="cards">
            <?php foreach ($history as $item): ?>
            <div class="order-card">
                <p><strong>Tool Name:</strong> <?php echo htmlspecialchars($item['tool_name']); ?></p>
                <p><strong>Quantity:</strong> <?php echo htmlspecialchars($item['quantity']); ?></p>
                <p><strong>Date Rented:</strong> <?php echo htmlspecialchars($item['rent_date']); ?></p>
                <p style="color:green; font-weight:bold;">Status: Rented</p>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>