<?php
session_start();
include 'Database.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $deal_value = empty($_POST['deal_value']) ? 0.00 : floatval($_POST['deal_value']);
    $last_contacted = empty($_POST['last_contacted']) ? NULL : $_POST['last_contacted'];

    $stmt = $conn->prepare("UPDATE customers SET name=?, group_id=?, company_name=?, phone=?, email=?, status=?, deal_value=?, last_contacted=?, notes=? WHERE id=?");
    $stmt->bind_param("sisssssdsi", $_POST['name'], $_POST['group_id'], $_POST['company'], $_POST['phone'], $_POST['email'], $_POST['status'], $deal_value, $last_contacted, $_POST['notes'], $_POST['id']);
    $stmt->execute();
    header("Location: Dashboard.php");
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$groups = $conn->query("SELECT * FROM customer_groups");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit CRM Record</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body class="app-body">
    <div class="form-container">
        <h2>Update CRM Record</h2>
        <form method="POST" class="form-grid">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
            
            <div class="form-full">
                <label>Full Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($data['name']); ?>" required>
            </div>
            
            <div class="form-full">
                <label>Company</label>
                <input type="text" name="company" value="<?php echo htmlspecialchars($data['company_name']); ?>">
            </div>
            
            <div>
                <label>Account Type</label>
                <select name="group_id">
                    <?php while($g = $groups->fetch_assoc()): ?>
                        <option value="<?php echo $g['id']; ?>" <?php if($g['id']==$data['group_id']) echo 'selected'; ?>><?php echo $g['name']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div>
                <label>CRM Stage</label>
                <select name="status">
                    <?php
                    $statuses = ['Lead', 'Contacted', 'Qualified', 'Proposal', 'Won', 'Lost'];
                    foreach ($statuses as $status) {
                        $selected = ($status == $data['status']) ? 'selected' : '';
                        echo "<option value=\"$status\" $selected>$status</option>";
                    }
                    ?>
                </select>
            </div>

            <div>
                <label>Est. Deal Value ($)</label>
                <input type="number" step="0.01" name="deal_value" value="<?php echo $data['deal_value']; ?>">
            </div>

            <div>
                <label>Last Contacted Date</label>
                <input type="date" name="last_contacted" value="<?php echo $data['last_contacted']; ?>">
            </div>

            <div>
                <label>Phone</label>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($data['phone']); ?>">
            </div>
            
            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>">
            </div>
            
            <div class="form-full">
                <label>Interaction Notes</label>
                <textarea name="notes" rows="4"><?php echo htmlspecialchars($data['notes']); ?></textarea>
            </div>

            <div class="form-actions form-full">
                <button type="submit">Update Record</button>
                <a href="Dashboard.php" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>