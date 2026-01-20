<?php
session_start();

// Database configuration
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'agriculture';

// Security Check: If not logged in, go to login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'Farmer') {
    header("Location: ../views/login.php");
    exit;
}

$farmer_id = $_SESSION['user_id'];
$username = $_SESSION['user_name'] ?? 'Farmer'; 
$action = $_GET['action'] ?? 'dashboard';

// =========================================================
//                  CONTROLLER LOGIC
// =========================================================

if ($action == 'dashboard') {
    include '../views/farmer_dashboard.php';
}

// --- 1. UPLOAD CROPS PAGE ---
elseif ($action == 'upload_crops_page') {
    include '../views/farmer_upload_crops.php';
}

// --- 2. RENT TOOLS PAGE ---
elseif ($action == 'rent_tools_page') {
    // Connect to DB to get tools list
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $tools = [];
    $result = $conn->query("SELECT * FROM tools");
    if ($result) { 
        while($r = $result->fetch_assoc()) {
            $tools[] = $r; 
        } 
    }
    include '../views/farmer_rent_tools.php';
}

// --- 3. VIEW ORDERS PAGE ---
elseif ($action == 'orders_page') {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $orders = [];
    // Select orders for this specific farmer
    $sql = "SELECT * FROM orders WHERE farmer_id = $farmer_id ORDER BY order_date DESC";
    $result = $conn->query($sql);
    
    if ($result) { 
        while($r = $result->fetch_assoc()) {
            $orders[] = $r; 
        } 
    }
    include '../views/farmer_orders.php';
}

// --- 4. RENT HISTORY PAGE (UPDATED) ---
elseif ($action == 'history_page') {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $history = [];
    
    // Fetch rental history for this farmer
    // (Ensure you have run the CREATE TABLE tools_history SQL I gave you earlier)
    $sql = "SELECT * FROM tools_history WHERE farmer_id = $farmer_id ORDER BY rent_date DESC";
    $result = $conn->query($sql);
    
    if ($result) { 
        while($r = $result->fetch_assoc()) {
            $history[] = $r; 
        } 
    }
    include '../views/farmer_history.php';
}

// --- 5. MARKETPLACE PAGE ---
elseif ($action == 'marketplace') {
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $marketCrops = [];
    
    $sql = "SELECT * FROM marketplace_crops";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $marketCrops[] = $row;
        }
    }
    include '../views/farmer_marketplace.php';
}


// =========================================================
//                  FORM SUBMISSIONS (JSON)
// =========================================================

// --- HANDLE CROP UPLOAD ---
elseif ($action == 'upload_crop_submit') {
    header('Content-Type: application/json');
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
    
    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'message' => 'DB Connect Error']);
        exit;
    }

    $name = $_POST['cropsName'] ?? '';
    $price = $_POST['price'] ?? 0;
    $qty = $_POST['quantity_in_kg'] ?? 0;
    
    if(empty($name) || empty($price) || empty($qty)) {
        echo json_encode(['success' => false, 'message' => 'All fields required']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO crops (cropsName, price, quantity_in_kg, farmer_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sdii", $name, $price, $qty, $farmer_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'SQL Error: ' . $stmt->error]);
    }
    exit;
}

// --- HANDLE TOOL RENT (ADD TO CART) ---
elseif ($action == 'rent_tool_submit') {
    header('Content-Type: application/json');
    $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'message' => 'DB Connect Error']);
        exit;
    }

    $toolId = $_POST['id'] ?? 0;
    $qty = $_POST['quantity'] ?? 0;
    $toolName = $_POST['name'] ?? 'Tool';

    // 1. Check if tool exists and has stock
    $stockCheck = $conn->query("SELECT quantity FROM tools WHERE id = $toolId");
    $stock = $stockCheck->fetch_assoc();
    
    if (!$stock || $stock['quantity'] < $qty) {
        echo json_encode(['success' => false, 'message' => 'Not enough stock available!']);
        exit;
    }

    // 2. Deduct Stock
    $update = $conn->query("UPDATE tools SET quantity = quantity - $qty WHERE id = $toolId");
    
    if ($update) {
        // 3. Add to Rental History
        // Using Prepared Statement to prevent syntax errors with names
        $stmt = $conn->prepare("INSERT INTO tools_history (farmer_id, tool_id, tool_name, quantity) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iisi", $farmer_id, $toolId, $toolName, $qty);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'History Save Error: ' . $stmt->error]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Stock Update Error: ' . $conn->error]);
    }
    exit;
}

// --- LOGOUT ---
elseif ($action == 'logout') {
    session_destroy();
    header("Location: ../views/login.php");
}
?>