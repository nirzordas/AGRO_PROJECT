<!DOCTYPE html>
<html>
<head>
    <title>Upload Crops</title>
    <link rel="stylesheet" href="../css/farmer_upload_crops.css">
</head>
<body>

<div class="header">
    <span>Upload Crops</span>
    <button onclick="location.href='FarmerController.php?action=dashboard'">Back</button>
</div>

<div class="container">
    <form id="uploadForm">
        <h2>Add New Crop</h2>
        <input type="text" name="cropsName" placeholder="Crop Name (e.g. Potato)" required>
        <input type="number" name="price" placeholder="Price per Kg (৳)" required>
        <input type="number" name="quantity_in_kg" placeholder="Quantity (kg)" required>
        
        <button type="submit" class="submit-btn">Upload Crop</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="../js/farmer_script.js"></script>

</body>
</html>