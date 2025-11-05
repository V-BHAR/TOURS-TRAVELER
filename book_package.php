<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
requireUserLogin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pkgStmt = $mysqli->prepare('SELECT id, title, price, duration, image, description FROM packages WHERE id=?');
$pkgStmt->bind_param('i', $id);
$pkgStmt->execute();
$pkg = $pkgStmt->get_result()->fetch_assoc();
$pkgStmt->close();

if (!$pkg) {
	redirect('packages.php');
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$travelDate = sanitize($_POST['travel_date'] ?? '');
	$travelers = (int)($_POST['travelers'] ?? 1);
	$contactPhone = sanitize($_POST['contact_phone'] ?? '');
	$specialRequests = sanitize($_POST['special_requests'] ?? '');
	$emergencyContact = sanitize($_POST['emergency_contact'] ?? '');
	$emergencyPhone = sanitize($_POST['emergency_phone'] ?? '');
	
	if ($travelDate === '' || $travelers < 1 || $contactPhone === '' || $emergencyContact === '' || $emergencyPhone === '') {
		$message = 'Please fill all required fields.';
	} else {
		$stmt = $mysqli->prepare('INSERT INTO bookings (user_id, package_id, travel_date, travelers, contact_phone, special_requests, emergency_contact, emergency_phone, status) VALUES (?,?,?,?,?,?,?,?,"Pending")');
		$stmt->bind_param('iisissss', $_SESSION['user_id'], $pkg['id'], $travelDate, $travelers, $contactPhone, $specialRequests, $emergencyContact, $emergencyPhone);
		$stmt->execute();
		$stmt->close();
		$message = 'Booking requested successfully! Status: Pending. Admin will review and confirm your booking.';
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book: <?php echo htmlspecialchars($pkg['title']); ?> - HillSagar</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="main.css">
    <style>
        .booking-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 20px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        }
        .package-info {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .btn-book {
            background: linear-gradient(45deg, #ff6b6b, #ff9f43);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 25px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s ease;
            width: 100%;
        }
        .btn-book:hover {
            transform: translateY(-2px);
        }
        .message {
            background: #4CAF50;
            color: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .back-btn {
            display: inline-block;
            background: #6c757d;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 20px;
            margin-bottom: 20px;
            transition: background 0.3s ease;
        }
        .back-btn:hover {
            background: #5a6268;
        }
    </style>
</head>
<body>
<header class="main-header">
  <div class="navbar container">
    <div class="slogan">
        <div class="hill.sagar"><p style="font-size: xx-large ;color: rgb(0, 0, 0); text-decoration: underline overline;"><strong>Hill Sagar</strong></p></div>
        Where Mountains Meet the Sea
    </div>
    <nav class="nav-links" aria-label="Main navigation">
      <ul>
        <li><a href="user_home.php">My Page</a></li>
        <li><a href="user_dashboard.php">Dashboard</a></li>
        <li><a href="packages.php">Packages</a></li>
        <li><a href="logout.php">Logout</a></li>
      </ul>
    </nav>
  </div>
</header>

<div class="booking-container">
    <a href="user_home.php" class="back-btn"><i class="fas fa-arrow-left"></i> Back to Packages</a>
    
    <div class="package-info">
        <h2><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($pkg['title']); ?></h2>
        <p><strong>Duration:</strong> <?php echo htmlspecialchars($pkg['duration']); ?></p>
        <p><strong>Price:</strong> ₹<?php echo htmlspecialchars($pkg['price']); ?> per person</p>
        <p><strong>Description:</strong> <?php echo htmlspecialchars($pkg['description']); ?></p>
    </div>

    <?php if ($message): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <h3><i class="fas fa-calendar-check"></i> Booking Information</h3>
    <form method="post">
        <div class="form-row">
            <div class="form-group">
                <label for="travel_date"><i class="fas fa-calendar"></i> Travel Date *</label>
                <input type="date" id="travel_date" name="travel_date" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="form-group">
                <label for="travelers"><i class="fas fa-users"></i> Number of Travelers *</label>
                <select id="travelers" name="travelers" required>
                    <option value="1">1 Person</option>
                    <option value="2">2 People</option>
                    <option value="3">3 People</option>
                    <option value="4">4 People</option>
                    <option value="5">5 People</option>
                    <option value="6">6+ People</option>
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="contact_phone"><i class="fas fa-phone"></i> Contact Phone *</label>
                <input type="tel" id="contact_phone" name="contact_phone" placeholder="+91 9876543210" required>
            </div>
            <div class="form-group">
                <label for="emergency_contact"><i class="fas fa-user-shield"></i> Emergency Contact Name *</label>
                <input type="text" id="emergency_contact" name="emergency_contact" placeholder="Emergency contact person" required>
            </div>
        </div>

        <div class="form-group">
            <label for="emergency_phone"><i class="fas fa-phone-alt"></i> Emergency Contact Phone *</label>
            <input type="tel" id="emergency_phone" name="emergency_phone" placeholder="+91 9876543210" required>
        </div>

        <div class="form-group">
            <label for="special_requests"><i class="fas fa-comment"></i> Special Requests or Notes</label>
            <textarea id="special_requests" name="special_requests" rows="4" placeholder="Any special dietary requirements, accessibility needs, or other requests..."></textarea>
        </div>

        <button type="submit" class="btn-book">
            <i class="fas fa-check-circle"></i> Confirm Booking Request
        </button>
    </form>
</div>

<script>
// Set minimum date to today
document.getElementById('travel_date').min = new Date().toISOString().split('T')[0];
</script>
</body>
</html>


