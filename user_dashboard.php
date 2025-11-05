<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
requireUserLogin();

$userId = (int)$_SESSION['user_id'];
$message = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_profile') {
	$name = sanitize($_POST['name'] ?? '');
	$phone = sanitize($_POST['phone'] ?? '');
	$photoFile = $_FILES['photo'] ?? null;
	$photoName = null;
	if ($photoFile && $photoFile['tmp_name']) {
		$upload = uploadImage($photoFile, __DIR__ . '/uploads');
		if ($upload['success']) {
			$photoName = $upload['path'];
			$_SESSION['user_photo'] = $photoName;
		} else {
			$message = $upload['error'];
		}
	}
	if ($message === '') {
		if ($photoName) {
			$stmt = $mysqli->prepare('UPDATE users SET name=?, phone=?, photo=? WHERE id=?');
			$stmt->bind_param('sssi', $name, $phone, $photoName, $userId);
		} else {
			$stmt = $mysqli->prepare('UPDATE users SET name=?, phone=? WHERE id=?');
			$stmt->bind_param('ssi', $name, $phone, $userId);
		}
		$stmt->execute();
		$stmt->close();
		$_SESSION['user_name'] = $name;
		$message = 'Profile updated';
	}
}

// Handle booking cancel
if (($_GET['cancel'] ?? '') !== '') {
	$bid = (int)$_GET['cancel'];
	$stmt = $mysqli->prepare('UPDATE bookings SET status="Cancelled" WHERE id=? AND user_id=?');
	$stmt->bind_param('ii', $bid, $userId);
	$stmt->execute();
	$stmt->close();
	$message = 'Booking cancelled';
}

// Load user info
$ustmt = $mysqli->prepare('SELECT name, email, phone, photo FROM users WHERE id=?');
$ustmt->bind_param('i', $userId);
$ustmt->execute();
$user = $ustmt->get_result()->fetch_assoc();
$ustmt->close();

// Load bookings
$bookings = $mysqli->prepare('SELECT b.id, b.travel_date, b.travelers, b.contact_phone, b.special_requests, b.emergency_contact, b.emergency_phone, b.status, p.title, p.price FROM bookings b JOIN packages p ON p.id=b.package_id WHERE b.user_id=? ORDER BY b.id DESC');
$bookings->bind_param('i', $userId);
$bookings->execute();
$bres = $bookings->get_result();
$bookings->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hill Sagar Dashboard</title>
<style>
:root {
    --primary-color: #2c786c;
    --secondary-color: #004445;
    --accent-color: #f8b400;
    --light-color: rgba(255, 255, 255, 0.8);
    --dark-color: rgba(19, 30, 36, 0.8);
    --text-color: #000000;
    --white: rgba(255, 255, 255, 0.9);
    --gray-light: rgba(245, 245, 245, 0.6);
    --gray: rgba(224, 224, 224, 0.5);
    --font-main: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    --bg-color: rgba(245, 245, 247, 0.8);
    --card-bg: rgba(255, 255, 255, 0.5);
    --text-primary: #090909;
    --header-bg: rgba(255, 255, 255, 0.7);
    --footer-bg: #69d3c4;
    --nav-color: var(--primary-color);
    --shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    --border-radius: 16px;
    --border: 1px solid rgba(255, 255, 255, 0.5);
    --backdrop: blur(10px);
}

* {box-sizing: border-box; margin: 0; padding: 0; font-family: var(--font-main);}
body {background: var(--bg-color); color: var(--text-primary);}
header {background: var(--header-bg); backdrop-filter: var(--backdrop); padding: 20px 40px; text-align: center; box-shadow: var(--shadow);}
header h1 {color: var(--primary-color); font-size: 2.5rem; margin-bottom: 5px; font-style: italic;}
header p {color: var(--secondary-color); font-size: 1.2rem;}
nav {background: var(--nav-color); padding: 10px 40px; display: flex; justify-content: space-between; color: var(--white);}
nav a {color: var(--white); text-decoration: none; margin: 0 15px; font-weight: bold;}
.container {display: flex; gap: 20px; padding: 40px;}
.sidebar {flex: 1; background: var(--card-bg); padding: 20px; border-radius: var(--border-radius); box-shadow: var(--shadow);}
.content {flex: 3; display: flex; flex-direction: column; gap: 20px;}
.card {background: var(--card-bg); padding: 20px; border-radius: var(--border-radius); box-shadow: var(--shadow);}
.profile img {width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: var(--border); margin-bottom: 15px;}
.profile h2 {margin-bottom: 5px;}
.profile p {color: var(--secondary-color);}
.packages table {width: 100%; border-collapse: collapse;}
.packages th, .packages td {padding: 12px; text-align: left; border-bottom: 1px solid var(--gray);}
.packages th {background: var(--accent-color); color: var(--white);}
button {padding: 5px 10px; border: none; border-radius: 8px; cursor: pointer; margin-right:5px;}
button.update {background: var(--primary-color); color: #fff;}
button.delete {background: #f44336; color: #fff;}
.footer {text-align: center; padding: 20px; background: var(--footer-bg); color: var(--white); margin-top: 40px;}
@media(max-width: 900px) {.container {flex-direction: column;}}
.message {background: #4CAF50; color: white; padding: 10px; border-radius: 5px; margin: 10px 0;}
.status-pending {background: #ffc107; color: #000; padding: 4px 8px; border-radius: 12px; font-size: 0.8em;}
.status-confirmed {background: #28a745; color: #fff; padding: 4px 8px; border-radius: 12px; font-size: 0.8em;}
.status-cancelled {background: #dc3545; color: #fff; padding: 4px 8px; border-radius: 12px; font-size: 0.8em;}
.theme-toggle {background: var(--accent-color); color: var(--white); border: none; padding: 8px 15px; border-radius: 20px; cursor: pointer; margin-left: 10px;}
</style>
</head>
<body>

<header>
    <h1 style="color: #000; text-decoration: underline;">Hill Sagar</h1>
    <p style="color: var(--accent-color);">Where mountains meet sea</p>
</header>

<nav>
    <div style="font-size: x-large; color: #000; font-weight: 900;">Dashboard</div>
    <div>
        <a href="index.php">Home</a>
        <a href="user_home.php">My Page</a>
        <a href="packages.php">Packages</a>
        <a href="logout.php">Logout</a>
        <button class="theme-toggle" id="themeToggle">
            <i class="fas fa-moon"></i> <span>Dark Mode</span>
        </button>
    </div>
</nav>

<?php if ($message): ?>
    <div class="message"><?php echo $message; ?></div>
<?php endif; ?>

<div class="container">
    <aside class="sidebar">
        <div class="profile">
            <?php if ($user['photo']): ?>
                <img src="uploads/<?php echo htmlspecialchars($user['photo']); ?>" alt="User Profile">
            <?php else: ?>
                <img src="images/vivan.png" alt="User Profile">
            <?php endif; ?>
            <h2><?php echo htmlspecialchars($user['name']); ?></h2>
            <p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
            <p>Phone: <?php echo htmlspecialchars($user['phone']); ?></p>
        </div>
        
        <div class="card">
            <h3>Update Profile</h3>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="action" value="update_profile">
                <div style="margin-bottom: 10px;">
                    <label>Name:</label><br>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                </div>
                <div style="margin-bottom: 10px;">
                    <label>Phone:</label><br>
                    <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                </div>
                <div style="margin-bottom: 10px;">
                    <label>Change Photo:</label><br>
                    <input type="file" name="photo" accept="image/*" style="width: 100%; padding: 8px;">
                </div>
                <button type="submit" class="update">Update Profile</button>
            </form>
        </div>
    </aside>

    <section class="content">
        <div class="card packages">
            <h3>Your Bookings</h3>
            <table id="bookingTable">
                <thead>
                    <tr>
                        <th>Package</th>
                        <th>Date</th>
                        <th>Travelers</th>
                        <th>Total Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $bres->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($row['title']); ?></strong>
                                <?php if ($row['special_requests']): ?>
                                    <br><small><i class="fas fa-comment"></i> <?php echo htmlspecialchars(substr($row['special_requests'], 0, 50)); ?>...</small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($row['travel_date']); ?></td>
                            <td><?php echo (int)$row['travelers']; ?> person(s)</td>
                            <td>₹<?php echo number_format((float)$row['price'] * (int)$row['travelers']); ?></td>
                            <td>
                                <span class="status-<?php echo strtolower($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></span>
                            </td>
                            <td>
                                <?php if ($row['status'] === 'Pending'): ?>
                                    <button class="delete" onclick="cancelBooking(<?php echo (int)$row['id']; ?>)">Cancel</button>
                                <?php endif; ?>
                                <button class="update" onclick="viewBookingDetails(<?php echo (int)$row['id']; ?>)">View Details</button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="card">
            <h3>Account Info</h3>
            <p>Member since: <?php echo date('Y', strtotime($user['created_at'] ?? 'now')); ?></p>
            <p>Loyalty Points: 250</p>
            <p>Preferred Packages: Mountains & Beaches</p>
        </div>
    </section>
</div>

<div class="footer">
    &copy; 2025 Hill Sagar. All rights reserved.
</div>

<script src="main.js"></script>
<script>
function cancelBooking(bookingId) {
    if (confirm('Are you sure you want to cancel this booking?')) {
        window.location.href = '?cancel=' + bookingId;
    }
}

function viewBookingDetails(bookingId) {
    // This would typically open a modal or redirect to a details page
    alert('Booking details feature coming soon! Booking ID: ' + bookingId);
}

// Handle Update/Delete
document.addEventListener('DOMContentLoaded', () => {
    const table = document.getElementById('bookingTable');

    table.addEventListener('click', (e) => {
        const target = e.target;
        if (target.classList.contains('delete')) {
            if (confirm('Are you sure you want to delete this booking?')) {
                const row = target.closest('tr');
                row.remove();
            }
        } else if (target.classList.contains('update')) {
            const row = target.closest('tr');
            const packageName = prompt('Update Package Name:', row.cells[0].textContent);
            const packageDate = prompt('Update Date (YYYY-MM-DD):', row.cells[1].textContent);
            const packageStatus = prompt('Update Status:', row.cells[2].textContent);
            if (packageName) row.cells[0].textContent = packageName;
            if (packageDate) row.cells[1].textContent = packageDate;
            if (packageStatus) row.cells[2].textContent = packageStatus;
        }
    });
});
</script>

</body>
</html>


