<?php
// booking.php
$facility = $_GET['facility'] ?? '';
$date     = $_GET['date'] ?? '';
$time     = $_GET['time'] ?? '';

/* Per-slot limits (max bookings per facility/date/time) */
$slotLimits = [
  'Table Tennis'  => 2,
  'Tennis Court'  => 2,   // alias for any old data
  'BBQ Pit'       => 1,
  'Swimming Pool' => 10,
  'Gym'           => 4,   // default for Gym
];

/* Pax message per booking to show on Check Availability panel */
$maxPax = [
  'Table Tennis'  => 4,
  'Tennis Court'  => 4,   // alias
  'Gym'           => 2,
  'Swimming Pool' => 4,
  'BBQ Pit'       => 10,
];

$limit      = $slotLimits[$facility] ?? 4;                      // default 4 if not selected/missing
$paxText    = isset($maxPax[$facility]) ? ("Max pax per booking: " . $maxPax[$facility]) : '';
$remaining  = null;                                             // null = not checked yet
$noteText   = '';

if ($facility !== '' && $date !== '' && $time !== '') {
    $conn = new mysqli("localhost", "root", "", "condo_booking");
    if (!$conn->connect_error) {
        $sql = "SELECT COUNT(*) FROM bookings WHERE facility=? AND date=? AND time=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $facility, $date, $time);
        $stmt->execute();
        $stmt->bind_result($count);
        $stmt->fetch();
        $stmt->close();
        $conn->close();

        $count     = (int)$count;
        $remaining = max(0, $limit - $count);
        $noteText  = "Remaining Slot: {$remaining} / {$limit}";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Facilities Booking</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    * { box-sizing: border-box; }
    body{
      font-family: Arial, sans-serif;
      margin:0;
      min-height:100vh;
      background-image:url('istockphoto-174901169-612x612.jpg');
      background-size:cover;
      background-position:center;
      color:#111;
    }
    .wrapper{ max-width:1100px; margin:40px auto 60px; padding:0 16px; }
    h1{ text-align:center; margin:0 0 20px; color:#fff; text-shadow:0 2px 6px rgba(0,0,0,.35); }
    .grid{ display:grid; grid-template-columns:1fr 1fr; gap:24px; align-items:start; }
    .card{
      background:rgba(255,255,255,0.96);
      border-radius:12px;
      padding:22px;
      box-shadow:0 8px 24px rgba(0,0,0,.18);
    }
    .card h2{ margin:0 0 14px; font-size:20px; }
    label{ display:block; font-weight:600; margin:10px 0 6px; }
    .control{
      width:100%; padding:10px 12px; font-size:16px;
      border:1px solid #d0d7de; border-radius:8px; background:#fff; outline:none;
    }
    .control:read-only{ background:#f1f3f5; }
    .btn{ display:inline-block; width:100%; padding:12px 16px; margin-top:6px;
      border:0; border-radius:8px; background:#0d6efd; color:#fff; font-weight:700; cursor:pointer; }
    .btn:hover{ background:#0b5ed7; }
    .btn[disabled]{ background:#adb5bd; cursor:not-allowed; }
    .note{ margin-top:10px; font-weight:bold; color:#155724; }
    .note.full{ color:#b00020; }
    .subnote{ margin-top:4px; color:#333; font-size:14px; }
    .actions{ display:flex; gap:12px; margin-top:10px; }
    .btn-secondary{ background:#6c757d; }
    .btn-secondary:hover{ background:#5c636a; }
    @media (max-width:900px){ .grid{ grid-template-columns:1fr; } }
  </style>
</head>
<body>
  <div class="wrapper">
    <h1>Facilities Booking</h1>

    <div class="grid">
      <!-- LEFT: Availability -->
      <div class="card">
        <h2>Check Availability</h2>
        <form method="get" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
          <label for="facility">Facility</label>
          <select class="control" id="facility" name="facility" required>
            <option value="">-- Choose --</option>
            <option value="Table Tennis"  <?php echo ($facility==='Table Tennis' ? 'selected' : ''); ?>>Table Tennis</option>
            <option value="Swimming Pool" <?php echo ($facility==='Swimming Pool' ? 'selected' : ''); ?>>Swimming Pool</option>
            <option value="Gym"           <?php echo ($facility==='Gym' ? 'selected' : ''); ?>>Gym</option>
            <option value="BBQ Pit"       <?php echo ($facility==='BBQ Pit' ? 'selected' : ''); ?>>BBQ Pit</option>
          </select>

          <label for="date">Date</label>
          <input class="control" type="date" id="date" name="date"
                 value="<?php echo htmlspecialchars($date); ?>" required>

          <label for="time">Time</label>
          <select class="control" id="time" name="time" required>
            <option value="">-- Choose --</option>
            <option value="08:00 - 10:00" <?php echo ($time==='08:00 - 10:00' ? 'selected' : ''); ?>>08:00 - 10:00</option>
            <option value="10:00 - 12:00" <?php echo ($time==='10:00 - 12:00' ? 'selected' : ''); ?>>10:00 - 12:00</option>
            <option value="14:00 - 16:00" <?php echo ($time==='14:00 - 16:00' ? 'selected' : ''); ?>>14:00 - 16:00</option>
            <option value="16:00 - 18:00" <?php echo ($time==='16:00 - 18:00' ? 'selected' : ''); ?>>16:00 - 18:00</option>
          </select>

          <button class="btn" type="submit">Check Availability</button>

          <?php if ($facility): ?>
            <div class="subnote"><?php echo htmlspecialchars($paxText ?: ''); ?></div>
          <?php endif; ?>

          <?php if ($noteText !== ''): ?>
            <div class="note <?php echo ($remaining !== null && $remaining <= 0) ? 'full' : ''; ?>">
              <?php echo htmlspecialchars($noteText); ?>
            </div>
          <?php endif; ?>
        </form>
      </div>

      <!-- RIGHT: Booking -->
      <div class="card">
        <h2>Book This Slot</h2>
        <form method="post" action="response.php">
          <label for="unit">Unit Number</label>
          <input class="control" type="text" id="unit" name="unit" required>

          <label for="name">Full Name</label>
          <input class="control" type="text" id="name" name="name" required>

          <label for="email">Email</label>
          <input class="control" type="email" id="email" name="email" required>

          <label for="contact">Contact Number</label>
          <input class="control" type="tel" id="contact" name="contact" required>

          <!-- Locked but submitted -->
          <label for="facility_ro">Facility</label>
          <input class="control" id="facility_ro" type="text"
                 name="facility" value="<?php echo htmlspecialchars($facility); ?>" readonly required>

          <label for="date_ro">Date</label>
          <input class="control" id="date_ro" type="date"
                 name="date" value="<?php echo htmlspecialchars($date); ?>" required>

          <!-- Locked but submitted -->
          <label for="time_ro">Time</label>
          <input class="control" id="time_ro" type="text"
                 name="time" value="<?php echo htmlspecialchars($time); ?>" readonly required>

          <div class="actions">
            <button class="btn" type="submit"
              <?php echo ($remaining !== null && $remaining <= 0) ? 'disabled title="Slot is full. Please choose another date/time."' : ''; ?>>
              Book Now
            </button>
            <a class="btn btn-secondary" href="index.html" style="text-align:center; text-decoration:none; line-height:18px; padding-top:12px;">Back</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
