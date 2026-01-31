<?php
require_once 'config.php';

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: signin.html');
    exit;
}

$conn = getDBConnection();
$sql = "SELECT * FROM vehicles WHERE status = 'available' ORDER BY daily_rate ASC";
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
    <title>Book Your Luxury Vehicle - Luxe Rentals</title>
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

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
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
            cursor: pointer;
        }

        .vehicle-card:hover {
            transform: translateY(-5px);
            border-color: var(--accent-gold);
            box-shadow: 0 20px 60px rgba(255, 184, 0, 0.2);
        }

        .vehicle-title {
            font-size: 20px;
            font-weight: 800;
            color: white;
            margin-bottom: 15px;
        }

        .vehicle-category {
            padding: 5px 12px;
            background: linear-gradient(135deg, var(--accent-gold), #ffd700);
            color: var(--primary-dark);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .vehicle-info p {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 14px;
        }

        .vehicle-price {
            font-size: 32px;
            font-weight: 900;
            color: var(--accent-gold);
            margin: 15px 0;
        }

        .vehicle-price span {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-light);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent-gold), #ffd700);
            color: var(--primary-dark);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(255, 184, 0, 0.4);
        }

        @media (max-width: 768px) {
            .vehicles-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Book Your Luxury Vehicle</h1>
            <a href="home.html" class="btn btn-secondary">BACK TO HOME</a>
        </div>

        <div id="message"></div>

        <div class="vehicles-grid">
            <?php if (empty($vehicles)): ?>
                <div style="grid-column: 1/-1; text-align: center; padding: 60px; color: var(--text-light);">
                    <h3>No vehicles available</h3>
                    <p>Please check back later</p>
                </div>
            <?php else: ?>
                <?php foreach ($vehicles as $vehicle): ?>
                <div class="vehicle-card" onclick='openBooking(<?php echo json_encode($vehicle); ?>)'>
                    <span class="vehicle-category"><?php echo strtoupper(htmlspecialchars($vehicle['category'])); ?></span>
                    <h3 class="vehicle-title"><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h3>
                    
                    <div class="vehicle-info">
                        <p><label>Year:</label> <span><?php echo htmlspecialchars($vehicle['year']); ?></span></p>
                        <p><label>Seats:</label> <span><?php echo htmlspecialchars($vehicle['seats']); ?></span></p>
                        <p><label>Transmission:</label> <span><?php echo ucfirst(htmlspecialchars($vehicle['transmission'])); ?></span></p>
                        <p><label>Fuel Type:</label> <span><?php echo ucfirst(htmlspecialchars($vehicle['fuel_type'])); ?></span></p>
                    </div>

                    <div class="vehicle-price">
                        $<?php echo number_format($vehicle['daily_rate'], 2); ?><span>/day</span>
                    </div>

                    <button class="btn btn-primary" style="width: 100%;">BOOK NOW</button>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function openBooking(vehicle) {
            sessionStorage.setItem('bookingVehicle', JSON.stringify(vehicle));
            window.location.href = 'book_rental.php';
        }
    </script>
</body>
</html>
