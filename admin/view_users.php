<?php
session_start();
require_once '../db.php'; // adjust path if needed

// Ensure only admin can access this page
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

// Handle delete request (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int) $_POST['delete_id'];

    // Prevent deleting the currently logged-in admin accidentally
    if (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] === $deleteId) {
        $_SESSION['msg'] = 'You cannot delete the currently logged-in admin.';
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        try {
            $stmt->execute([$deleteId]);
            $_SESSION['msg'] = 'User deleted successfully.';
        } catch (PDOException $e) {
            // If deletion fails (FK constraints etc.)
            $_SESSION['msg'] = 'Failed to delete user: ' . $e->getMessage();
        }
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch all users
try {
    $stmt = $pdo->query("SELECT id, name, email, phone, role, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // If fetching fails, show a friendly message
    die("Error fetching users: " . htmlspecialchars($e->getMessage()));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin — Users | Drive Eastern</title>

<!-- Styles (kept inline for easy paste) -->
<style>
  * { box-sizing: border-box; }
  body { font-family: "Segoe UI", Roboto, Arial, sans-serif; background:#f6f8fa; margin:0; padding:2rem; color:#2c3e50; }
  .container { max-width:1100px; margin:0 auto; background:#fff; padding:1.5rem; border-radius:10px; box-shadow:0 10px 25px rgba(0,0,0,.06); }
  h1 { margin:0 0 1rem; font-size:1.6rem; color:#2c3e50; }
  .topbar { display:flex; justify-content:space-between; gap:1rem; flex-wrap:wrap; margin-bottom:1rem; }
  .topbar .left a, .topbar .right button { display:inline-block; text-decoration:none; background:#f39c12; color:#fff; padding:.6rem .9rem; border-radius:6px; font-weight:600; border:none; cursor:pointer; }
  .topbar .left a:hover, .topbar .right button:hover { background:#d8890e; }
  table { width:100%; border-collapse:separate; border-spacing:0 0.5rem; }
  thead th { background:#f39c12; color:#fff; text-align:left; padding:.75rem 1rem; border-radius:6px; font-weight:700; }
  tbody tr { background:#fff; box-shadow:0 1px 6px rgba(0,0,0,.04); }
  tbody td { padding:.8rem 1rem; vertical-align:middle; color:#34495e; }
  tbody tr:hover { background:#fff7eb; }
  .delete-btn { background:#e74c3c; color:#fff; border:none; padding:.4rem .7rem; border-radius:6px; cursor:pointer; font-weight:700; }
  .delete-btn:hover { background:#c0392b; }
  .alert { background:#e8f5e9; color:#2e7d32; padding:.7rem 1rem; border-radius:6px; margin-bottom:1rem; border-left:4px solid #2e7d32; }
  @media (max-width:768px) {
    table, thead, tbody, th, td, tr { display:block; }
    thead { display:none; }
    tbody tr { margin-bottom:1rem; padding:1rem; border-radius:8px; }
    tbody td { padding-left:45%; position:relative; }
    tbody td::before { position:absolute; left:1rem; top:50%; transform:translateY(-50%); font-weight:700; color:#7f8c8d; content:attr(data-label); }
    tbody td[data-label="Action"] { padding-left:1rem; text-align:right; }
  }
</style>

<!-- jsPDF for PDF export -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.29/jspdf.plugin.autotable.min.js"></script>

</head>
<body>
  <div class="container">
    <h1>All Users</h1>


    <?php if (!empty($_SESSION['msg'])): ?>
      <div class="alert"><?= htmlspecialchars($_SESSION['msg']); ?></div>
      <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>

    <div class="topbar">
      <div class="left">
        <a href="dashboard.php">← Back to Dashboard</a>
      </div>
      <div class="right">
        <button type="button" onclick="window.print()">🖨️ Print</button>
        <button type="button" onclick="downloadPDF()">⬇️ Download PDF</button>
      </div>
    </div>

    <table id="userTable" aria-describedby="userTableSummary">
      <caption id="userTableSummary" class="sr-only">List of site users</caption>
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Role</th>
          <th>Registered At</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($users)): ?>
          <?php foreach ($users as $user): ?>
            <tr>
              <td data-label="ID"><?= htmlspecialchars($user['id']) ?></td>
              <td data-label="Name"><?= htmlspecialchars($user['name']) ?></td>
              <td data-label="Email"><?= htmlspecialchars($user['email']) ?></td>
              <td data-label="Phone"><?= htmlspecialchars($user['phone']) ?></td>
              <td data-label="Role"><?= htmlspecialchars(ucfirst($user['role'])) ?></td>
              <td data-label="Registered At"><?= htmlspecialchars($user['created_at']) ?></td>
              <td data-label="Action">
                <form method="post" style="display:inline-block;margin:0;" onsubmit="return confirmDelete();">
                  <input type="hidden" name="delete_id" value="<?= (int)$user['id'] ?>">
                  <button class="delete-btn" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="7" style="text-align:center;padding:2rem;">No users found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

<script>
function confirmDelete() {
  return confirm('Are you sure you want to delete this user? This action cannot be undone.');
}

function downloadPDF() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF('p', 'pt');
  doc.setFontSize(16);
  doc.text('All Users', 40, 40);

  // build rows by reading the table
  const rows = [];
  document.querySelectorAll('#userTable tbody tr').forEach(tr => {
    const cells = tr.querySelectorAll('td');
    if (cells.length >= 6) {
      rows.push([
        cells[0].innerText.trim(),
        cells[1].innerText.trim(),
        cells[2].innerText.trim(),
        cells[3].innerText.trim(),
        cells[4].innerText.trim(),
        cells[5].innerText.trim()
      ]);
    }
  });

  doc.autoTable({
    head: [['ID','Name','Email','Phone','Role','Registered At']],
    body: rows,
    startY: 70,
    styles: { fontSize: 10 },
    headStyles: { fillColor: [243,156,18], textColor: 255 }
  });

  doc.save('users_list.pdf');
}
</script>
</body>
</html>
