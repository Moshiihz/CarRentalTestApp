<?php
require_once 'config.php';

if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('Location: signin.html');
    exit;
}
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
            background: var(--primary-dark);
            color: white;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* ANIMATED LIQUID BACKGROUND */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(255, 184, 0, 0.12) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(30, 58, 138, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 80%, rgba(255, 184, 0, 0.08) 0%, transparent 50%);
            animation: liquidMove 25s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes liquidMove {
            0%, 100% {
                transform: translate(0, 0) rotate(0deg);
            }
            33% {
                transform: translate(40px, -40px) rotate(120deg);
            }
            66% {
                transform: translate(-40px, 40px) rotate(240deg);
            }
        }

        /* LIQUID BLOBS */
        .liquid-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0;
            animation: blobFloat 18s ease-in-out infinite;
            z-index: 0;
            pointer-events: none;
        }

        .blob1 {
            width: 600px;
            height: 600px;
            background: rgba(255, 184, 0, 0.15);
            top: 10%;
            left: 5%;
            animation-delay: 0s;
        }

        .blob2 {
            width: 500px;
            height: 500px;
            background: rgba(30, 58, 138, 0.2);
            bottom: 10%;
            right: 5%;
            animation-delay: 6s;
        }

        .blob3 {
            width: 550px;
            height: 550px;
            background: rgba(255, 184, 0, 0.12);
            top: 50%;
            left: 50%;
            animation-delay: 12s;
        }

        @keyframes blobFloat {
            0%, 100% {
                opacity: 0;
                transform: translate(0, 0) scale(1);
            }
            50% {
                opacity: 1;
                transform: translate(var(--tx, 60px), var(--ty, -60px)) scale(1.3);
            }
        }

        .booking-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
            position: relative;
            z-index: 1;
        }

        .booking-header {
            text-align: center;
            margin-bottom: 60px;
            animation: fadeInDown 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .back-button {
            position: absolute;
            top: 40px;
            left: 40px;
            padding: 12px 28px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .back-button:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--accent-gold);
            transform: translateX(-5px);
        }

        .booking-badge {
            display: inline-block;
            padding: 10px 28px;
            background: rgba(255, 184, 0, 0.1);
            border: 2px solid rgba(255, 184, 0, 0.3);
            border-radius: 50px;
            font-size: 12px;
            letter-spacing: 2px;
            font-weight: 700;
            color: var(--accent-gold);
            margin-bottom: 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(255, 184, 0, 0.4);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 0 0 10px rgba(255, 184, 0, 0);
            }
        }

        .booking-header h1 {
            font-size: 52px;
            font-weight: 900;
            margin-bottom: 16px;
            background: linear-gradient(135deg, #ffffff 0%, var(--accent-gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .booking-header p {
            font-size: 18px;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }

        .booking-main {
            display: grid;
            grid-template-columns: 1fr 500px;
            gap: 40px;
            animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.2s both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .vehicle-showcase {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(30px);
            border-radius: 30px;
            padding: 40px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .vehicle-showcase::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 184, 0, 0.1) 0%, transparent 70%);
            animation: rotateGradient 20s linear infinite;
        }

        @keyframes rotateGradient {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .vehicle-showcase:hover {
            transform: translateY(-8px);
            border-color: rgba(255, 184, 0, 0.4);
            box-shadow: 0 30px 80px rgba(255, 184, 0, 0.2);
        }

        .vehicle-badge {
            display: inline-block;
            padding: 6px 18px;
            background: linear-gradient(135deg, var(--accent-gold), #ffd700);
            color: var(--primary-dark);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 20px;
        }

        .vehicle-name {
            font-size: 36px;
            font-weight: 900;
            margin-bottom: 16px;
            color: white;
            position: relative;
            z-index: 1;
        }

        .vehicle-specs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin: 30px 0;
            position: relative;
            z-index: 1;
        }

        .spec-item {
            background: rgba(255, 255, 255, 0.03);
            padding: 20px;
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s;
        }

        .spec-item:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 184, 0, 0.3);
            transform: translateY(-3px);
        }

        .spec-label {
            font-size: 12px;
            color: var(--text-light);
            margin-bottom: 6px;
            letter-spacing: 1px;
            font-weight: 600;
        }

        .spec-value {
            font-size: 18px;
            font-weight: 700;
            color: white;
        }

        .daily-rate-display {
            text-align: center;
            padding: 30px;
            background: rgba(255, 184, 0, 0.1);
            border-radius: 20px;
            border: 2px solid rgba(255, 184, 0, 0.3);
            margin-top: 30px;
            position: relative;
            z-index: 1;
        }

        .daily-rate-label {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        .daily-rate-amount {
            font-size: 48px;
            font-weight: 900;
            background: linear-gradient(135deg, var(--accent-gold), #ffd700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .daily-rate-period {
            font-size: 16px;
            color: var(--text-light);
            font-weight: 600;
        }

        .booking-form-panel {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(30px);
            border-radius: 30px;
            padding: 40px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            max-height: 800px;
            overflow-y: auto;
            position: relative;
        }

        .booking-form-panel::-webkit-scrollbar {
            width: 8px;
        }

        .booking-form-panel::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
        }

        .booking-form-panel::-webkit-scrollbar-thumb {
            background: var(--accent-gold);
            border-radius: 10px;
        }

        .form-section-title {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 24px;
            color: var(--accent-gold);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .form-section-title::before {
            content: '';
            width: 4px;
            height: 24px;
            background: linear-gradient(180deg, var(--accent-gold), transparent);
            border-radius: 2px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-light);
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 16px 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            color: white;
            font-size: 15px;
            outline: none;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: "Poppins", sans-serif;
        }

        .form-group input:focus,
        .form-group select:focus {
            background: rgba(255, 255, 255, 0.1);
            border-color: var(--accent-gold);
            box-shadow: 0 0 0 4px rgba(255, 184, 0, 0.1);
            transform: translateY(-2px);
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
            gap: 20px;
        }

        .booking-summary {
            background: linear-gradient(135deg, rgba(255, 184, 0, 0.15), rgba(255, 184, 0, 0.05));
            padding: 30px;
            border-radius: 20px;
            border: 2px solid rgba(255, 184, 0, 0.3);
            margin: 30px 0;
            position: relative;
            overflow: hidden;
        }

        .booking-summary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: shimmer 3s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .summary-title {
            font-size: 16px;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--accent-gold);
            letter-spacing: 1px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 15px;
        }

        .summary-item:last-child {
            border-bottom: none;
            margin-top: 12px;
            padding-top: 20px;
            border-top: 2px solid rgba(255, 184, 0, 0.4);
            font-size: 20px;
            font-weight: 800;
        }

        .summary-label {
            color: var(--text-light);
        }

        .summary-value {
            font-weight: 700;
            color: white;
        }

        .summary-item:last-child .summary-value {
            color: var(--accent-gold);
            font-size: 28px;
        }

        #message {
            padding: 16px;
            border-radius: 14px;
            margin-bottom: 24px;
            text-align: center;
            font-weight: 600;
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

        .submit-btn {
            width: 100%;
            padding: 20px;
            background: linear-gradient(135deg, var(--accent-gold), #ffd700);
            color: var(--primary-dark);
            border: none;
            border-radius: 14px;
            font-weight: 800;
            letter-spacing: 2px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 24px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(255, 184, 0, 0.4);
            position: relative;
            overflow: hidden;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s;
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 50px rgba(255, 184, 0, 0.6);
        }

        .submit-btn:active {
            transform: translateY(-2px);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        @media (max-width: 1200px) {
            .booking-main {
                grid-template-columns: 1fr;
            }

            .booking-form-panel {
                max-height: none;
            }
        }

        @media (max-width: 768px) {
            .back-button {
                position: relative;
                top: 0;
                left: 0;
                margin-bottom: 20px;
            }

            .booking-header h1 {
                font-size: 36px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .vehicle-specs {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<div class="liquid-blob blob1"></div>
<div class="liquid-blob blob2"></div>
<div class="liquid-blob blob3"></div>

<div class="booking-container">
    <a href="home.html" class="back-button">
        <span>←</span> Back to Fleet
    </a>

    <div class="booking-header">
        <div class="booking-badge">PREMIUM BOOKING</div>
        <h1>Complete Your Reservation</h1>
        <p>Fill in your details to secure your luxury vehicle rental</p>
    </div>

    <div class="booking-main">
        <div class="vehicle-showcase">
            <span class="vehicle-badge" id="vehicleCategory">LUXURY</span>
            <h2 class="vehicle-name" id="vehicleName">Select a Vehicle</h2>
            
            <div class="vehicle-specs">
                <div class="spec-item">
                    <div class="spec-label">TRANSMISSION</div>
                    <div class="spec-value" id="vehicleTransmission">-</div>
                </div>
                <div class="spec-item">
                    <div class="spec-label">SEATING</div>
                    <div class="spec-value" id="vehicleSeats">-</div>
                </div>
                <div class="spec-item">
                    <div class="spec-label">FUEL TYPE</div>
                    <div class="spec-value" id="vehicleFuel">-</div>
                </div>
                <div class="spec-item">
                    <div class="spec-label">CATEGORY</div>
                    <div class="spec-value" id="vehicleCategoryValue">-</div>
                </div>
            </div>

            <div class="daily-rate-display">
                <div class="daily-rate-label">DAILY RATE</div>
                <div>
                    <span class="daily-rate-amount" id="dailyRateDisplay">$0</span>
                    <span class="daily-rate-period">/day</span>
                </div>
            </div>
        </div>

        <div class="booking-form-panel">
            <div id="message"></div>

            <form id="bookingForm">
                <input type="hidden" id="vehicle_id" name="vehicle_id">
                <input type="hidden" id="daily_rate" name="daily_rate">

                <div class="form-section-title">Rental Period</div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>PICK-UP DATE</label>
                        <input type="date" id="start_date" name="start_date" required>
                    </div>
                    <div class="form-group">
                        <label>DROP-OFF DATE</label>
                        <input type="date" id="end_date" name="end_date" required>
                    </div>
                </div>

                <div class="form-section-title">Location Details</div>

                <div class="form-group">
                    <label>PICK-UP LOCATION</label>
                    <input type="text" id="pickup_location" name="pickup_location" placeholder="e.g., LAX Airport Terminal 1" required>
                </div>

                <div class="form-group">
                    <label>DROP-OFF LOCATION</label>
                    <input type="text" id="dropoff_location" name="dropoff_location" placeholder="e.g., LAX Airport Terminal 1" required>
                </div>

                <div class="form-section-title">Payment Information</div>

                <div class="form-group">
                    <label>PAYMENT METHOD</label>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">Select Payment Method</option>
                        <option value="credit_card">Credit Card</option>
                        <option value="debit_card">Debit Card</option>
                        <option value="paypal">PayPal</option>
                        <option value="cash">Cash</option>
                    </select>
                </div>

                <div class="booking-summary" id="bookingSummary" style="display: none;">
                    <div class="summary-title">BOOKING SUMMARY</div>
                    <div class="summary-item">
                        <span class="summary-label">Daily Rate</span>
                        <span class="summary-value" id="summaryRate">$0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Number of Days</span>
                        <span class="summary-value" id="summaryDays">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Deposit (30%)</span>
                        <span class="summary-value" id="summaryDeposit">$0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Total Amount</span>
                        <span class="summary-value" id="summaryTotal">$0</span>
                    </div>
                </div>

                <button type="submit" class="submit-btn" id="submitBtn">
                    CONFIRM RESERVATION
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.liquid-blob').forEach((blob, index) => {
    const randomX = Math.random() * 120 - 60;
    const randomY = Math.random() * 120 - 60;
    blob.style.setProperty('--tx', `${randomX}px`);
    blob.style.setProperty('--ty', `${randomY}px`);
});

const vehicle = JSON.parse(sessionStorage.getItem('bookingVehicle') || '{}');

if (vehicle.brand) {
    document.getElementById('vehicleName').textContent = vehicle.brand + ' ' + vehicle.model;
    document.getElementById('vehicleCategory').textContent = vehicle.category.toUpperCase();
    document.getElementById('vehicleCategoryValue').textContent = vehicle.category.toUpperCase();
    document.getElementById('vehicleTransmission').textContent = vehicle.transmission.charAt(0).toUpperCase() + vehicle.transmission.slice(1);
    document.getElementById('vehicleSeats').textContent = vehicle.seats;
    document.getElementById('vehicleFuel').textContent = vehicle.fuel_type.charAt(0).toUpperCase() + vehicle.fuel_type.slice(1);
    document.getElementById('dailyRateDisplay').textContent = `$${vehicle.daily_rate}`;
    document.getElementById('vehicle_id').value = vehicle.vehicle_id;
    document.getElementById('daily_rate').value = vehicle.daily_rate;
}

const today = new Date().toISOString().split('T')[0];
document.getElementById('start_date').min = today;
document.getElementById('end_date').min = today;

function calculateSummary() {
    const startDate = document.getElementById('start_date').value;
    const endDate = document.getElementById('end_date').value;

    if (startDate && endDate && vehicle.daily_rate) {
        const start = new Date(startDate);
        const end = new Date(endDate);
        const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24));

        if (days > 0) {
            const dailyRate = parseFloat(vehicle.daily_rate);
            const total = days * dailyRate;
            const deposit = total * 0.3;

            document.getElementById('summaryRate').textContent = `$${dailyRate.toFixed(2)}`;
            document.getElementById('summaryDays').textContent = days;
            document.getElementById('summaryDeposit').textContent = `$${deposit.toFixed(2)}`;
            document.getElementById('summaryTotal').textContent = `$${total.toFixed(2)}`;
            document.getElementById('bookingSummary').style.display = 'block';
        } else {
            document.getElementById('bookingSummary').style.display = 'none';
        }
    }
}

document.getElementById('start_date').addEventListener('change', function() {
    document.getElementById('end_date').min = this.value;
    calculateSummary();
});

document.getElementById('end_date').addEventListener('change', calculateSummary);

function showMessage(message, type) {
    const messageDiv = document.getElementById('message');
    messageDiv.textContent = message;
    messageDiv.className = type;
    messageDiv.style.display = 'block';

    setTimeout(() => {
        messageDiv.style.display = 'none';
    }, 5000);
}

document.getElementById('bookingForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.textContent;
    submitBtn.disabled = true;
    submitBtn.textContent = 'PROCESSING...';

    const formData = new FormData(this);
    const data = Object.fromEntries(formData);

    try {
        const response = await fetch('process_rental.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (result.success) {
            showMessage(result.message, 'success');
            setTimeout(() => {
                window.location.href = 'home.html';
            }, 2000);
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

window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    document.querySelectorAll('.liquid-blob').forEach((blob, index) => {
        const speed = 0.3 + (index * 0.15);
        blob.style.transform = `translateY(${scrolled * speed}px)`;
    });
});
</script>

</body>
</html>
