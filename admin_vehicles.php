<?php
require_once 'config.php';

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: signin.html');
    exit;
}

$conn = getDBConnection();
$sql = "SELECT * FROM vehicles ORDER BY vehicle_id DESC";
$result = $conn->query($sql);
$vehicles = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $vehicles[] = $row;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehicle Management - Luxe Rentals</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }

        :root {
            --primary-dark: #0a0e27;
            --primary-blue: #1e3a8a;
            --accent-gold: #ffb800;
            --success-green: #22c55e;
            --error-red: #ef4444;
            --text-light: rgba(255,255,255,0.8);
        }

        body {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 100%);
            color: white;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .header h1 {
            font-size: 32px;
            font-weight: 900;
            background: linear-gradient(135deg, #ffffff, var(--accent-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-actions {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-gold), #ffd700);
            color: var(--primary-dark);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255, 184, 0, 0.4);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .btn-success {
            background: var(--success-green);
            color: white;
        }

        .btn-danger {
            background: var(--error-red);
            color: white;
        }

        .btn-small {
            padding: 8px 16px;
            font-size: 12px;
        }

        #message {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
            animation: slideDown 0.3s ease;
        }

        #message.success {
            background: rgba(34, 197, 94, 0.2);
            border: 2px solid var(--success-green);
            color: var(--success-green);
        }

        #message.error {
            background: rgba(239, 68, 68, 0.2);
            border: 2px solid var(--error-red);
            color: var(--error-red);
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .vehicles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .vehicle-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 25px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .vehicle-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-gold);
            box-shadow: 0 20px 60px rgba(255, 184, 0, 0.2);
        }

        .vehicle-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }

        .vehicle-title {
            font-size: 20px;
            font-weight: 800;
            color: white;
        }

        .vehicle-category {
            padding: 5px 12px;
            background: linear-gradient(135deg, var(--accent-gold), #ffd700);
            color: var(--primary-dark);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .vehicle-info {
            margin: 15px 0;
        }

        .vehicle-info p {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 14px;
        }

        .vehicle-info p:last-child {
            border-bottom: none;
        }

        .vehicle-info label {
            color: var(--text-light);
            font-weight: 600;
        }

        .vehicle-info span {
            color: white;
            font-weight: 700;
        }

        .vehicle-status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-available {
            background: rgba(34, 197, 94, 0.2);
            color: var(--success-green);
            border: 2px solid var(--success-green);
        }

        .status-rented {
            background: rgba(239, 68, 68, 0.2);
            color: var(--error-red);
            border: 2px solid var(--error-red);
        }

        .status-maintenance {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            border: 2px solid #fbbf24;
        }

        .vehicle-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .vehicle-actions button {
            flex: 1;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(10px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-blue));
            padding: 40px;
            border-radius: 30px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .modal-header h2 {
            font-size: 28px;
            font-weight: 900;
            background: linear-gradient(135deg, #ffffff, var(--accent-gold));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .close-modal {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            font-size: 24px;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s;
        }

        .close-modal:hover {
            background: var(--error-red);
            transform: rotate(90deg);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-light);
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            font-size: 14px;
            outline: none;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group select:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 4px rgba(255, 184, 0, 0.1);
        }

        .form-group select {
            cursor: pointer;
        }

        .form-group select option {
            background: var(--primary-dark);
            color: white;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .vehicles-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Vehicle Management</h1>
            <div class="header-actions">
                <button class="btn btn-primary" onclick="openAddModal()">+ ADD NEW VEHICLE</button>
                <a href="home.html" class="btn btn-secondary">BACK TO HOME</a>
            </div>
        </div>

        <div id="message"></div>

        <div class="vehicles-grid">
            <?php if (empty($vehicles)): ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 60px; color: var(--text-light);">
                    <h3>No vehicles found</h3>
                    <p>Click "Add New Vehicle" to get started</p>
                </div>
            <?php else: ?>
                <?php foreach ($vehicles as $vehicle): ?>
                <div class="vehicle-card">
                    <div class="vehicle-header">
                        <h3 class="vehicle-title"><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h3>
                        <span class="vehicle-category"><?php echo strtoupper(htmlspecialchars($vehicle['category'])); ?></span>
                    </div>
                    
                    <div class="vehicle-info">
                        <p><label>Year:</label> <span><?php echo htmlspecialchars($vehicle['year']); ?></span></p>
                        <p><label>Daily Rate:</label> <span>$<?php echo number_format($vehicle['daily_rate'], 2); ?></span></p>
                        <p><label>Seats:</label> <span><?php echo htmlspecialchars($vehicle['seats']); ?></span></p>
                        <p><label>Transmission:</label> <span><?php echo ucfirst(htmlspecialchars($vehicle['transmission'])); ?></span></p>
                        <p><label>Fuel Type:</label> <span><?php echo ucfirst(htmlspecialchars($vehicle['fuel_type'])); ?></span></p>
                        <p>
                            <label>Status:</label> 
                            <span class="vehicle-status status-<?php echo strtolower($vehicle['status']); ?>">
                                <?php echo strtoupper(htmlspecialchars($vehicle['status'])); ?>
                            </span>
                        </p>
                    </div>

                    <div class="vehicle-actions">
                        <button class="btn btn-success btn-small" onclick='openEditModal(<?php echo json_encode($vehicle); ?>)'>
                            EDIT
                        </button>
                        <button class="btn btn-danger btn-small" onclick="deleteVehicle(<?php echo $vehicle['vehicle_id']; ?>, '<?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?>')">
                            DELETE
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div id="vehicleModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="modalTitle">Add New Vehicle</h2>
                <button class="close-modal" onclick="closeModal()">×</button>
            </div>

            <form id="vehicleForm">
                <input type="hidden" id="vehicle_id" name="vehicle_id">
                <input type="hidden" id="form_action" name="action" value="create">

                <div class="form-row">
                    <div class="form-group">
                        <label>BRAND *</label>
                        <input type="text" id="brand" name="brand" required placeholder="e.g., Mercedes-Benz">
                    </div>
                    <div class="form-group">
                        <label>MODEL *</label>
                        <input type="text" id="model" name="model" required placeholder="e.g., S-Class">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>YEAR *</label>
                        <input type="number" id="year" name="year" required min="2000" max="2030" placeholder="2024">
                    </div>
                    <div class="form-group">
                        <label>CATEGORY *</label>
                        <select id="category" name="category" required>
                            <option value="">Select Category</option>
                            <option value="luxury">Luxury</option>
                            <option value="sports">Sports</option>
                            <option value="suv">SUV</option>
                            <option value="sedan">Sedan</option>
                            <option value="exotic">Exotic</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>DAILY RATE ($) *</label>
                        <input type="number" id="daily_rate" name="daily_rate" required min="0" step="0.01" placeholder="299.99">
                    </div>
                    <div class="form-group">
                        <label>SEATS *</label>
                        <input type="number" id="seats" name="seats" required min="2" max="8" placeholder="5">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>TRANSMISSION *</label>
                        <select id="transmission" name="transmission" required>
                            <option value="">Select Transmission</option>
                            <option value="automatic">Automatic</option>
                            <option value="manual">Manual</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>FUEL TYPE *</label>
                        <select id="fuel_type" name="fuel_type" required>
                            <option value="">Select Fuel Type</option>
                            <option value="petrol">Petrol</option>
                            <option value="diesel">Diesel</option>
                            <option value="electric">Electric</option>
                            <option value="hybrid">Hybrid</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>PLATE NUMBER *</label>
                        <input type="text" id="plate_number" name="plate_number" required placeholder="ABC-1234">
                    </div>
                    <div class="form-group">
                        <label>COLOR</label>
                        <input type="text" id="color" name="color" placeholder="Black">
                    </div>
                </div>

                <div class="form-group">
                    <label>STATUS *</label>
                    <select id="status" name="status" required>
                        <option value="available">Available</option>
                        <option value="rented">Rented</option>
                        <option value="maintenance">Maintenance</option>
                        <option value="retired">Retired</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>IMAGE URL</label>
                    <input type="url" id="image_url" name="image_url" placeholder="https://example.com/car.jpg">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;" id="submitBtn">
                    SAVE VEHICLE
                </button>
            </form>
        </div>
    </div>

    <script>
        function showMessage(message, type) {
            const messageDiv = document.getElementById('message');
            messageDiv.textContent = message;
            messageDiv.className = type;
            messageDiv.style.display = 'block';
            
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 5000);
        }

        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add New Vehicle';
            document.getElementById('form_action').value = 'create';
            document.getElementById('vehicleForm').reset();
            document.getElementById('vehicle_id').value = '';
            document.getElementById('vehicleModal').classList.add('active');
        }

        function openEditModal(vehicle) {
            document.getElementById('modalTitle').textContent = 'Edit Vehicle';
            document.getElementById('form_action').value = 'update';
            document.getElementById('vehicle_id').value = vehicle.vehicle_id;
            document.getElementById('brand').value = vehicle.brand;
            document.getElementById('model').value = vehicle.model;
            document.getElementById('year').value = vehicle.year;
            document.getElementById('category').value = vehicle.category;
            document.getElementById('daily_rate').value = vehicle.daily_rate;
            document.getElementById('seats').value = vehicle.seats;
            document.getElementById('transmission').value = vehicle.transmission;
            document.getElementById('fuel_type').value = vehicle.fuel_type;
            document.getElementById('plate_number').value = vehicle.plate_number;
            document.getElementById('color').value = vehicle.color || '';
            document.getElementById('status').value = vehicle.status;
            document.getElementById('image_url').value = vehicle.image_url || '';
            document.getElementById('vehicleModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('vehicleModal').classList.remove('active');
        }

        document.getElementById('vehicleForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            const originalText = submitBtn.textContent;
            submitBtn.disabled = true;
            submitBtn.textContent = 'SAVING...';
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('vehicle_crud.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showMessage(result.message, 'success');
                    closeModal();
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showMessage(result.message, 'error');
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            } catch (error) {
                showMessage('Connection error. Please try again.', 'error');
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            }
        });

        async function deleteVehicle(vehicleId, vehicleName) {
            if (!confirm(`Are you sure you want to delete ${vehicleName}? This action cannot be undone.`)) {
                return;
            }
            
            try {
                const response = await fetch('vehicle_crud.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'delete',
                        vehicle_id: vehicleId
                    })
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showMessage(result.message, 'success');
                    setTimeout(() => location.reload(), 1500);
                } else {
                    showMessage(result.message, 'error');
                }
            } catch (error) {
                showMessage('Connection error. Please try again.', 'error');
            }
        }

        document.getElementById('vehicleModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
</body>
</html>
