<?php
session_start();
include 'Database.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

// --- KPI Queries ---
// 1. Total Active Leads (Not Won/Lost)
$kpi_leads = $conn->query("SELECT COUNT(*) as count FROM customers WHERE status NOT IN ('Won', 'Lost')")->fetch_assoc()['count'];
// 2. Total Deals Won
$kpi_won = $conn->query("SELECT COUNT(*) as count FROM customers WHERE status = 'Won'")->fetch_assoc()['count'];
// 3. Total Revenue (Sum of Won Deals)
$kpi_revenue_result = $conn->query("SELECT SUM(deal_value) as total FROM customers WHERE status = 'Won'")->fetch_assoc()['total'];
$kpi_revenue = $kpi_revenue_result ? number_format($kpi_revenue_result, 2) : "0.00";

// --- Main Data Query ---
$result = $conn->query("SELECT c.*, g.name as group_name FROM customers c LEFT JOIN customer_groups g ON c.group_id = g.id ORDER BY c.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CRM System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="app-body">
    <nav>
        <h1>CRM Dashboard</h1>
        <a href="logout.php">Logout</a>
    </nav>
    
    <div class="kpi-wrapper">
        <div class="kpi-card">
            <h3>Active Pipeline (Leads)</h3>
            <div class="kpi-value"><?php echo $kpi_leads; ?></div>
        </div>
        <div class="kpi-card">
            <h3>Deals Won</h3>
            <div class="kpi-value" style="color: var(--primary);"><?php echo $kpi_won; ?></div>
        </div>
        <div class="kpi-card">
            <h3>Total Revenue Closed</h3>
            <div class="kpi-value" style="color: var(--primary);">$<?php echo $kpi_revenue; ?></div>
        </div>
    </div>

    <div class="container">
        <div class="dashboard-header">
            <a href="create_customer.php" class="btn-add">+ New Lead / Customer</a>
            <input type="text" id="searchInput" class="search-bar" placeholder="Search name or company...">
        </div>

        <table id="crmTable">
            <thead>
                <tr>
                    <th>Name / Company</th>
                    <th>Account Type</th>
                    <th>Stage</th>
                    <th>Deal Value</th>
                    <th>Last Contact</th>
                    <th>Contact Info</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($row['name']); ?></strong><br>
                        <span style="color:#64748b; font-size:0.85rem;"><?php echo htmlspecialchars($row['company_name']); ?></span>
                    </td>
                    <td><span class="badge"><?php echo htmlspecialchars($row['group_name']); ?></span></td>
                    <td><span class="status-badge <?php echo strtolower($row['status']); ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                    
                    <td style="font-weight: 600;">$<?php echo number_format($row['deal_value'], 2); ?></td>
                    
                    <td style="font-size: 0.85rem;">
                        <?php echo $row['last_contacted'] ? date("M d, Y", strtotime($row['last_contacted'])) : '<span style="color:#94a3b8">Never</span>'; ?>
                    </td>
                    
                    <td style="font-size: 0.85rem;">
                        <?php echo htmlspecialchars($row['phone']); ?><br>
                        <span style="color:#64748b"><?php echo htmlspecialchars($row['email']); ?></span>
                    </td>
                    <td style="white-space: nowrap;">
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let rows = document.querySelectorAll('#crmTable tbody tr');

            rows.forEach(row => {
                let nameCompany = row.cells[0].textContent.toLowerCase();
                
                if (nameCompany.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>