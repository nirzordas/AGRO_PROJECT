<!DOCTYPE html>
<html>
<head>
    <title>Rent Tools</title>
    <link rel="stylesheet" href="../css/farmer_rent_tools.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="header">
    <span><i class="fas fa-tractor"></i> Rent Tools</span>
    <button class="back-btn" onclick="location.href='FarmerController.php?action=dashboard'">Back to Dashboard</button>
</div>

<div class="container">
    <h2>Available Tools List</h2>
    
    <div class="table-wrapper">
        <table class="fl-table">
            <thead>
                <tr>
                    <th>Tool Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                    <th>Rent Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($tools)): ?>
                    <tr><td colspan="6">No tools available at the moment.</td></tr>
                <?php else: ?>
                    <?php foreach ($tools as $tool): ?>
                        <?php 
                            $isAvailable = $tool['quantity'] > 0; 
                            $statusText = $isAvailable ? 'Available' : 'Out of Stock';
                            $statusClass = $isAvailable ? 'status-active' : 'status-inactive';
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($tool['name']); ?></td>
                            <td><?php echo htmlspecialchars($tool['category'] ?? 'General'); ?></td>
                            <td><?php echo htmlspecialchars($tool['quantity']); ?></td>
                            <td>$<?php echo htmlspecialchars($tool['rent_price']); ?></td>
                            <td>
                                <span class="<?php echo $statusClass; ?>">
                                    <?php echo $statusText; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($isAvailable): ?>
                                    <button class="rent-btn" 
                                            data-id="<?php echo $tool['id']; ?>" 
                                           data-name="<?php echo $tool['name']; ?>">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                <?php else: ?>
                                    <button class="rent-btn disabled" disabled>Unavailable</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="../js/farmer_script.js"></script>

</body>
</html>