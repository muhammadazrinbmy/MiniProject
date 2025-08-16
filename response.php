<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "condo_booking");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Get & normalise form data
$unit     = trim($_POST['unit'] ?? '');
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$contact  = trim($_POST['contact'] ?? '');
$facility = trim($_POST['facility'] ?? '');
$date     = trim($_POST['date'] ?? '');
$time     = preg_replace('/\s+/', ' ', trim($_POST['time'] ?? ''));

/* Same per-slot limits as booking.php */
$slotLimits = [
  'Table Tennis'  => 2,
  'Tennis Court'  => 2,   // alias for old data
  'BBQ Pit'       => 1,
  'Swimming Pool' => 10,
  'Gym'           => 4,
];
$limit = $slotLimits[$facility] ?? 4;

// Enforce per-facility limit (transaction + lock)
$conn->begin_transaction();

$chk = $conn->prepare("SELECT COUNT(*) FROM bookings WHERE facility=? AND date=? AND time=? FOR UPDATE");
$chk->bind_param("sss", $facility, $date, $time);
$chk->execute();
$chk->bind_result($count);
$chk->fetch();
$chk->close();

if ((int)$count >= $limit) {
    $conn->rollback();
    echo "<script>alert('Facilities full for this slot! Please book another available date/time.'); window.history.back();</script>";
    $conn->close();
    exit();
}

// Insert booking
$sql = "INSERT INTO bookings (unit, name, email, contact, facility, date, time)
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $unit, $name, $email, $contact, $facility, $date, $time);

if ($stmt->execute()) {
    $conn->commit();
    echo "<!DOCTYPE html>
    <html><head>
      <meta charset='UTF-8'><title>Booking Confirmation</title>
      <style>
        body { font-family: Arial, sans-serif; background:#f9f9f9; text-align:center; padding-top:100px; }
        h2 { color: green; }
        a { display:inline-block; margin-top:20px; text-decoration:none; color:#fff;
            background:#007BFF; padding:10px 20px; border-radius:5px; }
        a:hover { background:#0056b3; }
      </style>
    </head><body>
      <h2>Booking Successful!</h2>
      <p>Thank you, <strong>".htmlspecialchars($name)."</strong>. Your booking for
         <strong>".htmlspecialchars($facility)."</strong> on
         <strong>".htmlspecialchars($date)."</strong> at
         <strong>".htmlspecialchars($time)."</strong> has been recorded.</p>
      <a href='index.html'>Return to Home</a>
    </body></html>";
} else {
    $conn->rollback();
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
