<?php
require_once 'config.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access. Please login.'
    ]);
    exit;
}

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request data'
    ]);
    exit;
}

$action = $input['action'] ?? '';

// Input validation function
function validateVehicleData($data, $isUpdate = false) {
    $errors = [];
    
    if (!$isUpdate || isset($data['brand'])) {
        if (empty($data['brand']) || strlen($data['brand']) > 50) {
            $errors[] = 'Brand is required and must be less than 50 characters';
        }
    }
    
    if (!$isUpdate || isset($data['model'])) {
        if (empty($data['model']) || strlen($data['model']) > 50) {
            $errors[] = 'Model is required and must be less than 50 characters';
        }
    }
    
    if (!$isUpdate || isset($data['year'])) {
        $year = intval($data['year']);
        if ($year < 2000 || $year > 2030) {
            $errors[] = 'Year must be between 2000 and 2030';
        }
    }
    
    if (!$isUpdate || isset($data['category'])) {
        $validCategories = ['luxury', 'sports', 'suv', 'sedan', 'exotic'];
        if (!in_array(strtolower($data['category']), $validCategories)) {
            $errors[] = 'Invalid category selected';
        }
    }
    
    if (!$isUpdate || isset($data['daily_rate'])) {
        $rate = floatval($data['daily_rate']);
        if ($rate < 0 || $rate > 10000) {
            $errors[] = 'Daily rate must be between 0 and 10000';
        }
    }
    
    if (!$isUpdate || isset($data['seats'])) {
        $seats = intval($data['seats']);
        if ($seats < 2 || $seats > 8) {
            $errors[] = 'Seats must be between 2 and 8';
        }
    }
    
    if (!$isUpdate || isset($data['transmission'])) {
        $validTransmissions = ['automatic', 'manual'];
        if (!in_array(strtolower($data['transmission']), $validTransmissions)) {
            $errors[] = 'Invalid transmission type';
        }
    }
    
    if (!$isUpdate || isset($data['fuel_type'])) {
        $validFuelTypes = ['petrol', 'diesel', 'electric', 'hybrid'];
        if (!in_array(strtolower($data['fuel_type']), $validFuelTypes)) {
            $errors[] = 'Invalid fuel type';
        }
    }
    
    if (!$isUpdate || isset($data['plate_number'])) {
        if (empty($data['plate_number']) || strlen($data['plate_number']) > 20) {
            $errors[] = 'Plate number is required and must be less than 20 characters';
        }
    }
    
    if (!$isUpdate || isset($data['status'])) {
        $validStatuses = ['available', 'rented', 'maintenance', 'retired'];
        if (!in_array(strtolower($data['status']), $validStatuses)) {
            $errors[] = 'Invalid status';
        }
    }
    
    if (isset($data['color']) && strlen($data['color']) > 30) {
        $errors[] = 'Color must be less than 30 characters';
    }
    
    if (isset($data['image_url']) && !empty($data['image_url'])) {
        if (strlen($data['image_url']) > 255) {
            $errors[] = 'Image URL too long';
        }
    }
    
    return $errors;
}

$conn = getDBConnection();

try {
    switch ($action) {
        case 'create':
            $errors = validateVehicleData($input);
            if (!empty($errors)) {
                echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
                exit;
            }
            
            $checkStmt = $conn->prepare("SELECT vehicle_id FROM vehicles WHERE plate_number = ?");
            $checkStmt->bind_param("s", $input['plate_number']);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            
            if ($checkResult->num_rows > 0) {
                echo json_encode(['success' => false, 'message' => 'Vehicle with this plate number already exists']);
                $checkStmt->close();
                exit;
            }
            $checkStmt->close();
            
            $stmt = $conn->prepare("
                INSERT INTO vehicles (brand, model, year, category, daily_rate, seats, transmission, fuel_type, plate_number, color, status, image_url) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->bind_param("ssississssss",
                $input['brand'], $input['model'], $input['year'], $input['category'],
                $input['daily_rate'], $input['seats'], $input['transmission'], $input['fuel_type'],
                $input['plate_number'], $input['color'], $input['status'], $input['image_url']
            );
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Vehicle added successfully!', 'vehicle_id' => $stmt->insert_id]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add vehicle']);
            }
            $stmt->close();
            break;
            
        case 'update':
            $errors = validateVehicleData($input, true);
            if (!empty($errors)) {
                echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
                exit;
            }
            
            if (empty($input['vehicle_id'])) {
                echo json_encode(['success' => false, 'message' => 'Vehicle ID is required']);
                exit;
            }
            
            $checkStmt = $conn->prepare("SELECT vehicle_id FROM vehicles WHERE plate_number = ? AND vehicle_id != ?");
            $checkStmt->bind_param("si", $input['plate_number'], $input['vehicle_id']);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            
            if ($checkResult->num_rows > 0) {
                echo json_encode(['success' => false, 'message' => 'Another vehicle with this plate number already exists']);
                $checkStmt->close();
                exit;
            }
            $checkStmt->close();
            
            $stmt = $conn->prepare("
                UPDATE vehicles SET brand=?, model=?, year=?, category=?, daily_rate=?, seats=?, transmission=?, fuel_type=?, plate_number=?, color=?, status=?, image_url=?
                WHERE vehicle_id = ?
            ");
            
            $stmt->bind_param("ssississssssi",
                $input['brand'], $input['model'], $input['year'], $input['category'],
                $input['daily_rate'], $input['seats'], $input['transmission'], $input['fuel_type'],
                $input['plate_number'], $input['color'], $input['status'], $input['image_url'],
                $input['vehicle_id']
            );
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Vehicle updated successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update vehicle']);
            }
            $stmt->close();
            break;
            
        case 'delete':
            if (empty($input['vehicle_id'])) {
                echo json_encode(['success' => false, 'message' => 'Vehicle ID is required']);
                exit;
            }
            
            $checkStmt = $conn->prepare("SELECT COUNT(*) as count FROM rentals WHERE vehicle_id = ? AND status IN ('pending', 'confirmed', 'active')");
            $checkStmt->bind_param("i", $input['vehicle_id']);
            $checkStmt->execute();
            $result = $checkStmt->get_result();
            $row = $result->fetch_assoc();
            
            if ($row['count'] > 0) {
                echo json_encode(['success' => false, 'message' => 'Cannot delete vehicle with active rentals']);
                $checkStmt->close();
                exit;
            }
            $checkStmt->close();
            
            $stmt = $conn->prepare("DELETE FROM vehicles WHERE vehicle_id = ?");
            $stmt->bind_param("i", $input['vehicle_id']);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'message' => 'Vehicle deleted successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete vehicle']);
            }
            $stmt->close();
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
            break;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}

$conn->close();
?>
