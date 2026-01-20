<?php
require_once 'db.php'; // Make sure this points to your database connection

// 1. UPLOAD CROP
function addCrop($name, $price, $qty, $farmerId) {
    global $conn;
    $name = mysqli_real_escape_string($conn, $name);
    $sql = "INSERT INTO crops (cropsName, price, quantity_in_kg, farmers_id)
            VALUES ('$name', '$price', '$qty', '$farmerId')";
    return mysqli_query($conn, $sql);
}

// 2. GET ALL TOOLS (For Rent Page)
function getAllTools() {
    global $conn;
    $result = mysqli_query($conn, "SELECT * FROM tools");
    $tools = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $tools[] = $row;
    }
    return $tools;
}

// 3. RENT A TOOL
function rentTool($toolId, $farmerId, $qty) {
    global $conn;
    // Get tool details first
    $query = "SELECT toolsName, rent_price FROM tools WHERE id = '$toolId'";
    $res = mysqli_query($conn, $query);
    $tool = mysqli_fetch_assoc($res);
    
    if (!$tool) return false;

    $name = $tool['toolsName'];
    $price = $tool['rent_price'];

    // Insert into history
    $sql = "INSERT INTO tools_history (toolsName, toolsId, price, farmers_id, quantity) 
            VALUES ('$name', '$toolId', '$price', '$farmerId', '$qty')";
    return mysqli_query($conn, $sql);
}

// 4. GET ORDERS (For View Orders Page)
function getFarmerOrders($farmerId) {
    global $conn;
    $sql = "SELECT * FROM order_history WHERE farmers_id = '$farmerId'";
    $result = mysqli_query($conn, $sql);
    $orders = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $orders[] = $row;
    }
    return $orders;
}

// 5. GET RENT HISTORY
function getToolHistory($farmerId) {
    global $conn;
    $sql = "SELECT * FROM tools_history WHERE farmers_id = '$farmerId'";
    $result = mysqli_query($conn, $sql);
    $history = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $history[] = $row;
    }
    return $history;
}
?>