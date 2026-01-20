<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Farmer Marketplace</title>
    <link rel="stylesheet" href="../css/farmer_marketplace.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="marketplace-container">
        <div class="marketplace-header">
            <a href="FarmerController.php?action=dashboard" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
            <h2><i class="fas fa-store"></i> Current Crop Market Prices</h2>
        </div>

        <div class="crop-grid">
            <?php
            // Check if any crops were found by the controller
            if (!empty($marketCrops)) {
                // Loop through each crop passed from the controller
                foreach ($marketCrops as $crop) {
            ?>
                <div class="crop-card">
                    <div class="crop-image-container">
                        <img src="../images/<?php echo htmlspecialchars($crop['crop_image']); ?>" 
                             alt="<?php echo htmlspecialchars($crop['crop_name']); ?>"
                             onerror="this.src='https://via.placeholder.com/250x180?text=No+Image'">
                    </div>
                    <div class="crop-details">
                        <h3><?php echo htmlspecialchars($crop['crop_name']); ?></h3>
                        <div class="price-tag">
                            <span class="currency">$</span>
                            <span class="amount"><?php echo number_format($crop['current_price'], 2); ?></span>
                            <span class="unit">/ kg</span>
                        </div>
                    </div>
                </div>
            <?php 
                } // End foreach
            } else {
                echo "<p>No market data available at the moment.</p>";
            }
            ?>
        </div>
    </div>

</body>
</html>