<?php
session_start();
include 'Database.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Make sure empty values are treated as null/0
    $deal_value = empty($_POST['deal_value']) ? 0.00 : floatval($_POST['deal_value']);
    $last_contacted = empty($_POST['last_contacted']) ? NULL : $_POST['last_contacted'];

    $stmt = $conn->prepare("INSERT INTO customers (group_id, name, company_name, phone, email, status, deal_value, last_contacted, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    // i = int, s = string, d = double (decimal)
    $stmt->bind_param("isssssdss", $_POST['group_id'], $_POST['name'], $_POST['company'], $_POST['phone'], $_POST['email'], $_POST['status'], $deal_value, $last_contacted, $_POST['notes']);
    $stmt->execute();
    header("Location: Dashboard.php");
}
$groups = $conn->query("SELECT * FROM customer_groups");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Customer - CRM</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="app-body">
    <div class="form-container">
        <h2>Add New Lead / Customer</h2>
        <form method="POST" class="form-grid">
            
            <div class="form-full">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Full Name" required>
            </div>
            
            <div class="form-full">
                <label>Company</label>
                <input type="text" name="company" placeholder="Company Name">
            </div>
            
            <div>
                <label>Account Type</label>
                <select name="group_id">
                    <?php while($g = $groups->fetch_assoc()): ?>
                        <option value="<?php echo $g['id']; ?>"><?php echo $g['name']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label>CRM Stage</label>
                <select name="status">
                    <option value="Lead">Lead (New)</option>
                    <option value="Contacted">Contacted</option>
                    <option value="Qualified">Qualified</option>
                    <option value="Proposal">Proposal Sent</option>
                    <option value="Won">Deal Won</option>
                    <option value="Lost">Deal Lost</option>
                </select>
            </div>

            <div>
                <label>Est. Deal Value ($)</label>
                <input type="number" step="0.01" name="deal_value" placeholder="5000.00">
            </div>

            <div>
                <label>Last Contacted Date</label>
                <input type="date" name="last_contacted">
            </div>

            <div>
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="09XX XXX XXXX">
            </div>
            
            <div>
                <label>Email Address</label>
                <input type="email" name="email" placeholder="email@example.com">
            </div>
            
            <div class="form-full">
                <label>Interaction Notes</label>
                <textarea name="notes" placeholder="Meeting summaries, requirements, etc." rows="3"></textarea>
            </div>
            
            <div class="form-actions form-full">
                <button type="submit">Save Record</button>
                <a href="Dashboard.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>