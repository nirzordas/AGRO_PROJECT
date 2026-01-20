$(document).ready(function() {
    console.log("Farmer Script Loaded ✅");

    
    $('#uploadForm').on('submit', function(e) {
        e.preventDefault(); // stop page refresh

        let formData = $(this).serialize(); // Get all inputs

        $.ajax({
            url: '../controllers/FarmerController.php?action=upload_crop_submit',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    alert("✅ Crop Uploaded Successfully!");
                    window.location.href = '../controllers/FarmerController.php?action=dashboard';
                } else {
                    // THIS IS THE IMPORTANT PART:
                    // It shows the specific error message from the server (e.g., "SQL Error: ...")
                    alert("❌ Error: " + (response.message || "Unknown error"));
                }
            },
            error: function(xhr, status, error) {
                // If the server sends back HTML (like a PHP error) instead of JSON, showing the text helps debug
                console.log(xhr.responseText);
                alert("❌ Server connection failed. Check console for details.");
            }
        });
    });

    // ==========================================
    // 2. RENT TOOLS LOGIC
    // ==========================================
    // Use event delegation (document.on) so it works even if content loads dynamically
    $(document).on('click', '.rent-btn', function() {
        let toolId = $(this).data('id');
        let toolName = $(this).data('name');
        
        let qty = prompt("Enter Quantity for " + toolName + ":");

        // If user enters a number and clicks OK
        if (qty !== null && qty.trim() !== "" && !isNaN(qty)) {
            $.ajax({
                url: '../controllers/FarmerController.php?action=rent_tool_submit',
                type: 'POST',
                data: {
                    toolsId: toolId,
                    quantity: qty
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert("✅ Tool Rented Successfully!");
                        location.reload(); // Refresh to update history/status if needed
                    } else {
                        alert("❌ Failed to rent tool.");
                    }
                },
                error: function() {
                    alert("❌ Server Error.");
                }
            });
        } else if (qty !== null) {
            alert("⚠️ Please enter a valid number.");
        }
    });
// --- RENT TOOL LOGIC ---
    $(document).on('click', '.rent-btn', function() {
        let toolId = $(this).data('id');
        let toolName = $(this).data('name');
        
        let qty = prompt("Enter Quantity for " + toolName + ":", "1");

        if (qty != null && qty > 0) {
            $.ajax({
                url: '../controllers/FarmerController.php?action=rent_tool_submit',
                type: 'POST',
                data: { id: toolId, quantity: qty, name: toolName }, // Sending data to PHP
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        alert("✅ " + toolName + " added to rentals successfully!");
                        location.reload(); // Reload to update stock numbers
                    } else {
                        alert("❌ Error: " + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.log(xhr.responseText);
                    alert("❌ Server Error. Check console for details.");
                }
            });
        }
    });
    // ==========================================
    // 3. LOGOUT LOGIC
    // ==========================================
    $('#logoutBtn').click(function(e) {
        e.preventDefault();
        if(confirm("Are you sure you want to logout?")) {
            window.location.href = '../controllers/FarmerController.php?action=logout';
        }
    });

});