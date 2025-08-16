<?php
session_start();

// Restrict access if not logged in
if (!isset($_SESSION['manager'])) {
    header("Location: management.html");
    exit();
}

// Connect to database
$conn = new mysqli("localhost", "root", "", "condo_booking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* -------- Delete ONE row safely -------- */
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];   // force numeric
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ? LIMIT 1");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: list.php?deleted=1"); // avoid re-delete on refresh
    exit();
}

/* -------- Fetch all bookings -------- */
$sql = "SELECT id, name, email, contact, unit, facility, date, time
        FROM bookings
        ORDER BY date, time";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Booking List (Management)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 60px;
            background-image: url('istockphoto-174901169-612x612.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            color: white;
            margin: 0;
        }
        h1 {
            text-shadow: 2px 2px 5px black;
            margin-bottom: 16px;
        }
        .banner {
            width: 90%;
            margin: 0 auto 16px;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid;
            background: rgba(255,255,255,0.95);
            color: #155724;
            border-color: #c3e6cb;
        }
        .table-wrap {
            width: 92%;
            margin: 0 auto;
        }
        table {
            width: 100%;
            background-color: rgba(255,255,255,0.95);
            color: black;
            border-collapse: collapse;
            border-radius: 6px;
            overflow: hidden;
        }
        th, td {
            padding: 12px;
            border: 1px solid #444;
        }
        th {
            background-color: #007BFF;
            color: white;
            text-align: left;
        }
        .delete-btn {
            color: red;
            text-decoration: none;
        }
        .logout-form {
            margin: 24px 0 40px;
        }
        .logout-form input {
            padding: 10px 20px;
            font-size: 16px;
            background-color: #dc3545;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        .logout-form input:hover { background-color: #c82333; }

        /* action dropdown */
        select.action {
            padding: 6px 8px;
            border-radius: 6px;
            border: 1px solid #888;
            background: #fff;
        }
    </style>
    <script>
    function handleAction(sel, id) {
        const v = sel.value;
        if (v === 'edit') {
            window.location = 'edit_booking.php?id=' + id;
        } else if (v === 'delete') {
            if (confirm('Delete this booking?')) {
                window.location = 'list.php?delete=' + id;
            } else {
                sel.value = '';
            }
        }
    }
    </script>
</head>
<body>

    <h1>All Facility Bookings (Management)</h1>

    <?php if (isset($_GET['updated'])): ?>
      <div class="banner">Booking updated successfully.</div>
    <?php endif; ?>

    <?php if (isset($_GET['deleted'])): ?>
      <div class="banner">Booking deleted.</div>
    <?php endif; ?>

    <div class="table-wrap">
      <table>
        <tr>
            <th style="width:14%">Name</th>
            <th style="width:18%">Email</th>
            <th style="width:12%">Contact</th>
            <th style="width:10%">Unit</th>
            <th style="width:14%">Facility</th>
            <th style="width:12%">Date</th>
            <th style="width:12%">Time</th>
            <th style="width:8%">Action</th>
        </tr>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['name']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><?= htmlspecialchars($row['contact']) ?></td>
                    <td><?= htmlspecialchars($row['unit']) ?></td>
                    <td><?= htmlspecialchars($row['facility']) ?></td>
                    <td><?= htmlspecialchars($row['date']) ?></td>
                    <td><?= htmlspecialchars($row['time']) ?></td>
                    <td>
                        <select class="action" onchange="handleAction(this, <?= (int)$row['id'] ?>)">
                            <option value="">Action…</option>
                            <option value="delete">Delete</option>
                        </select>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8" style="text-align:center;">No bookings found.</td></tr>
        <?php endif; ?>
      </table>
    </div>

    <form class="logout-form" action="logout.php" method="post">
        <input type="submit" value="Logout">
    </form>

</body>
</html>
<?php
if ($result) { $result->free(); }
$conn->close();
?>
