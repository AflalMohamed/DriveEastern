<?php
require '../db.php';

// Handle ride deletion if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int) $_POST['delete_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM rides WHERE id = ?");
        $stmt->execute([$deleteId]);
        $msg = "Ride ID $deleteId deleted successfully.";
    } catch (PDOException $e) {
        $msg = "Failed to delete ride: " . $e->getMessage();
    }
}

// Fetch ride data
try {
    $sql = "
        SELECT 
            r.id, r.pickup_location, r.dropoff_location, r.fare, r.status, r.created_at,
            p.name AS passenger_name, d.name AS driver_name
        FROM rides r
        LEFT JOIN users p ON r.passenger_id = p.id
        LEFT JOIN users d ON r.driver_id = d.id
        ORDER BY r.created_at DESC
    ";
    $stmt = $pdo->query($sql);
    $rides = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching rides: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ride History</title>
<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background:#f4f6f8; margin:0; padding:2rem; color:#2c3e50; }
.container { max-width:1100px; margin:0 auto; background:#fff; border-radius:10px; padding:2rem; box-shadow:0 10px 25px rgba(0,0,0,0.08);}
h1 { text-align:center; font-weight:700; font-size:2rem; margin-bottom:1.5rem; }
.actions { display:flex; justify-content:space-between; flex-wrap:wrap; gap:1rem; margin-bottom:1.5rem; }
.actions a, .actions button { padding:0.5rem 1rem; border-radius:6px; border:none; cursor:pointer; font-weight:600; text-decoration:none; transition:0.25s; }
.actions a { background:#ecf0f1; color:#2980b9; } 
.actions a:hover { background:#2980b9; color:#fff; }
.print-btn { background:#27ae60; color:#fff; } .print-btn:hover { background:#219150; }
.download-btn { background:#f39c12; color:#fff; } .download-btn:hover { background:#d78e0e; }
.topbar { display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap; margin-bottom:1rem; }
  .topbar .left a, .topbar .right button { display:inline-block; text-decoration:none; background:#f39c12; color:#fff; padding:.6rem .9rem; border-radius:6px; font-weight:600; border:none; cursor:pointer; }
  .topbar .left a:hover, .topbar .right button:hover { background:#d8890e; }
table { width:100%; border-collapse:separate; border-spacing:0 0.5rem; font-size:0.95rem; }
thead th { background:#f39c12; color:#fff; padding:0.75rem 1rem; text-align:left; border-radius:8px 8px 0 0; }
tbody tr { background:#fff; box-shadow:0 1px 5px rgba(0,0,0,0.05); }
tbody tr:hover { background:#f9f9f9; }
tbody td { padding:0.85rem 1rem; vertical-align:middle; }
tbody td[data-label="Fare"] { font-weight:600; color:#27ae60; }
.delete-btn { background:#e74c3c; color:#fff; border:none; border-radius:6px; padding:0.4rem 0.8rem; cursor:pointer; font-weight:600; }
.delete-btn:hover { background:#c0392b; }

.alert { background:#e8f5e9; color:#2e7d32; padding:0.7rem 1rem; border-radius:6px; margin-bottom:1rem; border-left:4px solid #2e7d32; }

/* Responsive */
@media(max-width:768px){
    table, thead, tbody, th, td, tr { display:block; }
    thead { display:none; }
    tbody tr { margin-bottom:1rem; padding:1rem; border-radius:10px; box-shadow:0 1px 6px rgba(0,0,0,0.1); }
    tbody td { padding-left:50%; position:relative; text-align:left; }
    tbody td::before { content: attr(data-label); position:absolute; left:1rem; top:50%; transform:translateY(-50%); font-weight:700; color:#7f8c8d; }
    tbody td[data-label="Action"] { padding-left:0; text-align:right; }
    tbody td[data-label="Action"] button { width:100%; max-width:120px; }
}
</style>
</head>
<body>

<div class="container">
<h1>Ride History</h1>


<?php if(!empty($msg)): ?>
<div class="alert"><?= htmlspecialchars($msg) ?></div>
<?php endif; ?>

<div class="topbar">
      <div class="left">
        <a href="dashboard.php">← Back to Dashboard</a>
      </div>
<div class="actions">
    <button class="print-btn" onclick="window.print()">🖨️ Print</button>
    <button class="download-btn" onclick="downloadPDF()">⬇️ Download PDF</button>
</div>

<table id="rideTable">
<thead>
<tr>
<th>Ride ID</th>
<th>Passenger</th>
<th>Driver</th>
<th>Pickup</th>
<th>Dropoff</th>
<th>Fare</th>
<th>Status</th>
<th>Created</th>
<th>Action</th>
</tr>
</thead>
<tbody>
<?php if(!empty($rides)): ?>
<?php foreach($rides as $ride): ?>
<tr>
<td data-label="Ride ID"><?= htmlspecialchars($ride['id']) ?></td>
<td data-label="Passenger"><?= htmlspecialchars($ride['passenger_name'] ?? 'N/A') ?></td>
<td data-label="Driver"><?= htmlspecialchars($ride['driver_name'] ?? 'N/A') ?></td>
<td data-label="Pickup"><?= htmlspecialchars($ride['pickup_location']) ?></td>
<td data-label="Dropoff"><?= htmlspecialchars($ride['dropoff_location']) ?></td>
<td data-label="Fare">Rs<?= number_format($ride['fare'],2) ?></td>
<td data-label="Status"><?= ucfirst($ride['status']) ?></td>
<td data-label="Created"><?= htmlspecialchars($ride['created_at']) ?></td>
<td data-label="Action">
<form method="POST" onsubmit="return confirm('Are you sure you want to delete this ride?');">
<input type="hidden" name="delete_id" value="<?= $ride['id'] ?>">
<button class="delete-btn" type="submit">Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr><td colspan="9" style="text-align:center; padding:1.5rem; color:#7f8c8d;">No rides found.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>
<script>
function downloadPDF(){
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();
    doc.setFontSize(18);
    doc.text("Ride History",14,20);

    const table = document.getElementById("rideTable");
    const headers = Array.from(table.querySelectorAll("thead th")).slice(0,8).map(th => th.innerText.trim());
    const data = Array.from(table.querySelectorAll("tbody tr")).map(tr =>
        Array.from(tr.querySelectorAll("td")).slice(0,8).map(td => td.innerText.trim())
    );

    doc.autoTable({
        head:[headers],
        body:data,
        startY:30,
        theme:'striped',
        styles:{fontSize:10, cellPadding:4},
        headStyles:{fillColor:[243,156,18], textColor:255, fontStyle:'bold'},
        alternateRowStyles:{ fillColor:[250,250,250] },
        margin:{left:14,right:14}
    });
    doc.save("ride_history.pdf");
}
</script>

</body>
</html>
